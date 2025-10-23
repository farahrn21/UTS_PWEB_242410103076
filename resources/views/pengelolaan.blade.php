@extends('layouts.app')

@section('content')
<h2>Pengelolaan Jadwal Kuliah</h2>
<p>Berikut adalah daftar jadwal mata kuliah yang tersedia.</p>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Ruang Kelas</th>
                    <th>Hari</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jadwal as $j)
                <tr>
                    <td>{{ $j['kode'] }}</td>
                    <td>{{ $j['matkul'] }}</td>
                    <td>{{ $j['ruang'] }}</td>
                    <td>{{ $j['hari'] }}</td>
                    <td>{{ $j['jam'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
