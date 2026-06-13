@extends('layouts.app')
@section('title', 'ការកំណត់ប្រព័ន្ធ')
@section('content')

<div class="container-fluid">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">ការកំណត់ប្រព័ន្ធ (System Settings)</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-1"></i> <strong>មានបញ្ហាក្នុងការរក្សាទុក៖</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <form action="{{ route('settings.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-dark">ឈ្មោះហាង / ក្រុមហ៊ុន <span class="text-danger">*</span></label>
                        <input type="text"
                            name="shop_name"
                            class="form-control"
                            value="{{ old('shop_name', $settings['shop_name'] ?? '') }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-dark">លេខទូរស័ព្ទ <span class="text-danger">*</span></label>
                        <input type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $settings['phone'] ?? '') }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-dark">អ៊ីមែល</label>
                        <input type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $settings['email'] ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-dark">អាសយដ្ឋាន</label>
                        <input type="text"
                            name="address"
                            class="form-control"
                            value="{{ old('address', $settings['address'] ?? '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold text-primary">អាត្រាប្តូរប្រាក់ (Exchange Rate 1$)</label>
                        <div class="input-group">
                            <input type="number"
                                name="exchange_rate"
                                class="form-control fw-bold text-primary"
                                value="{{ old('exchange_rate', $settings['exchange_rate'] ?? 4100) }}"
                                min="0"
                                step="1"
                                required>
                            <span class="input-group-text bg-light fw-bold">៛</span>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold text-dark">កូដខាងមុខវិក្កយបត្រ (Invoice Prefix)</label>
                        <input type="text"
                            name="invoice_prefix"
                            class="form-control text-uppercase"
                            value="{{ old('invoice_prefix', $settings['invoice_prefix'] ?? 'INV') }}"
                            required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold text-danger">ចំនួនជូនដំណឹងពេលអស់ស្តុក (Alert Stock)</label>
                        <div class="input-group">
                            <input type="number"
                                name="alert_stock"
                                class="form-control fw-bold text-danger"
                                value="{{ old('alert_stock', $settings['alert_stock'] ?? 5) }}"
                                min="0"
                                required>
                            <span class="input-group-text bg-light">ភីស (Pcs)</span>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-start">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        រក្សាទុកការកំណត់
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection