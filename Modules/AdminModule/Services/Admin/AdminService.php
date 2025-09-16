<?php


namespace Modules\AdminModule\Services\Admin;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\AdminModule\Repositories\Admin\AdminRepository;
use Modules\CommonModule\Traits\UploadHelper;

class AdminService
{
    use AdminServiceHelper , UploadHelper;

    protected $adminRepository;

    public function __construct()
    {
        $this->adminRepository = new AdminRepository();
    }

    public function login(array $data)
    {
        $validation = $this->validationLogin($data);
        if ($validation->fails()){
            return return_msg(false,'Validation Errors',[
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        $remember = ($data['remember_token'] ?? null) ? true : false;

        if (Auth::guard('admin')->attempt(['username' => $data['username'], 'password' => $data['password']],$remember)) {
            $admin = auth('admin')->user();
            if ($admin->is_active == 0){
                auth('admin')->logout();

                return return_msg(false,'Validation Errors',[
                    'validation_errors' => [
                        'username' => [__('messages.login_inactive')]
                    ],
                ]);
            }
            return return_msg(true,'Success');
        }
        return return_msg(false,'Validation Errors',[
            'validation_errors' => [
                'username' => [__('messages.login_error')]
            ],
        ]);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return return_msg(true,'Sucess');
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();
            //validate Data
            $validation = $this->validationCreate($data);
            if ($validation->fails()){
                return return_msg(false,'Validation Errors',[
                    'validation_errors' => $validation->getMessageBag()->getMessages(),
                ]);
            }

            $data['password'] = bcrypt($data['password']);
            // Upload Image
            !($data['image_file'] ?? null) ? : $data['image'] = ($this->uploadFile($data['image_file'] ?? null,'admins')['name'] ?? null);
            $admin = $this->adminRepository->create($data);

            DB::commit();
            return return_msg(true,'Success',$admin);

        }catch (\Exception $exception){
            DB::rollBack();

            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);

        }

    }

    public function update(array $data)
    {
        try {
            DB::beginTransaction();
            //validate Data
            $validation = $this->validationUpdate($data);
            if ($validation->fails()){
                return return_msg(false,'Validation Errors',[
                    'validation_errors' => $validation->getMessageBag()->getMessages(),
                ]);
            }
            !($data['password'] ?? null) ?  : $data['password'] = bcrypt($data['password']);
            if (!($data['password'] ?? null))
            {
                unset($data['password']);
            }
            // Upload Image
            if ($data['image_file'] ?? null){
                // unlink
                $admin = $this->adminRepository->find($data['id']);
                if($admin->image) $this->removeFile([$admin->image]);
                $data['image'] = $this->uploadFile($data['image_file'] ?? null,'admins')['name'] ?? null;
            }

            $admin = $this->adminRepository->update($data);

            DB::commit();

            return return_msg(true,'Success',$admin);
        }catch (\Exception $exception){
            DB::rollBack();
            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);
        }
    }

    public function all(array $data)
    {
        try {
            $items = $this->adminRepository->all($data);
            return return_msg(true,'Success',$items);
        }catch (\Exception $exception){
            DB::rollBack();
            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);
        }
    }

    public function find($id)
    {
        try {
            $item = $this->adminRepository->find($id);
            return return_msg($item ? true : false,'Success',$item);
        }catch (\Exception $exception){
            DB::rollBack();
            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);
        }
    }

    public function delete(array $data)
    {
        try {
            $images_paths = $this->adminRepository->findByIds($data['ids'] ?? [])->pluck('image')->toArray();
            $this->removeFile(array_filter($images_paths));

             $this->adminRepository->delete($data['ids'] ?? []);
            return return_msg(true,'Success');
        }catch (\Exception $exception){
            DB::rollBack();
            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);
        }
    }

    public function updatePassword(array $data)
    {
        $validation = $this->validationUpdatePassword($data);
        if ($validation->fails()){
            return return_msg(false,'Validation Errors',[
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        $admin = auth('admin')->user();

        if (Hash::check($data['old_password'],$admin->password)){
            if (Hash::check($data['password'],$admin->password)){
                return return_msg(false,'Validation Errors',[
                    'validation_errors' => [
                        'password' => [__('messages.same_password')]
                    ],
                ]);
            }

            $admin->password = bcrypt($data['password']);
            $admin->save();
            return return_msg(true,'Success');
        }
        return return_msg(false,'Validation Errors',[
            'validation_errors' => [
                'old_password' => [__('messages.old_password')]
            ],
        ]);
    }

    public function updateInfo(array $data)
    {
        try {
            DB::beginTransaction();
            //validate Data
            $validation = $this->validationUpdateInfo($data);
            if ($validation->fails()){
                return return_msg(false,'Validation Errors',[
                    'validation_errors' => $validation->getMessageBag()->getMessages(),
                ]);
            }
            // Upload Image
            if ($data['image_file'] ?? null){
                // unlink
                $admin = $this->adminRepository->find($data['id']);
                $this->removeFile([$admin->image]);
                $data['image'] = $this->uploadFile($data['image_file'] ?? null,'admins')['name'] ?? null;
            }

            $admin = $this->adminRepository->update($data);

            DB::commit();

            return return_msg(true,'Success',$admin);
        }catch (\Exception $exception){
            DB::rollBack();
            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);
        }
    }

    public function activeTrigger(array $data)
    {
        try {
            DB::beginTransaction();
            $validation = $this->validationActiveTrigger($data);
            if ($validation->fails()){
                return return_msg(false,'Validation Errors',[
                    'validation_errors' => $validation->getMessageBag()->getMessages(),
                ]);
            }

            //validate Data
            $admin = $this->adminRepository->find($data['id'] ?? null);
            $admin->is_active = $admin->is_active == 1 ? 0 : 1;
            $admin->save();

            DB::commit();
            return return_msg(true,'Success',$admin);
        }catch (\Exception $exception){
            DB::rollBack();
            handleExceptionDD($exception);
            return return_msg(false,'Success',[
                'validation_errors' => [
                    'username' => [__('messages.server_error')],
                    'error_id' => [__('messages.server_error')],
                ],
            ]);
        }
    }


}
