<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAboutPageRequest;
use App\Services\AboutService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

// Halaman Tentang Kami hanya satu data, jadi controller ini hanya punya edit dan update
class AboutController extends Controller
{
    public function __construct(private AboutService $aboutService) {}

    public function edit(): View
    {
        return view('admin.about.edit', ['about' => $this->aboutService->about()]);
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
