{{-- resources/views/donors/create.blade.php --}}
@extends('layouts.master')

@section('title', 'Add New Donor')

@push('styles')
    <style>
        .card {
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
            border-radius: 12px;
        }
        .btn-primary,
        .btn-secondary {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="card p-4 mx-auto" style="max-width: 650px;">
        <h2 class="mb-4">Add New Donor</h2>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('donors.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text"
                       class="form-control"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text"
                       class="form-control"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="blood_group" class="form-label">Blood Group</label>
                <select name="blood_group"
                        id="blood_group"
                        class="form-select"
                        required>
                    <option value="" disabled selected>-- Select Blood Group --</option>
                    @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $group)
                        <option value="{{ $group }}" {{ old('blood_group') === $group ? 'selected' : '' }}>
                            {{ $group }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="city" class="form-label">City</label>
                <input type="text"
                       class="form-control"
                       id="city"
                       name="city"
                       value="{{ old('city') }}"
                       required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('donors.index') }}" class="btn btn-secondary">Back to List</a>
                <button type="submit" class="btn btn-primary">Save Donor</button>
            </div>
        </form>
    </div>
@endsection
