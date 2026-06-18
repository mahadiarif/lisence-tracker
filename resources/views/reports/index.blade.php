@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Compliance Reports & Audit logs</h1>
        <p class="page-subtitle">Search, filter, and extract document compliance metrics</p>
    </div>
</div>

<!-- Search & Filtering Card -->
<div class="card">
    <form action="{{ route('reports.index') }}" method="GET" id="reportFilterForm">
        <div class="form-grid">
            
            <div class="form-group">
                <label for="search">Text Search</label>
                <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Search title, number, branch...">
            </div>

            @if(Auth::user()->isSuperAdmin())
                <div class="form-group">
                    <label for="mother_business_id">Parent Mother Business</label>
                    <select name="mother_business_id" id="mother_business_id" class="form-control">
                        <option value="">All Parent Groups</option>
                        @foreach($motherBusinesses as $mb)
                            <option value="{{ $mb->id }}" {{ request('mother_business_id') == $mb->id ? 'selected' : '' }}>
                                {{ $mb->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-group">
                <label for="business_id">Child Business Branch</label>
                <select name="business_id" id="business_id" class="form-control">
                    <option value="">All Branches</option>
                    @foreach($businesses as $b)
                        <option value="{{ $b->id }}" {{ request('business_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->name }} {{ $b->branch_name ? "({$b->branch_name})" : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="document_type_id">Compliance Doc Type</label>
                <select name="document_type_id" id="document_type_id" class="form-control">
                    <option value="">All Document Types</option>
                    @foreach($documentTypes as $dt)
                        <option value="{{ $dt->id }}" {{ request('document_type_id') == $dt->id ? 'selected' : '' }}>
                            {{ $dt->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status">Validity Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expiring_soon" {{ request('status') == 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="renewed" {{ request('status') == 'renewed' ? 'selected' : '' }}>Renewed</option>
                </select>
            </div>

            <div class="form-group">
                <label for="expiry_from">Expiry Date From</label>
                <input type="date" name="expiry_from" id="expiry_from" class="form-control" value="{{ request('expiry_from') }}">
            </div>

            <div class="form-group">
                <label for="expiry_to">Expiry Date To</label>
                <input type="date" name="expiry_to" id="expiry_to" class="form-control" value="{{ request('expiry_to') }}">
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <div>
                <!-- Export to CSV Button, copies all parameters from the filter form -->
                <button type="button" onclick="exportToCsv()" class="btn btn-secondary" style="border-color: var(--success); color: var(--success);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                    Export to CSV
                </button>
            </div>
            
            <div class="btn-group">
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Clear Filters</a>
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
        </div>
    </form>
</div>

<!-- Results Card -->
<div class="card" style="margin-top: 25px;">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Document Title</th>
                    <th>Branch / Location</th>
                    <th>Type</th>
                    <th>License Number</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th style="width: 80px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td>
                            <strong>{{ $doc->title }}</strong>
                        </td>
                        <td>
                            <div>{{ $doc->business->name }}</div>
                            <div style="font-size: 11px; color: var(--text-secondary);">Branch: {{ $doc->business->branch_name ?? 'HQ' }}</div>
                        </td>
                        <td>{{ $doc->documentType->name }}</td>
                        <td><code>{{ $doc->document_number }}</code></td>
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
                            <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            No compliance records matched the specified filters. Try expanding your parameters.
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

<script>
    function exportToCsv() {
        const form = document.getElementById('reportFilterForm');
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            if (value) {
                params.append(key, value);
            }
        }

        window.location.href = "{{ route('reports.export') }}?" + params.toString();
    }
</script>
@endsection
