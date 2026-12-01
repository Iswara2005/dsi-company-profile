<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePageHeroRequest;
use App\Services\PageHeroService;
use Illuminate\Http\RedirectResponse;
use Throwable;

// Form hero ada di halaman masing-masing (Tentang Kami, Layanan, Galeri), jadi controller ini hanya punya update
class PageHeroController extends Controller
{
    public function __construct(private PageHeroService $pageHeroService) {}

    public function update(UpdatePageHeroRequest $request, string $page): RedirectResponse
    {
        try {
            $this->pageHeroService->update(
                $page,
                $request->safe()->except(['hero_image', 'remove_hero_image']),
                $request->file('hero_image'),
                $request->boolean('remove_hero_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan hero halaman.');
        }

        $meta = config("admin.page_heroes.$page");

        return redirect()->route($meta['edit_route'])
            ->with('success', "Hero halaman {$meta['label']} berhasil diperbarui.");
    }
}
