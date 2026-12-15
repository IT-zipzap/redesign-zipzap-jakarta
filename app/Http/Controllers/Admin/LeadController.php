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
        $query = Lead::latest();
        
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

        if ($request->filled('source') && $request->source !== 'all') {
            $query->where('source', $request->source);
        }

        // Handle Export
        if ($request->has('export') && $request->export === 'excel') {
            return $this->exportCsv($query);
        }

        $leads = $query->paginate(20)->withQueryString();
        return view('admin.data-leads.index', compact('leads'));
    }

    /**
     * Helper to export leads to CSV.
     */
    private function exportCsv($query)
    {
        $leads = $query->cursor();
        $filename = "DATALEADS-" . date('Ymd') . "-" . date('His') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        $columns = ['TANGGAL', 'NAMA', 'INSTANSI', 'WILAYAH', 'WHATSAPP', 'EMAIL', 'SUMBER', 'JUMLAH PCS', 'JENIS ORDER', 'KEBUTUHAN PRODUKSI'];

        // Prefix formula characters so Excel/Sheets never executes cell content from a public form.
        $guard = function ($value) {
            if (! is_string($value) || $value === '') {
                return $value;
            }
            $first = $value[0];
            if (in_array($first, ['=', '+', '@', "\t"], true) || ($first === '-' && strlen($value) > 1)) {
                return "'".$value;
            }

            return $value;
        };

        $callback = function() use($leads, $columns, $guard) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');
            foreach ($leads as $lead) {
                $meta = $lead->metadata ?? [];
                
                // Format WA Number for link
                $waNumber = preg_replace('/[^0-9]/', '', $lead->whatsapp);
                if (str_starts_with($waNumber, '0')) {
                    $waNumber = '62' . substr($waNumber, 1);
                }
                // Provide raw URL to avoid CSV Injection warning in browsers
                $waHyperlink = 'https://wa.me/' . $waNumber;

                $row = [
                    $lead->created_at ? $lead->created_at->format('Y-m-d H:i:s') : '-',
                    $lead->name,
                    $lead->institution,
                    $meta['wilayah'] ?? '-',
                    $waHyperlink,
                    $lead->email,
                    $lead->source,
                    $meta['jumlah_pcs'] ?? '-',
                    $meta['jenis_order'] ?? $meta['jenis_produk'] ?? '-', 
                    $meta['kebutuhan_produksi'] ?? $meta['catatan'] ?? '-',
                ];
                fputcsv($file, array_map($guard, $row), ';');
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}
