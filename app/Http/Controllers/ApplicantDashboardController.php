<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ApplicantDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('applicant.dashboard');
    }
}
