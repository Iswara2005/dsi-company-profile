<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomePageRequest;
use App\Services\HomeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

// Halaman Beranda hanya satu data, jadi controller ini hanya punya edit dan update
class HomeController extends Controller
{
    public function __construct(private HomeService $homeService) {}

    // 'home' = data untuk form, 'content' = bentuk yang sama dengan halaman publik (untuk gambaran di atas form)
    public function edit(): View
    {
        $home = $this->homeService->home();

        return view('admin.home.edit', [
            'home' => $home,
            'content' => $this->homeService->content(),
            'highlightRows' => $this->homeService->highlightRows(old('highlights', $home->highlights ?? [])),
        ]);
    }

    public function update(UpdateHomePageRequest $request): RedirectResponse
    {
        try {
            $this->homeService->update(
                $request->safe()->except(['hero_image', 'remove_hero_image']),
                $request->file('hero_image'),
                $request->boolean('remove_hero_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan halaman Beranda.');
        }

        return redirect()->route('admin.home.edit')
            ->with('success', 'Halaman Beranda berhasil diperbarui.');
    }
}
