<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AboutService;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __construct(private AboutService $aboutService) {}

    public function index(): View
    {
        return view('web.about', ['about' => $this->aboutService->content()]);
    }
}
