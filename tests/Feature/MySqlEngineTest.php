<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('mysql and mariadb schema creation explicitly requires innodb', function () {
    expect(config('database.connections.mysql.engine'))->toBe('InnoDB')
        ->and(config('database.connections.mariadb.engine'))->toBe('InnoDB');
});

test('mysql creates an innodb table even with a myisam session default', function () {
    if (DB::connection()->getDriverName() !== 'mysql') {
        $this->markTestSkipped('MySQL-specific storage engine regression.');
    }

    $table = 'engine_probe_'.bin2hex(random_bytes(6));
    $original = DB::selectOne('SELECT @@SESSION.default_storage_engine AS engine')->engine;

    try {
        DB::statement('SET SESSION default_storage_engine = MyISAM');

        Schema::create($table, function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
        });

        $record = DB::selectOne(
            'SELECT ENGINE AS engine FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$table],
        );

        expect($record->engine)->toBe('InnoDB');
    } finally {
        Schema::dropIfExists($table);
        DB::statement('SET SESSION default_storage_engine = ?', [$original]);
    }
});
