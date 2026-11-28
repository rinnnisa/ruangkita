<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room', 'user'])
            ->when(!auth()->user()->isAdmin(), fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(Room $room)
    {
        abort_unless($room->is_active, 404);
        return view('bookings.create', compact('room'));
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

        $booking = $this->createBooking($data, auth()->id());

        return redirect()->route('bookings.index')->with('success', 'Reservasi berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id() || auth()->user()->isAdmin(), 403);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya reservasi berstatus menunggu yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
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
                return back()->with('error', 'Tidak dapat menyetujui: jadwal bertabrakan dengan reservasi lain.');
            }
        }

        $booking->update(['status' => $data['status']]);

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public static function createBooking(array $data, int $userId): Booking
    {
        return DB::transaction(function () use ($data, $userId) {
            $room = Room::whereKey($data['room_id'])->lockForUpdate()->firstOrFail();

            if (!$room->is_active) {
                throw ValidationException::withMessages(['room_id' => 'Ruangan sedang tidak aktif.']);
            }

            $conflict = Booking::where('room_id', $room->id)
                ->whereDate('booking_date', $data['booking_date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal tersebut sudah dipesan. Pilih waktu lain.',
                ]);
            }

            return Booking::create([
                ...$data,
                'user_id' => $userId,
                'status' => 'pending',
            ]);
        });
    }
}
