<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAboutPageRequest;
use App\Services\AboutService;
use App\Services\PageHeroService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

// Halaman Tentang Kami hanya satu data, jadi controller ini hanya punya edit dan update
class AboutController extends Controller
{
    public function __construct(
        private AboutService $aboutService,
        private PageHeroService $pageHeroService,
    ) {}

    // 'about' = data untuk form, 'content' = bentuk yang sama dengan halaman publik (untuk gambaran di atas form)
    // 'hero' dan 'heroContent' = data kartu hero di bagian atas halaman
    public function edit(): View
    {
        return view('admin.about.edit', [
            'about' => $this->aboutService->about(),
            'content' => $this->aboutService->content(),
            'hero' => $this->pageHeroService->hero('about'),
            'heroContent' => $this->pageHeroService->content('about'),
        ]);
    }

    public function update(UpdateAboutPageRequest $request): RedirectResponse
    {
        try {
            $this->aboutService->update(
                $request->safe()->except(['image', 'advantages_image', 'remove_image', 'remove_advantages_image']),
                ['image' => $request->file('image'), 'advantages_image' => $request->file('advantages_image')],
                $request->removedImages(),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan halaman Tentang Kami.');
        }

        return redirect()->route('admin.about.edit')
            ->with('success', 'Halaman Tentang Kami berhasil diperbarui.');
    }
}
