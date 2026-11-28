<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;

class FacilityApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Facility::orderBy('name')->get(['id', 'name', 'description']),
        ]);
    }
}
