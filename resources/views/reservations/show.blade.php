```blade
@extends('layouts.app')

@section('title', 'Reservation Details')
@section('page-title', 'Reservation Details')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-success mb-1">
                        Reservation Information
                    </h4>
                    <p class="text-muted mb-0">
                        Booking Code: {{ $reservation->reservation_code }}
                    </p>
                </div>

                <span class="badge bg-warning text-dark px-3 py-2">
                    {{ $reservation->status }}
                </span>
            </div>

            <hr>

            <h6 class="fw-bold text-success mb-3">
                Customer Information
            </h6>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <small class="text-muted">Customer Name</small>
                    <p class="fw-semibold">{{ $reservation->guest_name }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Contact Number</small>
                    <p class="fw-semibold">{{ $reservation->contact_number }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email Address</small>
                    <p class="fw-semibold">{{ $reservation->email ?? 'Not provided' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Number of Guests</small>
                    <p class="fw-semibold">{{ $reservation->number_of_guests }}</p>
                </div>

            </div>

            <h6 class="fw-bold text-success mb-3">
                Booking Information
            </h6>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <small class="text-muted">Reservation Type</small>
                    <p class="fw-semibold">{{ $reservation->reservation_type }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Selected Cottage</small>
                    <p class="fw-semibold">{{ $reservation->accommodation }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Date of Visit</small>
                    <p class="fw-semibold">
                        {{ $reservation->check_in?->format('F d, Y') ?? 'Not specified' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Cottage Price</small>
                    <p class="fw-semibold text-success">
                        ₱{{ number_format((float) $reservation->total_amount, 2) }}
                    </p>
                </div>

                <div class="col-12">
                    <small class="text-muted">Notes</small>
                    <p class="fw-semibold">{{ $reservation->notes ?? 'No notes' }}</p>
                </div>

            </div>

            <hr>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('reservations.index') }}"
                   class="btn btn-outline-secondary">
                    Back to Reservations
                </a>

                <a href="{{ route('reservations.edit', $reservation) }}"
                   class="btn btn-success">
                    Edit Reservation
                </a>

                <form action="{{ route('reservations.destroy', $reservation) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to permanently delete this reservation?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete Reservation
                    </button>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection
```