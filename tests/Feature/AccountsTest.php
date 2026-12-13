<?php

use App\Enums\AccountRole;
use App\Livewire\Account\Profile;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use App\Livewire\LocaleSwitcher;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('guests can access localized authentication pages but not accounts', function () {
    foreach (['login', 'register', 'password.request'] as $name) {
        $this->get(route($name))->assertOk()->assertSee('data-theme="bazar"', false);
    }

    $this->get(route('profile'))->assertRedirect(route('login'));
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('registration creates only a regular account with a hashed password and sends verification', function () {
    Notification::fake();

    Livewire::test(Register::class)
        ->set('name', 'Bazar Member')
        ->set('email', 'MEMBER@example.com')
        ->set('password', 'TestPassword123!')
        ->set('password_confirmation', 'TestPassword123!')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'member@example.com')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    expect(Hash::check('TestPassword123!', $user->password))->toBeTrue()
        ->and($user->getRoleNames()->all())->toBe([AccountRole::User->value])
        ->and($user->hasVerifiedEmail())->toBeFalse()
        ->and(Gate::forUser($user)->allows('access-admin'))->toBeFalse()
        ->and(Gate::forUser($user)->allows('access-seller'))->toBeFalse();

    Notification::assertSentTo($user, VerifyEmailNotification::class);
});

test('duplicate normalized email and mismatched passwords are rejected', function () {
    User::factory()->create(['email' => 'member@example.com']);

    Livewire::test(Register::class)
        ->set('name', 'Duplicate')
        ->set('email', 'MEMBER@example.com')
        ->set('password', 'TestPassword123!')
        ->set('password_confirmation', 'different password')
        ->call('register')
        ->assertHasErrors(['email', 'password']);

    $this->assertDatabaseCount('users', 1);
    $this->assertGuest();
});

test('valid credentials sign in and logout requires a post request', function () {
    $user = User::factory()->create(['password' => 'TestPassword123!']);

    Livewire::test(Login::class)
        ->set('email', mb_strtoupper($user->email))
        ->set('password', 'TestPassword123!')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $this->get(route('dashboard'))->assertOk()->assertSee($user->name);
    $this->get(route('logout'))->assertStatus(405);
    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();
});

test('invalid logins are limited and never authenticate the visitor', function () {
    $user = User::factory()->create(['password' => 'TestPassword123!']);

    $component = Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'wrong password');

    for ($i = 0; $i < 5; $i++) {
        $component->call('login')->assertHasErrors('email');
    }

    $component->set('password', 'TestPassword123!')
        ->call('login')
        ->assertHasErrors('email')
        ->assertSee(__('account.throttled'));

    $this->assertGuest();
});

test('confirmed two factor accounts cannot bypass their challenge', function () {
    $user = User::factory()->create(['password' => 'TestPassword123!']);
    $user->forceFill(['two_factor_confirmed_at' => now()])->save();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'TestPassword123!')
        ->call('login')
        ->assertHasErrors('email');

    $this->assertGuest();
});

test('unverified accounts are redirected and only their own signed link verifies them', function () {
    $user = User::factory()->unverified()->create();
    $other = User::factory()->unverified()->create();
    $this->actingAs($user);

    $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));

    $link = fn (User $account) => URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
        'id' => $account->getKey(),
        'hash' => sha1($account->getEmailForVerification()),
    ]);

    $this->get($link($other))->assertForbidden();
    $this->get(route('verification.verify', ['id' => $user->getKey(), 'hash' => sha1($user->email)]))->assertForbidden();
    $this->get($link($user))->assertRedirect(route('dashboard'));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue()
        ->and($other->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('verification resend sends a notification with a bounded rate', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create();
    $this->actingAs($user);

    $component = Livewire::test(VerifyEmail::class);

    for ($i = 0; $i < 3; $i++) {
        $component->call('resend')->assertHasNoErrors();
    }

    $component->call('resend')->assertHasErrors('verification');
    Notification::assertCount(3);
});

test('reset link requests have the same visible result for known and unknown addresses', function () {
    Notification::fake();
    $user = User::factory()->create();

    Livewire::test(ForgotPassword::class)
        ->set('email', 'unknown@example.com')
        ->call('sendResetLink')
        ->assertSet('sent', true)
        ->assertSee(__('account.reset_link_sent'));

    Livewire::test(ForgotPassword::class)
        ->set('email', $user->email)
        ->call('sendResetLink')
        ->assertSet('sent', true)
        ->assertSee(__('account.reset_link_sent'));

    Notification::assertSentTo($user, ResetPasswordNotification::class);
    Notification::assertCount(1);
});

