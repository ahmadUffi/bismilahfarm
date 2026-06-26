<?php

namespace App\Http\Controllers;

use App\Models\Kambing;

class PublicController extends Controller
{
    public function home()
    {
        $kambings = Kambing::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('public.home', compact('kambings'));
    }
}
