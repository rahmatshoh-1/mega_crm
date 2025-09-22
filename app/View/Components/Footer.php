<?php

namespace App\View\Components;

use App\Models\Menu;
use App\Models\Page;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use stdClass;

class Footer extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $menu = Menu::orderBy('sort_order')->get();

        return view('components.footer', [
            'menu' => $menu
        ]);
    }
}
