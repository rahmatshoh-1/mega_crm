<?php

namespace App\View\Components;

use App\Models\Page;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use stdClass;

class ContentEditor extends Component
{
    public $id;
    /**
     * Create a new component instance.
     */
    public function __construct($id)
    {
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $page  = Page::find($this->id);
        if (empty($page)) {
            $page = new stdClass();
            $page->id = '';
            $page->content = '';
        }
        return view('components.content-editor', [
            'page' => $page
        ]);
    }
}
