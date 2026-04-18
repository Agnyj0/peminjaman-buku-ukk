<h1>Edit Buku</h1>

<form action="/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="judul" value="{{ $buku->judul }}" placeholder="Judul"><br>
    <input type="text" name="penulis" value="{{ $buku->penulis }}" placeholder="Penulis"><br>
    <input type="number" name="stok" value="{{ $buku->stok }}" placeholder="Stok"><br><br>

    <!-- PREVIEW COVER -->
    <div style="position:relative; width:120px;">
        <img id="preview"
             src="{{ $buku->cover ? asset('storage/'.$buku->cover) : '' }}"
             width="120"
             style="border:1px solid #ccc;">

        <!-- tombol silang -->
        <button type="button"
            onclick="removeImage()"
            style="
                position:absolute;
                top:5px;
                right:5px;
                background:red;
                color:white;
                border:none;
                border-radius:50%;
                width:25px;
                height:25px;
                cursor:pointer;
            ">
            ✖
        </button>
    </div>

    <br>

    <!-- INPUT FILE -->
    <input type="file" name="cover" id="coverInput" onchange="previewImage(event)">

    <br>

    <!-- CHECKBOX HAPUS -->
    <label>
        <input type="checkbox" name="hapus_cover" id="hapusCover"> Hapus cover
    </label>

    <br><br>

    <!-- ERROR -->
    @if ($errors->any())
        <div style="color:red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <button type="submit">Update</button>
</form>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;

        // kalau upload baru → jangan hapus
        document.getElementById('hapusCover').checked = false;
    }
    reader.readAsDataURL(event.target.files[0]);
}

function removeImage() {
    document.getElementById('preview').src = '';
    document.getElementById('coverInput').value = '';

    // otomatis centang hapus
    document.getElementById('hapusCover').checked = true;
}
</script>