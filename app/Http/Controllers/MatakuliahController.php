<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\matakuliah;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = matakuliah::all();
        return view('matakuliah.index', compact('matakuliahs'));
    }

    public function create()
    {
        return view('matakuliah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_matakuliah' => 'required|string|max:20|unique:matakuliah,kode_matakuliah',
            'nama_matakuliah' => 'required|string|max:100',
            'sks' => 'integer|required|between:1,6'
        ]);

        matakuliah::create($data);
        return redirect()->route('matakuliah.index')->with('success', 'Data mata kuliah berhasil ditambahkan!!!!!!');
    }

    public function show($id)
    {
        $matakuliah = matakuliah::findOrFail($id);
        return view('matakuliah.show', compact('matakuliah'));
    }
}
