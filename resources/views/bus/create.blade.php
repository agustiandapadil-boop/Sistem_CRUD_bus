<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Bus</title>
<body style="background-color:lightblue;">

<div>
    <h2 style="text-align: center;">Tambah Data Bus</h2>

<form action="{{ route('bus.store') }}" method="POST">
@csrf
<div>
    <label>Nomor Bus</label>
    <input type="number" name="nomor_bus" required>
</div>

<div>
    <label>pabrikan</label>
    <input type="text" name="pabrikan" required>
</div>

<div>
    <label>Rute</label>
    <input type="text" name="rute"  required>
</div>

<div>
    <label>Nomor Plat</label>
    <input type="text" name="nomor_plat" required>
</div>

<div>
    <label>Nama_Pengemudi</label>
    <input type="text" name="nama_pengemudi" required>
</div>

<button type="submit">Simpan</button>

<a href="{{ route('bus.index') }}">Kembali</a>

</form>
</div>
</body>
</html>