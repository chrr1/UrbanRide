<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:40', 'unique:tickets,ticket_code'],
            'route_id' => ['required', 'string'],
            'route_title' => ['required', 'string'],
            'vehicle_name' => ['required', 'string'],
            'vehicle_code' => ['required', 'string'],
            'vehicle_type' => ['required', 'in:bus,train'],
            'driver_name' => ['required', 'string'],
            'driver_avatar' => ['nullable', 'string'],
            'plate_number' => ['required', 'string'],
            'origin_name' => ['required', 'string'],
            'dest_name' => ['required', 'string'],
            'departure_time' => ['required', 'string'],
            'arrival_time' => ['required', 'string'],
            'fare' => ['required', 'integer', 'min:0'],
            'passenger_count' => ['required', 'integer', 'min:1'],
            'passenger_name' => ['required', 'string'],
            'payment_method' => ['required', 'string'],
            'purchased_at' => ['required', 'string'],
            'valid_until' => ['required', 'string'],
            'route_data' => ['nullable', 'array'],
        ]);

        if (str_contains(strtolower($validated['payment_method']), 'wallet')) {
            if ((int) $user->wallet_balance < (int) $validated['fare']) {
                return back()->withErrors([
                    'payment_method' => 'Saldo UrbanRide Wallet tidak mencukupi.',
                ]);
            }
            $user->wallet_balance = (int) $user->wallet_balance - (int) $validated['fare'];
            $user->save();
        }

        $user->tickets()->create([
            ...$validated,
            'status' => 'active',
        ]);

        return back()->with('success', "Tiket {$validated['ticket_code']} berhasil diterbitkan!");
    }

    public function markUsed(Request $request, string $ticketCode): RedirectResponse
    {
        $ticket = $request->user()->tickets()->where('ticket_code', $ticketCode)->first();
        if ($ticket) {
            $ticket->update(['status' => 'used']);
        }

        return back();
    }

    public function destroy(Request $request, string $ticketCode): RedirectResponse
    {
        $request->user()->tickets()->where('ticket_code', $ticketCode)->delete();

        return back()->with('success', 'Tiket berhasil dibatalkan.');
    }

    public function clearAll(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->tickets()->delete();
        $user->tripHistories()->delete();
        $user->update(['wallet_balance' => 50000]);

        return back()->with('success', 'Semua tiket & riwayat berhasil direset.');
    }

    public function topUp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1000'],
        ]);

        $user = $request->user();
        $user->increment('wallet_balance', $validated['amount']);

        return back()->with('success', 'Saldo UrbanRide Wallet berhasil ditambah!');
    }
}
