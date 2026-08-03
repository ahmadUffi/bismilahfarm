<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Kambing;

class PublicController extends Controller
{
    public function home()
    {
        $kambings = Kambing::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $galleryImages = GalleryImage::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('public.home', compact('kambings', 'galleryImages'));
    }
}
