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
            'email' => 'nullable|email|max:255',
            'metadata' => 'nullable|array',
            'source' => 'required|in:company_profile,proposal,contact_form,contact_form_ads,ads_polo,ads_kaos,warna_kaos,size_chart_kaos,warna_polo,size_chart_polo,warna_kemeja,size_chart_kemeja',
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
            
            // Direct download links for Kaos
            'warna_kaos' => 'https://drive.google.com/uc?export=download&id=1KpfdpwadWYq3eRA2opy5OUYhgHc79o9r',
            'size_chart_kaos' => 'https://drive.google.com/uc?export=download&id=1k10k0gEE3-_DBRL6Ieht6wfnkc3l5VSq',
            
            // Direct download links for Polo
            'warna_polo' => 'https://drive.google.com/uc?export=download&id=1gcf_iQLz0cGAaLv6LBkenZJudPm7R3Wx',
            'size_chart_polo' => 'https://drive.google.com/uc?export=download&id=1A5mWit8VvbeWOuJay19V0T81dwAuRIv1',
            
            // Direct download links for Kemeja
            'warna_kemeja' => 'https://drive.google.com/uc?export=download&id=1O8RDGnqBV7R4JRYL-wsB9qsnEAgWev_q',
            'size_chart_kemeja' => 'https://drive.google.com/uc?export=download&id=1XM9sW9JgiDphH_0-hdLfCnKlFHx-0Mas',
        ];

        return response()->json([
            'success' => true,
            'link' => $links[$request->source] ?? null,
        ]);
    }
}
