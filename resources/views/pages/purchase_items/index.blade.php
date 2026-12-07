@extends('layouts.app')
@section('title', 'ការទិញទំនិញចូលថ្មី')
@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <!-- Header -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">គ្រប់គ្រងការទិញទំនិញចូលថ្មី</h4>

            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមការទិញទំនិញចូលថ្មី
            </button>
        </div>

        <div class="card-body">

            <!-- Search -->
            <form method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="ស្វែងរក..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-dark w-100">
                            ស្វែងរក
                        </button>
                    </div>
                </div>
            </form>
            <!-- Table -->
            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">ល.រ</th>
                            <th class="text-center">ID</th>
                            <th>Purchase</th>
                            <th>ផលិតផល</th>
                            <th>ស្ដុក</th>
                            <th>តម្លៃដើម</th>
                            <th>សរុបរង</th>
                            <th class="text-center" width="150">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($items as $item)

                        <tr>
                            <td class="text-center">{{ $items->firstItem() + $loop->index }}</td>
                            <td class="text-center">{{ $item->id }}</td>
                            <td>{{ $item->purchase->reference_no ?? '-' }}</td>
                            <td>{{ $item->product->name ?? '-' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>${{ $item->cost_price }}</td>
                            <td>
                                ${{ $item->subtotal }}
                                <br>
                                <small class="text-danger">
                                    {{ number_format($item->cost_price * 4000, 0) }} ៛
                                </small>
                            </td>

                            <td class="text-center">

                                <!-- Edit -->
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>

                                <!-- Delete -->
                                <button onclick="deleteItem({{ $item->id }})"
                                    class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}"
                                    action="{{ route('purchase-items.destroy',$item->id) }}"
                                    method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $item->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <form action="{{ route('purchase-items.update',$item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning">
                                            <h5>កែប្រែការទិញទំនិញចូលថ្មី</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-2">
                                                <label>ទិញពី</label>
                                                <select name="purchase_id" class="form-control">
                                                    @foreach($purchases as $p)
                                                    <option value="{{ $p->id }}"
                                                        {{ $item->purchase_id == $p->id ? 'selected' : '' }}>
                                                        {{ $p->reference_no }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label>ផលិតផល</label>
                                                <select name="product_id" class="form-control">
                                                    @foreach($products as $pr)
                                                    <option value="{{ $pr->id }}"
                                                        {{ $item->product_id == $pr->id ? 'selected' : '' }}>
                                                        {{ $pr->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label>ស្តុកបច្ចុប្បន្ន</label>
                                                <input type="number"
                                                    class="form-control"
                                                    value="{{ $item->product->stock_qty }}"
                                                    readonly>
                                            </div>

                                            <div class="mb-2">
                                                <label>បរិមាណ (Qty)</label>
                                                <input type="number"
                                                    name="qty"
                                                    class="form-control"
                                                    value="{{ $item->qty }}"
                                                    required>
                                            </div>

                                            <div class="mb-2">
                                                <label>តម្លៃដើម</label>
                                                <input type="number" step="0.01" name="cost_price"
                                                    class="form-control"
                                                    value="{{ $item->cost_price }}">
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-warning">រក្សាទុក</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-danger">
                                មិនមានទិន្នន័យ សូមបន្ថែមទិន្នន័យថ្មី!
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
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

<!-- ADD Modal -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('purchase-items.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5>បន្ថែមការទិញទំនិញចូលថ្មី</h5>
                    <button class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- Purchase -->
                    <div class="mb-2">
                        <label>ទិញពី</label>
                        <select name="purchase_id" class="form-control" required>
                            <option value="">-- ជ្រើស Purchase --</option>

                            @foreach($purchases as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->reference_no }}
                            </option>
                            @endforeach

                        </select>
                    </div>



                    <!-- Product -->
                    <div class="mb-2">
                        <label>ផលិតផល</label>
                        <select name="product_id" class="form-control">
                            @foreach($products as $pr)
                            <option value="{{ $pr->id }}">
                                {{ $pr->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Qty -->
                    <div class="mb-2">
                        <label>ស្ដុក</label>
                        <input type="number" name="qty" class="form-control">
                    </div>

                    <!-- Cost Price -->
                    <div class="mb-2">
                        <label>តម្លៃដើម</label>
                        <input type="number" step="0.01" name="cost_price" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">រក្សាទុក</button>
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
            title: 'លុបទិន្នន័យ?',
            icon: 'warning',
            showCancelButton: true,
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