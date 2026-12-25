<footer class="bg-on-surface text-surface border-t border-outline-variant py-section-md">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <span class="font-headline text-title-lg md:text-headline-md text-surface">Politeknik Pariwisata Banua</span>
            <p class="font-body text-body-md text-secondary max-w-prose">Jl. Ahmad Yani Km. 18, Landasan Ulin, Banjarbaru, Kalimantan Selatan 70724</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-secondary mb-gutter-xs">Navigasi</span>
            <a href="{{ route('portal.home') }}" class="font-body text-body-md text-surface hover:text-secondary transition-colors duration-state-change ease-state-change">Beranda</a>
            <a href="{{ route('portal.paket.index') }}" class="font-body text-body-md text-surface hover:text-secondary transition-colors duration-state-change ease-state-change">Daftar Paket Wisata</a>
            <a href="{{ route('portal.berita.index') }}" class="font-body text-body-md text-surface hover:text-secondary transition-colors duration-state-change ease-state-change">Berita</a>
            <a href="{{ route('portal.pengumuman.index') }}" class="font-body text-body-md text-surface hover:text-secondary transition-colors duration-state-change ease-state-change">Pengumuman</a>
            <a href="{{ route('portal.visi-misi') }}" class="font-body text-body-md text-surface hover:text-secondary transition-colors duration-state-change ease-state-change">Visi &amp; Misi</a>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-secondary mb-gutter-xs">Kontak Resmi</span>
            <a href="mailto:humas@polparbanua.ac.id" class="font-body text-body-md text-surface hover:text-secondary transition-colors duration-state-change ease-state-change">humas@polparbanua.ac.id</a>
            <a href="tel:+625114705512" class="font-body text-body-md text-surface hover:text-secondary tabular-nums transition-colors duration-state-change ease-state-change">(0511) 470-5512</a>
        </div>
    </div>
</footer>
