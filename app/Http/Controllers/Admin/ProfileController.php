<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profil = Profile::first();
        return view('admin.profil.index', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_bengkel'    => 'required|string|max:255',
            'deskripsi'       => 'required|string',
            'visi_misi'       => 'required|string',
            'alamat'          => 'required|string',
            'telepon'         => 'required|string',
            'jam_operasional' => 'required|string',
        ]);

        Profile::findOrFail($id)->update($validated);
        return back()->with('success', 'Profil bengkel berhasil diperbarui!');
    }
}