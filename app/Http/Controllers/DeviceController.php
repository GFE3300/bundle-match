<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeviceResource;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
