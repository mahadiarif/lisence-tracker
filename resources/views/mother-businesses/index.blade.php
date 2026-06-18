@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Mother Businesses</h1>
        <p class="page-subtitle">Manage all parent companies registered on the platform</p>
    </div>
    <div>
        <a href="{{ route('mother-businesses.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 11h-6V5a1 1 0 00-2 0v6H5a1 1 0 000 2h6v6a1 1 0 002 0v-6h6a1 1 0 000-2z"/></svg>
            Register Parent Business
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Business Name</th>
                    <th>Registration No.</th>
                    <th>Industry Type</th>
                    <th>Owner / Contact</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($motherBusinesses as $mb)
                    <tr>
                        <td>
                            <strong>{{ $mb->name }}</strong>
                        </td>
                        <td>{{ $mb->registration_number }}</td>
                        <td>{{ $mb->business_type }}</td>
                        <td>
                            <div>{{ $mb->owner_name }}</div>
                            <div style="font-size: 11px; color: var(--text-secondary);">Contact: {{ $mb->contact_person }}</div>
                        </td>
                        <td>{{ $mb->email }}</td>
                        <td>
                            <span class="badge badge-{{ $mb->status }}">
                                {{ $mb->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('mother-businesses.show', $mb->id) }}" class="btn btn-secondary btn-sm">View</a>
                                @if(Auth::user()->isSuperAdmin())
                                    <a href="{{ route('mother-businesses.edit', $mb->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">Edit</a>
                                    <form action="{{ route('mother-businesses.destroy', $mb->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this mother business? This will delete all child businesses and documents under it.')" style="display:inline-block; margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            No Mother Businesses registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($motherBusinesses->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $motherBusinesses->firstItem() }} to {{ $motherBusinesses->lastItem() }} of {{ $motherBusinesses->total() }} results
            </div>
            <div class="pagination-links">
                {{ $motherBusinesses->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
