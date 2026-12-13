<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Layanan kesehatan keluarga yang ramah dan mudah dijangkau di Klinik Sehat.">
    <title>Klinik Sehat | Layanan Kesehatan Keluarga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts('nunito')
</head>
<body class="patient-portal bg-[#F5F7FF] font-nunito text-[#10183F] antialiased">
    <header id="floating-navbar" data-shrunk="false" class="relative sticky top-0 z-40 border-b border-[#1D39D8]/10 bg-white/95 backdrop-blur transition-all duration-300 ease-out">
        <div data-navbar-content class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-2 px-5 lg:gap-5 lg:px-8">
            <button type="button" data-mobile-navigation-toggle aria-controls="mobile-navigation" aria-expanded="false" aria-label="Buka navigasi utama" class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#1D39D8] text-white shadow-lg shadow-[#1D39D8]/20 transition hover:bg-[#142CB2] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#3154E8]/20 lg:hidden">
                <svg data-mobile-menu-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-mobile-close-icon class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <a href="#beranda" data-navbar-brand class="flex shrink-0 items-center gap-2.5" aria-label="Klinik Sehat, beranda">
                <span data-navbar-mark class="hidden size-10 place-items-center rounded-xl bg-[#1D39D8] text-white shadow-lg shadow-[#1D39D8]/20 lg:grid">
                    <svg class="size-6 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 2h6v7h7v6h-7v7H9v-7H2V9h7V2Z"/></svg>
                </span>
                <span data-navbar-brand-text>
                    <strong class="block text-[10px] font-semibold leading-none tracking-[.13em] text-[#536080]">KLINIK KELUARGA</strong>
                    <span class="mt-1 block text-lg font-extrabold leading-none tracking-tight text-[#1736C8]">KLINIK SEHAT</span>
                </span>
            </a>

            <nav data-navbar-expanded aria-label="Navigasi utama" class="hidden items-center gap-7 text-[13px] font-bold text-[#3A4567] lg:flex">
                <a href="#beranda" class="text-[#1D39D8]">Beranda</a>
                <a href="#tentang" class="transition hover:text-[#1D39D8]">Tentang Kami</a>
                <a href="#layanan" class="transition hover:text-[#1D39D8]">Layanan</a>
                <a href="#dokter" class="transition hover:text-[#1D39D8]">Dokter</a>
                <a href="#keunggulan" class="transition hover:text-[#1D39D8]">Fasilitas</a>
                <a href="#informasi" class="transition hover:text-[#1D39D8]">Informasi</a>
            </nav>

            <div data-navbar-expanded class="flex shrink-0 items-center gap-2">
                <a href="/petugas/dashboard" class="hidden rounded-full px-3 py-2 text-xs font-bold text-[#33416A] transition hover:bg-[#F0F3FF] sm:inline-flex">Portal Petugas</a>
                <a href="#daftar" class="inline-flex items-center gap-2 rounded-full bg-[#1D39D8] px-4 py-2.5 text-xs font-extrabold text-white shadow-lg shadow-[#1D39D8]/20 transition hover:bg-[#142CB2] sm:px-5">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                    Daftar Online
                </a>
            </div>
        </div>
        <div id="mobile-navigation" data-mobile-navigation class="absolute inset-x-0 top-full z-50 hidden border-t border-[#E8ECF8] bg-white px-5 py-3 shadow-[0_16px_30px_rgba(29,57,216,.12)] lg:hidden">
            <nav aria-label="Navigasi utama" class="mx-auto grid max-w-7xl gap-1 text-sm font-bold text-[#3A4567]">
                <a href="#beranda" class="rounded-lg px-3 py-2.5 text-[#1D39D8] transition hover:bg-[#F0F3FF]">Beranda</a>
                <a href="#tentang" class="rounded-lg px-3 py-2.5 transition hover:bg-[#F0F3FF] hover:text-[#1D39D8]">Tentang Kami</a>
                <a href="#layanan" class="rounded-lg px-3 py-2.5 transition hover:bg-[#F0F3FF] hover:text-[#1D39D8]">Layanan</a>
                <a href="#dokter" class="rounded-lg px-3 py-2.5 transition hover:bg-[#F0F3FF] hover:text-[#1D39D8]">Dokter</a>
                <a href="#keunggulan" class="rounded-lg px-3 py-2.5 transition hover:bg-[#F0F3FF] hover:text-[#1D39D8]">Fasilitas</a>
                <a href="#informasi" class="rounded-lg px-3 py-2.5 transition hover:bg-[#F0F3FF] hover:text-[#1D39D8]">Informasi</a>
                <a href="/petugas/dashboard" class="rounded-lg px-3 py-2.5 transition hover:bg-[#F0F3FF] hover:text-[#1D39D8]">Portal Petugas</a>
            </nav>
        </div>
    </header>

    <main>
        <section id="beranda" class="relative isolate overflow-hidden bg-[#EAF0FF]">
            <div class="absolute inset-0 -z-10">
                <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&amp;fit=crop&amp;w=2000&amp;q=85" alt="" fetchpriority="high" class="h-full w-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-r from-[#F5F7FF] via-[#F5F7FF]/95 to-[#F5F7FF]/10"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#EAF0FF]/50 via-transparent to-white/10"></div>
            </div>
            <div class="mx-auto flex min-h-[550px] max-w-7xl items-center px-5 py-16 sm:min-h-[590px] lg:px-8">
                <div class="max-w-[550px]">
                    <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-[#DCE5FF] px-4 py-2 text-xs font-extrabold text-[#1D39D8]">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/><path d="M3 12h5l2-3 3 6 2-3h6"/></svg>
                        Kesehatan Anda, Prioritas Kami
                    </p>
                    <h1 class="text-4xl font-extrabold leading-[1.08] tracking-[-.04em] text-[#11183F] sm:text-5xl lg:text-[58px]">
                        Pelayanan Terbaik untuk <span class="text-[#1D39D8]">Kesehatan</span> Anda dan Keluarga
                    </h1>
                    <p class="mt-5 max-w-lg text-sm leading-6 text-[#4F5B7D] sm:text-base sm:leading-7">Kami hadir dengan layanan medis berkualitas, dokter berpengalaman, dan fasilitas yang nyaman untuk membantu keluarga Anda merasa lebih baik.</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="#layanan" class="inline-flex items-center gap-2 rounded-lg bg-[#1D39D8] px-5 py-3 text-sm font-extrabold text-white shadow-lg shadow-[#1D39D8]/20 transition hover:-translate-y-0.5 hover:bg-[#142CB2]">
                            Lihat Layanan
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="#daftar" class="inline-flex items-center gap-2 rounded-lg border border-[#1D39D8]/40 bg-white/80 px-5 py-3 text-sm font-extrabold text-[#1D39D8] transition hover:bg-white">
                            Buat Janji Temu
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                        </a>
                    </div>
                    <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-bold text-[#36446C]">
                        <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-500"></span>Pelayanan ramah</span>
                        <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-500"></span>Pendaftaran mudah</span>
                    </div>
                </div>
            </div>
        </section>

        <section aria-label="Ringkasan layanan" class="relative z-10 mx-auto -mt-7 max-w-6xl px-5 lg:px-8">
            <div class="grid grid-cols-2 gap-3 rounded-2xl border border-white bg-white/95 p-4 shadow-[0_16px_50px_rgba(29,57,216,.12)] backdrop-blur sm:grid-cols-4 sm:gap-0 sm:p-5">
                <article class="flex items-center gap-3 px-2 py-2 sm:justify-center sm:border-r sm:border-[#E9EDFA]">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6"/></svg></span>
                    <span><strong class="block text-xl font-extrabold">1+</strong><small class="text-[10px] font-semibold text-[#66708D]">Dokter aktif</small></span>
                </article>
                <article class="flex items-center gap-3 px-2 py-2 sm:justify-center sm:border-r sm:border-[#E9EDFA]">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg></span>
                    <span><strong class="block text-xl font-extrabold">Mudah</strong><small class="text-[10px] font-semibold text-[#66708D]">Daftar kunjungan</small></span>
                </article>
                <article class="flex items-center gap-3 px-2 py-2 sm:justify-center sm:border-r sm:border-[#E9EDFA]">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4"/></svg></span>
                    <span><strong class="block text-xl font-extrabold">Nyaman</strong><small class="text-[10px] font-semibold text-[#66708D]">Lingkungan klinik</small></span>
                </article>
                <article class="flex items-center gap-3 px-2 py-2 sm:justify-center">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg></span>
                    <span><strong class="block text-xl font-extrabold">Peduli</strong><small class="text-[10px] font-semibold text-[#66708D]">Untuk keluarga</small></span>
                </article>
            </div>
        </section>

        <section id="tentang" class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-20 lg:grid-cols-[1.05fr_.95fr] lg:px-8 lg:py-24">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Bangunan fasilitas kesehatan yang terang dan modern" loading="lazy" class="h-[300px] w-full rounded-[26px] object-cover shadow-xl shadow-[#1D39D8]/10 sm:h-[390px]">
                <div class="absolute -bottom-5 right-4 rounded-2xl border border-white bg-white px-5 py-4 shadow-xl sm:right-8">
                    <strong class="block text-sm font-extrabold text-[#1736C8]">Klinik Sehat</strong>
                    <span class="mt-1 block text-xs text-[#66708D]">Melayani dengan sepenuh hati</span>
                </div>
            </div>
            <div class="lg:pl-5">
                <p class="inline-flex rounded-full bg-[#DCE5FF] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.12em] text-[#1D39D8]">Tentang Kami</p>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Klinik Sehat untuk hidup yang <span class="text-[#1D39D8]">lebih baik</span></h2>
                <p class="mt-4 text-sm leading-7 text-[#596583]">Kami berkomitmen memberikan pelayanan kesehatan yang profesional, nyaman, dan mudah dijangkau untuk Anda dan keluarga.</p>
                <p class="mt-3 text-sm leading-7 text-[#596583]">Mulai dari pendaftaran kunjungan hingga konsultasi, tim kami siap mendampingi kebutuhan kesehatan Anda dengan perhatian dan kepedulian.</p>
                <div class="mt-7 grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg></span><span class="text-xs font-extrabold">Pelayanan ramah</span></div>
                    <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg></span><span class="text-xs font-extrabold">Data terjaga</span></div>
                    <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="M9 12h6m-3-3v6"/></svg></span><span class="text-xs font-extrabold">Tim profesional</span></div>
                    <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span><span class="text-xs font-extrabold">Daftar online</span></div>
                </div>
                <a href="#daftar" class="mt-7 inline-flex items-center gap-2 text-sm font-extrabold text-[#1D39D8] hover:underline">Kenali layanan kami <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section id="layanan" class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="inline-flex rounded-full bg-[#DCE5FF] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.12em] text-[#1D39D8]">Layanan Kami</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Perawatan untuk setiap kebutuhan</h2>
                    </div>
                    <a href="#daftar" class="text-xs font-extrabold text-[#1D39D8] hover:underline">Daftar kunjungan <span aria-hidden="true">→</span></a>
                </div>
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                    <article class="group overflow-hidden rounded-2xl border border-[#E8ECF8] bg-[#F7F8FE] shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="Dokter melakukan konsultasi dengan pasien" loading="lazy" class="h-40 w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        <div class="flex items-center gap-3 p-4"><span class="grid size-10 place-items-center rounded-full bg-white text-[#1D39D8] shadow-sm"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 3v3m8-3v3M5 9h14M6 5h12a2 2 0 0 1 2 2v12H4V7a2 2 0 0 1 2-2Z"/><path d="M9 14h6m-3-3v6"/></svg></span><h3 class="font-extrabold">Poli Umum</h3></div>
                    </article>
                    <article class="group overflow-hidden rounded-2xl border border-[#E8ECF8] bg-[#F7F8FE] shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="Ruang perawatan yang bersih dan nyaman" loading="lazy" class="h-40 w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        <div class="flex items-center gap-3 p-4"><span class="grid size-10 place-items-center rounded-full bg-white text-[#1D39D8] shadow-sm"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6M3 14h18M5 10V6h5a3 3 0 0 1 3 3v1"/></svg></span><h3 class="font-extrabold">Daftar Online</h3></div>
                    </article>
                    <article class="group overflow-hidden rounded-2xl border border-[#E8ECF8] bg-[#F7F8FE] shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="Area layanan kesehatan" loading="lazy" class="h-40 w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        <div class="flex items-center gap-3 p-4"><span class="grid size-10 place-items-center rounded-full bg-white text-[#1D39D8] shadow-sm"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4"/></svg></span><h3 class="font-extrabold">Antrean Kunjungan</h3></div>
                    </article>
                    <article class="group overflow-hidden rounded-2xl border border-[#E8ECF8] bg-[#F7F8FE] shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="https://images.unsplash.com/photo-1511174511562-5f7f18b874f8?auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="Peralatan pemeriksaan medis" loading="lazy" class="h-40 w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        <div class="flex items-center gap-3 p-4"><span class="grid size-10 place-items-center rounded-full bg-white text-[#1D39D8] shadow-sm"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><h3 class="font-extrabold">Status Praktik</h3></div>
                    </article>
                    <article class="group overflow-hidden rounded-2xl border border-[#E8ECF8] bg-[#F7F8FE] shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="Petugas kesehatan menyiapkan pemeriksaan" loading="lazy" class="h-40 w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        <div class="flex items-center gap-3 p-4"><span class="grid size-10 place-items-center rounded-full bg-white text-[#1D39D8] shadow-sm"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 2v7.3a4 4 0 1 0 4 0V2M8 2h8M8 14h8"/></svg></span><h3 class="font-extrabold">Konsultasi Dokter</h3></div>
                    </article>
                    <article class="group overflow-hidden rounded-2xl border border-[#E8ECF8] bg-[#F7F8FE] shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="Perlengkapan kesehatan" loading="lazy" class="h-40 w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        <div class="flex items-center gap-3 p-4"><span class="grid size-10 place-items-center rounded-full bg-white text-[#1D39D8] shadow-sm"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 3H6a2 2 0 0 0-2 2v4h6V3Zm8 0h-4v6h6V5a2 2 0 0 0-2-2ZM4 15v4a2 2 0 0 0 2 2h4v-6H4Zm10 6h4a2 2 0 0 0 2-2v-4h-6v6Z"/></svg></span><h3 class="font-extrabold">Informasi Pasien</h3></div>
                    </article>
                </div>
            </div>
        </section>

        <section id="dokter" class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 sm:py-20 lg:grid-cols-[.8fr_1.2fr] lg:px-8">
            <div>
                <p class="inline-flex rounded-full bg-[#DCE5FF] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.12em] text-[#1D39D8]">Dokter Kami</p>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Dokter umum yang siap mendampingi</h2>
                <p class="mt-4 text-sm leading-7 text-[#596583]">Tim dokter kami memberikan pemeriksaan dengan perhatian dan menyeluruh. Pilih layanan poli umum saat mendaftar kunjungan.</p>
                <a href="#daftar" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[#1D39D8] px-5 py-3 text-sm font-extrabold text-white shadow-lg shadow-[#1D39D8]/20 transition hover:bg-[#142CB2]">Buat Janji Temu <span aria-hidden="true">→</span></a>
            </div>
            <article class="grid overflow-hidden rounded-3xl bg-white shadow-[0_18px_55px_rgba(30,53,128,.12)] sm:grid-cols-[.9fr_1.1fr]">
                <img src="https://i.pinimg.com/736x/32/cc/de/32ccde808a7f16531f9aa3733c279121.jpg?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Dokter siap memberikan konsultasi" loading="lazy" class="h-64 w-full object-cover sm:h-full sm:min-h-[330px]">
                <div class="flex flex-col justify-center p-6 sm:p-8">
                    <span class="w-fit rounded-full bg-[#E9EEFF] px-3 py-1.5 text-[10px] font-extrabold tracking-wide text-[#1D39D8]">DOKTER UMUM</span>
                    <h3 class="mt-4 text-2xl font-extrabold">dr. Maya Putri, M.Kes.</h3>
                    <p class="mt-1 text-sm font-bold text-[#1D39D8]">Poli Umum</p>
                    <p class="mt-4 text-sm leading-6 text-[#66708D]">Mendampingi kesehatan Anda dengan pemeriksaan yang ramah dan menyeluruh.</p>
                    <div class="mt-6 border-t border-[#E9EDFA] pt-5 text-xs font-semibold text-[#66708D]">
                        <p class="flex items-center gap-2"><svg class="size-4 text-[#1D39D8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>Informasi jadwal tersedia saat pendaftaran</p>
                    </div>
                </div>
            </article>
        </section>

        <section id="keunggulan" class="relative overflow-hidden bg-[#101D4F] py-14 text-white sm:py-16">
            <div class="absolute inset-0 opacity-20">
                <img src="https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&amp;fit=crop&amp;w=1800&amp;q=80" alt="" loading="lazy" class="size-full object-cover">
            </div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-5 lg:grid-cols-[.7fr_1.3fr] lg:px-8">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[.15em] text-[#AFC2FF]">Kenyamanan Anda</p>
                    <h2 class="mt-3 text-3xl font-extrabold leading-tight">Layanan kesehatan terasa lebih mudah</h2>
                    <p class="mt-3 text-sm leading-6 text-white/70">Dari memeriksa status praktik hingga mengirim pendaftaran, informasi kunjungan Anda tersedia dalam satu tempat.</p>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur"><span class="grid size-10 place-items-center rounded-xl bg-white/15 text-[#BFD0FF]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1"/></svg></span><strong class="mt-4 block text-xs">Daftar Online</strong></div>
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur"><span class="grid size-10 place-items-center rounded-xl bg-white/15 text-[#BFD0FF]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6M3 14h18M5 10V6h5a3 3 0 0 1 3 3v1"/></svg></span><strong class="mt-4 block text-xs">Status Praktik</strong></div>
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur"><span class="grid size-10 place-items-center rounded-xl bg-white/15 text-[#BFD0FF]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="M9 12h6"/></svg></span><strong class="mt-4 block text-xs">Nomor Antrean</strong></div>
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur"><span class="grid size-10 place-items-center rounded-xl bg-white/15 text-[#BFD0FF]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 7h-9m3 10H4m13-5H4m16-5-3-3m3 3-3 3M4 17l3-3m-3 3 3 3"/></svg></span><strong class="mt-4 block text-xs">Info Kunjungan</strong></div>
                </div>
            </div>
        </section>

        <section id="informasi" class="mx-auto max-w-7xl px-5 py-16 sm:py-20 lg:px-8">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="inline-flex rounded-full bg-[#DCE5FF] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.12em] text-[#1D39D8]">Informasi Pasien</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight">Kunjungan yang lebih mudah</h2>
                </div>
                <a href="#daftar" class="text-xs font-extrabold text-[#1D39D8] hover:underline">Mulai pendaftaran <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-[#E5EAF8] bg-white p-5 shadow-sm">
                    <span class="grid size-11 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                    <h3 class="mt-4 font-extrabold">Isi data kunjungan</h3>
                    <p class="mt-2 text-sm leading-6 text-[#66708D]">Lengkapi data pasien, tanggal kunjungan, dan keluhan utama di formulir pendaftaran.</p>
                </article>
                <article class="rounded-2xl border border-[#E5EAF8] bg-white p-5 shadow-sm">
                    <span class="grid size-11 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
                    <h3 class="mt-4 font-extrabold">Periksa status praktik</h3>
                    <p class="mt-2 text-sm leading-6 text-[#66708D]">Pendaftaran online mengikuti status praktik yang sedang dikelola oleh petugas klinik.</p>
                </article>
                <article class="rounded-2xl border border-[#E5EAF8] bg-white p-5 shadow-sm">
                    <span class="grid size-11 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/><circle cx="12" cy="12" r="10"/></svg></span>
                    <h3 class="mt-4 font-extrabold">Simpan nomor antrean</h3>
                    <p class="mt-2 text-sm leading-6 text-[#66708D]">Setelah pendaftaran berhasil, catat nomor antrean yang muncul untuk kunjungan Anda.</p>
                </article>
                <article class="rounded-2xl border border-[#E5EAF8] bg-white p-5 shadow-sm">
                    <span class="grid size-11 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                    <h3 class="mt-4 font-extrabold">Jam pelayanan</h3>
                    <p data-operational-hours aria-live="polite" class="mt-2 whitespace-pre-line text-sm leading-6 text-[#66708D]">Memuat jam pelayanan...</p>
                </article>
            </div>
        </section>

        <section id="daftar" class="bg-[#EAF0FF] py-16 sm:py-20">
            <div class="mx-auto grid max-w-7xl items-start gap-8 px-5 lg:grid-cols-[.72fr_1.28fr] lg:px-8">
                <div class="lg:sticky lg:top-28">
                    <p class="inline-flex rounded-full bg-white px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.12em] text-[#1D39D8]">Pendaftaran Pasien</p>
                    <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Mulai dengan mengisi data kunjungan Anda.</h2>
                    <p class="mt-4 text-sm leading-7 text-[#596583]">Lengkapi informasi berikut agar tim kami dapat menyiapkan kunjungan Anda. Pastikan nomor telepon yang dicantumkan dapat dihubungi.</p>
                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-[#D8E1FF] bg-white/70 p-4">
                        <svg class="mt-0.5 size-5 shrink-0 text-[#1D39D8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4m0-4h.01"/></svg>
                        <p class="text-xs leading-5 text-[#596583]">Formulir akan aktif ketika praktik sedang dibuka. Status terbaru ditampilkan sebelum Anda mengisi data.</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-white bg-white p-5 shadow-[0_18px_55px_rgba(30,53,128,.10)] sm:p-8">
                    <div class="border-b border-[#E9EDFA] pb-5">
                        <h3 class="text-xl font-extrabold">Formulir pendaftaran</h3>
                        <p class="mt-1 text-xs text-[#66708D]">Kolom bertanda <span class="font-bold text-rose-500"></span> wajib diisi.</p>
                    </div>

                    <form class="patient-registration-form mt-5" data-practice-open="false" novalidate>
                        <div id="practice-status-banner" role="status" aria-live="polite" class="mb-5 flex items-start gap-3 rounded-xl border border-[#C7D5FF] bg-[#EEF2FF] px-4 py-3.5 text-[#182451]">
                            <svg class="mt-0.5 size-5 shrink-0 text-[#1D39D8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                            <div>
                                <strong id="practice-status-title" class="block text-sm">Memuat status praktik...</strong>
                                <small id="practice-status-description" class="mt-0.5 block text-xs text-[#66708D]">Mohon tunggu sebentar.</small>
                            </div>
                        </div>

                        <fieldset id="registration-fields" class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                Nama lengkap <span class="text-rose-500"></span>
                                <input type="text" name="patient_name" autocomplete="name" required placeholder="Sesuai kartu identitas" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                Umur <span class="text-rose-500"></span>
                                <input type="number" name="age" min="0" max="120" required placeholder="Contoh: 35" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                NIK <span class="font-normal text-[#8992A8]">(opsional)</span>
                                <input type="text" name="patient_nik" inputmode="numeric" autocomplete="off" maxlength="20" placeholder="Masukkan NIK pasien" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                Nomor telepon pasien atau pendamping <span class="text-rose-500"></span>
                                <input type="tel" name="patient_phone" autocomplete="tel" required placeholder="Contoh: 0812 3456 7890" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                Tanggal kunjungan <span class="text-rose-500"></span>
                                <input type="date" name="visit_date" min="{{ now()->toDateString() }}" required class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                Nama pendamping <span class="font-normal text-[#8992A8]">(opsional)</span>
                                <input type="text" name="companion_name" maxlength="150" placeholder="Jika didaftarkan oleh pendamping" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064]">
                                Kategori pasien
                                <select name="category" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10">
                                    <option value="UMUM">Umum</option>
                                    <option value="BPJS">BPJS</option>
                                    <option value="PRIORITAS">Prioritas</option>
                                </select>
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064] sm:col-span-2">
                                Keluhan utama <span class="text-rose-500"></span>
                                <textarea name="notes" rows="3" maxlength="1000" required placeholder="Ceritakan keluhan yang dirasakan pasien" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10"></textarea>
                            </label>
                            <label class="grid gap-2 text-xs font-bold text-[#344064] sm:col-span-2">
                                Riwayat penyakit atau alergi obat <span class="font-normal text-[#8992A8]">(opsional)</span>
                                <textarea name="medical_notes" rows="2" maxlength="1000" placeholder="Informasi yang perlu diketahui dokter" class="rounded-xl border border-[#DCE2F1] bg-[#FBFCFF] px-3.5 py-3 text-sm font-normal text-[#10183F] outline-none transition placeholder:text-[#8992A8] focus:border-[#3154E8] focus:ring-4 focus:ring-[#3154E8]/10"></textarea>
                            </label>
                        </fieldset>

                        <button type="submit" disabled class="registration-submit mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#1D39D8] px-4 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-[#1D39D8]/20 transition hover:bg-[#142CB2] disabled:cursor-not-allowed disabled:bg-[#AEB8D6] disabled:shadow-none">
                            Kirim Pendaftaran
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#101D4F] text-white">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-6 px-5 py-8 sm:flex-row sm:items-center lg:px-8">
            <a href="#beranda" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-xl bg-white/10 text-[#AFC2FF]"><svg class="size-6 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 2h6v7h7v6h-7v7H9v-7H2V9h7V2Z"/></svg></span>
                <span><strong class="block text-sm font-extrabold">Klinik Sehat</strong><small class="text-xs text-white/60">Layanan kesehatan keluarga</small></span>
            </a>
            <p class="text-xs text-white/60">© {{ now()->year }} Klinik Sehat. Melayani dengan sepenuh hati.</p>
            <a href="/petugas/dashboard" class="text-xs font-bold text-[#C5D2FF] transition hover:text-white">Portal Petugas <span aria-hidden="true">→</span></a>
        </div>
    </footer>
</body>
</html>
