@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $motherBusiness->name }}</h1>
        <p class="page-subtitle">Mother Business Detailed Information</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('mother-businesses.index') }}" class="btn btn-secondary">
            Back
        </a>
        @if(!Auth::user()->isStaff())
            <a href="{{ route('mother-businesses.edit', $motherBusiness->id) }}" class="btn btn-primary">
                Edit Business Details
            </a>
        @endif
    </div>
</div>

<div class="detail-grid">
    <!-- Corporate Profile -->
    <div class="card" style="flex: 2;">
        <div class="card-header">
            <h3 class="card-title">Corporate Profile</h3>
            <span class="badge badge-{{ $motherBusiness->status }}">{{ $motherBusiness->status }}</span>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="detail-item">
                <span class="detail-label">Legal Name</span>
                <span class="detail-value">{{ $motherBusiness->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Corporate Registration No.</span>
                <span class="detail-value">{{ $motherBusiness->registration_number }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Business Sector / Type</span>
                <span class="detail-value">{{ $motherBusiness->business_type }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Legal Owner Name</span>
                <span class="detail-value">{{ $motherBusiness->owner_name }}</span>
            </div>
            <div class="detail-item" style="grid-column: span 2;">
                <span class="detail-label">Headquarters Address</span>
                <span class="detail-value">{{ $motherBusiness->address }}</span>
            </div>
        </div>
    </div>

    <!-- Contact & Communications -->
    <div class="card" style="flex: 1;">
        <div class="card-header">
            <h3 class="card-title">Contact & Communication</h3>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="detail-item">
                <span class="detail-label">Key Contact Representative</span>
                <span class="detail-value">{{ $motherBusiness->contact_person }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Official Email</span>
                <span class="detail-value"><a href="mailto:{{ $motherBusiness->email }}" style="color: var(--primary);">{{ $motherBusiness->email }}</a></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Official Phone</span>
                <span class="detail-value">{{ $motherBusiness->phone }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Child Branches/Businesses list -->
<div class="card" style="margin-top: 30px;">
    <div class="card-header">
        <h3 class="card-title">Child Businesses / Subsidiaries</h3>
        @if(!Auth::user()->isStaff())
            <a href="{{ route('businesses.create', ['mother_id' => $motherBusiness->id]) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">
                + Add Child Business
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Business Name</th>
                    <th>Branch / Location</th>
                    <th>Reg. Number</th>
                    <th>Trade License</th>
                    <th>Contact Person</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($motherBusiness->childBusinesses as $child)
                    <tr>
                        <td><strong>{{ $child->name }}</strong></td>
                        <td>{{ $child->branch_name ?? 'HQ / Core' }}</td>
                        <td>{{ $child->registration_number }}</td>
                        <td>{{ $child->trade_license_number ?? 'N/A' }}</td>
                        <td>
                            <div>{{ $child->contact_person }}</div>
                            <div style="font-size: 11px; color: var(--text-secondary);">Ph: {{ $child->phone }}</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $child->status }}">{{ $child->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('businesses.show', $child->id) }}" class="btn btn-secondary btn-sm">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 20px;">
                            No child businesses configured under this parent company yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
