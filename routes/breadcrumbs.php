<?php

use Modules\User\Interfaces\UserServiceInterface;
use Modules\Permission\Interfaces\PermissionServiceInterface;
use Modules\PermissionGroup\Interfaces\PermissionGroupServiceInterface;
use Modules\Role\Interfaces\RoleServiceInterface;
use Modules\MenuGroup\Interfaces\MenuGroupServiceInterface;
use Modules\Menu\Interfaces\MenuServiceInterface;
use App\Models\Banner;
use App\Models\Merek;
use App\Models\Type;
use App\Models\Car;

use Modules\Blog\Interfaces\ArticleCategoryServiceInterface;
use Modules\Blog\Interfaces\ArticleTagServiceInterface;
use Modules\Blog\Interfaces\ArticleServiceInterface;

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Dashboard
Breadcrumbs::for('dashboard.index', function (BreadcrumbTrail $trail) {
    $trail->push('Dashboard', route('dashboard.index'));
});

// Dashboard > Daftar Pengguna
Breadcrumbs::for('user.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Pengguna', route('user.index'));
});

// Dashboard > Daftar Pengguna > Tambah Pengguna
Breadcrumbs::for('user.create', function (BreadcrumbTrail $trail) {
    $trail->parent('user.index');
    $trail->push('Tambah Pengguna', route('user.create'));
});

// Dashboard > Daftar Pengguna > Edit Pengguna
Breadcrumbs::for('user.edit', function (BreadcrumbTrail $trail, $id) {
    $user = app(UserServiceInterface::class)->find($id);
    $trail->parent('user.index');
    $trail->push('Edit '.$user->username, route('user.edit', ['user' => $id]));
});

// Dashboard > Daftar Pengguna > Show Pengguna
Breadcrumbs::for('user.show', function (BreadcrumbTrail $trail, $id) {
    $user = app(UserServiceInterface::class)->find($id);
    $trail->parent('user.index');
    $trail->push('Profile '.$user->username, route('user.show', ['user' => $id]));
});

// Dashboard > Daftar Pengguna > Peran Pengguna
Breadcrumbs::for('user.role.create', function (BreadcrumbTrail $trail, $id) {
    $user = app(UserServiceInterface::class)->find($id);
    $trail->parent('user.index');
    $trail->push('Peran '.$user->username, route('user.role.create', ['user' => $id]));
});


// Dashboard > Daftar Permission
Breadcrumbs::for('permission.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Permission', route('permission.index'));
});

// Dashboard > Daftar Permission > Tambah Permission
Breadcrumbs::for('permission.create', function (BreadcrumbTrail $trail) {
    $trail->parent('permission.index');
    $trail->push('Tambah Permission', route('permission.create'));
});

// Dashboard > Daftar Permission > Edit Permission
Breadcrumbs::for('permission.edit', function (BreadcrumbTrail $trail, $id) {
    $permission = app(PermissionServiceInterface::class)->find($id);
    $trail->parent('permission.index');
    $trail->push('Edit '.$permission->name, route('permission.edit',$id));
});

// Dashboard > Daftar Permission Group
Breadcrumbs::for('permission-group.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Permission Group', route('permission-group.index'));
});

// Dashboard > Daftar Permission Group > Tambah Permission Group
Breadcrumbs::for('permission-group.create', function (BreadcrumbTrail $trail) {
    $trail->parent('permission-group.index');
    $trail->push('Tambah Permission Group', route('permission-group.create'));
});

// Dashboard > Daftar Permission Group > Edit Permission Group
Breadcrumbs::for('permission-group.edit', function (BreadcrumbTrail $trail, $id) {
    $permissionGroup = app(PermissionGroupServiceInterface::class)->find($id);
    $trail->parent('permission-group.index');
    $trail->push('Edit '.$permissionGroup->name, route('permission-group.edit',$id));
});

// Dashboard > Daftar Role
Breadcrumbs::for('role.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Role', route('role.index'));
});

// Dashboard > Daftar Role > Tambah Role
Breadcrumbs::for('role.create', function (BreadcrumbTrail $trail) {
    $trail->parent('role.index');
    $trail->push('Tambah Role', route('role.create'));
});

// Dashboard > Daftar Role > Edit Role
Breadcrumbs::for('role.edit', function (BreadcrumbTrail $trail, $id) {
    $role = app(RoleServiceInterface::class)->find($id);
    $trail->parent('role.index');
    $trail->push('Edit '.$role->name, route('role.edit',$id));
});

// Dashboard > Daftar Role > Permission
Breadcrumbs::for('role.permission.create', function (BreadcrumbTrail $trail, $id) {
    $role = app(RoleServiceInterface::class)->find($id);
    $trail->parent('role.index');
    $trail->push('Permission '.$role->name, route('role.permission.create',$id));
});

// Dashboard > Daftar Menu Group
Breadcrumbs::for('menu-group.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Menu Group', route('menu-group.index'));
});

// Dashboard > Daftar Menu Group > Tambah Menu Group
Breadcrumbs::for('menu-group.create', function (BreadcrumbTrail $trail) {
    $trail->parent('menu-group.index');
    $trail->push('Tambah Menu Group', route('menu-group.create'));
});

// Dashboard > Daftar Menu Group > Edit Menu Group
Breadcrumbs::for('menu-group.edit', function (BreadcrumbTrail $trail, $id) {
    $menuGroup = app(MenuGroupServiceInterface::class)->find($id);
    $trail->parent('menu-group.index');
    $trail->push('Edit '.$menuGroup->name, route('menu-group.edit',$id));
});

// Dashboard > Daftar Menu
Breadcrumbs::for('menu.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Menu', route('menu.index'));
});

