<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('Incoming Lead Request:', $request->all());

        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|regex:/^[0-9]+$/|min:5|max:15',
            'institution' => 'nullable|string|max:255',
            'source' => 'required|in:company_profile,proposal,contact_form,contact_form_ads,ads_polo,ads_kaos',
        ]);

        $lead = Lead::create([
            'name' => $request->name,
            'institution' => $request->institution,
            'whatsapp' => $request->whatsapp,
            'email' => $request->email,
            'source' => $request->source,
            'metadata' => $request->metadata,
        ]);

        // Return the appropriate GDrive link for download sources
        $links = [
            'company_profile' => 'https://drive.google.com/file/d/1vn3TeIUuU8XP_FChb4RFS1FNuh9_jo5r/view?usp=sharing',
            'proposal' => 'https://drive.google.com/file/d/1Pfh38fgXeggzAeLAnnHCmz3xNpa58rGs/view?usp=sharing',
        ];

        return response()->json([
            'success' => true,
            'link' => $links[$request->source] ?? null,
        ]);
    }
}
