<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = auth()->user();

        $stats = [
            'rooms' => Room::where('is_active', true)->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'my_bookings' => Booking::where('user_id', $user->id)->count(),
            'all_bookings' => Booking::count(),
        ];

        $facilities = Facility::orderBy('name')->get();

        $rooms = Room::with('facilities')
            ->where('is_active', true)
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = $request->q;
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('location', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('capacity'), fn ($q) => $q->where('capacity', '>=', (int) $request->capacity))
            ->when($request->filled('facility'), function ($q) use ($request) {
                $q->whereHas('facilities', fn ($sub) => $sub->where('facilities.id', $request->facility));
            })
            ->latest()
            ->get();

        $recentBookings = Booking::with(['room', 'user'])
            ->when(!$user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('stats', 'rooms', 'facilities', 'recentBookings'));
    }
}