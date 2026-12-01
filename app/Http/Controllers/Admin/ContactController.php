<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactPageRequest;
use App\Services\ContactService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

// Halaman Kontak hanya satu data, jadi controller ini hanya punya edit dan update
class ContactController extends Controller
{
    public function __construct(private ContactService $contactService) {}

    public function edit(): View
    {
        // 'contact' = data untuk form, 'content' = bentuk yang sama dengan halaman publik (untuk gambaran di atas form)
        return view('admin.contact.edit', [
            'contact' => $this->contactService->contact(),
            'content' => $this->contactService->content(),
        ]);
    }

    public function update(UpdateContactPageRequest $request): RedirectResponse
    {
        try {
            $this->contactService->update(
                $request->safe()->except(['hero_image', 'remove_hero_image']),
                $request->file('hero_image'),
                $request->boolean('remove_hero_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan halaman Kontak.');
        }

        return redirect()->route('admin.contact.edit')
            ->with('success', 'Halaman Kontak berhasil diperbarui.');
    }
}
