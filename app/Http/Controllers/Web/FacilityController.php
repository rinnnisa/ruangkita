<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::withCount('rooms')->orderBy('name')->get();
        return view('facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('facilities.form', ['facility' => new Facility()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:facilities,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('facilities', 'name')->ignore($facility->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        if ($facility->rooms()->exists()) {
            return back()->with('error', 'Fasilitas masih digunakan oleh ruangan.');
        }

        $facility->delete();

        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }
}
