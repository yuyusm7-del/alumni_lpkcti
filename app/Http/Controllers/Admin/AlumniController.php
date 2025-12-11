<?php

// app/Http/Controllers/Admin/AlumniController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    // READ: Menampilkan daftar semua Alumni
    public function index()
    {
        $alumni = Alumni::latest()->paginate(10);
        return view('admin.alumni.index', compact('alumni'));
    }

    // CREATE: Menampilkan form untuk menambah Alumni
    public function create()
    {
        return view('admin.alumni.create');
    }

    // CREATE: Menyimpan data Alumni baru
    public function store(Request $request)
    {
        // 1. Validasi Data dan File
        $validatedData = $request->validate([
            'nim' => 'required|unique:alumnis|max:20',
            'nama' => 'required|max:100',
            'jurusan' => 'required|max:50',
            'tahun_lulus' => 'required|integer|min:1900|max:' . date('Y'),
            'pekerjaan' => 'nullable|max:100',
            'email' => 'required|email|unique:alumnis',

            // Validasi File
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Wajib, maks 2MB
            'sertifikat' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120', // Opsional, maks 5MB
        ]);

        $alumniData = $validatedData;
        $baseFolder = 'alumni';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();

            // Contoh nama file: foto-nim-20250101-random.jpg
            $fileName = 'foto-' . $alumniData['nim'] . '-' . time() . '.' . $extension;

            // Simpan ke disk 'public', di path: storage/app/public/alumni/foto/namafile.jpg
            $fotoPath = $file->storeAs($baseFolder . '/foto', $fileName, 'public');

            // Path yang disimpan di database
            $alumniData['foto'] = $fotoPath;
        }

        // 3. Unggah Sertifikat (jika ada) menggunakan storeAs
        if ($request->hasFile('sertifikat')) {
            $file = $request->file('sertifikat');
            $extension = $file->getClientOriginalExtension();

            // Contoh nama file: sertifikat-nim-20250101-random.pdf
            $fileName = 'sertifikat-' . $alumniData['nim'] . '-' . time() . '.' . $extension;

            // Simpan ke disk 'public', di path: storage/app/public/alumni/sertifikat/namafile.pdf
            $sertifikatPath = $file->storeAs($baseFolder . '/sertifikat', $fileName, 'public');

            // Path yang disimpan di database
            $alumniData['sertifikat'] = $sertifikatPath;
        }

        // 4. Buat record Alumni
        Alumni::create($alumniData);

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data Alumni berhasil ditambahkan, termasuk file yang diunggah.');
    }

    // READ: Menampilkan detail Alumni (Opsional)
    public function show(Alumni $alumni)
    {
        return view('admin.alumni.show', compact('alumni'));
    }

    // UPDATE: Menampilkan form edit Alumni
    public function edit(Alumni $alumni)
    {
        return view('admin.alumni.edit', compact('alumni'));
    }

    // UPDATE: Menyimpan perubahan data Alumni
    public function update(Request $request, Alumni $alumni)
    {
        $request->validate([
            'nim' => 'required|max:20|unique:alumnis,nim,' . $alumni->id,
            'nama' => 'required|max:100',
            'jurusan' => 'required|max:50',
            'tahun_lulus' => 'required|integer|min:1900|max:' . date('Y'),
            'pekerjaan' => 'nullable|max:100',
            'email' => 'required|email|unique:alumnis,email,' . $alumni->id,
        ]);

        $alumni->update($request->all());

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data Alumni berhasil diperbarui.');
    }

    // DELETE: Menghapus data Alumni
    public function destroy(Alumni $alumni)
    {
        $alumni->delete();

        return redirect()->route('admin.alumni.index')
            ->with('success', 'Data Alumni berhasil dihapus.');
    }
}
