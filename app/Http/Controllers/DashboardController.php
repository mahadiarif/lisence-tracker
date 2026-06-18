<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessDocument;
use App\Models\DocumentType;
use App\Models\MotherBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Base queries scoped by role
        if ($user->isSuperAdmin()) {
            $motherQuery = MotherBusiness::query();
            $businessQuery = Business::query();
            $documentQuery = BusinessDocument::query();
        } else {
            $motherQuery = MotherBusiness::where('id', $user->mother_business_id);
            $businessQuery = Business::where('mother_business_id', $user->mother_business_id);
            $documentQuery = BusinessDocument::whereHas('business', function ($q) use ($user) {
                $q->where('mother_business_id', $user->mother_business_id);
            });
        }

        // Apply quick dashboard filters if provided
        $filterBusiness = $request->get('business_id');
        $filterDocType = $request->get('document_type_id');
        $filterStatus = $request->get('status');

        if ($filterBusiness) {
            $documentQuery->where('business_id', $filterBusiness);
        }
        if ($filterDocType) {
            $documentQuery->where('document_type_id', $filterDocType);
        }
        if ($filterStatus) {
            $documentQuery->where('status', $filterStatus);
        }

        // Clone base query for cards stats
        $statsDocQuery = clone $documentQuery;

        // Stat Card Counts
        $totalMother = $motherQuery->count();
        $totalBusiness = $businessQuery->count();
        $totalDocs = $statsDocQuery->count();
        
        $activeDocs = (clone $statsDocQuery)->where('status', 'active')->count();
        $expiringDocs = (clone $statsDocQuery)->where('status', 'expiring_soon')->count();
        $expiredDocs = (clone $statsDocQuery)->where('status', 'expired')->count();

        // Expiring Soon List (next 30 days)
        $expiringSoonList = (clone $documentQuery)
            ->where('status', 'expiring_soon')
            ->with(['business', 'documentType'])
            ->orderBy('expiry_date', 'asc')
            ->limit(5)
            ->get();

        // Expired List
        $expiredList = (clone $documentQuery)
            ->where('status', 'expired')
            ->with(['business', 'documentType'])
            ->orderBy('expiry_date', 'desc')
            ->limit(5)
            ->get();

        // Recently Uploaded Documents
        $recentDocsList = (clone $documentQuery)
            ->with(['business', 'documentType'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Dropdown filter data
        if ($user->isSuperAdmin()) {
            $filterBusinesses = Business::orderBy('name')->get();
        } else {
            $filterBusinesses = Business::where('mother_business_id', $user->mother_business_id)->orderBy('name')->get();
        }
        $filterDocTypes = DocumentType::orderBy('name')->get();

        return view('dashboard', [
            'totalMother' => $totalMother,
            'totalBusiness' => $totalBusiness,
            'totalDocs' => $totalDocs,
            'activeDocs' => $activeDocs,
            'expiringDocs' => $expiringDocs,
            'expiredDocs' => $expiredDocs,
            'expiringSoonList' => $expiringSoonList,
            'expiredList' => $expiredList,
            'recentDocsList' => $recentDocsList,
            'filterBusinesses' => $filterBusinesses,
            'filterDocTypes' => $filterDocTypes,
            'selectedBusiness' => $filterBusiness,
            'selectedDocType' => $filterDocType,
            'selectedStatus' => $filterStatus,
        ]);
    }
}
