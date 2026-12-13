<?php

namespace Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TranslatableProbe extends Model
{
    use HasTranslations;

    protected $table = 'translation_foundation_probes';

    protected $fillable = ['name'];

    public $timestamps = false;

    public array $translatable = ['name'];
}
