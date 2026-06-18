@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Compliance Documents & Licenses</h1>
        <p class="page-subtitle">Manage, view, and search your uploaded business certificates</p>
    </div>
    @if(!Auth::user()->isStaff())
        <div>
            <a href="{{ route('documents.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 11h-6V5a1 1 0 00-2 0v6H5a1 1 0 000 2h6v6a1 1 0 002 0v-6h6a1 1 0 000-2z"/></svg>
                Upload Document
            </a>
        </div>
    @endif
</div>

<!-- Filters -->
<div class="filter-bar">
    <form action="{{ route('documents.index') }}" method="GET" class="filter-grid">
        <div class="form-group">
            <label for="business_id">Business Branch</label>
            <select name="business_id" id="business_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Businesses</option>
                @foreach($businesses as $b)
                    <option value="{{ $b->id }}" {{ request('business_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }} {{ $b->branch_name ? "({$b->branch_name})" : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="document_type_id">Document Type</label>
            <select name="document_type_id" id="document_type_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Document Types</option>
                @foreach($documentTypes as $dt)
                    <option value="{{ $dt->id }}" {{ request('document_type_id') == $dt->id ? 'selected' : '' }}>
                        {{ $dt->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="status">Document Status</label>
            <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="expiring_soon" {{ request('status') == 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="renewed" {{ request('status') == 'renewed' ? 'selected' : '' }}>Renewed</option>
            </select>
        </div>

        <div>
            <a href="{{ route('documents.index') }}" class="btn btn-secondary" style="height: 44px; display: inline-flex; align-items: center;">Clear</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Document Title</th>
                    <th>Business Branch</th>
                    <th>Document Type</th>
                    <th>Document Number</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td>
                            <strong>{{ $doc->title }}</strong>
                        </td>
                        <td>
                            {{ $doc->business->name }}
                            <div style="font-size: 11px; color: var(--text-secondary);">Branch: {{ $doc->business->branch_name ?? 'HQ' }}</div>
                        </td>
                        <td>{{ $doc->documentType->name }}</td>
                        <td><code>{{ $doc->document_number }}</code></td>
                        <td>{{ $doc->issue_date->format('Y-m-d') }}</td>
                        <td>
                            <strong style="color: {{ $doc->status === 'expired' ? 'var(--danger)' : ($doc->status === 'expiring_soon' ? 'var(--warning)' : 'inherit') }}">
                                {{ $doc->expiry_date->format('Y-m-d') }}
                            </strong>
                        </td>
                        <td>
                            <span class="badge badge-{{ $doc->status }}">
                                {{ str_replace('_', ' ', $doc->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-secondary btn-sm">View</a>
                                @if(!Auth::user()->isStaff())
                                    <a href="{{ route('documents.edit', $doc->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">Edit</a>
                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this document? This cannot be undone.')">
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
                        <td colspan="8" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            No compliance documents found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($documents->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $documents->firstItem() }} to {{ $documents->lastItem() }} of {{ $documents->total() }} results
            </div>
            <div class="pagination-links">
                {{ $documents->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
