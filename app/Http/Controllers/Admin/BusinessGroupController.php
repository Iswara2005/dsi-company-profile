<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderBusinessGroupRequest;
use App\Http\Requests\Admin\StoreBusinessGroupRequest;
use App\Http\Requests\Admin\UpdateBusinessGroupRequest;
use App\Models\BusinessGroup;
use App\Services\BusinessGroupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class BusinessGroupController extends Controller
{
    public function __construct(private BusinessGroupService $businessGroupService) {}

    public function index(): View
    {
        return view('admin.business-groups.index', [
            'groups' => $this->businessGroupService->paginate(),
        ]);
    }

    public function create(): View
    {
        return view('admin.business-groups.create');
    }

    public function store(StoreBusinessGroupRequest $request): RedirectResponse
    {
        try {
            $this->businessGroupService->store(
                $request->safe()->except(['image', 'icon_image']),
                $request->file('image'),
                $request->file('icon_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan kelompok.');
        }

        return redirect()->route('admin.business-groups.index')
            ->with('success', 'Kelompok berhasil ditambahkan.');
    }

    // 'preview' = bentuk kartu yang sama dengan halaman publik, 'defaultImage' = foto bawaan (null jika tidak ada)
    public function edit(BusinessGroup $businessGroup): View
    {
        return view('admin.business-groups.edit', [
            'group' => $businessGroup,
            'preview' => $this->businessGroupService->findGroup($businessGroup->slug),
            'defaultImage' => $this->businessGroupService->defaultImage($businessGroup),
        ]);
    }

    public function update(UpdateBusinessGroupRequest $request, BusinessGroup $businessGroup): RedirectResponse
    {
        try {
            $this->businessGroupService->update(
                $businessGroup,
                $request->safe()->except(['image', 'icon_image', 'remove_icon_image', 'reset_image']),
                $request->file('image'),
                $request->file('icon_image'),
                $request->boolean('remove_icon_image'),
                $request->boolean('reset_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui kelompok.');
        }

        return redirect()->route('admin.business-groups.index')
            ->with('success', 'Kelompok berhasil diperbarui.');
    }

    public function destroy(BusinessGroup $businessGroup): RedirectResponse
    {
        try {
            $this->businessGroupService->delete($businessGroup);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menghapus kelompok.');
        }

        return redirect()->route('admin.business-groups.index')
            ->with('success', 'Kelompok berhasil dihapus.');
    }

    public function updateOrder(ReorderBusinessGroupRequest $request): RedirectResponse
    {
        try {
            $this->businessGroupService->reorder($request->validated('ids'));
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menyimpan urutan kelompok.');
        }

        return redirect()->route('admin.business-groups.index')
            ->with('success', 'Urutan kelompok berhasil disimpan.');
    }
}
