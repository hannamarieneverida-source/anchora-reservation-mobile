@extends('layouts.app')
@section('title','Create Reservation')
@section('page-title','New Reservation')
@section('content')
<div class="card"><div class="card-body p-4"><form method="POST" action="{{ route('reservations.store') }}">@csrf @include('reservations.form')<div class="d-flex gap-2"><button class="btn btn-success">Save Reservation</button><a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">Cancel</a></div></form></div></div>
@endsection
