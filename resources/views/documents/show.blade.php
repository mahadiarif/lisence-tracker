@extends('layouts.app')

@section('content')

@php
    use Carbon\Carbon;
    $today = Carbon::today();
    $expiry = Carbon::parse($document->expiry_date)->startOfDay();
    $daysRemaining = (int) $today->diffInDays($expiry, false);
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">{{ $document->title }}</h1>
        <p class="page-subtitle">Document Registry Details</p>
    </div>
    <div class="doc-header-actions">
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

{{-- ETA Banner --}}
<div class="eta-banner eta-banner--{{ $document->status }}">
    <div class="eta-banner__icon">
        @if($document->status === 'expired')
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
        @elseif($document->status === 'expiring_soon')
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        @else
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        @endif
    </div>
    <div class="eta-banner__content">
        <div class="eta-banner__label">
            @if($document->status === 'expired')
                Document Expired
            @elseif($document->status === 'expiring_soon')
                Expiring Soon — Action Required
            @else
                Active &amp; Valid
            @endif
        </div>
        <div class="eta-banner__value">
            @if($daysRemaining < 0)
                Expired {{ abs($daysRemaining) }} day{{ abs($daysRemaining) !== 1 ? 's' : '' }} ago &middot; {{ $document->expiry_date->format('F d, Y') }}
            @elseif($daysRemaining === 0)
                Expires today &middot; {{ $document->expiry_date->format('F d, Y') }}
            @else
                {{ $daysRemaining }} day{{ $daysRemaining !== 1 ? 's' : '' }} remaining &middot; Expires {{ $document->expiry_date->format('F d, Y') }}
            @endif
        </div>
    </div>
    <div class="eta-banner__badge">
        <span class="badge badge-{{ $document->status }}">{{ str_replace('_', ' ', $document->status) }}</span>
    </div>
</div>

