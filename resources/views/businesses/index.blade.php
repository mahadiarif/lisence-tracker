@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Businesses & Branches</h1>
        <p class="page-subtitle">Manage child businesses and branches under parent corporate entities</p>
    </div>
    @if(!Auth::user()->isStaff())
        <div>
            <a href="{{ route('businesses.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 11h-6V5a1 1 0 00-2 0v6H5a1 1 0 000 2h6v6a1 1 0 002 0v-6h6a1 1 0 000-2z"/></svg>
                Register Child Business
            </a>
        </div>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Business Name</th>
                    <th>Branch / Location</th>
                    @if(Auth::user()->isSuperAdmin())
                        <th>Mother Company</th>
                    @endif
                    <th>Registration No.</th>
                    <th>Trade License No.</th>
                    <th>Contact Person</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($businesses as $b)
                    <tr>
                        <td>
                            <strong>{{ $b->name }}</strong>
                        </td>
                        <td>{{ $b->branch_name ?? 'HQ / Core' }}</td>
                        @if(Auth::user()->isSuperAdmin())
                            <td>
                                @if($b->motherBusiness)
                                    <a href="{{ route('mother-businesses.show', $b->motherBusiness->id) }}" style="color: var(--primary); font-weight: 500;">
                                        {{ $b->motherBusiness->name }}
                                    </a>
                                @else
                                    <span style="color: var(--text-muted);">None</span>
                                @endif
                            </td>
                        @endif
                        <td>{{ $b->registration_number }}</td>
                        <td>{{ $b->trade_license_number ?? 'N/A' }}</td>
                        <td>
                            <div>{{ $b->contact_person }}</div>
                            <div style="font-size: 11px; color: var(--text-secondary);">Ph: {{ $b->phone }}</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $b->status }}">
                                {{ $b->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('businesses.show', $b->id) }}" class="btn btn-secondary btn-sm">View</a>
                                @if(!Auth::user()->isStaff())
                                    <a href="{{ route('businesses.edit', $b->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">Edit</a>
                                    <form action="{{ route('businesses.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this child business? All associated licenses and documents will be deleted permanent.')">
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
                        <td colspan="{{ Auth::user()->isSuperAdmin() ? 8 : 7 }}" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            No child businesses registered yet. Click "Register Child Business" to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($businesses->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $businesses->firstItem() }} to {{ $businesses->lastItem() }} of {{ $businesses->total() }} results
            </div>
            <div class="pagination-links">
                {{ $businesses->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
