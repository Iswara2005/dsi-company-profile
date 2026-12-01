<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderGalleryRequest;
use App\Http\Requests\Admin\StoreGalleryRequest;
use App\Http\Requests\Admin\UpdateGalleryRequest;
use App\Models\Gallery;
use App\Services\GalleryService;
use App\Services\PageHeroService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class GalleryController extends Controller
{
    public function __construct(
        private GalleryService $galleryService,
        private PageHeroService $pageHeroService,
    ) {}

    public function index(): View
    {
        return view('admin.galleries.index', [
            'galleries' => $this->galleryService->paginate(),
            'hero' => $this->pageHeroService->hero('gallery'),
            'heroContent' => $this->pageHeroService->content('gallery'),
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        try {
            $this->galleryService->store($request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan foto.');
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', ['gallery' => $gallery]);
    }

    public function update(UpdateGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        try {
            $this->galleryService->update($gallery, $request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui foto.');
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        try {
            $this->galleryService->delete($gallery);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menghapus foto.');
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil dihapus.');
    }

    public function updateOrder(ReorderGalleryRequest $request): RedirectResponse
    {
        try {
            $this->galleryService->reorder($request->validated('ids'));
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menyimpan urutan foto.');
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Urutan foto berhasil disimpan.');
    }
}
