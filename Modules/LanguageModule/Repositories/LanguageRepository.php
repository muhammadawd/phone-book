<?php


namespace Modules\LanguageModule\Repositories;


use Modules\LanguageModule\Entities\Language;

class LanguageRepository
{
    protected $languageModel;

    public function __construct()
    {
        $this->languageModel = new Language();
    }

    public function all(){
        return Language::active()->get();
    }

}