// Dashboard > Daftar Menu > Tambah Menu
Breadcrumbs::for('menu.create', function (BreadcrumbTrail $trail) {
    $trail->parent('menu.index');
    $trail->push('Tambah Menu', route('menu.create'));
});

// Dashboard > Daftar Menu > Edit Menu
Breadcrumbs::for('menu.edit', function (BreadcrumbTrail $trail, $id) {
    $menu = app(MenuServiceInterface::class)->find($id);
    $trail->parent('menu.index');
    $trail->push('Edit '.$menu->nama, route('menu.edit',$id));
});

// Dashboard > Pengaturan Umum
Breadcrumbs::for('pengaturan-umum.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Pengaturan Umum Website', route('pengaturan-umum.index'));
});

// Dashboard > Pengaturan SEO
Breadcrumbs::for('pengaturan-seo.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Pengaturan SEO Website', route('pengaturan-seo.index'));
});

// Dashboard > Profile
Breadcrumbs::for('profile.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Profile', route('profile.index'));
});

// Dashboard > Daftar Kategori Artikel
Breadcrumbs::for('article-category.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Kategori Artikel', route('article-category.index'));
});

// Dashboard > Daftar Kategori Artikel > Tambah Kategori
Breadcrumbs::for('article-category.create', function (BreadcrumbTrail $trail) {
    $trail->parent('article-category.index');
    $trail->push('Tambah Kategori', route('article-category.create'));
});

// Dashboard > Daftar Kategori Artikel > Edit Kategori
Breadcrumbs::for('article-category.edit', function (BreadcrumbTrail $trail, $id) {
    $category = app(ArticleCategoryServiceInterface::class)->find($id);
    $trail->parent('article-category.index');
    $trail->push('Edit '.$category->title, route('article-category.edit',$id));
});

// Dashboard > Daftar Artikel
Breadcrumbs::for('article.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Artikel', route('article.index'));
});

// Dashboard > Daftar Artikel > Tambah Artikel
Breadcrumbs::for('article.create', function (BreadcrumbTrail $trail) {
    $trail->parent('article.index');
    $trail->push('Tambah Artikel', route('article.create'));
});

// Dashboard > Daftar Artikel > Edit Artikel
Breadcrumbs::for('article.edit', function (BreadcrumbTrail $trail, $id) {
    $category = app(ArticleServiceInterface::class)->find($id);
    $trail->parent('article.index');
    $trail->push('Edit '.$category->title, route('article.edit',$id));
});

// Dashboard > Daftar Artikel > Detail Artikel
Breadcrumbs::for('article.detail', function (BreadcrumbTrail $trail, $id) {
    $category = app(ArticleServiceInterface::class)->find($id);
    $trail->parent('article.index');
    $trail->push($category->title, route('article.detail',$id));
});

// Dashboard > Daftar Artikel Tag
Breadcrumbs::for('article-tag.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Daftar Artikel Tag', route('article-tag.index'));
});

// Dashboard > Daftar Artikel Tag > Tambah Artikel Tag
Breadcrumbs::for('article-tag.create', function (BreadcrumbTrail $trail) {
    $trail->parent('article-tag.index');
    $trail->push('Tambah Artikel Tag', route('article-tag.create'));
});

// Dashboard > Daftar Artikel Tag > Edit Artikel
Breadcrumbs::for('article-tag.edit', function (BreadcrumbTrail $trail, $id) {
    $category = app(ArticleTagServiceInterface::class)->find($id);
    $trail->parent('article-tag.index');
    $trail->push('Edit '.$category->title, route('article-tag.edit',$id));
});

// Dashboard > Banner
Breadcrumbs::for('banner.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Banner', route('banner.index'));
});

// Dashboard > Banner > Banner Create
Breadcrumbs::for('banner.create', function (BreadcrumbTrail $trail) {
    $trail->parent('banner.index');
    $trail->push('Create Banner', route('banner.create'));
});

// Dashboard > Banner > Banner Edit
Breadcrumbs::for('banner.edit', function ($trail, Banner $banner) {
    $trail->parent('banner.index');
    $trail->push('Edit Banner: ' . $banner->name, route('banner.edit', $banner->uuid));
});

// Dashboard > Merek
Breadcrumbs::for('merek.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Merek', route('merek.index'));
});

// Dashboard > Merek > Merek Create
Breadcrumbs::for('merek.create', function (BreadcrumbTrail $trail) {
    $trail->parent('merek.index');
    $trail->push('Create Merek', route('merek.create'));
});

// Dashboard > Merek > Merek Edit
Breadcrumbs::for('merek.edit', function ($trail, Merek $merek) {
    $trail->parent('merek.index');
    $trail->push('Edit Merek ' . $merek->name, route('merek.edit', $merek->uuid));
});

// Dashboard > Type
Breadcrumbs::for('type.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Type', route('type.index'));
});

// Dashboard > Type > Type Create
Breadcrumbs::for('type.create', function (BreadcrumbTrail $trail) {
    $trail->parent('type.index');
    $trail->push('Create Type', route('type.create'));
});

// Dashboard > Type > Type Edit
Breadcrumbs::for('type.edit', function ($trail, Type $type) {
    $trail->parent('type.index');
    $trail->push('Edit Type ' . $type->name, route('type.edit', $type->uuid));
});

// Dashboard > Car
Breadcrumbs::for('car.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard.index');
    $trail->push('Car', route('car.index'));
});

// Dashboard > Car > Car Create
Breadcrumbs::for('car.create', function (BreadcrumbTrail $trail) {
    $trail->parent('car.index');
    $trail->push('Create Car', route('car.create'));
});

// Dashboard > Car > Car Edit
Breadcrumbs::for('car.edit', function ($trail, Car $car) {
    $trail->parent('car.index');
    $trail->push('Edit Car ' . $car->name, route('car.edit', $car->uuid));
});
