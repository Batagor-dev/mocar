<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Admin\Permission\Entities\Models\Permission;
use Admin\Role\Entities\Models\Role;
use Admin\PermissionGroup\Entities\Models\PermissionGroup;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $super_admin    = Role::create(['name' => 'Super Admin']);
        $user           = Role::create(['name' => 'User']);
        $administrator  = Role::create(['name' => 'Administrator']);

        $permission_groups = [
            'User',
            'Permission Group',
            'Permission',
            'Role',
            'Menu',
            'Pengaturan SEO',
            'Pengaturan Umum',
            'Dashboard',
            'Banner',
            'Merek',
            'Type',
            'Car',,
            'Article',
            'Article Category',
            'Article Tag',
        ];
        foreach($permission_groups as $group){
            PermissionGroup::create([
                'name'  => $group,
            ]);
        }

        Permission::create([
            'name'                  => 'User Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
        ]);

        Permission::create([
            'name'                  => 'User Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
        ]);

        Permission::create([
            'name'                  => 'User Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
        ]);

        Permission::create([
            'name'                  => 'User Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
        ]);

        Permission::create([
            'name'                  => 'User Role',
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
        ]);

        Permission::create([
            'name'                  => 'User Status',
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Group Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission Group')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Group Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission Group')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Group Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission Group')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Group Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission Group')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission')->id,
        ]);

        Permission::create([
            'name'                  => 'Permission Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission')->id,
        ]);

        Permission::create([
            'name'                  => 'Role Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Role')->id,
        ]);

        Permission::create([
            'name'                  => 'Role Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Role')->id,
        ]);

        Permission::create([
            'name'                  => 'Role Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Role')->id,
        ]);

        Permission::create([
            'name'                  => 'Role Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Role')->id,
        ]);

        Permission::create([
            'name'                  => 'Role Permission',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Role')->id,
        ]);

        Permission::create([
            'name'                  => 'Menu Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Menu')->id,
        ]);

        Permission::create([
            'name'                  => 'Menu Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Menu')->id,
        ]);

        Permission::create([
            'name'                  => 'Menu Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Menu')->id,
        ]);

        Permission::create([
            'name'                  => 'Menu Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Menu')->id,
        ]);

        Permission::create([
            'name'                  => 'Pengaturan SEO Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Pengaturan SEO')->id,
        ]);

        Permission::create([
            'name'                  => 'Pengaturan SEO Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Pengaturan SEO')->id,
        ]);

        Permission::create([
            'name'                  => 'Pengaturan Umum Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Pengaturan Umum')->id,
        ]);

        Permission::create([
            'name'                  => 'Pengaturan Umum Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Pengaturan Umum')->id,
        ]);

        Permission::create([
            'name'                  => 'Dashboard Main Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Dashboard')->id,
        ]);

        Permission::create([
            'name'                  => 'Banner Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Banner')->id,
        ]);

        Permission::create([
            'name'                  => 'Banner Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Banner')->id,
        ]);

        Permission::create([
            'name'                  => 'Banner Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Banner')->id,
        ]);

        Permission::create([
            'name'                  => 'Banner Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Banner')->id,
        ]);

        Permission::create([
            'name'                  => 'Merek Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Merek')->id,
        ]);

        Permission::create([
            'name'                  => 'Merek Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Merek')->id,
        ]);

        Permission::create([
            'name'                  => 'Merek Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Merek')->id,
        ]);

        Permission::create([
            'name'                  => 'Merek Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Merek')->id,
        ]);

        Permission::create([
            'name'                  => 'Type Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Type')->id,
        ]);

        Permission::create([
            'name'                  => 'Type Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Type')->id,
        ]);

        Permission::create([
            'name'                  => 'Type Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Type')->id,
        ]);

        Permission::create([
            'name'                  => 'Type Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Type')->id,
        ]);

        Permission::create([
            'name'                  => 'Car Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Car')->id,
        ]);

        Permission::create([
            'name'                  => 'Car Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Car')->id,
        ]);

        Permission::create([
            'name'                  => 'Car Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Car')->id,
        ]);

        Permission::create([
            'name'                  => 'Car Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Car')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Category Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Category')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Category Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Category')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Category Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Category')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Category Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Category')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Tag Access',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Tag')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Tag Create',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Tag')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Tag Update',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Tag')->id,
        ]);

        Permission::create([
            'name'                  => 'Article Tag Delete',
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Tag')->id,
        ]);

        $role_assign_permissions = [
            'User'              => ['Administrator'],
            'Permission Group'  => ['Administrator'],
            'Permission'        => ['Administrator'],
            'Role'              => ['Administrator'],
            'Menu'              => ['Administrator'],
            'Pengaturan SEO'    => ['Administrator'],
            'Banner'            => ['Administrator'],
            'Merek'             => ['Administrator'],
            'Type'              => ['Administrator'],
            'Car'               => ['Administrator'],
            'Dashboard'         => ['Administrator','User'],
            'Article'           => ['Administrator'],
            'Article Category'  => ['Administrator'],
            'Article Tag'  => ['Administrator'],
        ];

        foreach($role_assign_permissions as $group => $roles){
            $permission_group = PermissionGroup::firstWhere('name', $group);
            if (!$permission_group) continue; // skip jika permission group tidak ada

            $permissions_array = Permission::where('permission_group_id', $permission_group->id)->pluck('name')->toArray();
            if (empty($permissions_array)) continue; // skip jika tidak ada permission

            foreach($roles as $role_name){
                $role = Role::firstWhere('name', $role_name);
                if ($role) {
                    $role->givePermissionTo($permissions_array);
                }
            }
        }

    }
}
