@extends('layouts.app')

@section('title', 'Loans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>
        @if(auth()->user()->role == 'member')
            My Loans (Peminjaman Saya)
        @else
            Loans (Peminjaman)
        @endif
    </h2>
    @if(auth()->user()->role != 'member')
    <button type="button" class="btn btn-primary" id="btnAdd">
        <i class="fas fa-plus"></i> Tambah Loan
    </button>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <table id="loansTable" class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Book</th>
                    @if(auth()->user()->role != 'member')
                    <th>Member</th>
                    @endif
                    <th>Librarian</th>
                    <th>Loan Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    @if(auth()->user()->role != 'member')
                    <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role != 'member')
<!-- Modal Form (hanya untuk Admin/Librarian) -->
<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Loan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="loanForm">
                    <input type="hidden" id="loanId">
                    <div class="mb-3">
                        <label for="book_id" class="form-label">Book</label>
                        <select class="form-select" id="book_id" name="book_id" required>
                            <option value="">-- Pilih Book --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="bookError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="member_id" class="form-label">Member (Peminjam)</label>
                        <select class="form-select" id="member_id" name="member_id" required>
                            <option value="">-- Pilih Member --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="memberError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="librarian_id" class="form-label">Librarian (Petugas)</label>
                        <select class="form-select" id="librarian_id" name="librarian_id" required>
                            <option value="">-- Pilih Librarian --</option>
                            @foreach($librarians as $librarian)
                                <option value="{{ $librarian->id }}">{{ $librarian->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="librarianError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="loan_at" class="form-label">Loan Date</label>
                        <input type="date" class="form-control" id="loan_at" name="loan_at" required>
                        <div class="invalid-feedback" id="loanAtError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="returned_at" class="form-label">Return Date (Kosongkan jika belum)</label>
                        <input type="date" class="form-control" id="returned_at" name="returned_at">
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Note</label>
                        <textarea class="form-control" id="note" name="note" rows="2"></textarea>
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
@endif
@endsection

@push('scripts')
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let table;
    let userRole = '{{ auth()->user()->role }}';

    $(document).ready(function() {
        // Define columns based on role
        let columns = [
            { 
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { 
                data: 'book',
                render: function(data) {
                    return data ? data.title : '-';
                }
            }
        ];

        // Add member column for non-members
        if (userRole != 'member') {
            columns.push({ 
                data: 'member',
                render: function(data) {
                    return data ? data.name : '-';
                }
            });
        }

        columns.push(
            { 
                data: 'librarian',
                render: function(data) {
                    return data ? data.name : '-';
                }
            },
            { 
                data: 'loan_at',
                render: function(data) {
                    return new Date(data).toLocaleDateString('id-ID', {
                        day: 'numeric', month: 'short', year: 'numeric'
                    });
                }
            },
            { 
                data: 'returned_at',
                render: function(data) {
                    if (!data) return '-';
                    return new Date(data).toLocaleDateString('id-ID', {
                        day: 'numeric', month: 'short', year: 'numeric'
                    });
                }
            },
            { 
                data: 'returned_at',
                render: function(data) {
                    if (data) {
                        return '<span class="badge bg-success">Returned</span>';
                    }
                    return '<span class="badge bg-warning">Borrowed</span>';
                }
            }
        );

        // Add actions column for non-members
        if (userRole != 'member') {
            columns.push({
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
            });
        }

        // Initialize DataTable
        table = $('#loansTable').DataTable({
            ajax: {
                url: '{{ route("loans.index") }}',
                dataSrc: ''
            },
            columns: columns
        });

        // Only for Admin/Librarian
        if (userRole != 'member') {
            // Set default date
            $('#loan_at').val(new Date().toISOString().split('T')[0]);

            // Tombol Tambah
            $('#btnAdd').click(function() {
                $('#loanForm')[0].reset();
                $('#loanId').val('');
                $('#modalTitle').text('Tambah Loan');
                $('.form-control, .form-select').removeClass('is-invalid');
                $('#loan_at').val(new Date().toISOString().split('T')[0]);
                $('#formModal').modal('show');
            });

            // Tombol Simpan
            $('#btnSave').click(function() {
                let id = $('#loanId').val();
                let url = id ? `/loans/${id}` : '/loans';
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    method: method,
                    data: {
                        book_id: $('#book_id').val(),
                        member_id: $('#member_id').val(),
                        librarian_id: $('#librarian_id').val(),
                        loan_at: $('#loan_at').val(),
                        returned_at: $('#returned_at').val() || null,
                        note: $('#note').val()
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
                            
                            if (errors.book_id) {
                                $('#book_id').addClass('is-invalid');
                                $('#bookError').text(errors.book_id[0]);
                            }
                            if (errors.member_id) {
                                $('#member_id').addClass('is-invalid');
                                $('#memberError').text(errors.member_id[0]);
                            }
                            if (errors.librarian_id) {
                                $('#librarian_id').addClass('is-invalid');
                                $('#librarianError').text(errors.librarian_id[0]);
                            }
                            if (errors.loan_at) {
                                $('#loan_at').addClass('is-invalid');
                                $('#loanAtError').text(errors.loan_at[0]);
                            }
                        }
                    }
                });
            });

            // Tombol Edit
            $('#loansTable').on('click', '.btn-edit', function() {
                let id = $(this).data('id');
                
                $.ajax({
                    url: `/loans/${id}`,
                    method: 'GET',
                    success: function(data) {
                        $('#loanId').val(data.id);
                        $('#book_id').val(data.book_id);
                        $('#member_id').val(data.member_id);
                        $('#librarian_id').val(data.librarian_id);
                        $('#loan_at').val(data.loan_at.split('T')[0]);
                        $('#returned_at').val(data.returned_at ? data.returned_at.split('T')[0] : '');
                        $('#note').val(data.note);
                        $('#modalTitle').text('Edit Loan');
                        $('.form-control, .form-select').removeClass('is-invalid');
                        $('#formModal').modal('show');
                    }
                });
            });

            // Tombol Delete
            $('#loansTable').on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                
                if (confirm('Yakin hapus loan ini?')) {
                    $.ajax({
                        url: `/loans/${id}`,
                        method: 'DELETE',
                        success: function(response) {
                            table.ajax.reload();
                            alert(response.message);
                        }
                    });
                }
            });
        }
    });
</script>
@endpush