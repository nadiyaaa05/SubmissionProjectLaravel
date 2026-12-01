<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\jurusan;

class JurusanController extends Controller
{
 public function index()
 {
    /*$jurusans = Jurusan::orderBy('nama')->get();
    return view('jurusan.index', compact('jurusans'));
 }

 public function show($id)
 {
    $jurusans = Jurusan::findOrFail($id);
    return view('jurusan.show', compact('jurusans'));*/
   $jurusans = Jurusan::all();
      return view('jurusan.index', compact('jurusans'));
 }

 public function show($id)
{
    $data = Jurusan::findOrFail($id);

    return view('jurusan.show', [
        'jurusan' => $data
    ]);
}
 public function create()
 {
   return view('jurusan.create');
 }

 public function store(Request $request)
 {
   $request->validate([
      'kode'=> 'required|string|max:20|unique:jurusans,kode',
      'nama'=> 'required|string|max:100',
      'jenjang'=> 'required|string|max:20',
      'akreditasi'=> 'required|string|max:10',
      'keterangan'=> 'nullable|string',
      
   ]);
   
   Jurusan::create([
      'kode'=> $request->kode,
      'nama'=> $request->nama,
      'jenjang'=> $request->jenjang,
      'akreditasi'=> $request->akreditasi,
      'keterangan'=> $request->keterangan,
 ]);
   return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan.');
   }


 public function edit($id){
   $jurusan = Jurusan::findOrFail($id);

   return view ('jurusan.edit', compact('jurusan'));
}

 public function update(Request $request, $id)
{
   $jurusan = Jurusan::findOrFail($id);
   $request->validate([
      'kode' => 'required|string|max:20|unique:jurusans,kode,' . $id,
      'nama'=> 'required|string|max:100',
      'jenjang'=> 'required|string|max:20',
      'akreditasi'=> 'required|string|max:10',
      'keterangan'=> 'nullable|string',
   ]);

   $jurusan->update([
      'kode'=> $request->kode,
      'nama'=> $request->nama,
      'jenjang'=> $request->jenjang,
      'akreditasi'=> $request->akreditasi,
      'keterangan'=> $request->keterangan,
   ]);

   return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil diubah.');
}
}