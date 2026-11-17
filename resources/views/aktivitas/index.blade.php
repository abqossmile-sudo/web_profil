
@extends('layouts.app')

@section('title', 'Aktivitas')

@section('content')

    <h2>Aktivitas Saya</h2>
    <p>Berikut beberapa kegiatan yang sedang saya pelajari......</p>
    
        <div class="container mt-5 mb-5">
        <a href="{{ route('aktivitas.create') }}" class="btn btn-primary" style="width: auto; display: inline-block;">Tambah Aktivitas</a>   
            <table  class =" tabel table-bordered" border="1">
                <thead>
                    <tr>
                        <th>Nama Aktivitas</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->nama_aktivitas }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->status ? 'Selesai' : 'Belum Selesai' }}</td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sama" onclick="window.location.href='{{ route('aktivitas.edit', $item->id) }}'">Edit</button>

                                <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sama" onclick="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
@endsection

