<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function profile(): View
    {
        return view('pages.profile');
    }
}
