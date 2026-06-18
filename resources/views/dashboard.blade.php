@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Executive Dashboard</h1>
        <p class="page-subtitle">License & compliance tracking overview</p>
    </div>
    
    @if(!Auth::user()->isStaff())
        <!-- Register Child Business CTA -->
        <div>
            <a href="{{ route('businesses.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 11h-6V5a1 1 0 00-2 0v6H5a1 1 0 000 2h6v6a1 1 0 002 0v-6h6a1 1 0 000-2z"/></svg>
                Add Child Business
            </a>
        </div>
    @endif
</div>

<!-- Stats Counter Grid -->
<div class="dashboard-grid">
    @if(Auth::user()->isSuperAdmin())
        <div class="stat-card">
            <div class="stat-details">
                <span class="stat-label">Mother Businesses</span>
                <span class="stat-value">{{ $totalMother }}</span>
            </div>
            <div class="stat-icon blue">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 7V3H2v18h20V7H12zm-2 12H4v-2h6v2zm0-4H4v-2h6v2zm0-4H4V7h6v2zm10 8h-6v-2h6v2zm0-4h-6v-2h6v2z"/></svg>
            </div>
        </div>
    @endif

    <div class="stat-card">
        <div class="stat-details">
            <span class="stat-label">Child Businesses</span>
            <span class="stat-value">{{ $totalBusiness }}</span>
        </div>
        <div class="stat-icon sky">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4v2h16V4zm1 10v-2l-1-5H4l-1 5v2h1v6h10v-6h4v6h2v-6h1zm-9 4H5v-4h7v4z"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-details">
            <span class="stat-label">Total Documents</span>
            <span class="stat-value">{{ $totalDocs }}</span>
        </div>
        <div class="stat-icon blue">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-details">
            <span class="stat-label">Active Licenses</span>
            <span class="stat-value" style="color: var(--success);">{{ $activeDocs }}</span>
        </div>
        <div class="stat-icon green">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-details">
            <span class="stat-label">Expiring Soon</span>
            <span class="stat-value" style="color: var(--warning);">{{ $expiringDocs }}</span>
        </div>
        <div class="stat-icon orange">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-details">
            <span class="stat-label">Expired Licenses</span>
            <span class="stat-value" style="color: var(--danger);">{{ $expiredDocs }}</span>
        </div>
        <div class="stat-icon red">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        </div>
    </div>
</div>

