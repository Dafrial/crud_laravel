@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h2>🎉 Selamat Datang, {{ auth()->user()->name }}!</h2>
                <p class="lead">Anda login sebagai <span class="badge bg-primary">{{ auth()->user()->role }}</span></p>
                
                <hr>
                
                <div class="row mt-4">
                    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'librarian')
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-folder fa-2x mb-2"></i>
                                <h5>Categories</h5>
                                <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-book fa-2x mb-2"></i>
                                <h5>Books</h5>
                                <a href="{{ route('books.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(auth()->user()->role == 'admin')
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h5>Users</h5>
                                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-exchange-alt fa-2x mb-2"></i>
                                <h5>Loans</h5>
                                <a href="{{ route('loans.index') }}" class="btn btn-light btn-sm">Kelola</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection