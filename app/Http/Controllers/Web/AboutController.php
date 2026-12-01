<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AboutService;
use App\Services\PageHeroService;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __construct(
        private AboutService $aboutService,
        private PageHeroService $pageHeroService,
    ) {}

    public function index(): View
    {
        return view('web.about', [
            'about' => $this->aboutService->content(),
            'hero' => $this->pageHeroService->content('about'),
        ]);
    }
}
