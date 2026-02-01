@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Users</h2>
    <button type="button" class="btn btn-primary" id="btnAdd">
        <i class="fas fa-plus"></i> Tambah User
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table id="usersTable" class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <input type="hidden" id="userId">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback" id="nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback" id="emailError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="librarian">Librarian</option>
                            <option value="member">Member</option>
                        </select>
                        <div class="invalid-feedback" id="roleError"></div>
                    </div>
                    <p class="text-muted small" id="passwordNote">Password default: <strong>password123</strong></p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSave">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let table;

    $(document).ready(function() {
        // Initialize DataTable
        table = $('#usersTable').DataTable({
            ajax: {
                url: '{{ route("users.index") }}',
                dataSrc: ''
            },
            columns: [
                { 
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                { 
                    data: 'phone',
                    render: function(data) {
                        return data || '-';
                    }
                },
                { 
                    data: 'role',
                    render: function(data) {
                        let badge = {
                            'admin': 'bg-danger',
                            'librarian': 'bg-warning',
                            'member': 'bg-success'
                        };
                        return `<span class="badge ${badge[data]}">${data.charAt(0).toUpperCase() + data.slice(1)}</span>`;
                    }
                },
                {
                    data: 'id',
                    render: function(data) {
                        return `
                            <button class="btn btn-sm btn-warning btn-edit" data-id="${data}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${data}">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                    }
                }
            ]
        });

        // Tombol Tambah
        $('#btnAdd').click(function() {
            $('#userForm')[0].reset();
            $('#userId').val('');
            $('#modalTitle').text('Tambah User');
            $('.form-control, .form-select').removeClass('is-invalid');
            $('#passwordNote').show();
            $('#formModal').modal('show');
        });

        // Tombol Simpan
        $('#btnSave').click(function() {
            let id = $('#userId').val();
            let url = id ? `/users/${id}` : '/users';
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: {
                    name: $('#name').val(),
                    email: $('#email').val(),
                    phone: $('#phone').val(),
                    address: $('#address').val(),
                    role: $('#role').val()
                },
                success: function(response) {
                    $('#formModal').modal('hide');
                    table.ajax.reload();
                    alert(response.message);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $('.form-control, .form-select').removeClass('is-invalid');
                        
                        if (errors.name) {
                            $('#name').addClass('is-invalid');
                            $('#nameError').text(errors.name[0]);
                        }
                        if (errors.email) {
                            $('#email').addClass('is-invalid');
                            $('#emailError').text(errors.email[0]);
                        }
                        if (errors.role) {
                            $('#role').addClass('is-invalid');
                            $('#roleError').text(errors.role[0]);
                        }
                    }
                }
            });
        });

        // Tombol Edit
        $('#usersTable').on('click', '.btn-edit', function() {
            let id = $(this).data('id');
            
            $.ajax({
                url: `/users/${id}`,
                method: 'GET',
                success: function(data) {
                    $('#userId').val(data.id);
                    $('#name').val(data.name);
                    $('#email').val(data.email);
                    $('#phone').val(data.phone);
                    $('#address').val(data.address);
                    $('#role').val(data.role);
                    $('#modalTitle').text('Edit User');
                    $('.form-control, .form-select').removeClass('is-invalid');
                    $('#passwordNote').hide();
                    $('#formModal').modal('show');
                }
            });
        });

        // Tombol Delete
        $('#usersTable').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            
            if (confirm('Yakin hapus user ini?')) {
                $.ajax({
                    url: `/users/${id}`,
                    method: 'DELETE',
                    success: function(response) {
                        table.ajax.reload();
                        alert(response.message);
                    }
                });
            }
        });
    });
</script>
@endpush