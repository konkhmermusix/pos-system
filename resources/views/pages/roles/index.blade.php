@extends('layouts.app')
@section('title', 'សិទ្ធិប្រើប្រាស់')
@section('content')

<div class="container-fluid">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">គ្រប់គ្រងសិទ្ធិអ្នកប្រើប្រាស់</h4>
            <button class="btn btn-light btn-sm" onclick="openAddModal()">
                បន្ថែមសិទ្ធិថ្មី
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive shadow-sm rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="80" class="text-center">ID</th>
                            <th>ឈ្មោះសិទ្ធិ (Role Name)</th>
                            <th>ការពិពណ៌នា</th>
                            <th width="120" class="text-center">ស្ថានភាព</th>
                            <th width="150" class="text-center">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr id="role-row-{{ $role->id }}">
                            <td class="text-center fw-bold text-muted">{{ $role->id }}</td>
                            <td class="fw-bold">{{ $role->name }}</td>
                            <td>{{ $role->description ?? '---' }}</td>
                            <td class="text-center">
                                @if($role->status == 1)
                                <span class="badge bg-success-subtle text-success px-2 py-1">បើកដំណើរការ</span>
                                @else
                                <span class="badge bg-danger-subtle text-danger px-2 py-1">បិទបណ្តោះអាសន្ន</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning me-1"
                                    onclick="openEditModal({{ json_encode($role) }})">
                                    កែប្រែ
                                </button>
                                @if(!in_array($role->id, [1, 2, 3]))
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteRole({{ $role->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                មិនមានទិន្នន័យច្បាប់ប្រើប្រាស់ទេ
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


            @if($roles->total() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3">
                <p class="mb-0 text-muted" style="font-size: 14px;">
                    បង្ហាញពីទី {{ $roles->firstItem() }} ដល់ {{ $roles->lastItem() }}
                    ក្នុងចំណោមធាតុសរុប {{ $roles->total() }} ({{ $roles->lastPage() }} ទំព័រ)
                </p>
                <div>
                    {{ $roles->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="modalTitle">បន្ថែមសិទ្ធិថ្មី</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="roleForm" onsubmit="saveRole(event)">
                <input type="hidden" id="role_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ឈ្មោះសិទ្ធិ <span class="text-danger">*</span></label>
                        <input type="text" id="role_name" class="form-control" required placeholder="ឧ. បុគ្គលិកផ្នែកស្តុក">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ការពិពណ៌នា</label>
                        <textarea id="role_description" class="form-control" rows="3" placeholder="ពណ៌នាលម្អិតពីភារកិច្ច..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ស្ថានភាព</label>
                        <select id="role_status" class="form-select">
                            <option value="1">បើកដំណើរការ (Active)</option>
                            <option value="0">បិទបណ្តោះអាសន្ន (Inactive)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-sm btn-primary" id="btnSave">រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')

<script>
    // រៀបចំ CSRF Token សម្រាប់ផ្ញើតាម AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));

    // ហៅផ្ទាំងទទេសម្រាប់ INSERT
    function openAddModal() {
        $('#role_id').val('');
        $('#roleForm')[0].reset();
        $('#modalTitle').text('បន្ថែមសិទ្ធិថ្មី');
        roleModal.show();
    }

    // ហៅផ្ទាំងបំពេញទិន្នន័យស្រាប់សម្រាប់ UPDATE
    function openEditModal(role) {
        $('#role_id').val(role.id);
        $('#role_name').val(role.name);
        $('#role_description').val(role.description);
        $('#role_status').val(role.status);
        $('#modalTitle').text('កែសម្រួលសិទ្ធិ: ' + role.name);
        roleModal.show();
    }

    // មុខងារផ្ញើទិន្នន័យទៅ SERVER (ធ្វើការទាំង INSERT និង UPDATE)
    function saveRole(e) {
        e.preventDefault();

        let id = $('#role_id').val();
        let url = id ? `/roles/${id}` : '/roles';
        let method = id ? 'PUT' : 'POST';

        let data = {
            name: $('#role_name').val(),
            description: $('#role_description').val(),
            status: $('#role_status').val()
        };

        $('#btnSave').prop('disabled', true).text('កំពុងរក្សាទុក...');

        $.ajax({
            url: url,
            type: method,
            data: data,
            success: function(res) {
                roleModal.hide();
                showAlert(res.message, 'success');
                setTimeout(() => location.reload(), 1000); // ទាញយកទំព័រថ្មីដើម្បីបង្ហាញបច្ចុប្បន្នភាព
            },
            error: function(xhr) {
                $('#btnSave').prop('disabled', false).text('រក្សាទុក');
                let errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'មានបញ្ហាក្នុងការរក្សាទុក!';
                showAlert(errorMsg, 'error');
            }
        });
    }

    // មុខងារលុបទិន្នន័យ (DELETE)
    function deleteRole(id) {
        Swal.fire({
            title: 'លុបសិទ្ធិនេះ?',
            text: "ទិន្នន័យដែលបានលុបហើយ មិនអាចទាញត្រឡប់មកវិញបានឡើយ!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'បាទ លុបចេញ',
            cancelButtonText: 'បោះបង់'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/roles/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        showAlert(res.message, 'success');
                        $(`#role-row-${id}`).fadeOut(500, function() {
                            $(this).remove();
                        });
                    },
                    error: function(xhr) {
                        let errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'មិនអាចលុបបានឡើយ!';
                        showAlert(errorMsg, 'error');
                    }
                });
            }
        });
    }
</script>
@endsection