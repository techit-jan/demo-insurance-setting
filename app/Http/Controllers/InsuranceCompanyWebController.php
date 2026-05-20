<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InsuranceCompanyWebController extends Controller
{
    public function index(): View
    {
        return view('insurance-companies.index');
    }
}
