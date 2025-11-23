{{-- resources/views/home.blade.php --}}
@extends('layouts.master')

@section('title', 'Home')

@section('content')
    <div class="text-center mt-5">
        <h1 class="display-5 fw-bold text-primary">Welcome to the Blood Donation System</h1>
        <p class="lead text-muted">Easily find and connect with blood donors in your area.</p>

        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="{{ route('donors.create') }}" class="btn btn-lg btn-danger">
                Register as Donor
            </a>
            <a href="{{ route('donors.index') }}" class="btn btn-lg btn-outline-primary">
                View Donors
            </a>
        </div>
    </div>
@endsection
