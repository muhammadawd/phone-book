<?php


namespace Modules\LanguageModule\Services;


use Modules\LanguageModule\Repositories\LanguageRepository;

class LanguageService
{
    protected $languageRepository;

    public function __construct()
    {
        $this->languageRepository = new LanguageRepository();
    }

    public function all()
    {
        return $this->languageRepository->all();
    }

}
