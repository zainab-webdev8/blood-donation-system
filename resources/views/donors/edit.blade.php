{{-- resources/views/donors/edit.blade.php --}}
@extends('layouts.master')

@section('title', 'Edit Donor')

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
        <h2 class="mb-4">Edit Donor</h2>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('donors.update', $donor->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text"
                       class="form-control"
                       id="name"
                       name="name"
                       value="{{ old('name', $donor->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="{{ old('email', $donor->email) }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text"
                       class="form-control"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $donor->phone) }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="blood_group" class="form-label">Blood Group</label>
                <select name="blood_group"
                        id="blood_group"
                        class="form-select"
                        required>
                    @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $group)
                        <option value="{{ $group }}"
                                {{ old('blood_group', $donor->blood_group) === $group ? 'selected' : '' }}>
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
                       value="{{ old('city', $donor->city) }}"
                       required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('donors.index') }}" class="btn btn-secondary">Back to List</a>
                <button type="submit" class="btn btn-primary">Update Donor</button>
            </div>
        </form>
    </div>
@endsection
