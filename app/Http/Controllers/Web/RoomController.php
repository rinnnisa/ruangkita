<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $facilities = Facility::orderBy('name')->get();

        $query = Room::with('facilities')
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
            });

        if ($request->routeIs('admin.rooms.index')) {
            $rooms = $query->latest()->get();
            return view('rooms.manage', compact('rooms', 'facilities'));
        }

        $rooms = $query->where('is_active', true)->latest()->get();

        return view('rooms.index', compact('rooms', 'facilities'));
    }

    public function show(Room $room)
    {
        abort_unless($room->is_active || auth()->user()->isAdmin(), 404);
        $room->load('facilities');

        return view('rooms.show', compact('room'));
    }

    public function create()
    {
        return view('rooms.form', [
            'room' => new Room(),
            'facilities' => Facility::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $facilityIds = $data['facilities'] ?? [];
        unset($data['facilities']);

        $room = Room::create($data);
        $room->facilities()->sync($facilityIds);

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('rooms.form', [
            'room' => $room->load('facilities'),
            'facilities' => Facility::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Room $room)
    {
        $data = $this->validatedData($request);
        $facilityIds = $data['facilities'] ?? [];
        unset($data['facilities']);

        $room->update($data);
        $room->facilities()->sync($facilityIds);

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->exists()) {
            return back()->with('error', 'Ruangan memiliki riwayat reservasi. Nonaktifkan ruangan, jangan hapus.');
        }

        $room->facilities()->detach();
        $room->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', Rule::in(['0', '1'])],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
        ]);
    }
}