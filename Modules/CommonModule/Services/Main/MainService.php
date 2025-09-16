<?php


namespace Modules\CommonModule\Services\Main;


use Modules\CommonModule\Repositories\Main\MainRepository;
use Modules\CommonModule\Repositories\Notification\NotificationRepository;

class MainService
{
    use MainServiceHelper;

    private $mainRepository;

    public function __construct()
    {
        $this->mainRepository = new MainRepository();
    }
    public function deleteFile($id){
        return  return_msg($this->mainRepository->deleteFile($id),'MSG');
    }
    public function updateFile(array $data){

        $validation = $this->validationCreate($data);
        if ($validation->fails()){
            return return_msg(false,'Validation Errors',[
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }

        $response = $this->mainRepository->updateFile($data);
        if ($response){
            return  return_msg(true,'MSG',$response);
        }
        return  return_msg(false,'MSG');
    }

    public function allNotification(array $data){

        $items = NotificationRepository::all($data);
        $count = NotificationRepository::getUnreadCount([
            'admin_id' => auth('admin')->user()->id ?? ''
        ]);
        return return_msg(true,'Success',compact('items','count'));
    }

    public function read($admin_id){
        NotificationRepository::read($admin_id);
        return return_msg(true,'Success');
    }

    public function logger(array $data){
        return return_msg(true,'Success',$this->mainRepository->logger($data));
    }
    public function getStatus($type = null){
        return return_msg(true,'Success',$this->mainRepository->getStatus($type));
    }
    public function getPaymentMethods(array $data){
        return return_msg(true,'Success',$this->mainRepository->getPaymentMethods($data));
    }

}
