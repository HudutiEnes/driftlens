<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $projectName = "DrifLens";
        $devName = "Enes Huduti";
        return view('home', [
            'projectName' => $projectName,
            'devName' => $devName,
        ]);
    }
}
