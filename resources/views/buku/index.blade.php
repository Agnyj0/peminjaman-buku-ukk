<h1>Data Buku</h1>

@if(session('success'))
    <p id="successMessage" style="color:green;">
        {{ session('success') }}
    </p>
@endif

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<hr>

<h2>Cari Buku</h2>

<form method="GET" action="/buku">
    <input type="text" name="search" placeholder="Cari judul / penulis..."
           value="{{ request('search') }}">

    <button type="submit">Cari</button>

    @if(request('search'))
        <a href="/buku">Reset</a>
    @endif
</form>

<br>

<table border="1" cellpadding="10" style="width:100%;">
    <tr style="background:#f3f3f3;">
        <th>Cover</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Stok</th>
        <th>Deskripsi</th> {{-- 🔥 TAMBAH INI --}}
        <th>Aksi</th>
    </tr>

    @forelse($buku as $b)
    <tr>
        <td>
            @if($b->cover)
                <img src="{{ asset('storage/' . $b->cover) }}" width="80">
            @else
                Tidak ada
            @endif
        </td>

        <td><b>{{ $b->judul }}</b></td>
        <td>{{ $b->penulis }}</td>
        <td>{{ $b->stok }}</td>

        {{-- 🔥 DESKRIPSI / REVIEW STYLE --}}
        <td style="max-width:300px;">
            {{ Str::limit($b->deskripsi ?? '-', 120) }}
        </td>

        <td>
            <a href="/buku/{{ $b->id }}/edit">Edit</a>

            <form action="/buku/{{ $b->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus buku ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" style="text-align:center;">
            Tidak ada data buku
        </td>
    </tr>
    @endforelse
</table>

<br>

{{ $buku->links() }}

<hr>

<h2>Tambah Buku</h2>

<form action="/buku" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="judul" placeholder="Judul"><br><br>
    <input type="text" name="penulis" placeholder="Penulis"><br><br>
    <input type="number" name="stok" placeholder="Stok"><br><br>

    {{-- 🔥 TAMBAH DESKRIPSI --}}
    <textarea name="deskripsi" placeholder="Deskripsi / Review Buku"
              style="width:300px; height:80px;"></textarea>
    <br><br>

    <input type="file" name="cover" onchange="previewImage(event)">
    <br><br>

    <img id="preview" width="100">

    <br><br>

    <button type="submit">Simpan</button>
</form>

<hr>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}

setTimeout(function () {
    const msg = document.getElementById('successMessage');
    if (msg) msg.style.display = 'none';
}, 3000);
</script>