test('password reset requires a valid token and consumes it on success', function () {
    $user = User::factory()->create(['password' => 'OldPassword123!']);
    $token = Password::createToken($user);

    $reset = fn (string $value) => Livewire::test(ResetPassword::class, ['token' => $value])
        ->set('email', $user->email)
        ->set('password', 'NewPassword123!')
        ->set('password_confirmation', 'NewPassword123!')
        ->call('resetPassword');

    $reset('invalid-token')->assertHasErrors('email');
    expect(Hash::check('OldPassword123!', $user->fresh()->password))->toBeTrue();

    $reset($token)->assertHasNoErrors()->assertRedirect(route('login'));
    expect(Hash::check('NewPassword123!', $user->fresh()->password))->toBeTrue();

    $reset($token)->assertHasErrors('email');
    $this->assertGuest();
});

test('profile updates are scoped to the signed in account and validate contact information', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(Profile::class)
        ->set('phone', 'invalid')
        ->call('saveProfile')
        ->assertHasErrors('phone')
        ->set('name', 'Updated member')
        ->set('phone', '+93700123456')
        ->call('saveProfile')
        ->assertHasNoErrors();

    expect($user->fresh()->name)->toBe('Updated member')
        ->and($user->fresh()->phone)->toBe('+93700123456')
        ->and($other->fresh()->name)->toBe($other->name);
});

test('changing email requires the current password and reverification', function () {
    Notification::fake();
    $user = User::factory()->create(['password' => 'OldPassword123!']);
    $this->actingAs($user);

    Livewire::test(Profile::class)
        ->set('email', 'new@example.com')
        ->set('emailPassword', 'wrong password')
        ->call('saveProfile')
        ->assertHasErrors('emailPassword')
        ->set('emailPassword', 'OldPassword123!')
        ->call('saveProfile')
        ->assertHasNoErrors()
        ->assertRedirect(route('verification.notice'));

    expect($user->fresh()->email)->toBe('new@example.com')
        ->and($user->fresh()->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmailNotification::class);
});

test('password changes require the current password', function () {
    $user = User::factory()->create(['password' => 'OldPassword123!']);
    $this->actingAs($user);

    Livewire::test(Profile::class)
        ->set('currentPassword', 'wrong password')
        ->set('password', 'NewPassword123!')
        ->set('password_confirmation', 'NewPassword123!')
        ->call('changePassword')
        ->assertHasErrors('currentPassword')
        ->set('currentPassword', 'OldPassword123!')
        ->call('changePassword')
        ->assertHasNoErrors();

    expect(Hash::check('NewPassword123!', $user->fresh()->password))->toBeTrue();
});

test('role seeding is idempotent and gates keep the role boundaries separate', function () {
    $this->seed();
    $this->seed();

    expect(Role::query()->count())->toBe(3);
    $this->assertDatabaseCount('users', 0);

    $member = User::factory()->create()->assignRole(AccountRole::User->value);
    $seller = User::factory()->create()->assignRole(AccountRole::Seller->value);
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);

    expect(Gate::forUser($member)->allows('access-admin'))->toBeFalse()
        ->and(Gate::forUser($member)->allows('access-seller'))->toBeFalse()
        ->and(Gate::forUser($seller)->allows('access-seller'))->toBeTrue()
        ->and(Gate::forUser($seller)->allows('access-admin'))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('access-admin'))->toBeTrue();
});

test('language changes are validated and saved for the active account', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(LocaleSwitcher::class)
        ->set('locale', 'unsupported')
        ->call('changeLocale')
        ->assertHasErrors('locale')
        ->set('locale', 'en')
        ->call('changeLocale')
        ->assertHasNoErrors();

    expect($user->fresh()->locale)->toBe('en');
    $this->withSession(['locale' => 'ps'])->get(route('profile'))
        ->assertOk()
        ->assertSee('lang="en"', false)
        ->assertSee('dir="ltr"', false);
});

test('guest language preference persists without a user record', function () {
    Livewire::test(LocaleSwitcher::class)
        ->set('locale', 'ps')
        ->call('changeLocale')
        ->assertHasNoErrors();

    $this->get(route('home'))->assertOk()->assertSee('lang="ps"', false);
    $this->assertDatabaseCount('users', 0);
});
