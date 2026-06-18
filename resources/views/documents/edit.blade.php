@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Document Registry</h1>
        <p class="page-subtitle">Modify registry details for {{ $document->title }}</p>
    </div>
    <div>
        <a href="{{ route('documents.show', $document->id) }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<div class="card">
    <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="business_id">Target Child Business Branch</label>
                <select name="business_id" id="business_id" class="form-control" required>
                    @foreach($businesses as $b)
                        <option value="{{ $b->id }}" {{ old('business_id', $document->business_id) == $b->id ? 'selected' : '' }}>
                            {{ $b->name }} {{ $b->branch_name ? "({$b->branch_name})" : '' }}
                        </option>
                    @endforeach
                </select>
                @error('business_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="document_type_id">Compliance Document Type</label>
                <select name="document_type_id" id="document_type_id" class="form-control" required>
                    @foreach($documentTypes as $dt)
                        <option value="{{ $dt->id }}" {{ old('document_type_id', $document->document_type_id) == $dt->id ? 'selected' : '' }}>
                            {{ $dt->name }}
                        </option>
                    @endforeach
                </select>
                @error('document_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title">Document / License Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $document->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="document_number">Document / License ID Number</label>
                <input type="text" name="document_number" id="document_number" class="form-control" value="{{ old('document_number', $document->document_number) }}" required>
                @error('document_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="issue_date">Date of Issue</label>
                <input type="date" name="issue_date" id="issue_date" class="form-control" value="{{ old('issue_date', $document->issue_date->format('Y-m-d')) }}" required>
                @error('issue_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="renewal_date">Renewal Request Date (Optional)</label>
                <input type="date" name="renewal_date" id="renewal_date" class="form-control" value="{{ old('renewal_date', $document->renewal_date ? $document->renewal_date->format('Y-m-d') : '') }}">
                @error('renewal_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="expiry_date">Date of Expiry</label>
                <input type="date" name="expiry_date" id="expiry_date" class="form-control" value="{{ old('expiry_date', $document->expiry_date->format('Y-m-d')) }}" required>
                @error('expiry_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="file">Replace Document File (Optional - PDF, JPG, PNG, DOC, DOCX - Max 10MB)</label>
                <input type="file" name="file" id="file" class="form-control" style="padding: 8px 12px;">
                <div style="font-size: 11px; color: var(--text-muted); margin-top: 5px;">Leave empty to keep current file.</div>
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="notes">Notes / Action Details</label>
                <textarea name="notes" id="notes" class="form-control" style="min-height: 80px;">{{ old('notes', $document->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <a href="{{ route('documents.show', $document->id) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Document</button>
        </div>
    </form>
</div>
@endsection
