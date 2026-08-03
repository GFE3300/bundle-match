<?php

namespace App\Http\Controllers;

use App\Http\Resources\PlanResource;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return PlanResource::collection(Plan::with('carrier')->paginate(20));
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan): PlanResource
    {
        return new PlanResource($plan->load('carrier'));
    }
}
