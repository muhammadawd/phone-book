<?php

namespace Modules\LanguageModule\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\LanguageModule\Entities\Language;

class LanguageSeedTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        Language::create([
            'native' => 'العربية',
            'locale' => 'ar',
            'ar' => [
                'title' => 'العربية',
                'locale' => 'ar',
            ],
            'en' => [
                'title' => 'arabic',
                'locale' => 'en',
            ],
            'active' => 1
        ]);

        Language::create([
            'native' => 'English',
            'locale' => 'en',
            'ar' => [
                'title' => 'اللغة الانجليزية',
                'locale' => 'ar',
            ],
            'en' => [
                'title' => 'English',
                'locale' => 'en',
            ],
            'active' => 1
        ]);
    }
}
