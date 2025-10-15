@extends('layouts.layouts')

@section('content')

<div class="w-full min-h-screen bg-gray-100 py-5">
    <div class="w-[85%] mx-auto">
        <div class="flex items-center justify-between">
            <h4 class="text-2xl font-bold">Mahasiswa</h4>
            <a href="http://latihan1.test/mahasiswa/create"> <button
                    class="bg-blue-400 cursor-pointer text-white text-[0.85rem] rounded-full p-2 font-bold">Tambah
                    Mahasiswa</button></a>
        </div>
        <div class="mt-7">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">ID</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Nama</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">NIM</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Email</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Tanggal Lahir</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Jurusan</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Angkatan</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $mahasiswa)
                        <tr>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->id }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->nama }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->nim }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->email }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->tanggal_lahir }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->jurusan }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $mahasiswa->angkatan }}</td>
                            <td class="bg-blue-100 py-3 text-center flex items-center gap-x-2 justify-center">
                                <form action="{{ route('mahasiswa.delete', $mahasiswa->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-400 text-white rounded-md p-1 text-[0.8rem] cursor-pointer">Delete</button>
                                </form>
                                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}">
                                    <button
                                        class="bg-green-400 text-white p-1 rounded-md text-[0.8rem] cursor-pointer">Tambah MK</button>
                                </a>
                                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}">
                                    <button
                                        class="bg-yellow-400 text-white p-1 rounded-md text-[0.8rem] cursor-pointer">Edit</button>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endSection()