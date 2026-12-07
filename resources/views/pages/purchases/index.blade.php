@extends('layouts.app')
@section('title', 'ការទិញទំនិញតាមផ្នែក')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">គ្រប់គ្រងការទិញទំនិញ (Purchases)</h5>
            <button class="btn btn-light btn-sm fw-bold text-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមការទិញ
            </button>
        </div>

        <div class="card-body">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control border-start-0" placeholder="ស្វែងរក Reference ឬ Supplier..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">ស្វែងរក</button>
                    </div>
                </div>
            </form>
            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th>Reference No</th>
                            <th>Supplier</th>
                            <th>ចំនួនទឹកប្រាក់សរុប</th>
                            <th>ថ្ងៃទិញ</th>
                            <th class="text-center" width="160">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $purchases->firstItem() + $loop->index }}
                            </td>
                            <td class="fw-bold text-primary">{{ $item->reference_no }}</td>
                            <td class="fw-bold text-dark">
                                <i class="fas fa-truck text-secondary me-1 fa-sm"></i>{{ $item->supplier->name ?? '-' }}
                            </td>
                            <td>
                                <div class="fw-bold text-success">${{ number_format($item->total_amount, 2) }}</div>
                                <small class="text-danger fw-bold">
                                    {{ number_format($item->total_amount * 4000, 0) }} ៛
                                </small>
                            </td>
                            <td><i class="far fa-calendar-alt me-1 text-muted"></i>{{ \Carbon\Carbon::parse($item->purchase_date)->format('d-M-Y') }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>

                                <button onclick="deletePurchase({{ $item->id }})" class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="{{ route('purchases.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}" data-bs-backdrop="static" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('purchases.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title">កែប្រែព័ត៌មាននៃការទិញ</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                                                <select name="supplier_id" class="form-select" required>
                                                    @foreach($suppliers as $sup)
                                                    <option value="{{ $sup->id }}" {{ $item->supplier_id == $sup->id ? 'selected' : '' }}>
                                                        {{ $sup->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Reference No <span class="text-danger">*</span></label>
                                                <input type="text" name="reference_no" class="form-control" value="{{ $item->reference_no }}" required>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Total Amount ($) <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" name="total_amount" class="form-control" value="{{ $item->total_amount }}" min="0" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Purchase Date <span class="text-danger">*</span></label>
                                                    <input type="date" name="purchase_date" class="form-control" value="{{ $item->purchase_date }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                                            <button type="submit" class="btn btn-warning">រក្សាទុក</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open d-block mb-2 fa-2x text-light"></i>
                                មិនមានទិន្នន័យនៃការទិញឡើយ។ សូមចុចប៊ូតុងខាងលើដើម្បីបន្ថែមថ្មី!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($purchases->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $purchases->firstItem() }} ដល់ {{ $purchases->lastItem() }}
                    ក្នុងចំណោមធាតុសរុប {{ $purchases->total() }} ({{ $purchases->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $purchases->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('purchases.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">បន្ថែមការទិញថ្មី</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើស Supplier --</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Reference No <span class="text-danger">*</span></label>
                        <input type="text" name="reference_no" class="form-control" required placeholder="ឧ. PUR-2026-0001">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Total Amount ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="total_amount" class="form-control" placeholder="0.00" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-primary">រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function deletePurchase(id) {
        Swal.fire({
            title: 'តើអ្នកពិតជាចង់លុបមែនទេ?',
            text: 'រាល់ទិន្នន័យទិញនេះ នឹងត្រូវលុបចេញពីប្រព័ន្ធទាំងស្រុង!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ព្រមលុប',
            cancelButtonText: 'បោះបង់',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection