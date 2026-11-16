<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bahan Baru</title>
</head>
<body>
    <h1>Tambah Bahan Baru</h1>

    <a href="{{ route('manager.kelola-bahan') }}">← Kembali</a>
    <br><br>

    {{-- Menampilkan pesan error validasi --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bahan.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Judul:</label><br>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        <br>

        <div>
            <label for="body">Isi Konten:</label><br>
            <textarea id="body" name="body" rows="5" cols="40" required>{{ old('body') }}</textarea>
        </div>
        <br>

        <button type="submit">Simpan Data</button>
    </form>
</body>
</html>
