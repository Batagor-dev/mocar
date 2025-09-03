<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormField extends Component
{
    public string $name;
    public string $label;
    public string $type;
    public ?string $value;
    public array $options; // untuk select / radio / checkbox

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $name,
        string $label = '',
        string $type = 'text',
        ?string $value = null,
        array  $options = []
    ){
        $this->name    = $name;
        $this->label   = $label ?: str_replace('_', ' ', ucfirst($name));
        $this->type    = $type;
        $this->value   = old($name, $value ?? ''); // otomatis old()
        $this->options = $options;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-field');
    }
}
