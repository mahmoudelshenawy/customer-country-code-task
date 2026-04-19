@extends('layout.app')

@section('content')
    <div class="container">
        <div class="mt-5">
            <div class="px-6">
                <h1>Phone Numbers</h1>
                <div class="row">
                    {{-- Filter --}}
                    <div class="col-md-12 mx-auto">
                        <form method="GET" action="{{ url('/') }}" class="row g-2 mb-4">
                            <div class="col-md-4">
                                <select name="country" class="form-select form-control">
                                    <option value="">All Countries</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            {{ request('country') == $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <select name="status" class="form-select form-control">
                                    <option value="">All Statuses</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Valid</option>
                                    <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Invalid</option>
                                </select>
                            </div>

                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ url('/') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                            <input type="hidden" name="page" value="{{ request('page') }}">
                        </form>
                    </div>

                    {{-- Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Country</th>
                                    <th>Status</th>
                                    <th>Country Code</th>
                                    <th>Phone num</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customers as $customer)
                                    <tr>
                                        <td>{{ $customer->country?->name ?? '—' }}</td>
                                        <td>
                                            @if ($customer->status === \App\Enums\CustomerStatus::Valid)
                                                <span class="badge bg-success text-white">Valid</span>
                                            @elseif ($customer->status === \App\Enums\CustomerStatus::Invalid)
                                                <span class="badge bg-danger text-white">Invalid</span>
                                            @else
                                                <span class="badge bg-secondary">Unknown</span>
                                            @endif
                                        </td>
                                        <td>+{{ $customer->country?->code ?? '—' }}</td>
                                        <td>{{ $customer->striped_phone }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No customers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center">
                        {{ $customers->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
