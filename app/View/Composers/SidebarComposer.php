<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;
use Admin\Menu\Interfaces\MenuServiceInterface;

class SidebarComposer
{
    protected $menuService;

    public function __construct(MenuServiceInterface $menuService)
    {
        $this->menuService = $menuService;
    }

    public function compose(View $view)
    {
        $user = auth()->user();

        $sidebar = $this->menuService->getSidebarMenusUser($user);
        $view->with('sidebar', $sidebar);
    }
}
