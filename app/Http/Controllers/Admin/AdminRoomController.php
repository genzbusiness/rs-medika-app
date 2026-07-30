<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InpatientRoom;

class AdminRoomController extends Controller
{
    public function index()
    {
        $rooms = InpatientRoom::orderBy('room_class')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_name' => 'required|string|max:255',
            'room_class' => 'required|in:VVIP,VIP,Kelas 1,Kelas 2,Kelas 3',
            'total_beds' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        InpatientRoom::create([
            'room_name' => $request->room_name,
            'room_class' => $request->room_class,
            'total_beds' => $request->total_beds,
            'occupied_beds' => 0,
            'price_per_night' => $request->price_per_night,
            'status' => 'Tersedia',
            'description' => $request->description,
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar rawat inap berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $room = InpatientRoom::findOrFail($id);

        $request->validate([
            'room_name' => 'required|string|max:255',
            'room_class' => 'required|in:VVIP,VIP,Kelas 1,Kelas 2,Kelas 3',
            'total_beds' => 'required|integer|min:1',
            'occupied_beds' => 'required|integer|min:0|lte:total_beds',
            'price_per_night' => 'required|numeric|min:0',
            'status' => 'required|in:Tersedia,Penuh,Perawatan/Maintenance',
            'description' => 'nullable|string',
        ], [
            'room_name.required' => 'Nama kamar rawat inap wajib diisi.',
            'room_class.required' => 'Kelas kamar wajib dipilih (VVIP, VIP, Kelas 1, Kelas 2, Kelas 3).',
            'total_beds.required' => 'Jumlah kapasitas tempat tidur wajib diisi.',
            'total_beds.min' => 'Kapasitas tempat tidur minimal 1 bed.',
            'occupied_beds.lte' => 'Jumlah tempat tidur terisi tidak boleh melebihi total kapasitas tempat tidur kamar.',
            'price_per_night.required' => 'Tarif kamar per malam wajib diisi.',
        ]);

        $status = $request->status;
        if ($request->occupied_beds >= $request->total_beds) {
            $status = 'Penuh';
        } elseif ($status === 'Penuh' && $request->occupied_beds < $request->total_beds) {
            $status = 'Tersedia';
        }

        $room->update([
            'room_name' => $request->room_name,
            'room_class' => $request->room_class,
            'total_beds' => $request->total_beds,
            'occupied_beds' => $request->occupied_beds,
            'price_per_night' => $request->price_per_night,
            'status' => $status,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.rooms.index')->with('success', "Kamar {$room->room_name} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $room = InpatientRoom::findOrFail($id);
        $name = $room->room_name;
        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', "Kamar {$name} berhasil dihapus.");
    }
}
