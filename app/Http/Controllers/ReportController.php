<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessDocument;
use App\Models\DocumentType;
use App\Models\MotherBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display the reporting page with search and filters.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = $this->buildFilteredQuery($request);

        $documents = $query->orderBy('expiry_date', 'asc')->paginate(15);

        // Fetch dropdown options for filters
        if ($user->isSuperAdmin()) {
            $motherBusinesses = MotherBusiness::orderBy('name')->get();
            $businesses = Business::orderBy('name')->get();
        } else {
            $motherBusinesses = MotherBusiness::where('id', $user->mother_business_id)->get();
            $businesses = Business::where('mother_business_id', $user->mother_business_id)->orderBy('name')->get();
        }
        $documentTypes = DocumentType::orderBy('name')->get();

        return view('reports.index', compact('documents', 'motherBusinesses', 'businesses', 'documentTypes'));
    }

    /**
     * Export the filtered list of documents as a CSV file.
     */
    public function export(Request $request)
    {
        $query = $this->buildFilteredQuery($request);
        $documents = $query->orderBy('expiry_date', 'asc')->get();

        $fileName = 'compliance_report_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $columns = [
            'Document Title',
            'Document Type',
            'Document Number',
            'Child Business Branch',
            'Parent Corporate Group',
            'Issue Date',
            'Renewal Request Date',
            'Expiry Date',
            'Current Status',
            'Notes'
        ];

        $callback = function () use ($documents, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel alignment
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns);

            foreach ($documents as $doc) {
                fputcsv($file, [
                    $doc->title,
                    $doc->documentType->name,
                    $doc->document_number,
                    $doc->business->name . ($doc->business->branch_name ? " ({$doc->business->branch_name})" : ''),
                    $doc->business->motherBusiness->name ?? 'N/A',
                    $doc->issue_date->format('Y-m-d'),
                    $doc->renewal_date ? $doc->renewal_date->format('Y-m-d') : 'N/A',
                    $doc->expiry_date->format('Y-m-d'),
                    strtoupper(str_replace('_', ' ', $doc->status)),
                    $doc->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Common query builder for both report listing and exporting.
     */
    private function buildFilteredQuery(Request $request)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $query = BusinessDocument::query();
        } else {
            $query = BusinessDocument::whereHas('business', function ($q) use ($user) {
                $q->where('mother_business_id', $user->mother_business_id);
            });
        }

        $query->with(['business.motherBusiness', 'documentType']);

        // Filter: Search Keyword (matches document title, number, notes or child business name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('business', function ($bq) use ($search) {
                      $bq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter: Mother Business
        if ($request->filled('mother_business_id')) {
            $query->whereHas('business', function ($q) use ($request) {
                $q->where('mother_business_id', $request->mother_business_id);
            });
        }

        // Filter: Child Business
        if ($request->filled('business_id')) {
            $query->where('business_id', $request->business_id);
        }

        // Filter: Document Type
        if ($request->filled('document_type_id')) {
            $query->where('document_type_id', $request->document_type_id);
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: Expiry Date From
        if ($request->filled('expiry_from')) {
            $query->where('expiry_date', '>=', $request->expiry_from);
        }

        // Filter: Expiry Date To
        if ($request->filled('expiry_to')) {
            $query->where('expiry_date', '<=', $request->expiry_to);
        }

        return $query;
    }
}
