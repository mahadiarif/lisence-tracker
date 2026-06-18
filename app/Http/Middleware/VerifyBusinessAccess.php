<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Business;
use App\Models\BusinessDocument;
use App\Models\MotherBusiness;
use Symfony\Component\HttpFoundation\Response;

class VerifyBusinessAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // If Super Admin, let them pass everything
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // 1. Check Mother Business parameter
        $motherBusinessParam = $request->route('mother_business');
        if ($motherBusinessParam) {
            $motherId = $motherBusinessParam instanceof MotherBusiness 
                ? $motherBusinessParam->id 
                : (int)$motherBusinessParam;

            if ($user->mother_business_id !== $motherId) {
                abort(403, 'Unauthorized access to this mother business data.');
            }
        }

        // 2. Check Child Business parameter
        $businessParam = $request->route('business');
        if ($businessParam) {
            $business = $businessParam instanceof Business 
                ? $businessParam 
                : Business::find($businessParam);

            if (!$business || $user->mother_business_id !== $business->mother_business_id) {
                abort(403, 'Unauthorized access to this business data.');
            }
        }

        // 3. Check Document parameter
        $documentParam = $request->route('document');
        if ($documentParam) {
            $document = $documentParam instanceof BusinessDocument 
                ? $documentParam 
                : BusinessDocument::find($documentParam);

            if (!$document) {
                abort(404, 'Document not found.');
            }

            $business = $document->business;
            if (!$business || $user->mother_business_id !== $business->mother_business_id) {
                abort(403, 'Unauthorized access to this document.');
            }
        }

        return $next($request);
    }
}
