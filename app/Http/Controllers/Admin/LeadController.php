<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    /**
     * Display a listing of the leads with filter and export capabilities.
     */
    public function index(Request $request)
    {
        $query = Lead::oldest();
        
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('institution', 'like', "%{$s}%")
                  ->orWhere('whatsapp', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        // Handle Export
        if ($request->has('export') && $request->export === 'excel') {
            return $this->exportCsv($query);
        }

        $leads = $query->paginate(20)->withQueryString();
        return view('admin.leads.index', compact('leads'));
    }

    /**
     * Helper to export leads to CSV.
     */
    private function exportCsv($query)
    {
        $leads = $query->get();
        $filename = "DATALEADS-" . date('Ymd') . "-" . date('His') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        $columns = ['TANGGAL', 'NAMA', 'INSTANSI', 'WHATSAPP', 'EMAIL', 'SUMBER', 'JUMLAH PCS', 'JENIS PRODUK', 'CATATAN'];
        
        $callback = function() use($leads, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');
            foreach ($leads as $lead) {
                $meta = $lead->metadata ?? [];
                $row = [
                    $lead->created_at ? $lead->created_at->format('Y-m-d H:i:s') : '-',
                    $lead->name,
                    $lead->institution,
                    "'" . $lead->whatsapp, // Quote prevents scientific notation in excel
                    $lead->email,
                    $lead->source,
                    $meta['jumlah_pcs'] ?? '-',
                    $meta['jenis_produk'] ?? '-', 
                    $meta['catatan'] ?? '-',
                ];
                fputcsv($file, $row, ';');
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}
