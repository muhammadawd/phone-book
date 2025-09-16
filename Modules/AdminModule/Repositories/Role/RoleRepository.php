<?php


namespace Modules\AdminModule\Repositories\Role;


use Modules\AdminModule\Entities\Permission;
use Modules\AdminModule\Entities\Role;

class RoleRepository
{
    use RoleRepoHelper;

    private $roleModel;
    private $permissionModel;

    public function __construct()
    {
        $this->roleModel = new Role();
        $this->permissionModel = new Permission();
    }

    public function create(array $data)
    {
        $role = $this->roleModel->create($data);
        $role->permissions()->sync($data['permission_ids'] ?? []);
        return $role;
    }
    public function update(array $data)
    {

        $role = $this->roleModel->find($data['id'] ?? null);
        $role->update($data);

        $role->permissions()->sync($data['permission_ids'] ?? []);

        return $role;
    }
    public function find($id)
    {
        return $this->roleModel->whereId($id)->with(['branch','permissions'])->first();

    }
    public function findByIds($ids)
    {
        return $this->roleModel->whereIn('id',$ids)->with(['branch','permissions'])->get();
    }
    public function delete($ids)
    {
        return  $this->roleModel->whereIn('id',$ids)->delete();

    }

    public function all(array $data)
    {
        $roles = $this->roleModel->with(['branch'])->withCount('admins')->orderByDesc('id');
        $this->filter($roles,$data);
        return getCaseCollection($roles,$data);
    }

    public function allPermissions()
    {
        return $this->permissionModel->all()->groupBy('for');
    }
}
