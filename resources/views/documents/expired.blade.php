@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title" style="color: var(--danger); display: inline-flex; align-items: center; gap: 8px;">
            <span>🚨</span> Expired Documents
        </h1>
        <p class="page-subtitle">Documents and licenses that have already passed their expiry date and require immediate renewal</p>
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
                    <th>Overdue By</th>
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
                        <td style="color: var(--danger); font-weight: 600;">
                            {{ $doc->expiry_date->format('Y-m-d') }}
                        </td>
                        <td>
                            <span class="badge badge-expired" style="font-size: 12px; font-weight: 700;">
                                {{ abs(now()->startOfDay()->diffInDays($doc->expiry_date->startOfDay(), false)) }} days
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
                            🎉 Fantastic! There are no expired documents in the database.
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
