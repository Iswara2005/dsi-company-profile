<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GalleryService;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function __construct(private GalleryService $galleryService) {}

    /**
     * Halaman Galeri: semua foto sesuai urutan yang diatur di CMS.
     */
    public function index(): View
    {
        return view('web.gallery', [
            'items' => $this->galleryService->items(),
        ]);
    }
}
