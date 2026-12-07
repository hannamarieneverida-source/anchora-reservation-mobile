@extends('layouts.app')

@section('title', 'Anchora Resort Gallery')
@section('page-title', 'Resort Gallery')

@section('content')

<div class="container-fluid">

    {{-- RESORT LOGO --}}
    <div class="text-center mb-4">
        <img src="{{ asset('images/logo.webp') }}"
             style="width:150px;height:150px;object-fit:contain;"
             alt="Anchora Resort Logo">

        <h3 class="fw-bold mt-2">Anchora Resort</h3>
        <p class="text-muted">Relax, enjoy, and explore our resort</p>
    </div>

    {{-- SWIMMING POOL --}}
    <div class="card p-3 mb-4">
        <h5 class="fw-bold mb-3">🏊 Swimming Pool</h5>

        <img src="{{ asset('images/pool.webp') }}"
             class="img-fluid rounded gallery-image pool-image"
             alt="Anchora Resort Swimming Pool"
             onclick="showImage(this.src)">
    </div>

    {{-- COTTAGES --}}
    <h5 class="fw-bold mb-3">🏡 Available Cottages</h5>

    <div class="row g-4">

        @php
            $cottages = [
                ['price' => 400, 'image' => 'cottage-400.webp'],
                ['price' => 500, 'image' => 'cottage-500.webp'],
                ['price' => 600, 'image' => 'cottage-600.webp'],
                ['price' => 750, 'image' => 'cottage-750.webp'],
                ['price' => 1000, 'image' => 'cottage-1000.webp'],
            ];
        @endphp

        @foreach($cottages as $cottage)

            <div class="col-md-6 col-lg-4">

                <div class="card cottage-card h-100 overflow-hidden">

                    <img src="{{ asset('images/' . $cottage['image']) }}"
                         class="gallery-image"
                         alt="Anchora Resort Cottage ₱{{ $cottage['price'] }}"
                         onclick="showImage(this.src)">

                    <div class="card-body text-center">

                        <h4 class="fw-bold text-success">
                            ₱{{ number_format($cottage['price']) }}
                        </h4>

                        <p class="text-muted mb-0">
                            Cottage Rental
                        </p>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

{{-- IMAGE MODAL --}}
<div class="modal fade" id="galleryModal" tabindex="-1">

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content bg-dark">

            <div class="modal-header border-0">
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body text-center">

                <img id="modalImage"
                     class="img-fluid rounded"
                     style="max-height:85vh;">

            </div>

        </div>

    </div>

</div>

{{-- DESIGN --}}
<style>

    .gallery-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .gallery-image:hover {
        transform: scale(1.02);
    }

    .pool-image {
        height: 450px;
    }

    .cottage-card {
        transition: 0.3s ease;
    }

    .cottage-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px #00000015;
    }

    @media(max-width:767px) {
        .pool-image {
            height: 250px;
        }

        .gallery-image {
            height: 220px;
        }
    }

</style>

{{-- IMAGE VIEWER --}}
<script>

    function showImage(src) {

        document.getElementById('modalImage').src = src;

        const modal = new bootstrap.Modal(
            document.getElementById('galleryModal')
        );

        modal.show();
    }

</script>

@endsection