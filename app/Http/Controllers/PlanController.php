<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlanRequest;
use App\Http\Requests\UpdatePlanRequest;
use App\Http\Resources\PlanResource;
use App\Models\Plan;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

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

    public function store(StorePlanRequest $request): PlanResource
    {
        Gate::authorize('create', Plan::class);

        $plan = Plan::create($request->validated());

        return new PlanResource($plan->load('carrier'));
    }

    public function update(UpdatePlanRequest $request, Plan $plan): PlanResource
    {
        Gate::authorize('update', $plan);

        $plan->update($request->validated());

        return new PlanResource($plan->load('carrier'));
    }

    public function destroy(Plan $plan): Response
    {
        Gate::authorize('delete', $plan);

        $plan->delete();

        return response()->noContent();
    }
}
