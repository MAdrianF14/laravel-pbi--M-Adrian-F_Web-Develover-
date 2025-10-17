@extends('app')

@section('title', 'Beranda')

@section('content')
    <section id="hero">
        <h2>Selamat Datang di Kota Bekasi</h2>
        <p>
            Jelajahi keindahan, sejarah, dan pesatnya perkembangan Kota Bekasi, sebuah kota
            metropolitan yang kaya akan cerita dan potensi.
        </p>
        <p style="margin-top: 10px; font-weight: bold;">({{ $nama }})</p>
        <button>Jelajahi Sekarang</button>
    </section>

    <article id="sejarah">
        <h2>Sejarah</h2>
        <img src="{{ asset('images/sejarah bekasi.jpg') }}" alt="Deskripsi Sejarah Bekasi">
        <p>
            Nama Bekasi berasal dari kata "Bhagasasi" yang berarti tempat di mana ada sisa-sisa
            Bhaga. Kata ini ditemukan pada Prasasti Tugu yang berasal dari Kerajaan Tarumanagara
            pada abad ke-5 Masehi.
        </p>
        <p>
            Seiring berjalannya waktu, wilayah Bekasi menjadi bagian penting dalam sejarah perjuangan
            kemerdekaan Indonesia, terkenal sebagai "Kota Patriot" karena kontribusinya dalam
            mempertahankan kemerdekaan.
        </p>
    </article>

    <article id="geografis">
        <h2>Geografis</h2>
        <p>
            Bekasi berbatasan langsung dengan Jakarta di sebelah barat, Kabupaten Bogor di selatan,
            dan Kabupaten Karawang di timur. Wilayahnya yang strategis menjadikannya pusat
            industri dan perdagangan.
        </p>
    </article>

    <article id="wisata">
        <h2>Wisata</h2>
        <img src="{{ asset('images/wisata bekasi.png') }}" alt="Deskripsi Wisata Bekasi">
        <p>
            Meskipun dikenal sebagai kota industri, Bekasi memiliki beberapa tempat wisata menarik,
            seperti Curug Parigi (sering disebut "Niagara Mini" Bekasi), Hutan Kota Bekasi, dan
            berbagai pusat perbelanjaan modern.
        </p>
    </article>

    <section id="kontak">
        <h2>Hubungi Kami</h2>
        <p>Ada pertanyaan atau masukan? Silakan hubungi kami melalui formulir di bawah ini.</p>
        <form action="#" method="post">
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" name="nama" required><br><br>
            
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br><br>
            
            <label for="pesan">Pesan:</label><br>
            <textarea id="pesan" name="pesan" rows="4" required></textarea><br><br>
            
            @csrf 
            
            <input type="submit" value="Kirim Pesan">
        </form>
    </section>
@endsection

@section('aside')
    <section class="profile">
        <h2>Informasi Umum</h2>
        <img src="https://placehold.co/150x150/dc3545/white?text=Logo+Bekasi" alt="Logo Kota Bekasi">
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <th>Provinsi</th>
                <td>Jawa Barat</td>
            </tr>
            <tr>
                <th>Wali Kota</th>
                <td>Tri Adhianto (Pj)</td>
            </tr>
            <tr>
                <th>Luas Wilayah</th>
                <td>210,49 km²</td>
            </tr>
            <tr>
                <th>Kode Telepon</th>
                <td>021</td>
            </tr>
        </table>
    </section>
@endsection
