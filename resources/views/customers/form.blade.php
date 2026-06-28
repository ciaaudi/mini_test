<div class="row g-3">
    <div class="col-md-6">
        <label for="customer_code" class="form-label required">Customer Code</label>
        <input type="text" name="customer_code" id="customer_code" class="form-control @error('customer_code') is-invalid @enderror" value="{{ old('customer_code', $customer->customer_code) }}" required>
        @error('customer_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="customer_name" class="form-label required">Customer Name</label>
        <input type="text" name="customer_name" id="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', $customer->customer_name) }}" required>
        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="full_address" class="form-label required">Full Address</label>
        <textarea name="full_address" id="full_address" rows="3" class="form-control @error('full_address') is-invalid @enderror" required>{{ old('full_address', $customer->full_address) }}</textarea>
        @error('full_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="province" class="form-label required">Province</label>
        <input type="text" name="province" id="province" class="form-control @error('province') is-invalid @enderror" value="{{ old('province', $customer->province) }}" required>
        @error('province') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="city" class="form-label required">City</label>
        <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $customer->city) }}" required>
        @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="district" class="form-label required">District</label>
        <input type="text" name="district" id="district" class="form-control @error('district') is-invalid @enderror" value="{{ old('district', $customer->district) }}" required>
        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="village" class="form-label required">Village</label>
        <input type="text" name="village" id="village" class="form-control @error('village') is-invalid @enderror" value="{{ old('village', $customer->village) }}" required>
        @error('village') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="postal_code" class="form-label required">Postal Code</label>
        <input type="text" name="postal_code" id="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code', $customer->postal_code) }}" required>
        @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Save Customer
    </button>
</div>
