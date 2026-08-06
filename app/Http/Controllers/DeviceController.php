<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDeviceRequest;
use App\Http\Requests\UpdateDeviceRequest;
use App\Http\Resources\DeviceResource;
use App\Models\Device;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return DeviceResource::collection(Device::paginate(20));
    }

    /**
     * Display the specified resource.
     */
    public function show(Device $device): DeviceResource
    {
        return new DeviceResource($device);
    }

    public function store(StoreDeviceRequest $request): DeviceResource
    {
        Gate::authorize('create', Device::class);

        $device = Device::create($request->validated());

        return new DeviceResource($device);
    }

    public function update(UpdateDeviceRequest $request, Device $device): DeviceResource
    {
        Gate::authorize('update', $device);

        $device->update($request->validated());

        return new DeviceResource($device);
    }

    public function destroy(Device $device): Response
    {
        Gate::authorize('delete', $device);

        $device->delete();

        return response()->noContent();
    }
}
