<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use App\Services\BundlePricingService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return OfferResource::collection(Offer::with(['device', 'plan.carrier'])->paginate(20));
    }

    /**
     * Display the specified resource.
     */
    public function show(Offer $offer): OfferResource
    {
        return new OfferResource($offer->load(['device', 'plan.carrier']));
    }

    public function store(StoreOfferRequest $request, BundlePricingService $pricingService): OfferResource
    {
        Gate::authorize('create', Offer::class);

        $validated = $request->validated();

        $offer = Offer::create($validated);

        $pricingService->calculateTotalCost($offer);

        return new OfferResource($offer->load(['device', 'plan.carrier']));
    }

    public function update(UpdateOfferRequest $request, Offer $offer, BundlePricingService $pricingService): OfferResource
    {
        Gate::authorize('update', $offer);

        $validated = $request->validated();

        $offer->update($validated);

        $pricingService->invalidateCostCache($offer);
        $pricingService->calculateTotalCost($offer);

        return new OfferResource($offer->load(['device', 'plan.carrier']));
    }

    public function destroy(Offer $offer): Response
    {
        Gate::authorize('delete', $offer);

        $offer->delete();

        return response()->noContent();
    }
}
