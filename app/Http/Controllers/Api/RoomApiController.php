<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;

class RoomApiController extends Controller
{
    public function index()
    {
        return RoomResource::collection(
            Room::with('facilities')->where('is_active', true)->orderBy('name')->paginate(10)
        );
    }

    public function show(Room $room)
    {
        abort_unless($room->is_active, 404);
        return new RoomResource($room->load('facilities'));
    }
}
