<?php


namespace Modules\AdminModule\Services\Branch;


use Modules\AdminModule\Repositories\Branch\BranchRepository;

class BranchService
{
    use BranchServiceHelper;

    private $branchRepository;

    public function __construct()
    {
        $this->branchRepository = new BranchRepository();
    }

    public function create(array $data)
    {
        // validate $data
        $validation = $this->validationCreate($data);
        if ($validation->fails()){
            return return_msg(false,'Validation Errors',[
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        // upload File
        $data['is_main'] = 0;
        //create Data
        $branch = $this->branchRepository->create($data);
        if ($data['include_branch'] ?? null){
            auth('admin')->user()->branches()->attach($branch->id);
        }
        return return_msg(true,'Success',$branch);
    }

    public function update(array $data)
    {
        // validate $data
        $validation = $this->validationUpdate($data);
        if ($validation->fails()){
            return return_msg(false,'Validation Errors',[
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        //create Data
        $branch = $this->branchRepository->update($data);
        return return_msg(true,'Success',$branch);
    }

    public function find($id)
    {
        $branch = $this->branchRepository->find($id);
        return return_msg($branch ? true : false,'Success',$branch);
    }

    public function delete(array $data)
    {
        // Check Before Delete
        $branches = $this->branchRepository->findByIds($data['ids'] ?? []);

        foreach ($branches as $branch){
            if (!$branch->isAvailableForDelete()){
                return return_msg(false,'Validation Errors',[
                    'validation_errors' => [
                        'error_id' => [__('messages.branch_delete')]
                    ],
                ]);
            }
        }

        $branch = $this->branchRepository->delete($data['ids'] ?? []);
        if ($branch){
            return return_msg(false,'Success',$branch);
        }
        return return_msg(true,'Success');

    }

    public function all($request_data)
    {
        $branches = $this->branchRepository->all($request_data);
        return return_msg(true,'Success',$branches);
    }
}
