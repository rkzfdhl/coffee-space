<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index() {
        $menus = Menu::where('is_available', true)->get();

        return view('pages.menu', compact('menus'));
    }
}
