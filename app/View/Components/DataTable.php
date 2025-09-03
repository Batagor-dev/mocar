<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DataTable extends Component
{
    public string $id;
    public string $ajaxUrl;

    /**
     * Create a new component instance.
     */
    public function __construct(string $id, string $ajaxUrl)
    {
        $this->id       = $id;
        $this->ajaxUrl  = $ajaxUrl;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.data-table');
    }
}
