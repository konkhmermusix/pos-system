@extends('layouts.app')
@section('title', 'ការទិញទំនិញចូល')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">គ្រប់គ្រងការទិញទំនិញចូលថ្មី</h5>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមការទិញចូលថ្មី
            </button>
        </div>

        <div class="card-body">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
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

                            <input type="text" name="search" class="form-control border-start-0" placeholder="ស្វែងរកលេខកូដទិញ ឬឈ្មោះផលិតផល..." value="{{ request('search') }}">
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
                            <th class="text-center" width="80">ID</th>
                            <th>លេខកូដទិញ (Purchase)</th>
                            <th>ផលិតផល</th>
                            <th class="text-center" width="100">បរិមាណ</th>
                            <th>តម្លៃដើម</th>
                            <th>សរុបរង (Subtotal)</th>
                            <th class="text-center" width="160">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $items->firstItem() + $loop->index }}
                            </td>
                            <td class="text-center text-secondary">#{{ $item->id }}</td>
                            <td class="fw-bold text-primary">{{ $item->purchase->reference_no ?? '-' }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->product->name ?? '-' }}</div>
                                @if(isset($item->purchase->supplier))
                                <small class="text-muted"><i class="fas fa-truck fa-sm"></i> {{ $item->purchase->supplier->name }}</small>
                                @endif
                            </td>
                            <td class="text-center fw-bold text-info bg-light">
                                {{ number_format($item->qty) }}
                            </td>
                            <td class="fw-bold">${{ number_format($item->cost_price, 2) }}</td>
                            <td>
                                <div class="fw-bold text-success">${{ number_format($item->subtotal, 2) }}</div>
                                <small class="text-danger fw-bold">
                                    {{ number_format($item->subtotal * 4000, 0) }} ៛
                                </small>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>
                                <button onclick="deleteItem({{ $item->id }})" class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="{{ route('purchase-items.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}" data-bs-backdrop="static" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('purchase-items.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title">កែប្រែទិន្នន័យទិញចូល</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">យោងលើការទិញ (Purchase Reference) <span class="text-danger">*</span></label>
                                                <select name="purchase_id" class="form-select" required>
                                                    @foreach($purchases as $p)
                                                    <option value="{{ $p->id }}" {{ $item->purchase_id == $p->id ? 'selected' : '' }}>
                                                        {{ $p->reference_no }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">ជ្រើសរើសផលិតផល <span class="text-danger">*</span></label>
                                                <select name="product_id" class="form-select" required>
                                                    @foreach($products as $pr)
                                                    <option value="{{ $pr->id }}" {{ $item->product_id == $pr->id ? 'selected' : '' }}>
                                                        {{ $pr->name }} (ស្តុកបច្ចុប្បន្ន: {{ $pr->stock_qty }})
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">បរិមាណទិញចូល (Qty) <span class="text-danger">*</span></label>
                                                    <input type="number" name="qty" class="form-control" value="{{ $item->qty }}" min="1" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">តម្លៃដើម ($) <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" name="cost_price" class="form-control" value="{{ $item->cost_price }}" min="0" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                                            <button type="submit" class="btn btn-warning">រក្សាទុកការផ្លាស់ប្តូរ</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open d-block mb-2 fa-2x text-light"></i>
                                មិនមានទិន្នន័យទិញទំនិញចូលឡើយ។ សូមចុចប៊ូតុងខាងលើដើម្បីបន្ថែម!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $items->firstItem() }} ដល់ {{ $items->lastItem() }}
                    ក្នុងចំណោមធាតុសរុប {{ $items->total() }} ({{ $items->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $items->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('purchase-items.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">បន្ថែមការទិញទំនិញចូលថ្មី</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">យោងលើការទិញ (Purchase Reference) <span class="text-danger">*</span></label>
                        <select name="purchase_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសការទិញ --</option>
                            @foreach($purchases as $p)
                            <option value="{{ $p->id }}">{{ $p->reference_no }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ជ្រើសរើសផលិតផល <span class="text-danger">*</span></label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសផលិតផល --</option>
                            @foreach($products as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->name }} (ស្តុក: {{ $pr->stock_qty }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">បរិមាណ (Qty) <span class="text-danger">*</span></label>
                            <input type="number" name="qty" class="form-control" placeholder="ឧ. 10" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">តម្លៃដើម ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="cost_price" class="form-control" placeholder="ឧ. 5.50" min="0" required>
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
    function deleteItem(id) {
        Swal.fire({
            title: 'តើអ្នកពិតជាចង់លុបមែនទេ?',
            text: 'ទិន្នន័យទិញចូលនេះនឹងត្រូវលុប ហើយចំនួនស្តុកក៏នឹងត្រូវដកថយវិញដែរ!',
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