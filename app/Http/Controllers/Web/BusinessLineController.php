<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BusinessActivityService;
use App\Services\BusinessGroupService;
use App\Services\PageHeroService;
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BusinessLineController extends Controller
{
    public function __construct(
        private BusinessGroupService $businessGroupService,
        private BusinessActivityService $businessActivityService,
        private PageHeroService $pageHeroService,
        private SeoService $seoService,
    ) {}

    /**
     * Halaman Bidang Usaha: menampilkan semua layanan (kegiatan usaha).
     * Parameter ?kelompok=slug masih didukung agar tautan lama dari menu dan beranda tetap bekerja.
     */
    public function index(Request $request): View
    {
        $selectedGroup = $this->businessGroupService->findGroup($request->string('kelompok')->toString());

        return view('web.business-lines', [
            'selectedGroup' => $selectedGroup,
            'activities' => $this->businessActivityService->activities($selectedGroup['slug'] ?? null),
            'hero' => $this->pageHeroService->content('business-lines'),
        ]);
    }

    /**
     * Halaman detail satu layanan. Hero memakai nama kelompok;
     * judul lengkap layanan tampil di isi halaman.
     */
    public function show(string $slug): View
    {
        $activity = $this->businessActivityService->findActivity($slug);

        abort_if($activity === null, 404);

        $group = $this->businessGroupService->findGroup($activity['group']);

        abort_if($group === null, 404);

        return view('web.business-line-detail', [
            'activity' => $activity,
            'group' => $group,
            'relatedActivities' => $this->businessActivityService->relatedActivities($activity),
            'breadcrumb' => $this->seoService->breadcrumbSchema([
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => 'Bidang Usaha', 'url' => route('business-lines')],
                ['name' => $activity['title'], 'url' => route('business-lines.show', $activity['slug'])],
            ]),
            'hero' => [
                'image' => $activity['cover_hero'],
                'title' => $group['title'],
                'description' => $group['summary'],
                'button' => null,
            ],
        ]);
    }
}
