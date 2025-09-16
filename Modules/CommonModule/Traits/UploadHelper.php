<?php


namespace Modules\CommonModule\Traits;


use Illuminate\Support\Facades\Storage;

trait UploadHelper
{

    protected function uploadFile($file,$path)
    {

//        $file_name =  rand() . time() . '.' . $file->getClientOriginalExtension();
        $file_name =  rand() . time() . '.' . $file->guessExtension();
        $data['name'] = 'uploads/'.$path.'/'.$file_name;
        $data['mime_type'] = $file->getClientMimeType();
        $data['extension'] = $file->getClientOriginalExtension();
        $data['placeholder'] = $file->getClientOriginalName();

        Storage::disk(env('FILESYSTEM_DISK'))
            ->put($data['name'],file_get_contents($file));
        return $data;
    }

    protected function removeFile($paths)
    {
        try {
            Storage::disk(env('FILESYSTEM_DISK'))->delete($paths);
        }catch (\Exception $exception){

        }

    }
}
