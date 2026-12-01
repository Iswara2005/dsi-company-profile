<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderBusinessActivityRequest;
use App\Http\Requests\Admin\StoreBusinessActivityRequest;
use App\Http\Requests\Admin\UpdateBusinessActivityRequest;
use App\Models\BusinessActivity;
use App\Services\BusinessActivityService;
use App\Services\BusinessGroupService;
use App\Services\PageHeroService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Throwable;

class BusinessActivityController extends Controller
{
    public function __construct(
        private BusinessActivityService $businessActivityService,
        private BusinessGroupService $businessGroupService,
        private PageHeroService $pageHeroService,
    ) {}

    public function index(): View
    {
        return view('admin.business-activities.index', [
            'activities' => $this->businessActivityService->paginate(),
            'groups' => $this->businessGroupService->options(),
            'hero' => $this->pageHeroService->hero('business-lines'),
            'heroContent' => $this->pageHeroService->content('business-lines'),
        ]);
    }

    public function create(): View
    {
        return view('admin.business-activities.create', [
            'groups' => $this->businessGroupService->options(),
        ]);
    }

    public function store(StoreBusinessActivityRequest $request): RedirectResponse
    {
        try {
            $this->businessActivityService->store($request->safe()->except('image'), $request->file('image'));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan layanan.');
        }

        return redirect()->route('admin.business-activities.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(BusinessActivity $businessActivity): View
    {
        return view('admin.business-activities.edit', [
            'activity' => $businessActivity,
            'groups' => $this->businessGroupService->options(),
            // Gambaran kartu layanan seperti di website, supaya admin tahu layanan mana yang sedang diedit
            'preview' => $this->businessActivityService->findActivity($businessActivity->slug),
        ]);
    }

    public function update(UpdateBusinessActivityRequest $request, BusinessActivity $businessActivity): RedirectResponse
    {
        try {
            $this->businessActivityService->update(
                $businessActivity,
                $request->safe()->except(['image', 'remove_image']),
                $request->file('image'),
                $request->boolean('remove_image'),
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui layanan.');
        }

        return redirect()->route('admin.business-activities.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(BusinessActivity $businessActivity): RedirectResponse
    {
        try {
            $this->businessActivityService->delete($businessActivity);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menghapus layanan.');
        }

        return redirect()->route('admin.business-activities.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    public function updateOrder(ReorderBusinessActivityRequest $request): RedirectResponse
    {
        try {
            $this->businessActivityService->reorder($request->validated('ids'));
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menyimpan urutan layanan.');
        }

        return redirect()->route('admin.business-activities.index')
            ->with('success', 'Urutan layanan berhasil disimpan.');
    }
}
