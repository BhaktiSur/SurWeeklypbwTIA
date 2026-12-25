<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(request $request)
    {
        $search = $request->input('search');
        $datas = Mahasiswa::when($search, function ($query, $search) {     ///closure function
            return $query->where('nim', 'like', "%$search%")
                ->orWhere('nama', 'like', "%$search%")
                ->orWhere('prodi', 'like', "%$search%");
        })->latest()->paginate(5)->withQueryString(); ///pagination

        return view('mahasiswa', compact('datas', 'search'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        $input = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namafile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namafile);
            $input['foto'] = $namafile;
        }

        Mahasiswa::create($input);

        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function getmahasiswa($id)
    {
        $data = Mahasiswa::findOrfail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $input = $request->except('foto');

        if ($request->HasFile('foto')) {
            if ($data->foto && file::exists(public_path('images/' . $data->foto))) {
                file::delete(public_path('images/' . $data->foto));
            }

            $file = $request->file('foto');
            $namafile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namafile);
            $input['foto'] = $namafile;
        }

        $data->update($input);

        return redirect()->route('mahasiswa')->with('success', 'Data berhasil diupdate.');
    }

    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data berhasil dihapus.');
    }
}
