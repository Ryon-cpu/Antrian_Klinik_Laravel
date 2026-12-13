<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Petugas | Klinik Sehat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts('nunito')
</head>
<body class="staff-theme bg-[#F5F7FF] font-nunito text-[#10183F]">
    <section id="staff-login" class="fixed inset-0 z-50 grid place-items-center bg-[#0C1B33] px-5 py-8">
        <form id="staff-login-form" novalidate class="w-full max-w-md rounded-2xl border border-[#8793A8]/20 bg-[#16294A] p-6 shadow-2xl">
            <p class="text-xs font-bold tracking-[.15em] text-[#8FB4E3]">PORTAL PETUGAS</p>
            <h1 class="mt-3 text-2xl font-bold">Masuk ke dashboard</h1>
            <p class="mt-2 text-sm text-[#8793A8]">Gunakan akun petugas klinik untuk mengelola antrean.</p>
            <label class="mt-6 grid gap-2 text-xs font-medium">
                Username
                <input name="username" autocomplete="username" required class="rounded-lg border border-[#8793A8]/30 bg-[#0C1B33] px-3 py-3 text-sm outline-none focus:border-[#8FB4E3]">
            </label>
            <label class="mt-4 grid gap-2 text-xs font-medium">
                Password
                <input name="password" type="password" autocomplete="current-password" required class="rounded-lg border border-[#8793A8]/30 bg-[#0C1B33] px-3 py-3 text-sm outline-none focus:border-[#8FB4E3]">
            </label>
            <button type="submit" class="mt-5 w-full rounded-lg bg-[#8FB4E3] px-4 py-3 text-sm font-bold text-[#0C1B33] disabled:cursor-wait disabled:opacity-60">Masuk</button>
        </form>
    </section>

    <div id="sidebar-provider" data-state="expanded" class="petugas-dashboard group/sidebar min-h-screen hidden">
        @include('petugas.partials.sidebar')
        <button id="sidebar-overlay" type="button" aria-label="Tutup menu samping" class="fixed inset-0 z-30 hidden bg-[#0C1B33]/70 backdrop-blur-sm lg:hidden"></button>

        <main id="dashboard" class="dashboard-main min-h-screen transition-[margin] duration-200 lg:ml-[260px] group-data-[state=collapsed]/sidebar:lg:ml-[76px]">
            <header class="sticky top-0 z-20 flex items-center justify-start gap-3 border-b border-[#8793A8]/20 bg-[#16294A] px-3 py-3 lg:px-8">
                <button type="button" data-sidebar-trigger aria-controls="admin-sidebar" aria-label="Toggle sidebar" aria-expanded="false" class="grid size-12 shrink-0 place-items-center rounded-xl border border-[#8793A8]/20 bg-[#16294A] text-[#EEF1F6] transition-colors hover:border-[#8FB4E3]/40">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="2"/>
                        <path d="M9 3v18"/>
                    </svg>
                </button>
                <div class="flex h-12 min-w-0 flex-1 items-center justify-between px-1">
                    <div class="hidden text-xs text-[#8793A8] lg:block">Beranda / <strong data-page-title class="text-[#EEF1F6]">Dashboard</strong></div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-xs text-[#8793A8] sm:block">Petugas: <strong data-staff-name class="text-[#EEF1F6]"></strong></span>
                        <button id="staff-logout" type="button" class="rounded-lg border border-[#8793A8]/30 px-3 py-2 text-xs font-semibold hover:border-[#ECC8C2]/50">Keluar</button>
                    </div>
                </div>
            </header>

            <div class="mx-auto max-w-[1500px] px-5 py-8 lg:px-8">
                <section id="dashboard-view" data-staff-view="dashboard" class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-[10px] font-bold tracking-[.15em] text-[#8793A8]">{{ now()->format('d-m-Y') }}</p>
                        <h1 class="mt-2 text-3xl font-bold">Selamat datang, <span data-staff-name>Petugas</span></h1>
                        <p class="mt-2 text-sm text-[#8793A8]">Ringkasan antrean, kunjungan, dan jadwal klinik hari ini.</p>
                    </div>
                    <div class="flex gap-3">
                        <button id="practice-toggle" type="button" data-practice-open="true" class="practice-toggle-button rounded-lg border border-[#8FB4E3]/40 px-4 py-3 text-sm font-bold text-[#8FB4E3]">
                            Tutup Praktik
                        </button>
                    </div>
                </section>

                <section data-staff-view="dashboard" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <p class="text-xs text-[#8793A8]">Total Pasien</p><strong data-summary-total class="mt-3 block text-3xl">-</strong><small class="text-xs text-[#8793A8]">terdaftar pada tanggal dipilih</small>
                    </article>
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <p class="text-xs text-[#8793A8]">Sedang Menunggu</p><strong data-summary-waiting class="mt-3 block text-3xl">-</strong><small class="text-xs text-[#8793A8]">pasien menunggu</small>
                    </article>
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <p class="text-xs text-[#8793A8]">Selesai Diperiksa</p><strong data-summary-completed class="mt-3 block text-3xl">-</strong><small class="text-xs text-[#8793A8]">pasien selesai</small>
                    </article>
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <p class="text-xs text-[#8793A8]">Dibatalkan</p><strong data-summary-cancelled class="mt-3 block text-3xl">-</strong><small class="text-xs text-[#8793A8]">antrean dibatalkan</small>
                    </article>
                </section>

                <section data-staff-view="dashboard" class="mt-5 grid gap-5 xl:grid-cols-3">
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="font-bold">Ringkasan Antrean</h2>
                                <p class="mt-1 text-xs text-[#8793A8]">Kondisi antrean hari ini</p>
                            </div>
                            <a href="#antrean" class="text-xs font-semibold text-[#8FB4E3] hover:underline">Kelola antrean</a>
                        </div>
                        <p class="mt-5 text-xs text-[#8793A8]">Sedang dilayani</p>
                        <strong data-dashboard-current-serving class="mt-1 block text-sm">Belum ada pasien yang dipanggil.</strong>
                        <div class="mt-4 flex flex-wrap gap-2 text-xs">
                            <span class="rounded-lg bg-[#0C1B33] px-3 py-2 text-[#8793A8]">Menunggu: <strong data-summary-waiting class="text-[#EEF1F6]">-</strong></span>
                            <span class="rounded-lg bg-[#0C1B33] px-3 py-2 text-[#8793A8]">Terlewat: <strong data-summary-skipped class="text-[#EEF1F6]">-</strong></span>
                        </div>
                    </article>

                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="font-bold">Dokter & Praktik</h2>
                                <p data-dashboard-practice class="mt-1 text-xs text-[#8793A8]">Memuat status praktik...</p>
                            </div>
                            <a href="#dokter" class="text-xs font-semibold text-[#8FB4E3] hover:underline">Lihat jadwal</a>
                        </div>
                        <strong data-dashboard-doctor-name class="mt-5 block text-sm">Memuat informasi dokter...</strong>
                        <p data-dashboard-doctor-specialization class="mt-1 text-xs text-[#8793A8]"></p>
                        <p data-dashboard-doctor-schedule class="mt-3 rounded-lg bg-[#0C1B33] p-3 text-xs text-[#EEF1F6]"></p>
                    </article>

                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="font-bold">Ringkasan Kunjungan</h2>
                                <p class="mt-1 text-xs text-[#8793A8]">Rekap status pasien hari ini</p>
                            </div>
                            <a href="#laporan" class="text-xs font-semibold text-[#8FB4E3] hover:underline">Lihat laporan</a>
                        </div>
                        <div class="mt-5 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-lg bg-[#0C1B33] p-3"><span class="text-[#8793A8]">Selesai</span><strong data-summary-completed class="mt-1 block text-lg">-</strong></div>
                            <div class="rounded-lg bg-[#0C1B33] p-3"><span class="text-[#8793A8]">Dibatalkan</span><strong data-summary-cancelled class="mt-1 block text-lg">-</strong></div>
                        </div>
                    </article>
                </section>

                <section class="mt-5" id="laporan" data-staff-view="reports">
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <h2 class="font-bold">Kunjungan Pasien</h2>
                        <p class="mt-1 text-xs text-[#8793A8]">Ringkasan pada tanggal yang dipilih di bagian antrean</p>
                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-lg bg-[#0C1B33] p-4"><small class="text-[#8793A8]">Terdaftar</small><strong data-summary-total class="mt-2 block text-2xl">-</strong></div>
                            <div class="rounded-lg bg-[#0C1B33] p-4"><small class="text-[#8793A8]">Menunggu</small><strong data-summary-waiting class="mt-2 block text-2xl">-</strong></div>
                            <div class="rounded-lg bg-[#0C1B33] p-4"><small class="text-[#8793A8]">Selesai</small><strong data-summary-completed class="mt-2 block text-2xl">-</strong></div>
                            <div class="rounded-lg bg-[#0C1B33] p-4"><small class="text-[#8793A8]">Terlewat</small><strong data-summary-skipped class="mt-2 block text-2xl">-</strong></div>
                            <div class="rounded-lg bg-[#0C1B33] p-4"><small class="text-[#8793A8]">Dibatalkan</small><strong data-summary-cancelled class="mt-2 block text-2xl">-</strong></div>
                        </div>
                    </article>
                </section>

                <section id="dokter" data-staff-view="doctors" class="mt-5 grid gap-5 xl:grid-cols-[.65fr_1.35fr]">
                    <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <h2 class="font-bold">Status Klinik</h2>
                        <p data-practice-summary class="mt-3 text-sm text-[#8793A8]">Memuat status praktik...</p>
                        <p class="mt-2 text-xs text-[#8793A8]">Nomor dipanggil: <strong data-current-serving class="text-[#EEF1F6]">-</strong></p>
                    </article>
                    <div data-doctor-list class="grid gap-3">
                        <article class="rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                            <h2 class="font-bold">Jadwal Dokter</h2>
                            <p data-doctor-empty class="mt-3 text-sm text-[#8793A8]">Memuat informasi dokter...</p>
                        </article>
                    </div>
                </section>

                <section id="jam-pelayanan" data-staff-view="clinic-hours" class="mt-5">
                    <article class="max-w-3xl rounded-xl border border-[#8793A8]/20 bg-[#16294A] p-5">
                        <h2 class="font-bold">Jam Pelayanan Klinik</h2>
                        <p class="mt-1 text-xs text-[#8793A8]">Jadwal ini ditampilkan di halaman publik dan dapat diubah kapan saja.</p>
                        <form id="clinic-hours-form" class="mt-5 grid gap-4">
                            <input type="hidden" name="name" data-clinic-name>
                            <label class="grid gap-2 text-xs font-medium text-[#8793A8]">
                                Jadwal pelayanan
                                <textarea name="operational_hours" data-operational-hours-input rows="5" maxlength="1000" required placeholder="Contoh: Senin-Jumat 08.00-17.00" class="rounded-lg border border-[#8793A8]/30 bg-[#0C1B33] px-3 py-3 text-sm text-[#EEF1F6] outline-none focus:border-[#8FB4E3]"></textarea>
                                <span class="font-normal">Tulis satu hari per baris, termasuk hari libur jika klinik tutup.</span>
                            </label>
                            <div>
                                <button type="submit" class="rounded-lg bg-[#8FB4E3] px-4 py-2.5 text-sm font-bold text-[#0C1B33] disabled:cursor-wait disabled:opacity-60">Simpan Jam Pelayanan</button>
                            </div>
                        </form>
                    </article>
                </section>

                <section id="antrean" data-staff-view="queues" class="mt-5 overflow-hidden rounded-xl border border-[#8793A8]/20 bg-[#16294A]">
                    <div class="flex min-w-0 flex-col gap-4 p-5 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="font-bold">Antrean Pasien</h2>
                            <p class="mt-1 text-xs text-[#8793A8]">Jika pasien tidak hadir setelah tiga kali dipanggil, antrean dibatalkan otomatis. Anda juga dapat membatalkan antrean secara manual.</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button id="queue-next" type="button" class="rounded-lg bg-[#8FB4E3] px-4 py-2 text-sm font-bold text-[#0C1B33]">Panggil Berikutnya</button>
                                <a href="{{ route('queue.display') }}" target="_blank" rel="noopener" class="rounded-lg border border-[#8FB4E3]/40 px-4 py-2 text-sm font-bold text-[#8FB4E3] hover:border-[#8FB4E3]/60">Buka Layar Antrean</a>
                            </div>
                        </div>
                        <div class="grid min-w-0 gap-3 sm:grid-cols-2">
                            <label class="grid min-w-0 gap-1 text-xs text-[#8793A8]">Tanggal kunjungan<input id="queue-date" type="date" value="{{ now()->toDateString() }}" class="w-full min-w-0 max-w-full rounded-lg border border-[#8793A8]/30 bg-[#0C1B33] px-3 py-2 text-sm text-[#EEF1F6]"></label>
                            <label class="grid min-w-0 gap-1 text-xs text-[#8793A8]">Cari pasien<input id="queue-search" type="search" placeholder="Nama atau kode antrean" class="w-full min-w-0 max-w-full rounded-lg border border-[#8793A8]/30 bg-[#0C1B33] px-3 py-2 text-sm text-[#EEF1F6]"></label>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px] text-left text-sm">
                            <thead class="border-y border-[#8793A8]/20 text-[10px] tracking-wider text-[#8793A8]">
                                <tr><th class="px-5 py-3">PASIEN</th><th>NO. ANTREAN</th><th>KATEGORI / KELUHAN</th><th>WAKTU DAFTAR</th><th>STATUS</th><th>TINDAKAN</th></tr>
                            </thead>
                            <tbody data-live-queues></tbody>
                        </table>
                        <p data-queue-empty class="hidden px-5 py-6 text-center text-sm text-[#8793A8]">Tidak ada antrean pada tanggal tersebut.</p>
                    </div>
                </section>

                <section id="selesai-diperiksa" data-staff-view="completed" class="mt-5 overflow-hidden rounded-xl border border-[#8793A8]/20 bg-[#16294A]">
                        <div class="border-b border-[#8793A8]/20 p-5">
                            <h2 class="font-bold">Pasien Selesai Diperiksa</h2>
                            <p class="mt-1 text-xs text-[#8793A8]">Pasien selesai pada tanggal yang dipilih di antrean.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[480px] text-left text-sm">
                                <thead class="border-y border-[#8793A8]/20 text-[10px] tracking-wider text-[#8793A8]">
                                    <tr><th class="px-5 py-3">PASIEN</th><th>NO. ANTREAN</th><th>WAKTU SELESAI</th><th>STATUS</th></tr>
                                </thead>
                                <tbody data-completed-queues></tbody>
                            </table>
                            <p data-completed-empty class="hidden px-5 py-6 text-center text-sm text-[#8793A8]">Belum ada pasien selesai pada tanggal ini.</p>
                        </div>
                        <div data-completed-pagination class="hidden flex flex-col items-start justify-between gap-3 border-t border-[#8793A8]/20 px-4 py-4 sm:flex-row sm:items-center"></div>
                </section>

                <section id="pasien-dibatalkan" data-staff-view="cancelled" class="mt-5 overflow-hidden rounded-xl border border-[#8793A8]/20 bg-[#16294A]">
                        <div class="border-b border-[#8793A8]/20 p-5">
                            <h2 class="font-bold">Pasien Dibatalkan</h2>
                            <p class="mt-1 text-xs text-[#8793A8]">Antrean dibatalkan pada tanggal yang dipilih di antrean.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[520px] text-left text-sm">
                                <thead class="border-y border-[#8793A8]/20 text-[10px] tracking-wider text-[#8793A8]">
                                    <tr><th class="px-5 py-3">PASIEN</th><th>NO. ANTREAN</th><th>WAKTU DAFTAR</th><th>ALASAN</th></tr>
                                </thead>
                                <tbody data-cancelled-queues></tbody>
                            </table>
                            <p data-cancelled-empty class="hidden px-5 py-6 text-center text-sm text-[#8793A8]">Belum ada antrean dibatalkan pada tanggal ini.</p>
                        </div>
                        <div data-cancelled-pagination class="hidden flex flex-col items-start justify-between gap-3 border-t border-[#8793A8]/20 px-4 py-4 sm:flex-row sm:items-center"></div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
