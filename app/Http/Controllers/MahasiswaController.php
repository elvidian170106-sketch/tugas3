<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswa',
            'semester' => 'required',
            'foto' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoName = null;
        if ($request->foto) {
            $fotoName = time().'.'.$request->foto->extension();
            $request->foto->move(public_path('foto'), $fotoName);
        }

        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'semester' => $request->semester,
            'foto' => $fotoName,
        ]);

        return redirect()->route('mahasiswa.index');
    }

    public function destroy($id)
    {
        $mhs = Mahasiswa::findOrFail($id);

        if ($mhs->foto && file_exists(public_path('foto/'.$mhs->foto))) {
            unlink(public_path('foto/'.$mhs->foto));
        }

        $mhs->delete();
        return redirect()->route('mahasiswa.index');
    }
}