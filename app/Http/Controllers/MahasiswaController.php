<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMahasiswaRequest;
use Exception;
use App\Models\Mahasiswa;
use Log;

class MahasiswaController extends Controller
{

    public function index()
    {
        return view('Mahasiswa.IndexMahasiswa', [
            'title' => 'Mahasiswa',
            'mahasiswas' => Mahasiswa::all()
        ]);
    }

    public function createView()
    {
        return view("Mahasiswa.FormMahasiswa", [
            'title' => 'Create Mahasiswa',
            'type' => 'CREATE',
        ]);
    }

    public function find($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        return view('Mahasiswa.FormMahasiswa', [
            'mahasiswa' => $mahasiswa,
            'title' => 'Update Mahasiswa',
        ]);
    }

    public function store(CreateMahasiswaRequest $request)
    {
        try {
            $request->validated();

            if (isset($request->id)) {
                /** Update */
                $updateMahasiswa = Mahasiswa::find($request->id);
                $updateMahasiswa->nama = $request->nama;
                $updateMahasiswa->email = $request->email;
                $updateMahasiswa->jurusan = $request->jurusan;
                $updateMahasiswa->angkatan = $request->angkatan;
                $updateMahasiswa->tempat_lahir = $request->tempat_lahir;
                $updateMahasiswa->tanggal_lahir = $request->tanggal_lahir;

                if ($updateMahasiswa->save()) {
                    return redirect()->route('mahasiswa.view')->with('message', 'Berhasil Mengedit Mahasiswa');
                }
            } else {
                $mahasiswa = Mahasiswa::create($request->only(['nama', 'email', 'nim', 'jurusan', 'angkatan', 'tempat_lahir', 'tanggal_lahir']));

                if ($mahasiswa->save()) {
                    return redirect()->route(route: 'mahasiswa.view', )->with('message', 'Berhasil Menambahkan Data');
                }
            }

        } catch (Exception $e) {
            Log::info($e->getMessage());
            return redirect()->route(route: 'mahasiswa.view', )->with('messageError', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $findMahasiswa = Mahasiswa::find($id);

            if (!$findMahasiswa) {
                return redirect()->route('mahasiswa.view')->with('message', 'Mahasiswa Tidak Ditemukan');
            }

            $deleteMahasiswa = $findMahasiswa->delete();
            if ($deleteMahasiswa) {
                return redirect()->route('mahasiswa.view')->with('message', 'Berhasil Menghapus Mahasiswa');
            }

        } catch (Exception $e) {
            return redirect()->route(route: 'mahasiswa.view', )->with('messageError', $e->getMessage());
        }
    }
}
