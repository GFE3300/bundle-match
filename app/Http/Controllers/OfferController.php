<?php

namespace App\Http\Controllers;

use App\Http\Resources\OfferResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
