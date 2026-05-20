<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CarModelWebController extends Controller
{
    public function index(): View
    {
        return view('car-models.index');
    }
}
