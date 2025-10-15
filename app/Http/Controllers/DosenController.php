<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateDosenRequest;
use App\Models\Dosen;
use Exception;
use Log;

class DosenController extends Controller
{
        public function index()
    {
        return view('Dosen.DosenIndex', [
            'title' => 'Dosen',
            'dosens' => Dosen::all()
        ]);
    }

    public function createView()
    {
        return view("Dosen.FormDosenIndex", [
            'title' => 'Create Dosen',
            'type' => 'CREATE',
        ]);
    }

    public function find($id)
    {
        $Dosen = Dosen::find($id);

        return view('Dosen.FormDosenIndex', [
            'dosen' => $Dosen,
            'title' => 'Update Dosen',
        ]);
    }

    public function store(CreateDosenRequest $request)
    {
        try {
            $request->validated();

            if (isset($request->id)) {
                /** Update */
                $updateDosen = Dosen::find($request->id);
                $updateDosen->nama = $request->nama;
                $updateDosen->email = $request->email;
                $updateDosen->nip = $request->nip;

                if ($updateDosen->save()) {
                    return redirect()->route('dosen.view')->with('message', 'Berhasil Mengedit Dosen');
                }
            } else {
                $Dosen = Dosen::create($request->only(['nama', 'email', 'nip']));

                if ($Dosen->save()) {
                    return redirect()->route(route: 'dosen.view', )->with('message', 'Berhasil Menambahkan Data');
                }
            }

        } catch (Exception $e) {
            Log::info($e);
            return redirect()->route(route: 'dosen.view', )->with('messageError', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $findDosen = Dosen::find($id);

            if (!$findDosen) {
                return redirect()->route('dosen.view')->with('message', 'Dosen Tidak Ditemukan');
            }

            $deleteDosen = $findDosen->delete();
            if ($deleteDosen) {
                return redirect()->route('dosen.view')->with('message', 'Berhasil Menghapus Dosen');
            }

        } catch (Exception $e) {
            return redirect()->route(route: 'dosen.view', )->with('messageError', $e->getMessage());
        }
    }
}
