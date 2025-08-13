@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Admin Dashboard</h1>

    <h3 class="mb-3">Pending Role Requests</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingRequests as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ \App\Models\User::find($r->user_id)->name ?? 'N/A' }}</td>
                        <td>{{ $r->requested_role }}</td>
                        <td>{{ $r->status }}</td>
                        <td>
                            <a href="{{ route('admin.requests.review', $r->id) }}" class="btn btn-sm btn-primary">
                                Review
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No pending requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
