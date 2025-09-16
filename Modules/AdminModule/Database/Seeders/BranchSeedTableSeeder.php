<?php

namespace Modules\AdminModule\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\AdminModule\Entities\Admin;
use Modules\AdminModule\Entities\Branch;
use Modules\AdminModule\Entities\Permission;
use Modules\AdminModule\Entities\Role;

class BranchSeedTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $branch = Branch::create([
            'is_main' => 1,
            'ar' => [
                'title' => 'الفرع الرئيسى',
            ],
            'en' => [
                'title' => 'Main Branch',
            ],
        ]);

        $role = Role::create([
            'branch_id' => $branch->id,
            'ar' => [
                'title' => 'كل الصلاحيات'
            ],
        ]);

        $this->createPermissions();

        $role->permissions()->sync(Permission::all()->pluck('id')->toArray());

        $admin = Admin::create([
            'name' => 'Support',
            'email' => 'admin@admin.com',
            'username' => 'admin',
            'type' => 'admin',
            'password' => bcrypt(123456),
            'is_main' => '1',
            'role_id' => $role->id,
        ]);

        $admin->branches()->sync([$branch->id]);
    }

    public function createPermissions()
    {
        $permissions = public_path('/imports/permission/permissions.json');

        $permissions = collect(json_decode(file_get_contents($permissions), true));
        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission['name'] ?? ''], $permission);
        }
    }
}
