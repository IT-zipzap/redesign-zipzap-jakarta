<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('sort_order')->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $path = $request->file('logo')->store('clients', 'public');

        Client::create([
            'name' => $request->name,
            'logo' => $path,
            'sort_order' => Client::max('sort_order') + 1
        ]);

        return redirect()->route('admin.home')->with('success', 'Logo client berhasil ditambahkan.');
    }

    public function destroy(Client $client)
    {
        // Delete the file from storage
        if ($client->logo && Storage::disk('public')->exists($client->logo)) {
            Storage::disk('public')->delete($client->logo);
        }

        $client->delete();
        return redirect()->back()->with('success', 'Logo client berhasil dihapus.');
    }
}
