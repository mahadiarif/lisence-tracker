@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title" style="color: var(--warning); display: inline-flex; align-items: center; gap: 8px;">
            <span>⚠️</span> Expiring Soon
        </h1>
        <p class="page-subtitle">Documents and licenses expiring within the next 30 days that require attention</p>
    </div>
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
                    <th>Expiry Date</th>
                    <th>Days Remaining</th>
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
                        <td style="color: var(--warning); font-weight: 600;">
                            {{ $doc->expiry_date->format('Y-m-d') }}
                        </td>
                        <td>
                            <span class="badge badge-expiring_soon" style="font-size: 12px; font-weight: 700;">
                                {{ now()->startOfDay()->diffInDays($doc->expiry_date->startOfDay(), false) }} days
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('documents.show', $doc->id) }}" class="btn btn-secondary btn-sm">View</a>
                                @if(!Auth::user()->isStaff())
                                    <a href="{{ route('documents.edit', $doc->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--primary); color: var(--primary);">Edit</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            🎉 Awesome! No compliance documents are expiring within the next 30 days.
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
