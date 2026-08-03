<?php

namespace App\Http\Controllers;

use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
