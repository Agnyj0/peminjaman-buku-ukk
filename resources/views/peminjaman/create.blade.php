<h1>Tambah Peminjaman</h1>

@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('error'))
    <p style="color:red;">
        {{ session('error') }}
    </p>
@endif

<form action="/peminjaman" method="POST">
    @csrf

    <label>Buku</label><br>
    <select name="buku_id" required>
        <option value="">-- Pilih Buku --</option>

        @foreach($bukus as $buku)
            <option value="{{ $buku->id }}"
                {{ in_array($buku->id, $dipinjam ?? []) ? 'disabled' : '' }}>

                {{ $buku->judul }}

                @if(in_array($buku->id, $dipinjam ?? []))
                    (Sedang dipinjam)
                @endif

            </option>
        @endforeach
    </select>

    <br><br>

    <p style="color:red;">
        Buku yang sedang kamu pinjam tidak bisa dipinjam lagi sebelum dikembalikan.
    </p>

    <br>

    <label>Tanggal Pinjam</label><br>
    <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required>
    <br><br>

    <label>Tanggal Kembali</label><br>
    <input type="date" name="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
    <br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="/peminjaman">Kembali</a>