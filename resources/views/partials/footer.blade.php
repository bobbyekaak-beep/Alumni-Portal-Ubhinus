<footer class="footer" id="kontak">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-title">UBHINUS</div>
                <small>Universitas Bhinneka Nusantara</small>
                <p>Bersama, berinovasi, dan menginspirasi untuk negeri.</p>
            </div>
            <div>
                <h4>Navigasi</h4>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('tentang') }}">Tentang</a>
                <a href="{{ route('alumni.index') }}">Direktori Alumni</a>
                <a href="{{ route('informasi') }}">Informasi</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </div>
            <div>
                <h4>Kontak kami</h4>
                <span>Alamat kampus UBHINUS, Malang</span>
                <span>Telepon kampus</span>
                <span>Email resmi kampus</span>
            </div>
            <div class="footer-eagle" style="background-image:url('{{ asset('images/elang.png') }}')"></div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 Universitas Bhinneka Nusantara. Hak cipta dilindungi.</span>
            <span>Kebijakan Privasi | Syarat &amp; Ketentuan</span>
        </div>
    </div>
</footer>
