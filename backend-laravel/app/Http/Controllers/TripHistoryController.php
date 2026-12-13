<?php

namespace App\Http\Controllers;

use App\Models\TripHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TripHistoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'route_name' => ['required', 'string'],
            'date' => ['required', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'fare' => ['required', 'integer', 'min:0'],
            'transport_type' => ['required', 'in:bus,train'],
            'ticket_code' => ['required', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $user->tripHistories()->create([
            ...$validated,
            'status' => $validated['status'] ?? 'COMPLETED',
        ]);

        // Tandai tiket terkait sebagai terpakai dalam satu request agar tidak terjadi race condition
        $user->tickets()
            ->where('ticket_code', $validated['ticket_code'])
            ->where('status', 'active')
            ->update(['status' => 'used']);

        return back()->with('success', 'Riwayat perjalanan disimpan!');
    }

    public function destroy(Request $request, TripHistory $tripHistory): RedirectResponse
    {
        if ($tripHistory->user_id === $request->user()->id) {
            $tripHistory->delete();
        }

        return back()->with('success', 'Riwayat perjalanan dihapus.');
    }
}
