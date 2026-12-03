<?php

namespace App\Http\Controllers;

use App\Models\DemoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DemoRequestController extends Controller
{
    public const BUSINESS_TYPES = ['Travel Agency', 'Tour Operator', 'Hotel Business', 'Travel Entrepreneur', 'Other'];

    public const SOLUTIONS = [
        'B2C Hotel Booking Software',
        'B2B Agent Portal',
        'Complete B2B + B2C Platform',
        'Custom Software Solution',
    ];

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'company'             => 'nullable|string|max:255',
            'email'               => 'required|email|max:255',
            'whatsapp'            => 'nullable|string|max:50',
            'country'             => 'required|string|max:100',
            'business_type'       => 'required|string|in:' . implode(',', self::BUSINESS_TYPES),
            'interested_solution' => 'required|string|in:' . implode(',', self::SOLUTIONS),
            'message'             => 'nullable|string|max:2000',
        ], [
            'business_type.in'       => 'Please choose a business type from the list.',
            'interested_solution.in' => 'Please choose a solution from the list.',
        ]);

        $data = [
            'name'     => $validated['name'],
            'company'  => $validated['company'] ?? null,
            'email'    => $validated['email'],
            'whatsapp' => $validated['whatsapp'] ?? null,
            'country'  => $validated['country'],
            'message'  => $validated['message'] ?? null,
            // Legacy NOT NULL columns from the original demo form.
            'total_employees' => '-',
            'budget'          => '-',
        ];

        // Store the new lead fields in their own columns once the migration has run;
        // until then, keep them in the message so no lead information is lost.
        if (Schema::hasColumn('demo_requests', 'business_type')) {
            $data['business_type']       = $validated['business_type'];
            $data['interested_solution'] = $validated['interested_solution'];
        } else {
            $data['message'] = trim(
                "Business type: {$validated['business_type']}\n" .
                "Interested solution: {$validated['interested_solution']}\n\n" .
                ($validated['message'] ?? '')
            );
        }

        DemoRequest::create($data);

        return redirect()->route('demo.thankyou')->with('lead_submitted', true);
    }
}
