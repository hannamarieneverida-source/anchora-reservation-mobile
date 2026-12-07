
@extends('layouts.app')

@section('title', 'Reservations Dashboard')
@section('page-title', 'Reservation Dashboard')

@section('content')

<!-- Dashboard Statistics -->
<div class="row g-3 mb-4">

    @php
        $stats = [
            ['Total Reservations', $totalReservations, 'primary', ''],
            ['Pending', $pending, 'warning', 'Pending'],
            ['Confirmed', $confirmed, 'success', 'Confirmed'],
            ['Cancelled', $cancelled, 'danger', 'Cancelled'],
            ['Completed', $completed, 'secondary', 'Completed']
        ];
    @endphp

    @foreach($stats as $stat)

        <div class="col-md">
            <a href="{{ route('reservations.index', array_filter([
                'status' => $stat[3],
                'search' => $search
            ], fn($value) => $value !== '')) }}"
               class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100 dashboard-stat-card">
                    <div class="card-body">

                        <small class="text-muted">
                            {{ $stat[0] }}
                        </small>

                        <h3 class="fw-bold text-{{ $stat[2] }} mb-0">
                            {{ $stat[1] }}
                        </h3>

                    </div>
                </div>

            </a>
        </div>

    @endforeach

</div>

<style>
    .dashboard-stat-card {
        cursor: pointer;
        transition: all .25s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,.10) !important;
    }
</style>

<!-- Search and Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" action="{{ route('reservations.index') }}"
              class="row g-2">

            <div class="col-md-6">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search customer, booking code, contact..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>

                    @foreach(['Pending', 'Confirmed', 'Cancelled', 'Completed'] as $item)
                        <option value="{{ $item }}"
                            @selected($status == $item)>
                            {{ $item }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-success flex-fill">
                    Search
                </button>

                <a href="{{ route('reservations.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

    </div>
</div>

<!-- Manage Reservations and Announcements -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

    <h5 class="fw-bold text-success mb-0">
        Manage Reservations
    </h5>

    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ route('announcements.index') }}"
           class="btn btn-outline-success">
            <i class="bi bi-megaphone"></i>
            Manage Announcements
        </a>

        <a href="{{ route('reservations.create') }}"
           class="btn btn-success">
            + Add Reservation
        </a>

    </div>

</div>

<!-- DAY SWIMMING -->
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-success text-white py-3">

        <h5 class="fw-bold mb-0">
            ☀ Day Swimming Reservations
        </h5>

        <small>Day Swimming: 8:00 AM – 5:00 PM</small>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Booking Code</th>
                        <th>Customer</th>
                        <th>Cottage</th>
                        <th>Date</th>
                        <th>Guests</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dayReservations as $reservation)

                        <tr>

                            <td>{{ $reservation->reservation_code }}</td>
                            <td>{{ $reservation->guest_name }}</td>
                            <td>{{ $reservation->accommodation }}</td>

                            <td>
                                {{ $reservation->check_in?->format('M d, Y') }}
                            </td>

                            <td>{{ $reservation->number_of_guests }}</td>

                            <td>
                                ₱{{ number_format((float)$reservation->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="badge
                                    @if($reservation->status == 'Pending') bg-warning text-dark
                                    @elseif($reservation->status == 'Confirmed') bg-success
                                    @elseif($reservation->status == 'Cancelled') bg-danger
                                    @else bg-secondary
                                    @endif">

                                    {{ $reservation->status }}

                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('reservations.show', $reservation) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>

                                    <a href="{{ route('reservations.edit', $reservation) }}"
                                       class="btn btn-sm btn-outline-success">
                                        Edit
                                    </a>

                                    <form action="{{ route('reservations.destroy', $reservation) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this reservation?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">
                                No Day Swimming reservations found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $dayReservations->links() }}

    </div>

</div>

<!-- NIGHT SWIMMING -->
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header text-white py-3"
         style="background:#34477d;">

        <h5 class="fw-bold mb-0">
            ☾ Night Swimming Reservations
        </h5>

        <small>Night Swimming Bookings</small>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Booking Code</th>
                        <th>Customer</th>
                        <th>Cottage</th>
                        <th>Date</th>
                        <th>Guests</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($nightReservations as $reservation)

                        <tr>

                            <td>{{ $reservation->reservation_code }}</td>
                            <td>{{ $reservation->guest_name }}</td>
                            <td>{{ $reservation->accommodation }}</td>

                            <td>
                                {{ $reservation->check_in?->format('M d, Y') }}
                            </td>

                            <td>{{ $reservation->number_of_guests }}</td>

                            <td>
                                ₱{{ number_format((float)$reservation->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="badge
                                    @if($reservation->status == 'Pending') bg-warning text-dark
                                    @elseif($reservation->status == 'Confirmed') bg-success
                                    @elseif($reservation->status == 'Cancelled') bg-danger
                                    @else bg-secondary
                                    @endif">

                                    {{ $reservation->status }}

                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('reservations.show', $reservation) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>

                                    <a href="{{ route('reservations.edit', $reservation) }}"
                                       class="btn btn-sm btn-outline-success">
                                        Edit
                                    </a>

                                    <form action="{{ route('reservations.destroy', $reservation) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this reservation?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">
                                No Night Swimming reservations found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $nightReservations->links() }}

    </div>

</div>

@endsection
