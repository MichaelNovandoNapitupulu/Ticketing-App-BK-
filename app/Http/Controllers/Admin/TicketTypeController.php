<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    public function index()
{
    $ticketTypes = TicketType::orderBy('nama')->get();
    return view('admin.ticket_types.index', compact('ticketTypes'));
}


    public function create()
    {
        return view('admin.ticket_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:ticket_types,nama',
        ]);

        TicketType::create($validated);

        return redirect()->route('admin.ticket-types.index')
                         ->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    public function edit(TicketType $ticketType)
    {
        return view('admin.ticket_types.edit', compact('ticketType'));
    }

    public function update(Request $request, TicketType $ticketType)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:ticket_types,nama,' . $ticketType->id,
        ]);

        $ticketType->update($validated);

        return redirect()->route('admin.ticket-types.index')
                         ->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    public function destroy(TicketType $ticketType)
    {
        $ticketType->delete();

        return redirect()->route('admin.ticket-types.index')
                         ->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
