<?php


namespace Modules\AdminModule\Repositories\Admin;


use Modules\AdminModule\Entities\Admin;
use Modules\BrandModule\Entities\Brand;

class AdminRepository
{
    use AdminRepoHelper;

    private $adminModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
    }

    public function create(array $data){

        $admin = $this->adminModel->create($data);
        $admin->branches()->sync($data['branch_ids'] ?? []);
        return $admin->fresh();
    }

    public function update(array $data){
        $admin = $this->adminModel->find($data['id']);
        $admin->update($data);
        $admin->branches()->sync($data['branch_ids'] ?? []);
        return $admin->fresh();
    }

    public function find($id){
        return $this->adminModel->whereId($id)->with(['role','branches'])->first();
    }

    public function findByIds($ids){
        return $this->adminModel->whereIn('id',$ids)->with(['role'])->get();
    }

    public function delete($ids){

        $items = $this->adminModel->whereIn('id',$ids)->get();
        foreach ($items as $item){
            $item->delete();
        }

    }

    public function all(array $data)
    {
        $admins = $this->adminModel->with(['role','branches'])->whereNull('is_main')->orderByDesc('id');
        $this->filter($admins,$data);
        return getCaseCollection($admins,$data);

    }
}
