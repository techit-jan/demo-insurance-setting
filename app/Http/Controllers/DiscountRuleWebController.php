<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DiscountRuleWebController extends Controller
{
    public function index(): View
    {
        return view('discount-rules.index');
    }
}
