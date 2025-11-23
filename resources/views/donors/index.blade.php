{{-- resources/views/donors/index.blade.php --}}
@extends('layouts.master')

@section('title', 'Donors List')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Donors List</h2>
            <a href="{{ route('donors.create') }}" class="btn btn-primary">+ Add New Donor</a>
        </div>

        {{-- Search --}}
        <form method="GET"
              action="{{ route('donors.index') }}"
              class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by name, city, or blood group"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary">Search</button>
            </div>
        </form>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if ($donors->isEmpty())
            <div class="alert alert-warning text-center rounded-3">No donors found.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Blood Group</th>
                            <th>City</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donors as $donor)
                            <tr>
                                <td>{{ $donor->name }}</td>
                                <td>{{ $donor->email }}</td>
                                <td>{{ $donor->phone }}</td>
                                <td>{{ $donor->blood_group }}</td>
                                <td>{{ $donor->city }}</td>
                                <td class="text-center">
                                    <a href="{{ route('donors.edit', $donor->id) }}"
                                       class="btn btn-sm btn-outline-primary me-1">Edit</a>

                                    <form action="{{ route('donors.destroy', $donor->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this donor?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $donors->links() }}
            </div>
        @endif
    </div>
@endsection
