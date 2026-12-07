@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4>My Profile</h4>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <p class="form-control">{{ Auth::user()->name }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <p class="form-control">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
