@extends('layouts.app')
@section('title', 'គ្រប់គ្រងអ្នកផ្គត់ផ្គង់')
@section('content')

<div class="container-fluid">
    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">គ្រប់គ្រងអ្នកផ្គត់ផ្គង់ (Suppliers)</h5>
            <button class="btn btn-light btn-sm fw-bold text-info" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមអ្នកផ្គត់ផ្គង់ថ្មី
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
                            <input type="text" name="search" class="form-control border-start-0" placeholder="ស្វែងរកឈ្មោះ / ទូរស័ព្ទ / Email..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary text-white w-100 fw-bold">ស្វែងរក</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th>ឈ្មោះអ្នកផ្គត់ផ្គង់</th>
                            <th>លេខទូរស័ព្ទ</th>
                            <th>Email</th>
                            <th>អាសយដ្ឋាន</th>
                            <th class="text-center" width="160">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $suppliers->firstItem() + $loop->index }}
                            </td>
                            <td class="fw-bold text-dark">{{ $item->name }}</td>
                            <td class="text-primary fw-bold">{{ $item->phone ?? '-' }}</td>
                            <td>{{ $item->email ?? '-' }}</td>
                            <td class="text-muted">{{ $item->address ?? '-' }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-dark" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>

                                <button onclick="deleteSupplier({{ $item->id }})" class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="{{ route('suppliers.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}" data-bs-backdrop="static" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('suppliers.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title">កែប្រែព័ត៌មានអ្នកផ្គត់ផ្គង់</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">ឈ្មោះអ្នកផ្គត់ផ្គង់ <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">លេខទូរស័ព្ទ</label>
                                                <input type="text" name="phone" class="form-control" value="{{ $item->phone }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ $item->email }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">អាសយដ្ឋាន</label>
                                                <textarea name="address" class="form-control" rows="3">{{ $item->address }}</textarea>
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
                                <i class="fas fa-truck-loading d-block mb-2 fa-2x text-light"></i>
                                មិនមានទិន្នន័យអ្នកផ្គត់ផ្គង់ឡើយ។ សូមចុចប៊ូតុងខាងលើដើម្បីបន្ថែមថ្មី!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($suppliers->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $suppliers->firstItem() }} ដល់ {{ $suppliers->lastItem() }}
                    ក្នុងចំណោមធាតុសរុប {{ $suppliers->total() }} ({{ $suppliers->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $suppliers->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">បន្ថែមអ្នកផ្គត់ផ្គង់ថ្មី</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ឈ្មោះអ្នកផ្គត់ផ្គង់ <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="បញ្ចូលឈ្មោះអ្នកផ្គត់ផ្គង់ ឬក្រុមហ៊ុន" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">លេខទូរស័ព្ទ</label>
                        <input type="text" name="phone" class="form-control" placeholder="ឧ. 012345678">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="ឧ. supplier@example.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">អាសយដ្ឋាន</label>
                        <textarea name="address" class="form-control" placeholder="បញ្ចូលអាសយដ្ឋានបច្ចុប្បន្ន" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-info text-white fw-bold">រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function deleteSupplier(id) {
        Swal.fire({
            title: 'តើអ្នកពិតជាចង់លុបមែនទេ?',
            text: 'រាល់ទិន្នន័យអ្នកផ្គត់ផ្គង់នេះ នឹងត្រូវលុបចេញពីប្រព័ន្ធទាំងស្រុង!',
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