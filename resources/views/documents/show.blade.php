@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $document->title }}</h1>
        <p class="page-subtitle">Document Registry Details</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('businesses.show', $document->business_id) }}" class="btn btn-secondary">
            Back to Business
        </a>
        @if(!Auth::user()->isStaff())
            <a href="{{ route('documents.edit', $document->id) }}" class="btn btn-primary">
                Modify Document
            </a>
        @endif
    </div>
</div>

<div class="detail-grid">
    <!-- Document Properties -->
    <div class="card" style="flex: 2; margin-bottom: 0;">
        <div class="card-header">
            <h3 class="card-title">Metadata & Validity</h3>
            <span class="badge badge-{{ $document->status }}">{{ str_replace('_', ' ', $document->status) }}</span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div class="detail-item">
                <span class="detail-label">Document Title</span>
                <span class="detail-value">{{ $document->title }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">License Class / Type</span>
                <span class="detail-value">{{ $document->documentType->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Document / License Number</span>
                <span class="detail-value"><code>{{ $document->document_number }}</code></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Issue / Start Date</span>
                <span class="detail-value">{{ $document->issue_date->format('F d, Y') }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Renewal Target Date</span>
                <span class="detail-value">{{ $document->renewal_date ? $document->renewal_date->format('F d, Y') : 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Expiry Date</span>
                <span class="detail-value" style="color: {{ $document->status === 'expired' ? 'var(--danger)' : ($document->status === 'expiring_soon' ? 'var(--warning)' : 'inherit') }}; font-weight: 600;">
                    {{ $document->expiry_date->format('F d, Y') }}
                </span>
            </div>
        </div>

        <div class="detail-item" style="border-top: 1px solid var(--border-color); padding-top: 20px;">
            <span class="detail-label">Notes & Description</span>
            <div style="font-size: 14px; color: var(--text-secondary); line-height: 1.6; margin-top: 8px; white-space: pre-wrap;">{{ $document->notes ?? 'No notes attached to this compliance file.' }}</div>
        </div>
    </div>

    <!-- Storage & Security Card -->
    <div style="display: flex; flex-direction: column; gap: 25px; flex: 1;">
        
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Secure File Access</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 15px; text-align: center; padding: 10px 0;">
                <div style="font-size: 36px;">🔒</div>
                <div style="font-size: 13px; color: var(--text-secondary); line-height: 1.4;">
                    This file is stored in private repository vaults. Unauthorized access is blocked by company auth middleware.
                </div>
                
                <div style="border-top: 1px solid var(--border-color); padding-top: 15px; margin-top: 5px;">
                    <a href="{{ route('documents.download', $document->id) }}" class="btn btn-primary" style="width: 100%;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                        Download Original File
                    </a>
                </div>
            </div>
        </div>

        <!-- Entity Affiliation -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Affiliated Entity</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div class="detail-item">
                    <span class="detail-label">Child Branch</span>
                    <span class="detail-value">
                        <a href="{{ route('businesses.show', $document->business->id) }}" style="color: var(--primary); font-weight: 600;">
                            🏬 {{ $document->business->name }}
                        </a>
                    </span>
                    <span style="font-size: 11px; color: var(--text-secondary); margin-left: 20px;">Location: {{ $document->business->branch_name ?? 'HQ' }}</span>
                </div>
                
                <div class="detail-item" style="border-top: 1px solid var(--border-color); padding-top: 10px;">
                    <span class="detail-label">Parent Company</span>
                    <span class="detail-value" style="font-weight: 500;">
                        🏢 {{ $document->business->motherBusiness->name }}
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
