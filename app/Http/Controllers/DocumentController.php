<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DocumentController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('business.access', only: ['show', 'edit', 'update', 'destroy', 'viewFile']),
        ];
    }

    /**
     * List all documents.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin()) {
            $query = BusinessDocument::with(['business', 'documentType']);
        } else {
            $query = BusinessDocument::whereHas('business', function ($q) use ($user) {
                $q->where('mother_business_id', $user->mother_business_id);
            })->with(['business', 'documentType']);
        }

        // Apply filters
        if ($request->has('business_id') && $request->business_id != '') {
            $query->where('business_id', $request->business_id);
        }
        if ($request->has('document_type_id') && $request->document_type_id != '') {
            $query->where('document_type_id', $request->document_type_id);
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $documents = $query->orderBy('expiry_date', 'asc')->paginate(10);

        // Dropdowns data
        if ($user->isSuperAdmin()) {
            $businesses = Business::orderBy('name')->get();
        } else {
            $businesses = Business::where('mother_business_id', $user->mother_business_id)->orderBy('name')->get();
        }
        $documentTypes = DocumentType::orderBy('name')->get();

        return view('documents.index', compact('documents', 'businesses', 'documentTypes'));
    }

    /**
     * Show form to create document.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff members cannot upload documents.');
        }
        $preselectedBusinessId = $request->get('business_id');

        if ($user->isSuperAdmin()) {
            $businesses = Business::orderBy('name')->get();
        } else {
            $businesses = Business::where('mother_business_id', $user->mother_business_id)->orderBy('name')->get();
        }
        $documentTypes = DocumentType::orderBy('name')->get();

        return view('documents.create', compact('businesses', 'documentTypes', 'preselectedBusinessId'));
    }

    /**
     * Store new document.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff members cannot upload documents.');
        }

        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'document_type_id' => 'required|exists:document_types,id',
            'title' => 'required|string|max:255',
            'document_number' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'renewal_date' => 'nullable|date|after_or_equal:issue_date',
            'expiry_date' => 'required|date|after:issue_date',
            'file' => 'required|file|mimes:pdf,jpg,png,doc,docx|max:10240', // Max 10MB
            'notes' => 'nullable|string',
        ]);

        // Security check: Verify that non-superadmins actually own this child business
        if (!$user->isSuperAdmin()) {
            $business = Business::find($request->business_id);
            if (!$business || $business->mother_business_id !== $user->mother_business_id) {
                abort(403, 'Unauthorized child business selection.');
            }
        }

        // Upload and store the file privately
        $file = $request->file('file');
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $file->getClientOriginalName());
        $filePath = $file->storeAs('documents', $fileName); // Private storage folder: storage/app/documents

        // Create document entry
        $document = new BusinessDocument();
        $document->business_id = $request->business_id;
        $document->document_type_id = $request->document_type_id;
        $document->title = $request->title;
        $document->document_number = $request->document_number;
        $document->issue_date = $request->issue_date;
        $document->renewal_date = $request->renewal_date;
        $document->expiry_date = $request->expiry_date;
        $document->file_path = $filePath;
        $document->notes = $request->notes;
        // status is automatically calculated and set in booted() static::saving hook
        $document->save();

        return redirect()->route('businesses.show', $request->business_id)
            ->with('success', 'Document uploaded and registered successfully.');
    }

    /**
     * Show document details.
     */
    public function show($id)
    {
        $document = BusinessDocument::with(['business.motherBusiness', 'documentType'])->findOrFail($id);
        return view('documents.show', compact('document'));
    }

    /**
     * Show form to edit document.
     */
    public function edit($id)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff members cannot modify documents.');
        }

        $document = BusinessDocument::findOrFail($id);

        if ($user->isSuperAdmin()) {
            $businesses = Business::orderBy('name')->get();
        } else {
            $businesses = Business::where('mother_business_id', $user->mother_business_id)->orderBy('name')->get();
        }
        $documentTypes = DocumentType::orderBy('name')->get();

        return view('documents.edit', compact('document', 'businesses', 'documentTypes'));
    }

    /**
     * Update document.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff members cannot modify documents.');
        }

        $document = BusinessDocument::findOrFail($id);

        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'document_type_id' => 'required|exists:document_types,id',
            'title' => 'required|string|max:255',
            'document_number' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'renewal_date' => 'nullable|date|after_or_equal:issue_date',
            'expiry_date' => 'required|date|after:issue_date',
            'file' => 'nullable|file|mimes:pdf,jpg,png,doc,docx|max:10240', // Optional on edit
            'notes' => 'nullable|string',
        ]);

        // Security check: Verify that non-superadmins actually own this child business
        if (!$user->isSuperAdmin()) {
            $business = Business::find($request->business_id);
            if (!$business || $business->mother_business_id !== $user->mother_business_id) {
                abort(403, 'Unauthorized child business selection.');
            }
        }

        // If a new file is uploaded, replace the old one
        if ($request->hasFile('file')) {
            // Delete old file
            if (Storage::exists($document->file_path)) {
                Storage::delete($document->file_path);
            }

            // Store new file
            $file = $request->file('file');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('documents', $fileName);
            $document->file_path = $filePath;
        }

        $document->business_id = $request->business_id;
        $document->document_type_id = $request->document_type_id;
        $document->title = $request->title;
        $document->document_number = $request->document_number;
        $document->issue_date = $request->issue_date;
        $document->renewal_date = $request->renewal_date;
        $document->expiry_date = $request->expiry_date;
        $document->notes = $request->notes;
        $document->save(); // hooks will recalculate status

        return redirect()->route('documents.show', $document->id)->with('success', 'Document updated successfully.');
    }

    /**
     * Delete document.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->isStaff()) {
            abort(403, 'Staff members cannot delete documents.');
        }

        $document = BusinessDocument::findOrFail($id);
        
        // Delete actual file
        if (Storage::exists($document->file_path)) {
            Storage::delete($document->file_path);
        }

        $businessId = $document->business_id;
        $document->delete();

        return redirect()->route('businesses.show', $businessId)->with('success', 'Document deleted successfully.');
    }

    /**
     * Secure file download / stream.
     */
    public function viewFile(Request $request, $id)
    {
        $document = BusinessDocument::findOrFail($id);

        if (!Storage::exists($document->file_path)) {
            abort(404, 'Physical file not found on storage server.');
        }

        // If ?download=1 is set, download the file
        if ($request->has('download')) {
            return Storage::download($document->file_path, basename($document->file_path));
        }

        // Return inline stream response
        return Storage::response($document->file_path);
    }

    /**
     * Show documents expiring soon.
     */
    public function expiring()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $documents = BusinessDocument::where('status', 'expiring_soon')
                ->with(['business', 'documentType'])
                ->orderBy('expiry_date', 'asc')
                ->paginate(10);
        } else {
            $documents = BusinessDocument::where('status', 'expiring_soon')
                ->whereHas('business', function ($q) use ($user) {
                    $q->where('mother_business_id', $user->mother_business_id);
                })
                ->with(['business', 'documentType'])
                ->orderBy('expiry_date', 'asc')
                ->paginate(10);
        }

        return view('documents.expiring', compact('documents'));
    }

    /**
     * Show expired documents.
     */
    public function expired()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $documents = BusinessDocument::where('status', 'expired')
                ->with(['business', 'documentType'])
                ->orderBy('expiry_date', 'desc')
                ->paginate(10);
        } else {
            $documents = BusinessDocument::where('status', 'expired')
                ->whereHas('business', function ($q) use ($user) {
                    $q->where('mother_business_id', $user->mother_business_id);
                })
                ->with(['business', 'documentType'])
                ->orderBy('expiry_date', 'desc')
                ->paginate(10);
        }

        return view('documents.expired', compact('documents'));
    }
}
