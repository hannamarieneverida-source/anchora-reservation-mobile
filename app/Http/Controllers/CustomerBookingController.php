<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerBookingController extends Controller
{
    private array $cottages = [
        'Single Shed - ₱400' => 400,
        'Twin Shed - ₱750' => 750,
        'Small Kubo - ₱500' => 500,
        'Medium Kubo - ₱600' => 600,
        'Large Kubo - ₱1,000' => 1000,
    ];

public function home()
{
    $announcements = Announcement::where('status', 'published')
        ->orderByDesc('is_pinned')
        ->latest()
        ->take(3)
        ->get();

    return view('customer.home', [
        'cottages' => $this->cottages,
        'announcements' => $announcements
    ]);
}
    public function create(Request $request)
    {
        $selectedCottage = $request->query('cottage');

        if (!array_key_exists($selectedCottage, $this->cottages)) {
            $selectedCottage = null;
        }

        return view('customer.booking', [
            'cottages' => $this->cottages,
            'selectedCottage' => $selectedCottage
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],

            'reservation_type' => [
                'required',
                Rule::in(['Day Swimming', 'Night Swimming'])
            ],

            'accommodation' => [
                'required',
                'string',
                Rule::in(array_keys($this->cottages))
            ],

            'check_in' => [
                'required',
                'date',
                'after_or_equal:today'
            ],

            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        // Existing database compatibility
        $validated['check_out'] = null;
        $validated['number_of_guests'] = 1;

        // Cottage price
        $validated['total_amount'] =
            $this->cottages[$validated['accommodation']];

        // Prevent duplicate active reservations
        $duplicate = Reservation::whereRaw(
            'LOWER(guest_name) = ?',
            [strtolower(trim($validated['guest_name']))]
        )
        ->where('contact_number', trim($validated['contact_number']))
        ->where('accommodation', $validated['accommodation'])
        ->whereDate('check_in', $validated['check_in'])
        ->where('reservation_type', $validated['reservation_type'])
        ->whereIn('status', ['Pending', 'Confirmed'])
        ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'accommodation' =>
                        'You already have an active reservation for this cottage, swimming schedule, and date.'
                ]);
        }

        // Generate reservation code
        do {
            $code = 'ANC-' . strtoupper(Str::random(8));
        } while (
            Reservation::where('reservation_code', $code)->exists()
        );

        $validated['reservation_code'] = $code;
        $validated['status'] = 'Pending';

        // Save reservation
        $reservation = Reservation::create($validated);

        // Redirect to confirmation page
        return redirect()->route(
            'customer.confirmation',
            ['reservation' => $reservation->id]
        );
    }

    public function confirmation(Reservation $reservation)
    {
        return view('customer.confirmation', compact('reservation'));
    }
}
