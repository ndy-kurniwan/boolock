<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Court;
use Illuminate\View\View;

class CourtController extends Controller
{
    public function index(): View
    {
        return view('courts.index', [
            'courts' => Court::query()
                ->where('status', 'available')
                ->withAvg('reviews', 'rating')
                ->latest()
                ->paginate(9),
        ]);
    }

    public function show(Court $court): View
    {
        abort_unless($court->status === 'available', 404);

        return view('courts.show', [
            'court' => $court->load([
                'operatingHours' => fn ($query) => $query->orderBy('day_of_week'),
            ]),
            'reviews' => $court->reviews()
                ->with('user')
                ->latest()
                ->paginate(5),
        ]);
    }
}
