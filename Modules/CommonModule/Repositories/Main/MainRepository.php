<?php


namespace Modules\CommonModule\Repositories\Main;


use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\AdminModule\Entities\Admin;
use Modules\CommonModule\Entities\File;
use Modules\CommonModule\Entities\PaymentMethod;
use Modules\CommonModule\Entities\Status;
use Modules\CommonModule\Traits\UploadHelper;
use Spatie\Activitylog\Models\Activity;

class MainRepository
{
    use UploadHelper;

    private $fileModel;

    public function __construct()
    {
        $this->fileModel = new File();
    }

    public function deleteFile($id)
    {
        $file = $this->fileModel->find($id);
        if ($file){
            $this->removeFile([$file->name]);
            return $file->delete();
        }
        return false;

    }
    public function updateFile($data)
    {
        $file = $this->fileModel->find($data['id'] ?? null);
        if ($file){
            $this->removeFile([$file->name]);
            $path = Str::after($file->name,'uploads/');
            $paths = explode('/',$path);
            unset($paths[count($paths) -1 ]);
            $path = implode('/',$paths);
            $file->name = $this->uploadFile($data['file'] ?? null,$path)['name'];
            $file->save();
            $file->refresh();
            return $file;
        }
        return false;

    }

    public function logger(array $data)
    {
        $items =  Activity::with(['causer'])->latest('id');
        if ($data['start_date'] ?? null){
            $items->whereDate('created_at',Carbon::parse($data['start_date'])->startOfDay()->toDateTimeString());
        }
        if ($data['end_date'] ?? null){
            $items->where('created_at',Carbon::parse($data['end_date'])->endOfDay()->toDateTimeString());
        }
        if ($data['admin_id'] ?? null){
            $items->where('causer_type', Admin::class)
                ->where('causer_id', $data['admin_id']);
        }
        return getCaseCollection($items,$data);

    }

    public function getStatus($type = null)
    {

        $items = Status::orderBy('order')->get();
        if ($type){
            $items = $items->where('type',$type)->values();
        }
        return $items;
    }
    public function getPaymentMethods(array $data)
    {
        $items = PaymentMethod::orderBy('order')->get();
        if ($data['is_active'] ?? null){
            $items = $items->where('is_active',1)->values();
        }
        return $items;
    }

}
