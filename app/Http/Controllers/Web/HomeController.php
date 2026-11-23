<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\HomeService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(private HomeService $homeService) {}

    public function index(): View
    {
        return view('web.home', ['home' => $this->homeService->content()]);
    }
}
