@extends('layouts.app')
@section('title', 'ផ្ទាំងគ្រប់គ្រង')
@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold text-dark">ផ្ទាំងគ្រប់គ្រង</h4>
        <p class="text-muted">សួស្តី, {{ Auth::user()->name }}! នេះគឺជាសេចក្តីសង្ខេបសម្រាប់ថ្ងៃនេះ។</p>
    </div>

    {{-- ១. ស្ថិតិសំខាន់ៗ (បង្ហាញតាម Role) --}}
    <div class="row g-3 mb-4">
        @if(in_array(Auth::user()->role_id, [1, 2]))
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card p-3 border-0 shadow-sm bg-primary text-white h-100">
                <small class="text-uppercase fw-bold opacity-75">ចំណូលថ្ងៃនេះ</small>
                <h3 class="fw-bold mb-0">${{ number_format($todaySales, 2) }}</h3>
                <small class="fw-semibold opacity-90">{{ number_format($todaySales * $exchangeRate) }} ៛</small>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card p-3 border-0 shadow-sm bg-success text-white h-100">
                <small class="text-uppercase fw-bold opacity-75">ចំនួនវិក្កយបត្រ</small>
                <h3 class="fw-bold mb-0">{{ number_format($todayInvoices) }}</h3>
            </div>
        </div>
        @endif

        @if(in_array(Auth::user()->role_id, [1, 3]))
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card p-3 border-0 shadow-sm bg-warning text-dark h-100">
                <small class="text-uppercase fw-bold text-muted">ទំនិញជិតអស់ស្ដុក</small>
                <h3 class="fw-bold text-danger mb-0">{{ number_format($lowStock) }}</h3>
            </div>
        </div>
        @endif

        @if(Auth::user()->role_id == 1)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card p-3 border-0 shadow-sm bg-info text-white h-100">
                <small class="text-uppercase fw-bold opacity-75">សរុបអ្នកប្រើប្រាស់/អតិថិជន</small>
                <h3 class="fw-bold mb-0">{{ $totalUsers }} / {{ $totalCustomers }}</h3>
            </div>
        </div>
        @endif
    </div>

    {{-- ២. ក្រាហ្វលក់ --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-primary"></i> របាយការណ៍ចំណូល ៧ថ្ងៃចុងក្រោយ</h6>
            <canvas id="salesChart" height="80"></canvas>
        </div>

    </div>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-primary"></i> របាយការណ៍ចំណូល ៧ថ្ងៃចុងក្រោយ</h6>
            {{-- បន្ថែម div wrapper នេះដើម្បីជួយឱ្យ Chart មិនបាត់រូប --}}
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    {{-- ៣. ផ្នែក Inventory និងការលក់ (សម្រាប់ Admin និង Stock) --}}
    @if(in_array(Auth::user()->role_id, [1, 3]))
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0">
                <h6 class="text-uppercase text-muted fw-bold">Inventory Summary</h6>
                <div class="d-flex justify-content-between mt-3">
                    <span>STOCK IN HAND</span> <strong>{{ number_format($qtyInHand) }}</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>TO BE RECEIVED</span> <strong>{{ number_format($qtyToReceive) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4 shadow-sm border-0">
                <h6 class="text-uppercase text-muted fw-bold">ទំនិញលក់ដាច់បំផុត</h6>
                <div class="d-flex gap-3 mt-3">
                    @foreach($topItems as $item)
                    <div class="text-center p-2">
                        <img src="{{ asset('uploads/products/'.$item->product->image) }}" width="50" class="mb-2">
                        <p class="small mb-0">{{ $item->product->name }}</p>
                        <small class="fw-bold text-primary">{{ $item->total_sold }} pcs</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ៤. តារាងលក់ថ្មីៗ --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 fw-bold">ការលក់ថ្មីៗ</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">វិក្កយបត្រ</th>
                        <th class="text-end">សរុប ($)</th>
                        <th class="text-end">សរុប (រៀល)</th>
                        <th class="text-center">ពេលវេលា</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                    <tr>
                        <td class="ps-4"><span class="badge bg-secondary">{{ $sale->invoice_no }}</span></td>
                        <td class="text-end fw-bold">${{ number_format($sale->total_amount, 2) }}</td>
                        <td class="text-end text-success fw-bold">{{ number_format($sale->total_amount * $exchangeRate) }} ៛</td>
                        <td class="text-center text-muted">{{ $sale->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-3">មិនមានទិន្នន័យ</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {
                    !!json_encode($chartLabels) !!
                },
                datasets: [{
                    label: 'ចំណូល ($)',
                    data: {
                        !!json_encode($chartValues) !!
                    },
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });
</script>
@endsection