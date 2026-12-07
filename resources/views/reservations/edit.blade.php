@extends('layouts.app')
@section('title','Edit Reservation')
@section('page-title','Edit Reservation')
@section('content')
<div class="card"><div class="card-body p-4"><div class="mb-3"><span class="text-muted">Booking code:</span> <strong>{{ $reservation->reservation_code }}</strong></div><form method="POST" action="{{ route('reservations.update',$reservation) }}">@csrf @method('PUT') @include('reservations.form')<div class="d-flex gap-2"><button class="btn btn-success">Update Reservation</button><a href="{{ route('reservations.show',$reservation) }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection
