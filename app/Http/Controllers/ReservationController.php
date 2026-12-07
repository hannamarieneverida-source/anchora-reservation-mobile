<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $status = $request->status;

    $query = Reservation::query();

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('guest_name', 'like', "%{$search}%")
                ->orWhere('reservation_code', 'like', "%{$search}%")
                ->orWhere('contact_number', 'like', "%{$search}%")
                ->orWhere('accommodation', 'like', "%{$search}%");
        });
    }

    if ($status) {
        $query->where('status', $status);
    }

    $dayReservations = (clone $query)
        ->where('reservation_type', 'Day Swimming')
        ->latest()
        ->paginate(10, ['*'], 'day_page')
        ->withQueryString();

    $nightReservations = (clone $query)
        ->where('reservation_type', 'Night Swimming')
        ->latest()
        ->paginate(10, ['*'], 'night_page')
        ->withQueryString();

    $totalReservations = Reservation::count();
    $pending = Reservation::where('status', 'Pending')->count();
    $confirmed = Reservation::where('status', 'Confirmed')->count();
    $cancelled = Reservation::where('status', 'Cancelled')->count();
    $completed = Reservation::where('status', 'Completed')->count();

    return view('reservations.index', compact(
        'dayReservations',
        'nightReservations',
        'totalReservations',
        'pending',
        'confirmed',
        'cancelled',
        'completed',
        'search',
        'status'
    ));
}
    public function create()
    {
        return view('reservations.create', [
            'reservation' => new Reservation()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateReservation($request);

        $validated['reservation_code'] =
            'ANC-' . strtoupper(Str::random(8));

        Reservation::create($validated);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation)
    {
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        return view('reservations.edit', compact('reservation'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $this->validateReservation($request);

        $reservation->update($validated);

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
{
    $reservation->delete();

    return redirect()
        ->route('reservations.index')
        ->with('success', 'Reservation deleted successfully!');
}
    private function validateReservation(Request $request): array
    {
        return $request->validate([
            'guest_name' => [
                'required',
                'string',
                'max:255'
            ],

            'contact_number' => [
                'required',
                'string',
                'max:30'
            ],

            'email' => [
                'nullable',
                'email',
                'max:255'
            ],

            'reservation_type' => [
                'required',
                'in:Day Swimming,Night Swimming'
            ],

            'accommodation' => [
                'required',
                'string',
                'max:255'
            ],

            'check_in' => [
                'required',
                'date'
            ],

            'check_out' => [
                'nullable',
                'date',
                'after_or_equal:check_in'
            ],

            'number_of_guests' => [
                'required',
                'integer',
                'min:1'
            ],

            'total_amount' => [
                'required',
                'numeric',
                'min:0'
            ],

            'status' => [
                'required',
                'in:Pending,Confirmed,Cancelled,Completed'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000'
            ],
        ]);
    }
}
