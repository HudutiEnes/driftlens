<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $projectName = 'DriftLens';
        $devName = 'Enes Huduti';
        $projectDescription = 'A Linux server visibility and configuration-drift platform — built with Laravel and Python.';
        $title = 'DriftLens - Linux server visibility';

        return view('home', [
            'projectName' => $projectName,
            'devName' => $devName,
            'projectDescription' => $projectDescription,
            'title' => $title,
        ]);
    }
}