<!-- Dashboard Alerts & Lists -->
<div class="detail-grid">

    <!-- Expiring Soon Alerts -->
    <div class="card" style="grid-column: span 2; margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title" style="display: inline-flex; align-items: center; gap: 8px; color: var(--warning);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg> Expiring Within 30 Days
            </h3>
            <a href="{{ route('documents.expiring') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        @if($expiringSoonList->isEmpty())
            <div style="padding: 20px; text-align: center; color: var(--text-secondary); font-size: 14px;">
                No documents expiring within the next 30 days. Good job!
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Document Title</th>
                            <th>Business Branch</th>
                            <th>Expiry Date</th>
                            <th>Days Left</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expiringSoonList as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc->title }}</strong>
                                    <div style="font-size: 11px; color: var(--text-secondary);">Num: {{ $doc->document_number }} | {{ $doc->documentType->name }}</div>
                                </td>
                                <td>{{ $doc->business->name }} <span style="font-size: 12px; color: var(--text-muted);">({{ $doc->business->branch_name ?? 'HQ' }})</span></td>
                                <td style="color: var(--warning); font-weight: 500;">
                                    {{ $doc->expiry_date->format('M d, Y') }}
                                </td>
                                <td>
                                    <span class="badge badge-expiring_soon">
                                        {{ now()->startOfDay()->diffInDays($doc->expiry_date->startOfDay(), false) }} days
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-secondary btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Expired Alerts -->
    <div class="card" style="grid-column: span 2; margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title" style="display: inline-flex; align-items: center; gap: 8px; color: var(--danger);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg> Already Expired
            </h3>
            <a href="{{ route('documents.expired') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        @if($expiredList->isEmpty())
            <div style="padding: 20px; text-align: center; color: var(--text-secondary); font-size: 14px;">
                No expired documents detected.
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Document Title</th>
                            <th>Business Branch</th>
                            <th>Expiry Date</th>
                            <th>Overdue By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expiredList as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc->title }}</strong>
                                    <div style="font-size: 11px; color: var(--text-secondary);">Num: {{ $doc->document_number }} | {{ $doc->documentType->name }}</div>
                                </td>
                                <td>{{ $doc->business->name }} <span style="font-size: 12px; color: var(--text-muted);">({{ $doc->business->branch_name ?? 'HQ' }})</span></td>
                                <td style="color: var(--danger); font-weight: 500;">
                                    {{ $doc->expiry_date->format('M d, Y') }}
                                </td>
                                <td>
                                    <span class="badge badge-expired">
                                        {{ abs(now()->startOfDay()->diffInDays($doc->expiry_date->startOfDay(), false)) }} days
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-secondary btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<!-- Quick Dashboard Filters -->
<div class="filter-bar" style="margin-top: 25px;">
    <form action="{{ route('dashboard') }}" method="GET" class="filter-grid">
        <div class="form-group">
            <label for="business_id">Filter by Business</label>
            <select name="business_id" id="business_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Businesses</option>
                @foreach($filterBusinesses as $b)
                    <option value="{{ $b->id }}" {{ $selectedBusiness == $b->id ? 'selected' : '' }}>
                        {{ $b->name }} {{ $b->branch_name ? "({$b->branch_name})" : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="document_type_id">Filter by Document Type</label>
            <select name="document_type_id" id="document_type_id" class="form-control" onchange="this.form.submit()">
                <option value="">All Document Types</option>
                @foreach($filterDocTypes as $dt)
                    <option value="{{ $dt->id }}" {{ $selectedDocType == $dt->id ? 'selected' : '' }}>
                        {{ $dt->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="status">Filter by Status</label>
            <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="active" {{ $selectedStatus == 'active' ? 'selected' : '' }}>Active</option>
                <option value="expiring_soon" {{ $selectedStatus == 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                <option value="expired" {{ $selectedStatus == 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="renewed" {{ $selectedStatus == 'renewed' ? 'selected' : '' }}>Renewed</option>
            </select>
        </div>

        <div>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="height: 44px; display: inline-flex; align-items: center;">Clear</a>
        </div>
    </form>
</div>

<!-- Recently Uploaded Documents -->
<div class="card" style="margin-top: 25px; margin-bottom: 0;">
    <div class="card-header">
        <h3 class="card-title">Recent Uploads</h3>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary btn-sm">All Documents</a>
    </div>
    @if($recentDocsList->isEmpty())
        <div style="padding: 20px; text-align: center; color: var(--text-secondary); font-size: 14px;">
            No documents uploaded yet. Upload a document under child businesses to start.
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Branch</th>
                        <th>Type</th>
                        <th>Issue Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentDocsList as $doc)
                        <tr>
                            <td>
                                <strong>{{ $doc->title }}</strong>
                                <div style="font-size: 11px; color: var(--text-secondary);">Doc #: {{ $doc->document_number }}</div>
                            </td>
                            <td>{{ $doc->business->name }} <span style="font-size: 11px; color: var(--text-muted);">({{ $doc->business->branch_name ?? 'HQ' }})</span></td>
                            <td>{{ $doc->documentType->name }}</td>
                            <td>{{ $doc->issue_date->format('Y-m-d') }}</td>
                            <td>{{ $doc->expiry_date->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge badge-{{ $doc->status }}">
                                    {{ str_replace('_', ' ', $doc->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-secondary btn-sm">Details</a>
                                    @if(!Auth::user()->isStaff())
                                        <a href="{{ route('documents.edit', $doc->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">Edit</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
