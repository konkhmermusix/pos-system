@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- ប៊ូតុងត្រឡប់ក្រោយ និងបោះពុម្ព (លាក់ពេល Print) --}}
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <a href="{{ url()->previous() }}" class="btn btn-light border rounded-3 px-3 shadow-sm text-secondary">
            ត្រឡប់ក្រោយ
        </a>
        <button onclick="window.print()" class="btn btn-success rounded-3 px-4 shadow-sm fw-bold">
            បោះពុម្ពវិក្កយបត្រ
        </button>
    </div>

    {{-- ផ្ទាំងសន្លឹកវិក្កយបត្រ --}}
    <div class="card border-0 shadow-sm rounded-4 invoice-print-area overflow-hidden">
        {{-- បន្ទាត់ពណ៌លម្អខាងលើបង្កើនសម្រស់ --}}
        <div class="bg-success" style="height: 6px;"></div>

        <div class="card-body p-5">
            {{-- ក្បាលវិក្កយបត្រ (Invoice Header) --}}
            <div class="row align-items-center mb-4">
                <div class="col-7">
                    <h2 class="fw-bold text-success mb-1 tracking-wide">{{ $shopName }}</h2>
                    <p class="text-muted small mb-0 lh-base">
                        <i class="fas fa-map-marker-alt me-1 text-secondary"></i> អាសយដ្ឋាន៖ {{ $shopAddress }}<br>
                        <i class="fas fa-phone-alt me-1 text-secondary"></i> លេខទូរស័ព្ទ៖ {{ $shopPhone }}
                    </p>
                </div>
                <div class="col-5 text-end">
                    <h3 class="fw-black text-uppercase text-dark mb-1" style="letter-spacing: 1px;">វិក្កយបត្រ</h3>
                    <div class="text-muted small mb-2">លេខរៀងវិក្កយបត្រ</div>
                    <span class="badge bg-dark bg-gradient px-3 py-2 fs-6 rounded-2 font-monospace">
                        {{ $sale->invoice_no }}
                    </span>
                </div>
            </div>

            <div class="border-top border-light my-4"></div>

            {{-- ព័ត៌មានអតិថិជន និងកាលបរិច្ឆេទ --}}
            <div class="row mb-4 bg-light p-3 rounded-3 g-3 mx-0">
                <div class="col-6 border-end border-2 border-white">
                    <h6 class="text-muted text-uppercase fw-bold small mb-2"><i class="fas fa-user me-1 text-secondary"></i> ព័ត៌មានអតិថិជន</h6>
                    <p class="mb-1 fw-bold text-dark fs-6">{{ $sale->customer->name ?? 'អតិថិជនទូទៅ' }}</p>
                    <p class="text-muted small mb-0"><i class="fas fa-phone fa-sm me-1 opacity-50"></i> លេខទូរស័ព្ទ៖ {{ $sale->customer->phone ?? 'N/A' }}</p>
                </div>
                <div class="col-6 ps-4">
                    <h6 class="text-muted text-uppercase fw-bold small mb-2"><i class="far fa-calendar-alt me-1 text-secondary"></i> ព័ត៌មានវិក្កយបត្រ</h6>
                    <p class="mb-1 small text-dark"><strong>កាលបរិច្ឆេទលក់៖</strong> {{ $sale->created_at->format('d-m-Y H:i') }}</p>
                    <p class="mb-1 small text-dark"><strong>អ្នកគិតប្រាក់៖</strong> {{ Auth::user()->name }}</p>
                    <p class="mb-0 small text-dark">
                        <strong>ទម្រង់ទូទាត់៖</strong>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1 small rounded">
                            {{ $sale->payment_method ?? 'សាច់ប្រាក់ (Cash)' }}
                        </span>
                    </p>
                </div>
            </div>

            {{-- តារាងទំនិញលម្អិត --}}
            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle border-light">
                    <thead class="table-dark bg-gradient text-center small fw-bold">
                        <tr>
                            <th style="width: 60px;" class="py-3">#</th>
                            <th class="text-start py-3">ឈ្មោះទំនិញ (Product Name)</th>
                            <th style="width: 150px;" class="text-end py-3">តម្លៃរាយ (Unit Price)</th>
                            <th style="width: 100px;" class="py-3">ចំនួន (Qty)</th>
                            <th style="width: 160px;" class="text-end py-3">សរុប (USD)</th>
                            <th style="width: 180px;" class="text-end py-3 pe-4">សរុប (រៀល)</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($sale->saleItems as $index => $item)
                        <tr>
                            <td class="text-center fw-semibold text-secondary py-3">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark py-3">
                                {{ $item->product->name ?? 'ផលិតផលមិនស្គាល់' }}
                                @if(isset($item->product->code))
                                <small class="text-muted d-block fw-normal font-monospace mt-1">Code: {{ $item->product->code }}</small>
                                @endif
                            </td>
                            <td class="text-end font-monospace text-secondary py-3">$ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-center fw-black text-dark py-3">{{ $item->qty }}</td>
                            <td class="text-end font-monospace fw-bold text-dark py-3">$ {{ number_format($item->subtotal, 2) }}</td>
                            <td class="text-end font-monospace fw-bold text-success py-3 pe-4">{{ number_format($item->subtotal * $exchangeRate) }} ៛</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open d-block fa-2x mb-2 opacity-50"></i>
                                គ្មានព័ត៌មានលម្អិតនៃទំនិញឡើយ
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ផ្នែកសរុបលុយ (Invoice Summary) --}}
            <div class="row justify-content-end g-3">
                <div class="col-md-5">
                    <div class="p-3 rounded-3 bg-light bg-opacity-50 border border-light-subtle shadow-sm">
                        <table class="table table-sm table-borderless mb-0 align-middle">
                            <tr>
                                <td class="text-muted py-2">សរុបដើម (Subtotal):</td>
                                <td class="text-end fw-semibold text-dark font-monospace py-2">$ {{ number_format($sale->total_amount + $sale->discount_amount, 2) }}</td>
                            </tr>
                            @if($sale->discount_amount > 0)
                            <tr>
                                <td class="text-danger py-2">បញ្ចុះតម្លៃ (Discount):</td>
                                <td class="text-end fw-bold text-danger font-monospace py-2">-$ {{ number_format($sale->discount_amount, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="border-top border-light-subtle">
                                <td class="fw-bold text-dark fs-5 py-2">ទឹកប្រាក់សរុប ($):</td>
                                <td class="text-end fw-black text-primary fs-5 font-monospace py-2">$ {{ number_format($sale->total_amount, 2) }}</td>
                            </tr>
                            <tr class="bg-success bg-opacity-10 rounded">
                                <td class="fw-bold text-success fs-5 py-2 ps-2 rounded-start">ទឹកប្រាក់សរុប (៛):</td>
                                <td class="text-end fw-black text-success fs-5 font-monospace py-2 pe-2 rounded-end">{{ number_format($sale->total_amount * $exchangeRate) }} ៛</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ជើងក្រោមវិក្កយបត្រ --}}
            <div class="mt-5 pt-4 border-top border-light text-center text-muted small">
                <p class="mb-1 fw-semibold text-secondary">សូមអរគុណចំពោះការគាំទ្រ និងការជាវទំនិញពីហាងយើងខ្ញុំ!</p>
                <p class="text-muted opacity-75 small">សូមពិនិត្យទំនិញ និងទទួលប្រាក់អាប់ឱ្យបានត្រឹមត្រូវ មុននឹងចាកចេញពីហាង។</p>
            </div>
        </div>
    </div>
</div>

{{-- Style សម្រាប់គ្រប់គ្រងការ Print សន្លឹកវិក្កយបត្រឱ្យល្អឥតខ្ចោះ --}}
<style>
    .fw-black {
        font-weight: 900;
    }

    .tracking-wide {
        letter-spacing: 0.5px;
    }

    @media print {
        body {
            background: #fff !important;
            color: #000 !important;
        }

        /* លាក់ប៊ូតុង និងផ្នែកដែលមិនពាក់ព័ន្ធ */
        .d-print-none,
        .sidebar,
        .navbar,
        .main-header,
        .main-footer,
        .btn {
            display: none !important;
        }

        /* ពង្រីកផ្ទៃឱ្យពេញសន្លឹកកាត់កែង */
        .container {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .invoice-print-area {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .card-body {
            padding: 20px !important;
        }

        /* រក្សាពណ៌អត្ថបទបៃតង និងក្រហមពេលព្រីន */
        .text-success {
            color: #198754 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .text-primary {
            color: #0d6efd !important;
        }

        .bg-light {
            background-color: #f8f9fa !important;
        }

        /* ការពារកុំឱ្យដាច់តារាង ឬអត្ថបទពេលធ្លាក់ចូលទំព័រទី២ */
        tr {
            page-break-inside: avoid !important;
        }
    }
</style>
@endsection