<?php

namespace App\View\Components\Incomes;

use App\Models\Income;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormFields extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public ?Income $income = null, public $providers)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.incomes.form-fields');
    }
}
