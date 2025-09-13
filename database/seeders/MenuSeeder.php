<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Admin\Menu\Entities\Models\Menu;
use Admin\PermissionGroup\Entities\Models\PermissionGroup;
use Admin\MenuGroup\Entities\Models\MenuGroup;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MenuGroup::create([
            'name' => 'Dashboard',
        ]);

        Menu::create([
            'nama'                  => 'Dashboard',
            'route'                 => 'dashboard.index',
            'status'                => 'Active',
            'icon'                  => 'home',
            'sort'                  => 1,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Dashboard')->id,
            'menu_id'               => null,
            'menu_group_id'         => MenuGroup::firstWhere('name','Dashboard')->id,
        ]);

        MenuGroup::create([
            'name' => 'Setting',
        ]);

        $setting_admin_menu = Menu::create([
            'nama'                  => 'Administrator Setting',
            'route'                 => null,
            'status'                => 'Active',
            'icon'                  => 'settings',
            'sort'                  => 2,
            'permission_group_id'   => null,
            'menu_id'               => null,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        $users_management_menu = Menu::create([
            'nama'                  => 'Users Management',
            'route'                 => null,
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 1,
            'permission_group_id'   => null,
            'menu_id'               => $setting_admin_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'List Users',
            'route'                 => 'user.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 1,
            'permission_group_id'   => PermissionGroup::firstWhere('name','User')->id,
            'menu_id'               => $users_management_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Permission Group',
            'route'                 => 'permission-group.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 2,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission Group')->id,
            'menu_id'               => $users_management_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Permission',
            'route'                 => 'permission.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 3,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Permission')->id,
            'menu_id'               => $users_management_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Role',
            'route'                 => 'role.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 4,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Role')->id,
            'menu_id'               => $users_management_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        $configuration_menu = Menu::create([
            'nama'                  => 'Configuration Menu',
            'route'                 => null,
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 2,
            'permission_group_id'   => null,
            'menu_id'               => $setting_admin_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Menu Group',
            'route'                 => 'menu-group.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 1,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Menu')->id,
            'menu_id'               => $configuration_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Menu',
            'route'                 => 'menu.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 1,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Menu')->id,
            'menu_id'               => $configuration_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Pengaturan SEO',
            'route'                 => 'pengaturan-seo.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 4,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Pengaturan SEO')->id,
            'menu_id'               => $setting_admin_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        Menu::create([
            'nama'                  => 'Pengaturan Umum',
            'route'                 => 'pengaturan-umum.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 3,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Pengaturan Umum')->id,
            'menu_id'               => $setting_admin_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Setting')->id,
        ]);

        MenuGroup::create([
            'name' => 'Public',
        ]);

        $article_menu = Menu::create([
            'nama'                  => 'Article',
            'route'                 => null,
            'status'                => 'Active',
            'icon'                  => 'rss',
            'sort'                  => 3,
            'permission_group_id'   => null,
            'menu_id'               => null,
            'menu_group_id'         => MenuGroup::firstWhere('name','Public')->id,
        ]);

        Menu::create([
            'nama'                  => 'Category',
            'route'                 => 'article-category.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 1,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Category')->id,
            'menu_id'               => $article_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Public')->id,
        ]);

        Menu::create([
            'nama'                  => 'Tag',
            'route'                 => 'article-tag.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 2,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article Tag')->id,
            'menu_id'               => $article_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Public')->id,
        ]);

        Menu::create([
            'nama'                  => 'Article',
            'route'                 => 'article.index',
            'status'                => 'Active',
            'icon'                  => '',
            'sort'                  => 3,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Article')->id,
            'menu_id'               => $article_menu->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Public')->id,
        ]);

        $halaman_depan_menu = Menu::create([
            'nama'                  => 'Halaman Depan',
            'route'                 => null,
            'status'                => 'Active',
            'icon'                  => 'file',
            'sort'                  => 4,
            'permission_group_id'   => null,
            'menu_id'               => null,
            'menu_group_id'         => MenuGroup::firstWhere('name','Public')->id,
        ]);

        Menu::create([
            'nama'                  => 'Banner',
            'route'                 => 'banner.index',
            'status'                => 'Active',
            'icon'                  => null,
            'sort'                  => 1,
            'menu_id'               => $halaman_depan_menu->id,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Banner')->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Public')->id,
        ]);

        MenuGroup::create([
            'name' => 'Cars Showroom',
        ]);

        $cars_menu = Menu::create([
            'nama'                  => 'Cars Showroom',
            'route'                 => null,
            'status'                => 'Active',
            'icon'                  => 'truck',
            'sort'                  => 3,
            'permission_group_id'   => null,
            'menu_id'               => null,
            'menu_group_id'         => MenuGroup::firstWhere('name','Cars Showroom')->id,
        ]);

        Menu::create([
            'nama'                  => 'Merek',
            'route'                 => 'merek.index',
            'status'                => 'Active',
            'icon'                  => null,
            'sort'                  => 1,
            'menu_id'               => $cars_menu->id,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Merek')->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Cars Showroom')->id,
        ]);

        Menu::create([
            'nama'                  => 'Type',
            'route'                 => 'type.index',
            'status'                => 'Active',
            'icon'                  => null,
            'sort'                  => 2,
            'menu_id'               => $cars_menu->id,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Type')->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Cars Showroom')->id,
        ]);

        Menu::create([
            'nama'                  => 'Car',
            'route'                 => 'car.index',
            'status'                => 'Active',
            'icon'                  => null,
            'sort'                  => 3,
            'menu_id'               => $cars_menu->id,
            'permission_group_id'   => PermissionGroup::firstWhere('name','Car')->id,
            'menu_group_id'         => MenuGroup::firstWhere('name','Cars Showroom')->id,
        ]);
    }
}
