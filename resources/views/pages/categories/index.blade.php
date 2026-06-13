@extends('layouts.app')
@section('title', 'ប្រភេទផលិតផល')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">គ្រប់គ្រងប្រភេទ</h4>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                បន្ថែមប្រភេទថ្មី
            </button>
        </div>

        <div class="card-body">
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
                        <button type="submit" class="btn btn-primary w-100">ស្វែងរក</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th class="text-center">ល.រ</th>
                            <th class="text-center">id</th>
                            <th>ឈ្មោះ</th>
                            <th>ពិពណ៌នា</th>
                            <th class="text-center">ស្ថានភាព</th>
                            <th class="text-center" width="180">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $item)
                        <tr>
                            <td class="text-center">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="text-center">#{{ $item->id }}</td>
                            <td class="fw-semibold">{{ $item->name }}</td>
                            <td class="text-muted">{{ $item->description ?? '-' }}</td>
                            <td class="text-center">
                                @if($item->status == 1)
                                <span class="badge bg-success px-3 py-2">សកម្ម</span>
                                @else
                                <span class="badge bg-danger px-3 py-2">អសកម្ម</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(Auth::user()->role_id == 2)
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>
                                @else
                                <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>

                                <button onclick="deleteCategory({{ $item->id }})"
                                    class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}"
                                    action="{{ route('categories.destroy', $item->id) }}"
                                    method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                @endif
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('categories.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title fw-bold">កែប្រែប្រភេទ</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">ឈ្មោះ</label>
                                                <input type="text"
                                                    name="name"
                                                    class="form-control"
                                                    value="{{ $item->name }}"
                                                    required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">ពិពណ៌នា</label>
                                                <textarea name="description"
                                                    class="form-control" rows="3">{{ $item->description }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">ស្ថានភាព</label>
                                                <select name="status" class="form-control">
                                                    <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>សកម្ម</option>
                                                    <option value="0" {{ $item->status == 0 ? 'selected' : '' }}>អសកម្ម</option>
                                                </select>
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
                            <td colspan="6" class="text-center text-danger py-4">
                                មិនមានទិន្នន័យ សូមបន្ថែមទិន្នន័យថ្មី!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted">
                    បង្ហាញពីទី {{ $categories->firstItem() ?? 0 }} ដល់ {{ $categories->lastItem() ?? 0 }}
                    ក្នុងចំណោមធាតុសរុប {{ $categories->total() }} ({{ $categories->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $categories->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">បន្ថែមប្រភេទថ្មី</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ឈ្មោះ</label>
                        <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="បញ្ចូលឈ្មោះប្រភេទ..."
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ពិពណ៌នា</label>
                        <textarea name="description"
                            class="form-control"
                            placeholder="ការពិពណ៌នាផ្សេងៗ (បើមាន)..." rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ស្ថានភាព</label>
                        <select name="status" class="form-control">
                            <option value="1">សកម្ម</option>
                            <option value="0">អសកម្ម</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                    <button type="submit" class="btn btn-primary fw-bold">រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function deleteCategory(id) {
        Swal.fire({
            title: 'លុបទិន្នន័យ?',
            text: 'មិនអាចត្រឡប់វិញបានទេ!',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonColor: '#3085d6',
            confirmButtonColor: '#d33',
            cancelButtonText: 'បោះបង់',
            confirmButtonText: 'លុប',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection