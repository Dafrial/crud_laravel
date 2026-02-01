@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Categories</h2>
    <button type="button" class="btn btn-primary" id="btnAdd">
        <i class="fas fa-plus"></i> Tambah Category
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table id="categoriesTable" class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Created At</th>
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
                <h5 class="modal-title" id="modalTitle">Tambah Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="categoryForm">
                    <input type="hidden" id="categoryId">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Category</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback" id="nameError"></div>
                    </div>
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
    // Setup CSRF Token untuk semua Ajax request
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let table;

    $(document).ready(function() {
        // Initialize DataTable
        table = $('#categoriesTable').DataTable({
            ajax: {
                url: '{{ route("categories.index") }}',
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
                { 
                    data: 'created_at',
                    render: function(data) {
                        return new Date(data).toLocaleDateString('id-ID', {
                            day: 'numeric', month: 'short', year: 'numeric'
                        });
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
            $('#categoryForm')[0].reset();
            $('#categoryId').val('');
            $('#modalTitle').text('Tambah Category');
            $('#name').removeClass('is-invalid');
            $('#formModal').modal('show');
        });

        // Tombol Simpan
        $('#btnSave').click(function() {
            let id = $('#categoryId').val();
            let url = id ? `/categories/${id}` : '/categories';
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: {
                    name: $('#name').val()
                },
                success: function(response) {
                    $('#formModal').modal('hide');
                    table.ajax.reload();
                    alert(response.message);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.name) {
                            $('#name').addClass('is-invalid');
                            $('#nameError').text(errors.name[0]);
                        }
                    }
                }
            });
        });

        // Tombol Edit (delegated event)
        $('#categoriesTable').on('click', '.btn-edit', function() {
            let id = $(this).data('id');
            
            $.ajax({
                url: `/categories/${id}`,
                method: 'GET',
                success: function(data) {
                    $('#categoryId').val(data.id);
                    $('#name').val(data.name);
                    $('#modalTitle').text('Edit Category');
                    $('#name').removeClass('is-invalid');
                    $('#formModal').modal('show');
                }
            });
        });

        // Tombol Delete (delegated event)
        $('#categoriesTable').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            
            if (confirm('Yakin hapus category ini?')) {
                $.ajax({
                    url: `/categories/${id}`,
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