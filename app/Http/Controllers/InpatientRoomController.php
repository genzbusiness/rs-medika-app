<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InpatientRoom;

class InpatientRoomController extends Controller
{
    public function index(Request $request)
    {
        $selectedClass = $request->get('class');

        $query = InpatientRoom::query();

        if ($selectedClass) {
            $query->where('room_class', $selectedClass);
        }

        $rooms = $query->orderBy('room_class')->get();

        // Summary metrics
        $totalBeds = InpatientRoom::sum('total_beds');
        $occupiedBeds = InpatientRoom::sum('occupied_beds');
        $availableBeds = max(0, $totalBeds - $occupiedBeds);

        $classesSummary = [
            'VVIP' => ['total' => InpatientRoom::where('room_class', 'VVIP')->sum('total_beds'), 'occupied' => InpatientRoom::where('room_class', 'VVIP')->sum('occupied_beds')],
            'VIP' => ['total' => InpatientRoom::where('room_class', 'VIP')->sum('total_beds'), 'occupied' => InpatientRoom::where('room_class', 'VIP')->sum('occupied_beds')],
            'Kelas 1' => ['total' => InpatientRoom::where('room_class', 'Kelas 1')->sum('total_beds'), 'occupied' => InpatientRoom::where('room_class', 'Kelas 1')->sum('occupied_beds')],
            'Kelas 2' => ['total' => InpatientRoom::where('room_class', 'Kelas 2')->sum('total_beds'), 'occupied' => InpatientRoom::where('room_class', 'Kelas 2')->sum('occupied_beds')],
            'Kelas 3' => ['total' => InpatientRoom::where('room_class', 'Kelas 3')->sum('total_beds'), 'occupied' => InpatientRoom::where('room_class', 'Kelas 3')->sum('occupied_beds')],
        ];

        return view('rooms.index', compact('rooms', 'totalBeds', 'occupiedBeds', 'availableBeds', 'classesSummary', 'selectedClass'));
    }
}