{{-- Main Document Layout --}}
<div class="doc-layout">

    {{-- Left: Metadata card --}}
    <div class="doc-layout__main">
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Metadata &amp; Validity</h3>
            </div>

            <div class="doc-meta-grid">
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
                    <span class="detail-value"><code style="font-size: 13px; background: var(--bg-primary); padding: 2px 6px; border-radius: 4px; border: 1px solid var(--border-color);">{{ $document->document_number }}</code></span>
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
                    <span class="detail-value" style="font-weight: 700; color: {{ $document->status === 'expired' ? 'var(--danger)' : ($document->status === 'expiring_soon' ? 'var(--warning)' : 'inherit') }};">
                        {{ $document->expiry_date->format('F d, Y') }}
                    </span>
                </div>
            </div>

            <div class="detail-item" style="border-top: 1px solid var(--border-color); padding-top: 20px;">
                <span class="detail-label">Notes &amp; Description</span>
                <div style="font-size: 14px; color: var(--text-secondary); line-height: 1.7; margin-top: 8px; white-space: pre-wrap;">{{ $document->notes ?? 'No notes attached to this compliance file.' }}</div>
            </div>
        </div>
    </div>

    {{-- Right: File preview + entity --}}
    <div class="doc-layout__sidebar">

        @php
            $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
            $isPdf     = $extension === 'pdf';
            $isImage   = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
        @endphp

        {{-- File Preview Card --}}
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Document File</h3>
                <span style="font-size: 11px; color: var(--text-secondary); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">{{ strtoupper($extension) }}</span>
            </div>

            @if($isPdf)
                <div style="width: 100%; height: 400px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color); margin-bottom: 15px;">
                    <iframe src="{{ route('documents.download', $document->id) }}" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            @elseif($isImage)
                <div style="width: 100%; text-align: center; border-radius: 8px; border: 1px solid var(--border-color); padding: 10px; background-color: var(--bg-primary); margin-bottom: 15px; overflow: hidden;">
                    <img src="{{ route('documents.download', $document->id) }}" alt="{{ $document->title }}" style="max-width: 100%; max-height: 360px; height: auto; border-radius: 4px;" />
                </div>
            @else
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 160px; text-align: center; color: var(--text-secondary); background-color: var(--bg-primary); border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 15px;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 10px; opacity: 0.4;"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <div style="font-weight: 600; font-size: 13px;">Preview Unavailable</div>
                    <div style="font-size: 12px; margin-top: 4px;">{{ strtoupper($extension) }} files cannot be previewed inline.</div>
                </div>
            @endif

            <div class="doc-file-actions">
                <a href="{{ route('documents.download', $document->id) }}" target="_blank" class="btn btn-secondary doc-file-btn">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
                    Open in Tab
                </a>
                <a href="{{ route('documents.download', [$document->id, 'download' => 1]) }}" class="btn btn-primary doc-file-btn">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                    Download
                </a>
            </div>
        </div>

        {{-- Affiliated Entity Card --}}
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <h3 class="card-title">Affiliated Entity</h3>
            </div>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <div class="detail-item">
                    <span class="detail-label">Child Branch</span>
                    <a href="{{ route('businesses.show', $document->business->id) }}" style="color: var(--primary); font-weight: 600; font-size: 15px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-top: 4px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        {{ $document->business->name }}
                    </a>
                    <span style="font-size: 11px; color: var(--text-secondary); margin-top: 2px;">Location: {{ $document->business->branch_name ?? 'HQ' }}</span>
                </div>
                <div class="detail-item" style="border-top: 1px solid var(--border-color); padding-top: 15px;">
                    <span class="detail-label">Parent Company</span>
                    <span class="detail-value" style="font-weight: 500; display: inline-flex; align-items: center; gap: 6px; margin-top: 4px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        {{ $document->business->motherBusiness->name }}
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<style>
/* ── ETA Banner ────────────────────────────────────────────── */
.eta-banner {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    border-radius: var(--border-radius);
    border: 1px solid transparent;
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.eta-banner--active        { background: var(--success-light); border-color: rgba(16,185,129,.25); color: var(--success); }
.eta-banner--expiring_soon { background: var(--warning-light); border-color: rgba(245,158,11,.25);  color: var(--warning); }
.eta-banner--expired       { background: var(--danger-light);  border-color: rgba(239,68,68,.25);   color: var(--danger); }

.eta-banner__icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(255,255,255,.25);
    display: flex;
    align-items: center;
    justify-content: center;
}
.eta-banner__content { flex: 1; min-width: 0; }
.eta-banner__label   { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; opacity: .75; }
.eta-banner__value   { font-size: 16px; font-weight: 700; margin-top: 3px; line-height: 1.3; }
.eta-banner__badge   { flex-shrink: 0; }

/* ── Two-column layout ─────────────────────────────────────── */
.doc-layout {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 24px;
    align-items: start;
}
.doc-layout__main,
.doc-layout__sidebar {
    display: flex;
    flex-direction: column;
    gap: 24px;
    min-width: 0;
}

/* ── Metadata 2-col grid ───────────────────────────────────── */
.doc-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

/* ── File action buttons ───────────────────────────────────── */
.doc-file-actions {
    display: flex;
    gap: 10px;
    border-top: 1px solid var(--border-color);
    padding-top: 15px;
}
.doc-file-btn { flex: 1; font-size: 13px; }

/* ── Page header actions (responsive) ─────────────────────── */
.doc-header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

/* ── Breakpoint: tablet (≤1100px) ─────────────────────────── */
@media (max-width: 1100px) {
    .doc-layout {
        grid-template-columns: 1fr;
    }
    .doc-layout__sidebar {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
}

/* ── Breakpoint: mobile (≤768px) ──────────────────────────── */
@media (max-width: 768px) {
    .doc-layout__sidebar {
        grid-template-columns: 1fr;
    }
    .doc-meta-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    .eta-banner__value { font-size: 14px; }
    .eta-banner        { gap: 12px; padding: 14px 16px; }
    .doc-file-actions  { flex-direction: column; }
    .doc-header-actions .btn { flex: 1; justify-content: center; }
    .doc-header-actions { width: 100%; }
}

/* ── Breakpoint: small mobile (≤480px) ────────────────────── */
@media (max-width: 480px) {
    .eta-banner__badge { width: 100%; }
}
</style>
@endpush

@endsection
