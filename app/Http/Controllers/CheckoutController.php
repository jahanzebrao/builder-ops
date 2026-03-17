<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Plan details stored here
    private array $plans = [
        'starter' => [
            'name'     => 'Starter',
            'price'    => 299,
            'currency' => 'USD',
            'features' => [
                '200+ point technical audit',
                'UX & mobile review',
                'SEO health check',
                'Written report + video walkthrough',
                '1 strategy call (30 min)',
            ],
        ],
        'fix-and-launch' => [
            'name'     => 'Fix & Launch',
            'price'    => 1299,
            'currency' => 'USD',
            'features' => [
                'Everything in Starter',
                'All bugs fixed & errors resolved',
                'Laravel / PHP backend repair',
                'React frontend improvements',
                'Full SEO implementation',
                '2 weeks post-launch support',
            ],
        ],
        'managed' => [
            'name'     => 'Managed',
            'price'    => 399,
            'currency' => 'USD',
            'billing'  => 'monthly',
            'features' => [
                'Monthly audit & health report',
                'Unlimited bug fixes',
                'Security & PHP updates',
                'Hosting & backup management',
                'Priority WhatsApp support',
            ],
        ],
    ];

    public function show(string $plan)
    {
        // If plan doesn't exist, redirect home
        if (!array_key_exists($plan, $this->plans)) {
            return redirect()->route('home');
        }

        $planData = $this->plans[$plan];

        return view('checkout', compact('planData', 'plan'));
    }
    public function order(Request $request)
    {
        $request->validate([
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|max:255',
            'website'        => 'required|url|max:255',
            'payment_method' => 'required|string',
            'plan'           => 'required|string',
        ]);

        // Save to database
        \App\Models\AuditRequest::create([
            'website_url' => $request->website,
            'email'       => $request->email,
            'name'        => $request->first_name . ' ' . $request->last_name,
            'phone'       => $request->phone,
            'status'      => 'pending',
            'notes'       => 'Plan: ' . $request->plan . ' | Payment: ' . $request->payment_method . ' | ' . $request->message,
        ]);

        // Send confirmation email
        // Mail::to($request->email)->send(new OrderConfirmation($request->all()));

        return back()->with('order_success', 'Order received! We will contact you within 2 hours to confirm payment and start your audit.');
    }
}
