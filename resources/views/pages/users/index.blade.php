@extends('layouts.app')
@section('title', 'គ្រប់គ្រងអ្នកប្រើប្រាស់')
@section('content')

<div class="container-fluid">
    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">គ្រប់គ្រងអ្នកប្រើប្រាស់ (Users)</h5>
            <div>
                <button class="btn btn-success btn-sm fw-bold me-1" data-bs-toggle="modal" data-bs-target="#importModal">
                    នាំចូល Excel / TXT
                </button>
                <button class="btn btn-light btn-sm fw-bold text-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    បន្ថែមអ្នកប្រើប្រាស់ថ្មី
                </button>
            </div>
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

            <form method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control border-start-0" placeholder="ស្វែងរកឈ្មោះ ឬ អ៊ីមែល..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">ស្វែងរក</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th width="80">ID</th>
                            <th>តួនាទី</th>
                            <th>ឈ្មោះអ្នកប្រើប្រាស់</th>
                            <th>Email</th>
                            <th width="160" class="text-center">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $item)
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                {{ $users->firstItem() + $loop->index }}
                            </td>
                            <td><span class="badge bg-light text-dark border">#{{ $item->id }}</span></td>
                            <td>
                                <span class="badge bg-info text-dark fw-bold">
                                    {{ $item->role->name ?? 'គ្មានតួនាទី' }}
                                </span>
                            </td>
                            <td class="fw-bold text-dark">{{ $item->name }}</td>
                            <td class="text-secondary">{{ $item->email }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-dark me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                    កែប្រែ
                                </button>
                                <button onclick="deleteUser({{ $item->id }})" class="btn btn-danger btn-sm">
                                    លុប
                                </button>

                                <form id="delete-form-{{ $item->id }}" action="{{ route('users.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal{{ $item->id }}" data-bs-backdrop="static" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('users.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title">កែប្រែគណនីអ្នកប្រើប្រាស់</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">តួនាទី <span class="text-danger">*</span></label>
                                                <select name="role_id" class="form-select" required>
                                                    <option value="">-- ជ្រើសរើសតួនាទី --</option>
                                                    @foreach($roles as $role)
                                                    <option value="{{ $role->id }}" {{ $item->role_id == $role->id ? 'selected':'' }}>
                                                        {{ $role->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">ឈ្មោះ <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                                <input type="email" name="email" class="form-control" value="{{ $item->email }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Password ថ្មី (ទុកទទេបើមិនចង់ប្តូរ)</label>
                                                <input type="password" name="password" class="form-control" placeholder="បញ្ចូលពាក្យសម្ងាត់ថ្មីយ៉ាងតិច ៦ ខ្ទង់">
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-user-slash fa-2x d-block mb-2 text-light"></i>
                                មិនមានទិន្នន័យអ្នកប្រើប្រាស់នៅក្នុងប្រព័ន្ធឡើយ។
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $users->firstItem() }} ដល់ {{ $users->lastItem() }} ក្នុងចំណោមសរុប {{ $users->total() }} នាក់
                </p>
                <div>
                    {{ $users->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<div class="modal fade" id="addModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">បន្ថែមអ្នកប្រើប្រាស់ថ្មី</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">តួនាទី <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសតួនាទី --</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ឈ្មោះ <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="បញ្ចូលឈ្មោះពេញ" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="ឧ. ចាន់ណា@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="ពាក្យសម្ងាត់យ៉ាងតិច ៦ ខ្ទង់" required>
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

<div class="modal fade" id="importModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">នាំចូលអ្នកប្រើប្រាស់ (Import)</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ជ្រើសរើស File ឯកសារ</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
                    </div>

                    <div class="alert alert-warning mb-0" style="font-size: 14px;">
                        <i class="fas fa-info-circle me-1"></i> <strong>លំដាប់លំដោយទិន្នន័យ (Format)៖</strong><br>
                        <span class="badge bg-dark mt-1">role_id</span>,
                        <span class="badge bg-dark">name</span>,
                        <span class="badge bg-dark">email</span>,
                        <span class="badge bg-dark">password</span>
                        <br><small class="text-danger">* ចំណាំ៖ ប្រព័ន្ធនឹងរំលង (Skip) ស្វ័យប្រវត្តិចំពោះជួរណាដែលមានអ៊ីមែលជាន់គ្នាក្នុង Database។</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-upload me-1"></i> បញ្ជូនឯកសារ</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    function deleteUser(id) {
        Swal.fire({
            title: 'តើអ្នកពិតជាចង់លុបមែនទេ?',
            text: 'គណនីអ្នកប្រើប្រាស់នេះនឹងត្រូវលុបចេញភ្លាមៗ!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ព្រមលុប',
            cancelButtonText: 'បោះបង់'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection