<?php

namespace App\Http\Controllers;

use App\Http\Resources\OfferResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BundleComparisonController extends Controller
{
    /**
     * Display a listing of the cheapest bundles.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Offer::with(['device', 'plan.carrier'])
            ->whereNotNull('calculated_total_cents');

        if ($request->has('device_id')) {
            $query->where('device_id', $request->input('device_id'));
        }

        if ($request->has('carrier_id')) {
            $query->whereHas('plan', function ($q) use ($request) {
                $q->where('carrier_id', $request->input('carrier_id'));
            });
        }

        // Always sort by the calculated total cost to find the cheapest bundles
        $query->orderBy('calculated_total_cents', 'asc');

        return OfferResource::collection($query->paginate(20));
    }
}
