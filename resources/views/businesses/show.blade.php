@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $business->name }}</h1>
        <p class="page-subtitle">{{ $business->branch_name ? "Branch: {$business->branch_name}" : "Core Headquarters" }}</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('businesses.index') }}" class="btn btn-secondary">
            Back
        </a>
        @if(!Auth::user()->isStaff())
            <a href="{{ route('businesses.edit', $business->id) }}" class="btn btn-primary">
                Edit Business
            </a>
        @endif
    </div>
</div>

<div class="detail-grid">
    <!-- Corporate Details -->
    <div class="card" style="flex: 2;">
        <div class="card-header">
            <h3 class="card-title">Business Branch Info</h3>
            <span class="badge badge-{{ $business->status }}">{{ $business->status }}</span>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="detail-item">
                <span class="detail-label">Legal Name</span>
                <span class="detail-value">{{ $business->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Branch / Location</span>
                <span class="detail-value">{{ $business->branch_name ?? 'HQ / Main' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Branch Reg Number</span>
                <span class="detail-value">{{ $business->registration_number }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Trade License Number</span>
                <span class="detail-value">{{ $business->trade_license_number ?? 'N/A' }}</span>
            </div>
            <div class="detail-item" style="grid-column: span 2;">
                <span class="detail-label">Mother Company Association</span>
                <span class="detail-value">
                    @if($business->motherBusiness)
                        <a href="{{ route('mother-businesses.show', $business->motherBusiness->id) }}" style="color: var(--primary); font-weight: 600;">
                            🏢 {{ $business->motherBusiness->name }}
                        </a>
                    @else
                        None
                    @endif
                </span>
            </div>
            <div class="detail-item" style="grid-column: span 2;">
                <span class="detail-label">Physical Address</span>
                <span class="detail-value">{{ $business->address }}</span>
            </div>
        </div>
    </div>

    <!-- Contact & Communications -->
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h3 class="card-title">Representative Contact</h3>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="detail-item">
                <span class="detail-label">Contact Person Name</span>
                <span class="detail-value">{{ $business->contact_person }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Contact Email</span>
                <span class="detail-value"><a href="mailto:{{ $business->email }}" style="color: var(--primary);">{{ $business->email }}</a></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Contact Phone</span>
                <span class="detail-value">{{ $business->phone }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Uploaded Licenses / Documents list -->
<div class="card" style="margin-top: 30px;">
    <div class="card-header">
        <h3 class="card-title">Compliance Documents & Licenses</h3>
        @if(!Auth::user()->isStaff())
            <a href="{{ route('documents.create', ['business_id' => $business->id]) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">
                + Upload Document
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Document Title</th>
                    <th>License Type</th>
                    <th>Document Number</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($business->documents as $doc)
                    <tr>
                        <td>
                            <strong>{{ $doc->title }}</strong>
                        </td>
                        <td>{{ $doc->documentType->name }}</td>
                        <td><code>{{ $doc->document_number }}</code></td>
                        <td>{{ $doc->issue_date->format('M d, Y') }}</td>
                        <td>
                            <strong style="color: {{ $doc->status === 'expired' ? 'var(--danger)' : ($doc->status === 'expiring_soon' ? 'var(--warning)' : 'inherit') }}">
                                {{ $doc->expiry_date->format('M d, Y') }}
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
                                    <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this document? This cannot be undone.')" style="display:inline-block; margin: 0;">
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
                        <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 25px;">
                            No compliance documents uploaded for this business yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
