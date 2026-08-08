<?php

namespace App\Http\Controllers;

use App\Cache\BundleComparisonCacheKey;
use App\Http\Requests\CompareBundlesRequest;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use App\Models\Plan;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class BundleComparisonController extends Controller
{
    /**
     * Display a listing of the cheapest bundles.
     */
    public function index(CompareBundlesRequest $request): \Illuminate\Http\JsonResponse
    {
        $parameters = $request->validated();
        $parameters['page'] = $request->input('page', 1);

        $cacheKey = BundleComparisonCacheKey::generate($parameters);

        // Short TTL of 5 minutes as a safety net
        $ttl = 300;

        $cachedResponse = Cache::tags(['bundle-comparisons'])->remember($cacheKey, $ttl, function () use ($request) {
            $query = Offer::with(['device', 'plan.carrier'])
                ->whereNotNull('calculated_total_cents');

            // Apply filters
            $query->when($request->filled('device_id'), function ($q) use ($request) {
                $q->where('device_id', $request->input('device_id'));
            });

            $query->when($request->filled('carrier_id'), function ($q) use ($request) {
                $q->whereHas('plan', function ($q) use ($request) {
                    $q->where('carrier_id', $request->input('carrier_id'));
                });
            });

            $query->when($request->filled('brand'), function ($q) use ($request) {
                $q->whereHas('device', function ($q) use ($request) {
                    $q->where('brand', $request->input('brand'));
                });
            });

            $query->when($request->filled('condition'), function ($q) use ($request) {
                $q->whereHas('device', function ($q) use ($request) {
                    $q->where('condition', $request->input('condition'));
                });
            });

            $query->when($request->filled('min_data_gb'), function ($q) use ($request) {
                $q->whereHas('plan', function ($q) use ($request) {
                    $q->where('data_gb', '>=', $request->input('min_data_gb'));
                });
            });

            $query->when($request->filled('max_monthly_price_cents'), function ($q) use ($request) {
                $q->whereHas('plan', function ($q) use ($request) {
                    $q->where('monthly_price_cents', '<=', $request->input('max_monthly_price_cents'));
                });
            });

            $query->when($request->filled('contract_months'), function ($q) use ($request) {
                $q->whereHas('plan', function ($q) use ($request) {
                    $q->where('contract_months', $request->input('contract_months'));
                });
            });

            // Apply safe sorting
            $sort = $request->input('sort', 'total_cost');
            $direction = $request->input('direction', 'asc');

            if ($sort === 'monthly_price') {
                // Using a subquery to sort by a related column correctly without messing up pagination
                $query->orderBy(
                    Plan::select('monthly_price_cents')
                        ->whereColumn('plans.id', 'offers.plan_id')
                        ->take(1),
                    $direction
                );
            } elseif ($sort === 'upfront_cost') {
                $query->orderBy('upfront_cost_cents', $direction);
            } else {
                // total_cost (default)
                $query->orderBy('calculated_total_cents', $direction);
            }

            $paginator = $query->paginate(20);

            // Resolve the resource collection to an array (this includes pagination links/meta)
            $resource = OfferResource::collection($paginator);
            return $resource->response()->getData(true);
        });

        return response()->json($cachedResponse);
    }
}
