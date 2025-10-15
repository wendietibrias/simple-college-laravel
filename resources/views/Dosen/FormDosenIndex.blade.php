@extends('layouts.layouts')

@section('content')
    <div class="w-full bg-gray-800 p-7">
        <div class="w-[90%] mx-auto">
            @if(isset($messageError))
                <div class="bg-red-100 text-red-400">
                    <p>{{ $messageError }}</p>
                </div>

            @elseif(isset($message))
                <div class="bg-green-100 text-green-400">
                    <p>{{ $message }}</p>
                </div>
            @endif

            <h2 class="text-left text-white font-bold text-2xl uppercase">Create dosen</h2>
            <form method="POST" action="{{ route("dosen.create") }}" class="flex flex-col mt-7 gap-y-3">
                @csrf

                @if(isset($dosen) && $dosen)
                    <input type="hidden" name="type" value="edit" />
                    <input type="hidden" name="id" value="{{ isset($dosen) ? $dosen->id : null }}">
                @endif
                <div class="flex items-center gap-x-4">
                    <label class="text-white text-sm d-block w-[100px]">Nama</label>
                    <input value="{{ (isset($dosen) ? $dosen->nama : '') }}" name="nama" placeholder="Nama"
                        class="outline-none text-[0.85rem] rounded-sm bg-white border-none p-1 w-[60%]">
                    @error('nama')
                        <p class="text-red-400 text-[0.85rem] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center gap-x-4">
                    <label class="text-white text-sm d-block w-[100px]">Email</label>
                    <input value="{{ (isset($dosen) ? $dosen->email : '') }}" name="email" placeholder="Email" type="email"
                        class="outline-none text-[0.85rem] rounded-sm bg-white border-none p-1 w-[60%]">
                    @error('email')
                        <p class="text-red-400 text-[0.85rem] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center mt-2 gap-x-4">
                    <label class="text-white text-sm w-[100px]">NIP</label>
                    <input value="{{ (isset($dosen) ? $dosen->nip : '') }}" name="nip" placeholder="NIP"
                        class="outline-none text-[0.85rem] rounded-sm bg-white border-none p-1 w-[60%]">
                    @error('nip')
                        <p class="text-red-400 text-[0.85rem] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center gap-x-3 mt-7">
                    @if(isset($dosen))
                        <button type="submit" class="outline-none text-white bg-blue-400 rounded-sm py-1 px-4">Simpan
                            Perubahan</button>
                    @else
                        <button type="submit" class="outline-none text-white bg-blue-400 rounded-sm py-1 px-4">Submit</button>
                    @endif
                    <a href="http://latihan1.test/dosen">
                        <button type="button"
                            class="outline-none text-white bg-blue-400 rounded-sm py-1 px-4">Cancel</button></a>
                </div>
            </form>
        </div>
    </div>
@endsection