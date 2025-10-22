<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TestPageController extends Controller
{
    public function show(): View
    {
        return view('test-api');
    }
}
