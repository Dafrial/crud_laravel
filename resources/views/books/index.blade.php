@extends('layouts.app')

@section('title', 'Books')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Books</h2>
    <button type="button" class="btn btn-primary" id="btnAdd">
        <i class="fas fa-plus"></i> Tambah Book
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table id="booksTable" class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Title</th>
                    <th>Authors</th>
                    <th>ISBN</th>
                    <th>Categories</th>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="bookForm">
                    <input type="hidden" id="bookId">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                        <div class="invalid-feedback" id="titleError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="authors" class="form-label">Authors</label>
                        <input type="text" class="form-control" id="authors" name="authors" required>
                        <div class="invalid-feedback" id="authorsError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories</label>
                        <div class="row" id="categoriesCheckbox">
                            @foreach($categories as $category)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input category-check" type="checkbox" 
                                           value="{{ $category->id }}" id="cat{{ $category->id }}">
                                    <label class="form-check-label" for="cat{{ $category->id }}">
                                        {{ $category->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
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

<!-- Modal View Description -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewTitle">Book Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewDescription">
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
        // Initialize Summernote
        $('#description').summernote({
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link']],
                ['view', ['codeview']]
            ]
        });

        // Initialize DataTable
        table = $('#booksTable').DataTable({
            ajax: {
                url: '{{ route("books.index") }}',
                dataSrc: ''
            },
            columns: [
                { 
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { 
                    data: 'title',
                    render: function(data, type, row) {
                        return `<a href="#" class="btn-view" data-id="${row.id}">${data}</a>`;
                    }
                },
                { data: 'authors' },
                { 
                    data: 'isbn',
                    render: function(data) {
                        return data || '-';
                    }
                },
                { 
                    data: 'categories',
                    render: function(data) {
                        if (!data || data.length === 0) return '-';
                        return data.map(cat => 
                            `<span class="badge bg-info">${cat.name}</span>`
                        ).join(' ');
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
            $('#bookForm')[0].reset();
            $('#bookId').val('');
            $('#description').summernote('code', '');
            $('#modalTitle').text('Tambah Book');
            $('.form-control').removeClass('is-invalid');
            $('.category-check').prop('checked', false);
            $('#formModal').modal('show');
        });

        // Tombol Simpan
        $('#btnSave').click(function() {
            let id = $('#bookId').val();
            let url = id ? `/books/${id}` : '/books';
            let method = id ? 'PUT' : 'POST';

            let categories = [];
            $('.category-check:checked').each(function() {
                categories.push($(this).val());
            });

            $.ajax({
                url: url,
                method: method,
                data: {
                    title: $('#title').val(),
                    authors: $('#authors').val(),
                    isbn: $('#isbn').val(),
                    description: $('#description').summernote('code'),
                    categories: categories
                },
                success: function(response) {
                    $('#formModal').modal('hide');
                    table.ajax.reload();
                    alert(response.message);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $('.form-control').removeClass('is-invalid');
                        
                        if (errors.title) {
                            $('#title').addClass('is-invalid');
                            $('#titleError').text(errors.title[0]);
                        }
                        if (errors.authors) {
                            $('#authors').addClass('is-invalid');
                            $('#authorsError').text(errors.authors[0]);
                        }
                    }
                }
            });
        });

        // Tombol View (klik title)
        $('#booksTable').on('click', '.btn-view', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            
            $.ajax({
                url: `/books/${id}`,
                method: 'GET',
                success: function(data) {
                    $('#viewTitle').text(data.title);
                    $('#viewDescription').html(data.description || '<em>No description</em>');
                    $('#viewModal').modal('show');
                }
            });
        });

        // Tombol Edit
        $('#booksTable').on('click', '.btn-edit', function() {
            let id = $(this).data('id');
            
            $.ajax({
                url: `/books/${id}`,
                method: 'GET',
                success: function(data) {
                    $('#bookId').val(data.id);
                    $('#title').val(data.title);
                    $('#authors').val(data.authors);
                    $('#isbn').val(data.isbn);
                    $('#description').summernote('code', data.description || '');
                    $('#modalTitle').text('Edit Book');
                    $('.form-control').removeClass('is-invalid');
                    
                    $('.category-check').prop('checked', false);
                    if (data.categories) {
                        data.categories.forEach(cat => {
                            $(`#cat${cat.id}`).prop('checked', true);
                        });
                    }
                    
                    $('#formModal').modal('show');
                }
            });
        });

        // Tombol Delete
        $('#booksTable').on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            
            if (confirm('Yakin hapus book ini?')) {
                $.ajax({
                    url: `/books/${id}`,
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