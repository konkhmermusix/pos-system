@extends('layouts.app')
@section('title', 'ផលិតផល')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">គ្រប់គ្រងផលិតផល</h4>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមផលិតផលថ្មី
            </button>
        </div>

        <div class="card-body">
            <form method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="ស្វែងរកឈ្មោះ / ប្រភេទ / បាកូដ ..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">ស្វែងរក</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ល.រ</th>
                            <th>ID</th>
                            <th>រូបភាព</th>
                            <th class="text-start">ឈ្មោះ</th>
                            <th>បាកូដ</th>
                            <th>ប្រភេទ</th>
                            <th>តម្លៃដើម</th>
                            <th>តម្លៃលក់</th>
                            <th>ស្តុក</th>
                            <th>ស្ថានភាព</th>
                            <th width="160">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $item)
                        <tr>
                            <td class="text-center fw-semibold">
                                {{ $products->firstItem() + $loop->index }}
                            </td>
                            <td class="text-center text-muted">
                                #{{ $item->id }}
                            </td>
                            <td class="text-center">
                                @if($item->image)
                                <img src="{{ asset('uploads/products/'.$item->image) }}"
                                    class="rounded-circle border"
                                    width="45" height="45"
                                    style="object-fit: cover;">
                                @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                    style="width:45px;height:45px;">
                                    <small class="text-muted">No</small>
                                </div>
                                @endif
                            </td>
                            <td class="fw-semibold text-start">
                                {{ $item->name }}
                            </td>
                            <td class="text-muted text-center">
                                {{ $item->barcode }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">
                                    {{ $item->category->name ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-danger">
                                    ${{ number_format($item->cost_price, 2) }}
                                </div>
                                <small class="text-muted">
                                    {{ number_format(round($item->cost_price * 4100), 0) }} ៛
                                </small>
                            </td>
                            <td>
                                <div class="fw-semibold text-success">
                                    ${{ number_format($item->selling_price, 2) }}
                                </div>
                                <small class="text-muted">
                                    {{ number_format(round($item->selling_price * 4100), 0) }} ៛
                                </small>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold {{ $item->stock_qty <= $item->alert_qty ? 'text-danger' : '' }}">
                                    {{ $item->stock_qty }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($item->status == 'active')
                                <span class="badge bg-success px-3 py-2">សកម្ម</span>
                                @else
                                <span class="badge bg-danger px-3 py-2">អសកម្ម</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>

                                @if(Auth::user()->role_id != 2)
                                <button onclick="deleteProduct({{ $item->id }})"
                                    class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}"
                                    action="{{ route('products.destroy', $item->id) }}"
                                    method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                @endif
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form action="{{ route('products.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title fw-bold">កែប្រែផលិតផល</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-start">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">ប្រភេទ</label>
                                                    <select name="category_id" class="form-control">
                                                        <option value="">-- ជ្រើសរើស --</option>
                                                        @foreach($categories as $cat)
                                                        <option value="{{ $cat->id }}"
                                                            {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                                                            {{ $cat->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">បាកូដ</label>
                                                    <input type="text" name="barcode" class="form-control" value="{{ $item->barcode }}">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">ឈ្មោះផលិតផល</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label class="form-label fw-semibold">តម្លៃដើម ($)</label>
                                                    <input type="number" step="0.01" min="0" name="cost_price" class="form-control" value="{{ $item->cost_price }}" required>
                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label class="form-label fw-semibold">តម្លៃលក់ ($)</label>
                                                    <input type="number" step="0.01" min="0" name="selling_price" class="form-control" value="{{ $item->selling_price }}" required>
                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label class="form-label fw-semibold">ស្តុក</label>
                                                    <input type="number" min="0" name="stock_qty" class="form-control" value="{{ $item->stock_qty }}" required>
                                                </div>

                                                <div class="col-md-3 mb-3">
                                                    <label class="form-label fw-semibold">បរិមាណ​ជិតអស់ស្ដុក</label>
                                                    <input type="number" min="0" name="alert_qty" class="form-control" value="{{ $item->alert_qty }}" required>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">រូបភាព</label>
                                                    <input type="file" name="image" class="form-control" accept="image/*">
                                                    @if($item->image)
                                                    <img src="{{ asset('uploads/products/'.$item->image) }}" width="60" class="mt-2 rounded border">
                                                    @endif
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">ស្ថានភាព</label>
                                                    <select name="status" class="form-control">
                                                        <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>សកម្ម</option>
                                                        <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>អសកម្ម</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                                            <button type="submit" class="btn btn-warning fw-bold">រក្សាទុកការកែប្រែ</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                មិនមានទិន្នន័យផលិតផល
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted">
                    បង្ហាញពីទី {{ $products->firstItem() ?? 0 }} ដល់ {{ $products->lastItem() ?? 0 }}
                    ក្នុងចំណោមធាតុសរុប {{ $products->total() }} ({{ $products->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="fw-bold">បន្ថែមផលិតផលថ្មី</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ប្រភេទ</label>
                            <select name="category_id" class="form-control">
                                <option value="">-- ជ្រើសរើស --</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Barcode</label>
                            <input type="text" name="barcode" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ឈ្មោះផលិតផល</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">តម្លៃដើម ($)</label>
                            <input type="number" step="0.01" min="0" name="cost_price" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">តម្លៃលក់ ($)</label>
                            <input type="number" step="0.01" min="0" name="selling_price" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">ស្តុក</label>
                            <input type="number" min="0" name="stock_qty" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">បរិមាណ​ជិតអស់ស្ដុក</label>
                            <input type="number" min="0" name="alert_qty" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">រូបភាព</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ស្ថានភាព</label>
                            <select name="status" class="form-control">
                                <option value="active">សកម្ម</option>
                                <option value="inactive">អសកម្ម</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                    <button type="submit" class="btn btn-success fw-bold">រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function deleteProduct(id) {
        Swal.fire({
            title: 'លុបទិន្នន័យ?',
            text: 'មិនអាចត្រឡប់វិញបានទេ!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'លុប',
            cancelButtonText: 'បោះបង់',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection