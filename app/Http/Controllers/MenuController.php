<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::where('available', 1)->get()->groupBy('type');

        $keranjang = session('keranjang', []);
        $total = collect($keranjang)->sum(fn($i) => $i['harga'] * $i['qty']);

        return view('menu.index', compact('menu', 'keranjang', 'total'));
    }
}