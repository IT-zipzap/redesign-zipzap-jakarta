<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\LandingPageContent;
use Illuminate\Support\Facades\Storage;

class LandingPageContentController extends Controller
{
    public function edit($type)
    {
        if (!in_array($type, ['kaos', 'polo'])) {
            abort(404);
        }

        // Ambil semua data content untuk tipe ini, bentuk jadi key-value format [section => content_array]
        $contents = LandingPageContent::where('landing_type', $type)
            ->get()
            ->keyBy('section')
            ->map(function ($item) {
                return $item->content;
            })
            ->toArray();

        return view('admin.landingpage-content.index', compact('type', 'contents'));
    }

    public function update(Request $request, $type)
    {
        if (!in_array($type, ['kaos', 'polo'])) {
            abort(404);
        }

        $data = $request->except(['_token', '_method']);

        foreach ($data as $section => $contentData) {
            
            // Proses file uploads jika ada di dalam array contentData (seperti dari Repeater)
            // Khusus Laravel, request()->all() otomatis mengubah file upload menjadi objek UploadedFile
            $contentData = $this->processSectionData($contentData, "landing-pages/{$type}/{$section}");

            LandingPageContent::updateOrCreate(
                ['landing_type' => $type, 'section' => $section],
                ['content' => $contentData]
            );
        }

        return redirect()->back()->with('success', 'Konten landing page ' . strtoupper($type) . ' berhasil diperbarui!');
    }

    /**
     * Rekursif untuk mencari dan menyimpan file upload di dalam array (Repeater).
     */
    private function processSectionData($data, $pathPrefix)
    {
        if (!is_array($data)) {
            return $data;
        }

        foreach ($data as $key => $value) {
            if ($value instanceof \Illuminate\Http\UploadedFile) {
                // VALIDASI KEAMANAN FILE (Mencegah Remote Code Execution)
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
                if (!in_array($value->getMimeType(), $allowedMimes)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => "File {$value->getClientOriginalName()} ditolak. Hanya format gambar standar yang diperbolehkan."
                    ]);
                }
                
                // Simpan file baru
                $data[$key] = $value->store($pathPrefix, 'public');
                
                // Hapus key hidden '_old' jika ada supaya tidak masuk ke DB
                $oldKey = $key . '_old';
                if (isset($data[$oldKey])) {
                    if (Storage::disk('public')->exists($data[$oldKey])) {
                        Storage::disk('public')->delete($data[$oldKey]);
                    }
                    unset($data[$oldKey]);
                }
            } elseif (is_array($value)) {
                $data[$key] = $this->processSectionData($value, $pathPrefix);
            }
            
            // Jika tidak ada file baru yang diupload, tapi ada input '_old', kita pertahankan value lama
            if (!($value instanceof \Illuminate\Http\UploadedFile) && is_string($key) && !str_ends_with($key, '_old')) {
                $oldKey = $key . '_old';
                if (isset($data[$oldKey]) && empty($value)) {
                    $data[$key] = $data[$oldKey];
                    unset($data[$oldKey]);
                }
            }
            
            // Hapus _old key kalau masih nyisa
            if (is_string($key) && str_ends_with($key, '_old')) {
                unset($data[$key]);
            }
        }
        
        return $data;
    }
}
