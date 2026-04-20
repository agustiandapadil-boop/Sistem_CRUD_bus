<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Bus</title>
</head>
<body style="background-color: lightblue; 
color: black;
padding: 8px 5px;
border:none; 
border-radius: 5px;">

<div>
<h1 style="text-align:center;">Edit Data Bus</h1>

<a href="{{ route('bus.index') }}" style="background-color: #1d7bc7;
color: white; broder:none;">Kembali</a>

<p>
</p>         
    <form action="{{ route('bus.update', $bus->id) }}" method="POST">
        @csrf
        @method('PUT')

<div>
    <label>Nomor Bus</label>
    <input type="number" name="nomor_bus" 
        value="{{ $bus->nomor_bus }}" >
</div>

<div>
    <label>Pabrikan</label>
    <input type="text" name="pabrikan" 
        value="{{ $bus->pabrikan }}">
</div>

<div>
    <label>Rute</label>
    <input type="text" name="rute" 
        value="{{ $bus->rute }}">
    </div>

<div>
    <label>Nomor Plat</label>
    <input type="text" name="nomor_plat" 
        value="{{ $bus->nomor_plat }}" >
</div>

<div>
    <label>Nama Pengemudi</label>
    <input type="text" name="nama_pengemudi" 
        value="{{ $bus->nama_pengemudi }}" >
</div>

    <button type="submit">Update</button>
</form>
</div>

</body>
</html>