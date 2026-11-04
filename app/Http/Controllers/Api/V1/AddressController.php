<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use App\Services\EgyptianLocations;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    use ApiResponseTrait;

    public const EGYPT_GOVERNORATES = [
        // English
        'Cairo', 'Giza', 'Alexandria', 'Dakahlia', 'Red Sea', 'Beheira',
        'Fayoum', 'Gharbiya', 'Ismailia', 'Menofia', 'Minya', 'Qaliubiya',
        'New Valley', 'Suez', 'Aswan', 'Assiut', 'Beni Suef', 'Port Said',
        'Damietta', 'Sharkia', 'South Sinai', 'Kafr El Sheikh', 'Matrouh',
        'Luxor', 'Qena', 'North Sinai', 'Sohag',
        // Arabic
        'القاهرة', 'الجيزة', 'الإسكندرية', 'الدقهلية', 'البحر الأحمر', 'البحيرة',
        'الفيوم', 'الغربية', 'الإسماعيلية', 'المنوفية', 'المنيا', 'القليوبية',
        'الوادي الجديد', 'السويس', 'أسوان', 'أسيوط', 'بني سويف', 'بورسعيد',
        'دمياط', 'الشرقية', 'جنوب سيناء', 'كفر الشيخ', 'مطروح', 'الأقصر',
        'قنا', 'شمال سيناء', 'سوهاج',
    ];

    /**
     * Get all Egyptian governorates with their cities and districts (API).
     */
    public function governorates(Request $request): JsonResponse
    {
        $locale = $request->query('lang', app()->getLocale());
        $locations = EgyptianLocations::all();

        return $this->successResponse($locations, 'Egyptian governorates retrieved successfully.');
    }

    /**
     * Get cities/districts for a specific governorate (API).
     */
    public function cities(Request $request): JsonResponse
    {
        $governorate = (string) $request->query('governorate', '');
        $locale = $request->query('lang', app()->getLocale());

        if (empty($governorate)) {
            return $this->errorResponse('Please specify a governorate parameter.', 422);
        }

        $cities = EgyptianLocations::citiesFor($governorate, $locale);

        return $this->successResponse([
            'governorate' => $governorate,
            'locale' => $locale,
            'count' => count($cities),
            'cities' => $cities,
        ], 'Cities and districts retrieved successfully.');
    }

    /**
     * List authenticated user's saved addresses.
     */
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();

        return $this->successResponse(AddressResource::collection($addresses));
    }

    /**
     * Store a new shipping address.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'regex:/^(\+20|0)?1[0125][0-9]{8}$/'],
            'governorate' => ['required', 'string', Rule::in(self::EGYPT_GOVERNORATES)],
            'city' => ['required', 'string', 'max:100'],
            'street_address' => ['required', 'string', 'max:500'],
            'building_number' => ['nullable', 'string', 'max:50'],
            'floor_apartment' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'phone_number.regex' => 'Please provide a valid Egyptian mobile number (e.g. 01012345678 or +201012345678).',
            'governorate.in' => 'Please select a valid Egyptian governorate.',
        ]);

        $user = $request->user();

        // If this is user's first address or marked default, reset other defaults
        $isFirst = $user->addresses()->count() === 0;
        $shouldBeDefault = $isFirst || ! empty($validated['is_default']);

        if ($shouldBeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $address = $user->addresses()->create([
            ...$validated,
            'is_default' => $shouldBeDefault,
        ]);

        return $this->successResponse(new AddressResource($address), 'Address saved successfully.', 201);
    }

    /**
     * Update an address.
     */
    public function update(Request $request, Address $address): JsonResponse
    {
        if ($address->user_id !== $request->user()->id) {
            return $this->errorResponse('Unauthorized address access.', 403);
        }

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'regex:/^(\+20|0)?1[0125][0-9]{8}$/'],
            'governorate' => ['required', 'string', Rule::in(self::EGYPT_GOVERNORATES)],
            'city' => ['required', 'string', 'max:100'],
            'street_address' => ['required', 'string', 'max:500'],
            'building_number' => ['nullable', 'string', 'max:50'],
            'floor_apartment' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['is_default'])) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($validated);

        return $this->successResponse(new AddressResource($address), 'Address updated successfully.');
    }

    /**
     * Delete an address.
     */
    public function destroy(Request $request, Address $address): JsonResponse
    {
        if ($address->user_id !== $request->user()->id) {
            return $this->errorResponse('Unauthorized address access.', 403);
        }

        $address->delete();

        return $this->successResponse(null, 'Address deleted successfully.');
    }
}
