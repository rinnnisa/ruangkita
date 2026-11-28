<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BookingController as BookingCreator;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingApiController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['room', 'user'])
            ->when(!$request->user()->isAdmin(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return BookingResource::collection($bookings);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['required', 'string', 'max:255'],
        ]);

        $booking = BookingCreator::createBooking($data, $request->user()->id);

        return (new BookingResource($booking->load(['room', 'user'])))
            ->response()->setStatusCode(201);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        if ($data['status'] === 'approved') {
            $conflict = Booking::where('room_id', $booking->room_id)
                ->whereDate('booking_date', $booking->booking_date)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->exists();

            if ($conflict) {
                return response()->json(['message' => 'Jadwal bertabrakan dengan reservasi lain.'], 422);
            }
        }

        $booking->update(['status' => $data['status']]);

        return new BookingResource($booking->load(['room', 'user']));
    }
}
