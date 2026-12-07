
@php
    $cottageRates = [
        'Single Shed - ₱400' => 400,
        'Twin Shed - ₱750' => 750,
        'Small Kubo - ₱500' => 500,
        'Medium Kubo - ₱600' => 600,
        'Large Kubo - ₱1,000' => 1000,
    ];

    $selectedCottage = old('accommodation', $reservation->accommodation ?? '');
    $selectedType = old('reservation_type', $reservation->reservation_type ?? 'Day Swimming');
@endphp

<div class="row g-4">

    {{-- Guest Information --}}
    <div class="col-12">
        <h5 class="fw-bold text-success">Guest Information</h5>
        <hr>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Guest Name</label>
        <input type="text"
               name="guest_name"
               class="form-control"
               value="{{ old('guest_name', $reservation->guest_name ?? '') }}"
               placeholder="Enter guest name"
               required>
        @error('guest_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Contact Number</label>
        <input type="text"
               name="contact_number"
               class="form-control"
               value="{{ old('contact_number', $reservation->contact_number ?? '') }}"
               placeholder="Enter contact number"
               required>
        @error('contact_number')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Email Address</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ old('email', $reservation->email ?? '') }}"
               placeholder="Enter email address">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Reservation Details --}}
    <div class="col-12 mt-4">
        <h5 class="fw-bold text-success">Reservation Details</h5>
        <hr>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Reservation Type</label>
        <select name="reservation_type"
                id="reservation_type"
                class="form-select"
                required>
            <option value="Day Swimming" @selected($selectedType == 'Day Swimming')>
                Day Swimming
            </option>
            <option value="Night Swimming" @selected($selectedType == 'Night Swimming')>
                Night Swimming
            </option>
        </select>
        @error('reservation_type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Date of Visit</label>
        <input type="date"
               name="check_in"
               class="form-control"
               value="{{ old('check_in', isset($reservation->check_in) ? $reservation->check_in->format('Y-m-d') : '') }}"
               required>
        @error('check_in')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Select Cottage</label>
        <select name="accommodation"
                id="accommodation"
                class="form-select"
                required>
            <option value="">Choose a cottage</option>

            @foreach($cottageRates as $cottage => $price)
                <option value="{{ $cottage }}"
                        data-price="{{ $price }}"
                        @selected($selectedCottage == $cottage)>
                    {{ $cottage }}
                </option>
            @endforeach
        </select>
        @error('accommodation')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>



    <div class="col-md-6">
        <label class="form-label fw-semibold">Cottage Price</label>
        <div class="input-group">
            <span class="input-group-text">₱</span>
            <input type="number"
                   name="total_amount"
                   id="total_amount"
                   class="form-control"
                   value="{{ old('total_amount', $reservation->total_amount ?? 0) }}"
                   min="0"
                   step="0.01"
                   readonly
                   required>
        </div>
        <small class="text-muted">Cottage price only. Entrance fees are separate.</small>
        @error('total_amount')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Entrance Fee Information --}}
    <div class="col-12">
        <div id="dayFees" class="alert alert-success mb-2">
            <h6 class="fw-bold">Day Swimming Entrance Fees</h6>
            <p class="mb-1">Adult: ₱100</p>
            <p class="mb-1">4½ ft. and below: ₱80</p>
            <p class="mb-0">Senior/PWD: ₱80</p>
            <hr>
            <strong>Schedule: 8:00 AM – 5:00 PM</strong>
        </div>

        <div id="nightFees" class="alert alert-primary mb-2">
            <h6 class="fw-bold">Night Swimming Entrance Fees</h6>
            <p class="mb-1">Adult: ₱130</p>
            <p class="mb-1">4½ ft. and below: ₱100</p>
            <p class="mb-0">Senior/PWD: ₱100</p>
            <hr>
            <strong>Night Swimming</strong>
        </div>

        <small class="text-muted">
            Entrance fees are not included in the cottage price.
        </small>
    </div>

    

    {{-- Reservation Status --}}
    <div class="col-12 mt-4">
        <h5 class="fw-bold text-success">Reservation Status</h5>
        <hr>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select" required>
            @foreach(['Pending', 'Confirmed', 'Cancelled', 'Completed'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $reservation->status ?? 'Pending') == $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Additional Notes</label>
        <textarea name="notes"
                  class="form-control"
                  rows="3"
                  placeholder="Enter additional notes (optional)">{{ old('notes', $reservation->notes ?? '') }}</textarea>
        @error('notes')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cottageSelect = document.getElementById('accommodation');
    const totalAmount = document.getElementById('total_amount');
    const reservationType = document.getElementById('reservation_type');
    const dayFees = document.getElementById('dayFees');
    const nightFees = document.getElementById('nightFees');

    function updateCottagePrice() {
        const selectedOption = cottageSelect.options[cottageSelect.selectedIndex];
        const price = selectedOption ? selectedOption.dataset.price : '';

        if (price !== undefined && price !== '') {
            totalAmount.value = Number(price).toFixed(2);
        } else {
            totalAmount.value = '0.00';
        }
    }

    function updateEntranceFees() {
        if (reservationType.value === 'Day Swimming') {
            dayFees.style.display = 'block';
            nightFees.style.display = 'none';
        } else {
            dayFees.style.display = 'none';
            nightFees.style.display = 'block';
        }
    }

    cottageSelect.addEventListener('change', updateCottagePrice);
    reservationType.addEventListener('change', updateEntranceFees);

    updateCottagePrice();
    updateEntranceFees();
});
</script>
