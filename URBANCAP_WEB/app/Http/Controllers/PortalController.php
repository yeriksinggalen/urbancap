<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Area;
use App\Models\CctvCamera;
use App\Models\Destination;
use App\Models\TransportHub;
use App\Services\BmkgWeatherService;
use App\Services\JackChatbotService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(Request $request, JackChatbotService $jack, BmkgWeatherService $weather): View
    {
        // ---- Language ----
        $requestedLang = $request->query('lang');
        if (in_array($requestedLang, ['id', 'en'], true)) {
            $request->session()->put('locale', $requestedLang);
        }
        $locale = $request->session()->get('locale', 'id');
        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }
        app()->setLocale($locale);

        // ---- Filters ----
        $accessibleOnly = $request->boolean('accessible');
        $selectedCategory = $request->string('category', '', strict: true)->toString();
        $selectedMode = $request->string('mode', '', strict: true)->toString();
        $legacyArea = $request->string('area', '', strict: true)->toString();
        $selectedTransportArea = $request->has('transport_area')
            ? $request->string('transport_area', '', strict: true)->toString()
            : $legacyArea;
        $selectedAccommodationArea = $request->has('stay_area')
            ? $request->string('stay_area', '', strict: true)->toString()
            : $legacyArea;

        // ---- Areas list (for dropdown) ----
        $areas = Area::orderByDesc('is_pilot')->orderBy('name')->get();

        // Pilot area used as default hero (unchanged)
        $area = Area::where('is_pilot', true)->first() ?? Area::first();

        // ---- Destinations ----
        $destinationsQuery = Destination::with(['area', 'accessibilityProfile', 'transportHubs'])
            ->when($selectedCategory !== '', fn ($q) => $q->where('category', $selectedCategory))
            ->when($accessibleOnly, function ($q) {
                $q->whereHas('accessibilityProfile', fn ($aq) => $aq->where('wheelchair_ramp', true));
            })
            ->orderByDesc('is_featured')
            ->orderBy('name');

        $destinations = $destinationsQuery->get();

        $mapDestinations = Destination::with('area')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        // ---- CCTV ----
        $cameras = CctvCamera::with(['area', 'destination', 'crowdLogs' => fn ($q) => $q->limit(5)])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        // Region grouping for CCTV filter
        $regionCategories = $cameras->pluck('region_category')->unique()->filter()->sort()->values();
        $camerasByRegion = $cameras->groupBy('region_category');

        // ---- Transport Hubs (filtered by selected area) ----
        $transportHubs = TransportHub::with([
            'area',
            'cctvCameras' => fn ($q) => $q->where('is_active', true)->orderBy('id'),
        ])
            ->when($selectedTransportArea !== '', fn ($q) => $q->whereRelation('area', 'slug', $selectedTransportArea))
            ->when($selectedMode !== '', fn ($q) => $q->where('mode_type', $selectedMode))
            ->when($accessibleOnly, fn ($q) => $q->where('is_wheelchair_accessible', true))
            ->orderBy('mode_type')
            ->orderBy('name')
            ->get();

        // ---- Accommodations ----
        $accommodations = Accommodation::with('otaLinks')
            ->when($selectedAccommodationArea !== '', fn ($q) => $q->whereRelation('area', 'slug', $selectedAccommodationArea))
            ->when($accessibleOnly, fn ($q) => $q->where('is_wheelchair_accessible', true))
            ->orderByDesc('star_rating')
            ->get();

        return view('portal.index', [
            'area' => $area,
            'areas' => $areas,
            'destinations' => $destinations,
            'mapDestinations' => $mapDestinations,
            'cameras' => $cameras,
            'regionCategories' => $regionCategories,
            'camerasByRegion' => $camerasByRegion,
            'transportHubs' => $transportHubs,
            'accommodations' => $accommodations,
            'accessibleOnly' => $accessibleOnly,
            'selectedCategory' => $selectedCategory,
            'selectedMode' => $selectedMode,
            'selectedTransportArea' => $selectedTransportArea,
            'selectedAccommodationArea' => $selectedAccommodationArea,
            'locale' => $locale,
            'jackAlerts' => $jack->getCongestionAlerts(),
            'weatherData' => $weather->forTourismAreas($locale),
        ]);
    }
}
