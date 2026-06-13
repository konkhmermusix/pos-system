@extends('layouts.app')
@section('title', 'អតិថិជន')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">គ្រប់គ្រងអតិថិជន</h5>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមអតិថិជនថ្មី
            </button>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="ស្វែងរកឈ្មោះ, លេខទូរស័ព្ទ ឬអ៊ីមែល..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">-- ស្ថានភាពទាំងអស់ --</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>សកម្ម (Active)</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>មិនសកម្ម (Inactive)</option>
                        </select>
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
                            <th class="text-center" width="60">#</th>
                            <th class="text-center" width="70">រូបថត</th>
                            <th>ព័ត៌មានអតិថិជន</th>
                            <th>ពិន្ទុ (Points)</th>
                            <th>ចំណាយសរុប</th>
                            <th class="text-center" width="100">ស្ថានភាព</th>
                            <th class="text-center" width="160">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="text-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto border"
                                    style="width:45px; height:45px;">
                                    <span class="text-primary fw-bold" style="font-size: 14px;">
                                        {{ mb_substr($item->name, 0, 1) }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="fw-bold text-dark">{{ $item->name }}</div>
                                <small class="text-muted d-block"><i class="fas fa-phone fa-sm"></i> {{ $item->phone ?? '---' }}</small>
                                <small class="text-muted d-block"><i class="fas fa-envelope fa-sm"></i> {{ $item->email ?? '---' }}</small>
                            </td>

                            <td>
                                <span class="badge bg-info text-dark px-2 py-1.5" style="font-size: 12px;">
                                    {{ number_format($item->points) }} Pts
                                </span>
                            </td>

                            <td class="fw-bold text-danger">
                                ${{ number_format($item->total_spent, 2) }}
                            </td>

                            <td class="text-center">
                                @if($item->status == 'active')
                                <span class="badge bg-success">សកម្ម</span>
                                @else
                                <span class="badge bg-danger">មិនសកម្ម</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>
                                <button onclick="deleteCustomer({{ $item->id }})" class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="{{ route('customers.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}" data-bs-backdrop="static" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('customers.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title">កែប្រែព័ត៌មានអតិថិជន</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">ឈ្មោះអតិថិជន <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">លេខទូរស័ព្ទ</label>
                                                <input type="text" name="phone" class="form-control" value="{{ $item->phone }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">អ៊ីមែល</label>
                                                <input type="email" name="email" class="form-control" value="{{ $item->email }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">ស្ថានភាព <span class="text-danger">*</span></label>
                                                <select name="status" class="form-select" required>
                                                    <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>សកម្ម (Active)</option>
                                                    <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>មិនសកម្ម (Inactive)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                                            <button type="submit" class="btn btn-warning">រក្សាទុកការកែប្រែ</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-users d-block mb-2 fa-2x text-light"></i>
                                មិនមានទិន្នន័យអតិថិជនស្របតាមការស្វែងរកឡើយ
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($customers->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $customers->firstItem() }} ដល់ {{ $customers->lastItem() }}
                    ក្នុងចំណោមធាតុសរុប {{ $customers->total() }} ({{ $customers->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $customers->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">បន្ថែមអតិថិជនថ្មី</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ឈ្មោះអតិថិជន <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="បញ្ចូលឈ្មោះអតិថិជន" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">លេខទូរស័ព្ទ</label>
                        <input type="text" name="phone" class="form-control" placeholder="បញ្ចូលលេខទូរស័ព្ទ">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">អ៊ីមែល</label>
                        <input type="email" name="email" class="form-control" placeholder="បញ្ចូលអាសយដ្ឋានអ៊ីមែល">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">ស្ថានភាព <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active">សកម្ម (Active)</option>
                            <option value="inactive">មិនសកម្ម (Inactive)</option>
                        </select>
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
    function deleteCustomer(id) {
        Swal.fire({
            title: 'តើអ្នកពិតជាចង់លុបមែនទេ?',
            text: 'ទិន្នន័យអតិថិជននេះនឹងត្រូវបាត់បង់ពីប្រព័ន្ធ!',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonColor: '#3085d6',
            confirmButtonColor: '#d33',
            cancelButtonText: 'បោះបង់',
            confirmButtonText: 'ព្រមលុប',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection