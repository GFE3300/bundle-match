<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarrierRequest;
use App\Http\Requests\UpdateCarrierRequest;
use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CarrierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return CarrierResource::collection(Carrier::paginate(20));
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrier $carrier): CarrierResource
    {
        return new CarrierResource($carrier);
    }

    public function store(StoreCarrierRequest $request): CarrierResource
    {
        Gate::authorize('create', Carrier::class);

        $carrier = Carrier::create($request->validated());

        return new CarrierResource($carrier);
    }

    public function update(UpdateCarrierRequest $request, Carrier $carrier): CarrierResource
    {
        Gate::authorize('update', $carrier);

        $carrier->update($request->validated());

        return new CarrierResource($carrier);
    }

    public function destroy(Carrier $carrier): Response
    {
        Gate::authorize('delete', $carrier);

        $carrier->delete();

        return response()->noContent();
    }
}
