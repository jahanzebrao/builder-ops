<?php
namespace App\Http\Controllers;

use App\Mail\AuditRequestMail;
use App\Models\AuditRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AuditController extends Controller
{
    public function store(Request $request)
    {
        // Step 1 — Validate the input
        $request->validate([
            'website_url' => 'required|url|max:255',
            'email'       => 'required|email|max:255',
        ]);

        // Step 2 — Save to database
        $audit = AuditRequest::create([
            'website_url' => $request->website_url,
            'email'       => $request->email,
            'status'      => 'pending',
        ]);

        // Step 3 — Send email (wrapped in try/catch so
        //           a mail failure doesn't break the form)
        try {

            // Send confirmation to the person who submitted
            Mail::to($request->email)
                ->send(new AuditRequestMail(
                    $request->website_url,
                    $request->email
                ));

            // Send notification to yourself
            Mail::to('jazzionfire5115@gmail.com')
                ->send(new AuditRequestMail(
                    $request->website_url,
                    $request->email
                ));

        } catch (\Exception $e) {
            // Log the error but don't crash the page
            Log::error('Audit email failed: ' . $e->getMessage());
        }

        // Step 4 — Return success response to the form
        return response()->json([
            'success' => true,
            'message' => 'Audit request received! Check your email.',
            'id'      => $audit->id,
        ]);
    }
}