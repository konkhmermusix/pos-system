@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- ១. ផ្នែកស្ថិតិសង្ខេប (Dashboard Cards) ដាក់នៅខាងលើ --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow border-0 rounded-3 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small mb-2">ចំនួនការលក់</h6>
                            <h2 class="mb-0 fw-bold text-primary">{{ number_format($totalSales ?? 0) }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 rounded-3 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small mb-2">ចំណូលសរុប (រៀល)</h6>
                            <h2 class="mb-0 fw-bold text-success">{{ number_format($totalRevenue ?? 0) }} ៛</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-success">
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 rounded-3 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small mb-2">ផលិតផលក្នុងស្តុក</h6>
                            <h2 class="mb-0 fw-bold text-info">{{ number_format($totalProducts ?? 0) }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-3 text-info">
                            <i class="fas fa-box fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 rounded-3 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small mb-2">អតិថិជនសរុប</h6>
                            <h2 class="mb-0 fw-bold text-warning">{{ number_format($totalCustomers ?? 0) }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3 text-warning">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ២. ផ្នែកតារាងរបាយការណ៍លម្អិត (Sales Table) ដាក់នៅខាងក្រោម --}}
    <div class="card shadow border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
            <h5 class="mb-0">របាយការណ៍លម្អិតនៃការលក់</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Invoice</th>
                            <th>សរុប</th>
                            <th>បញ្ចុះតម្លៃ</th>
                            <th>បង់ប្រាក់</th>
                            <th>ប្រាក់អាប់</th>
                            <th>កាលបរិច្ឆេទ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $item)
                        <tr>
                            <td class="text-center fw-semibold">#{{ $item->id }}</td>
                            <td class="text-center">
                                <a href="{{ route('invoices.show', $item->id) }}" class="text-decoration-none">
                                    <span class="badge bg-primary px-3 py-2 fw-bold">
                                        {{ $item->invoice_no }}
                                    </span>
                                </a>
                            </td>
                            <td class="text-end fw-bold text-dark">
                                {{ number_format($item->total_amount * $exchangeRate) }} ៛
                            </td>
                            <td class="text-end text-danger fw-semibold">
                                @if($item->discount_amount > 0)
                                -{{ number_format($item->discount_amount * $exchangeRate) }} ៛
                                @else
                                0 ៛
                                @endif
                            </td>
                            <td class="text-end text-success fw-bold">
                                {{ number_format($item->received_amount * $exchangeRate) }} ៛
                            </td>
                            <td class="text-end text-warning fw-bold">
                                {{ number_format($item->change_amount * $exchangeRate) }} ៛
                            </td>
                            <td class="text-center text-muted">
                                {{ $item->created_at->format('d-m-Y H:i') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-2x mb-2 d-block text-secondary"></i>
                                មិនមានទិន្នន័យលក់ក្នុងប្រព័ន្ធឡើយ
                            </td>
                        </tr>
                        @endempty
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($sales->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $sales->firstItem() }} ដល់ {{ $sales->lastItem() }}
                    ក្នុងចំណោមធាតុសរុប {{ $sales->total() }} ({{ $sales->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $sales->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection