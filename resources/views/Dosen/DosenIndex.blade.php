@extends('layouts.layouts')

@section('content')

<div class="w-full min-h-screen bg-gray-100 py-5">
    <div class="w-[85%] mx-auto">
        <div class="flex items-center justify-between">
            <h4 class="text-2xl font-bold">Dosen</h4>
            <a href="http://latihan1.test/dosen/create"> <button
                    class="bg-blue-400 cursor-pointer text-white text-[0.85rem] rounded-full p-2 font-bold">Tambah
                    Dosen</button></a>
        </div>
        <div class="mt-7">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">ID</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Nama</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">NIP</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Email</th>
                        <th class="text-center bg-blue-400 text-white text-sm font-normal py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dosens as $dosen)
                        <tr>
                            <td class="bg-blue-100 py-3 text-center border-b border-gray-100">{{ $dosen->id }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $dosen->nama }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $dosen->nip }}</td>
                            <td class="bg-blue-100 py-3 text-center">{{ $dosen->email }}</td>
                            <td class="bg-blue-100 py-3 text-center flex items-center justify-center gap-x-2">
                                <form action="{{ route('dosen.delete', $dosen->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-400 text-white rounded-md p-1 text-[0.8rem] cursor-pointer">Delete</button>
                                </form>
                                <a href="{{ route('dosen.edit', $dosen->id) }}">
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