<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMataKuliahRequest;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Exception;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        return view('MataKuliah.IndexMataKuliah', [
            'title' => 'Mahasiswa',
            'matakuliahs' => MataKuliah::with(['dosen'])->get(),
        ]);
    }

    public function createView()
    {
        return view("MataKuliah.FormMataKuliah", [
            'title' => 'Create Mata Kuliah',
            'type' => 'CREATE',
            'dosens' => Dosen::all()
        ]);
    }

    public function find($id)
    {
        $matakuliah = MataKuliah::find($id);

        return view('MataKuliah.FormMataKuliah', [
            'matakuliah' => $matakuliah,
            'title' => 'Update Mata Kuliah',
        ]);
    }

    public function store(CreateMataKuliahRequest $request)
    {
        try {
            $request->validated();

            if (isset($request->id)) {
                /** Update */
                $updatemk = MataKuliah::find($request->id);
                $updatemk->kode_mk = $request->kode_mk;
                $updatemk->nama_mk = $request->nama_mk;
                $updatemk->dosen_id = $request->dosen_id;

                if ($updatemk->save()) {
                    return redirect()->route('mata_kuliah.view')->with('message', 'Berhasil Mengedit Mahasiswa');
                }
            } else {
                $mahasiswa = MataKuliah::create($request->only(['kode_mk', 'nama_mk', 'dosen_id']));

                if ($mahasiswa->save()) {
                    return redirect()->route(route: 'mata_kuliah.view', )->with('message', 'Berhasil Menambahkan Data');
                }
            }

        } catch (Exception $e) {
            return redirect()->route(route: 'mata_kuliah.view', )->with('messageError', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $findmk = MataKuliah::find($id);

            if (!$findmk) {
                return redirect()->route('mata_kuliah.view')->with('message', 'Mahasiswa Tidak Ditemukan');
            }

            $deletemk = $findmk->delete();
            if ($deletemk) {
                return redirect()->route('mata_kuliah.view')->with('message', 'Berhasil Menghapus Mahasiswa');
            }

        } catch (Exception $e) {
            return redirect()->route(route: 'mata_kuliah.view', )->with('messageError', $e->getMessage());
        }
    }
}
