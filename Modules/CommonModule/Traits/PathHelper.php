<?php


namespace Modules\CommonModule\Traits;


use Illuminate\Support\Facades\Storage;

trait PathHelper
{

    function getImagePathAttribute(){
        if($this->image){
            return Storage::url($this->image);
        }
        return null;
    }
    function getSignedContractPathAttribute(){
        if($this->signed_contract){
            return Storage::url($this->signed_contract);
        }
        return null;
    }

    function getFilePathAttribute(){
        if($this->file){
            return Storage::url($this->file);
        }
        return null;
    }
    function getTaxFilePathAttribute(){
        if($this->tax_file){
            return Storage::url($this->tax_file);
        }
        return null;
    }
    function getNamePathAttribute(){
        if($this->name){
            return Storage::url($this->name);
        }
        return null;
    }

}
