<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

use function PHPSTORM_META\type;

class MahasiswaController extends Controller
{
    public function index(){
        $data = Mahasiswa::with('kelas')->get();
        $kelas = Kelas::all();
        return view('mahasiswa.index', compact('data','kelas'));
    }

    public function create()
    {
        $kelas = Kelas::all(); 
        return view('mahasiswa.create', compact('kelas'));
    }


    public function store(Request $request){
        $request->validate([
            'nim' => 'required|string|max:50|unique:mahasiswa,nim',
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',  
        ]);

        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->back()->with(['alert'=> 'Data mahasiswa berhasil ditambahkan!', 'type'=>'success']);
    }

      //Edit
    public function edit($id)
    {
        $mhs = Mahasiswa::findOrfail($id);
        $kelas = Kelas::all();
        return view('mahasiswa.edit', compact('mhs', 'kelas'));
    }

    //Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim'  => 'required',
            'jurusan_id' => 'required',
            'kelas_id' => 'required'
        ]);

        $mhs = Mahasiswa::findOrfail($id);
        $mhs->update($request->only('nama','nim', 'kelas_id'));

        return redirect()->route('mahasiswa.index')->with(['alert' => 'Data diupdate!', 'type' => 'success']);
    }

    //Delete
    public function destroy($id)
    {
        $mhs = Mahasiswa::findOrfail($id);
        $mhs->delete();

        return redirect()->route('mahasiswa.index')->with(['alert' => 'Data berhasil dihapus!', 'type' => 'fail']);
    }
}
