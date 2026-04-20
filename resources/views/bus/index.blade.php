<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Bus</title>
<body style="background-color: lightblue;">
    <h1 style="text-align: center;">daftar Armada Bus Kami</h1>

<a href="{{ route('bus.create') }}" style="background-color: #1d7bc7; 
color: white;
padding: 8px 5px;
border:none; 
border-radius: 5px;">Tambah Data</a>
<p>
</p>

@if(session('success'))
    <div>{{ session('success') }}</div>
@endif

<table border="1" style="border-collapse: collapse; width: 100%;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Nomor Bus</th>
            <th>Pabrikan</th>
            <th>Rute</th>
            <th>Nomor Plat</th>
            <th>Nama Pengemudi</th>
            <th>Aksi</th>
        </tr>
    </thead>

<tbody>
@foreach($bus as $b)
    <tr style="background-color: #f2f2f2;">
        <td>{{ $loop->iteration }}</td>
        <td>{{ $b->nomor_bus }}</td>
        <td>{{ $b->pabrikan }}</td>
        <td>{{ $b->rute }}</td>
        <td>{{ $b->nomor_plat }}</td>
        <td>{{ $b->nama_pengemudi }}</td>
        <td>

<a href="{{ route('bus.edit', $b->id) }}" style="background-color:#1d7bc7;
color: white;
padding: 1px 4px; 
border:none;
border-radius: 5px;" >Edit</a>

    <form action="{{ route('bus.destroy', $b->id) }}" 
    method="POST" 
    style="display:inline">

@csrf
@method('DELETE')
<button type="submit"onclick="return confirm('Yakin hapus?')">Hapus</button>

    </form>
    </td>
    </tr>
@endforeach
    </tbody>
    </table>
</body>
</html>