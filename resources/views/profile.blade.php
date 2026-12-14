
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>My Profile</h4>
        <hr>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Informasi Pengguna</h5>

                <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
@endsection
