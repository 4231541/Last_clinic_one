<?php

namespace App\Http\Controllers\Api\v1\Public;

use App\Http\Controllers\Controller;
use App\Models\core\Doctor;
use App\Traits\HttpResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Services\LocationService;

class DoctorController extends Controller
{
    use HttpResponses;

    /**
     * Get a list of public visible doctors with optional specialty filtering.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Doctor::where('status', 'active')
            ->whereHas('clinics');

        $locale = app()->getLocale();

        if ($request->has('specialty') && !empty($request->input('specialty'))) {
            $specialty = $request->input('specialty');
            // If English, find the Arabic equivalent for DB query
            if ($locale === 'en') {
                $reverseMap = \App\Services\SpecialtyService::getReverseMap();
                $specialty = $reverseMap[$specialty] ?? $specialty;
            }
            $query->where('specialty', $specialty);
        }

        if ($request->has('city') && !empty($request->input('city'))) {
            $city = $request->input('city');
            // Locations are also translated in LocationService, but DB stores Arabic usually
            // For now, assume DB stores Arabic names
            $query->where('city', $city);
        }

        if ($request->has('governorate') && !empty($request->input('governorate'))) {
            $query->where('governorate', $request->input('governorate'));
        }

        $doctors = $query->withAvg('ratings as rating', 'rating')
            ->withCount('ratings as reviewCount')
            ->with('clinics')
            ->paginate($request->input('per_page', 100));

        $items = collect($doctors->items())->map(function($doctor) use ($locale) {
            $name = $doctor->name;
            if ($locale === 'ar' && !empty($doctor->arabic_name)) {
                $name = $doctor->arabic_name;
            }
            
            return [
                'id' => $doctor->id,
                'name' => $name,
                'specialty' => \App\Services\SpecialtyService::translate($doctor->specialty),
                'experience' => $doctor->experience_years ?? 5,
                'rating' => (float) ($doctor->rating ?? 4.8),
                'reviewCount' => $doctor->reviewCount ?? 24,
                'price' => $doctor->price,
                'photo' => $doctor->photo_path ? asset('storage/' . $doctor->photo_path) : null,
                'clinicId' => $doctor->clinics->first()?->id,
                'address' => $doctor->city ?: ($doctor->governorate ?: 'القاهرة'),
                'city' => $doctor->city,
                'governorate' => $doctor->governorate,
            ];
        });

        return $this->success($items);
    }

    /**
     * Get a single doctor's public profile.
     */
    public function show(Doctor $doctor): JsonResponse
    {
        $doctor->load(['clinics', 'ratings.patient']);
        $doctor->loadAvg('ratings as rating', 'rating');
        $doctor->loadCount('ratings as reviewCount');

        $locale = app()->getLocale();
        $name = $doctor->name;
        if ($locale === 'ar' && !empty($doctor->arabic_name)) {
            $name = $doctor->arabic_name;
        }

        $data = [
            'id' => $doctor->id,
            'name' => $name,
            'specialty' => \App\Services\SpecialtyService::translate($doctor->specialty),
            'experience' => $doctor->experience_years ?? 5,
            'bio' => $doctor->bio ?? (__('public.doctor_bio_default')),
            'rating' => (float) ($doctor->rating ?? 4.8),
            'reviewCount' => $doctor->reviewCount ?? 24,
            'price' => $doctor->price,
            'photo' => $doctor->photo_path ? asset('storage/' . $doctor->photo_path) : null,
            'clinicId' => $doctor->clinics->first()?->id,
            'address' => $doctor->city ?? 'القاهرة',
            'email' => $doctor->email,
            'phone' => $doctor->phone,
            'workHours' => ['start' => '09:00 ص', 'end' => '05:00 م'],
            'workDays' => [__('public.days.sun'), __('public.days.mon'), __('public.days.tue'), __('public.days.wed'), __('public.days.thu')],
        ];

        return $this->success($data);
    }

    /**
     * Get a distinct list of specialties available.
     */
    public function specialties(): JsonResponse
    {
        $specialties = \App\Models\saas\Specialty::pluck('name');
        $translated = \App\Services\SpecialtyService::getAllTranslated($specialties);

        return $this->success($translated);
    }

    /**
     * Get distinct list of locations (cities and governorates).
     */
    public function locations(): JsonResponse
    {
        $all = LocationService::getAll();
        $governorates = array_keys($all);
        $cities = [];
        foreach ($all as $c) {
            $cities = array_merge($cities, $c);
        }
        $cities = array_unique($cities);

        return $this->success([
            'cities' => array_values($cities),
            'governorates' => $governorates,
            'map' => $all,
        ]);
    }
}
