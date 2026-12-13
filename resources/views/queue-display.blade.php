<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layar Antrean | Klinik Sehat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts('nunito')
</head>
<body class="min-h-screen bg-[#F5F7FF] font-nunito text-[#10183F] antialiased">
    <main data-queue-display data-visit-date="{{ now()->toDateString() }}" class="flex min-h-screen flex-col">
        <header class="border-b border-[#1D39D8]/10 bg-white">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">
                <a href="/" class="flex items-center gap-3" aria-label="Klinik Sehat, beranda">
                    <span class="grid size-11 place-items-center rounded-xl bg-[#1D39D8] text-white shadow-lg shadow-[#1D39D8]/20">
                        <svg class="size-6 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 2h6v7h7v6h-7v7H9v-7H2V9h7V2Z"/></svg>
                    </span>
                    <span>
                        <strong class="block text-[10px] font-semibold leading-none tracking-[.13em] text-[#536080]">KLINIK KELUARGA</strong>
                        <span class="mt-1 block text-lg font-extrabold leading-none tracking-tight text-[#1736C8]">KLINIK SEHAT</span>
                    </span>
                </a>
                <div class="rounded-xl bg-[#F5F7FF] px-4 py-2 text-right">
                    <p class="text-xs font-semibold text-[#66708D]">Tanggal kunjungan</p>
                    <time class="text-sm font-extrabold text-[#1736C8]">{{ now()->format('d-m-Y') }}</time>
                </div>
            </div>
        </header>

        <section class="relative flex flex-1 flex-col items-center justify-center overflow-hidden bg-[#EAF0FF] px-5 py-12 sm:px-8" aria-labelledby="current-queue-heading">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-[#DCE5FF]/70"></div>
            <div class="relative w-full max-w-5xl text-center">
                <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-extrabold tracking-wide text-[#1D39D8] shadow-sm">
                    INFORMASI ANTREAN PASIEN
                </p>
                <article class="rounded-3xl border border-white bg-white px-5 py-10 shadow-[0_18px_55px_rgba(30,53,128,.12)] sm:px-10 sm:py-14">
                    <h1 id="current-queue-heading" class="text-sm font-extrabold tracking-[.15em] text-[#66708D] sm:text-lg">NOMOR ANTREAN DIPANGGIL</h1>
                    <p data-current-queue role="status" aria-live="polite" aria-atomic="true" class="mt-4 text-[clamp(7rem,20vh,14rem)] font-extrabold leading-none tracking-tight text-[#1D39D8]">Memuat...</p>
                    <p data-current-queue-hint class="mt-6 text-sm font-semibold text-[#596583] sm:text-lg">Memuat status antrean...</p>
                </article>
                <div class="mt-4 grid gap-4 text-left sm:grid-cols-2">
                    <article class="flex items-center justify-between gap-4 rounded-2xl border border-[#E5EAF8] bg-white p-5 shadow-sm sm:p-6">
                        <div>
                            <p class="text-xs font-bold text-[#66708D] sm:text-sm">Pasien menunggu</p>
                            <p class="mt-1 text-xs text-[#8992A8]">Jumlah antrean yang belum dipanggil</p>
                        </div>
                        <strong data-waiting-count class="text-4xl font-extrabold text-[#1736C8] sm:text-5xl">-</strong>
                    </article>
                    <article class="flex items-center gap-3 rounded-2xl border border-[#E5EAF8] bg-white p-5 shadow-sm sm:p-6">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#E9EEFF] text-[#1D39D8]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v3m0 12v3M3 12h3m12 0h3"/><circle cx="12" cy="12" r="7"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#66708D] sm:text-sm">Status layar</p>
                            <p data-queue-connection role="status" aria-live="polite" class="mt-1 text-xs text-[#596583]">Menghubungkan ke antrean...</p>
                            <button type="button" data-queue-sound-toggle aria-pressed="false" class="mt-3 rounded-lg bg-[#1D39D8] px-3 py-2 text-xs font-extrabold text-white transition hover:bg-[#142CB2]">
                                Aktifkan suara panggilan
                            </button>
                            <p data-queue-sound-status role="status" aria-live="polite" class="mt-2 text-xs text-[#8992A8]">Klik untuk mengaktifkan bunyi panggilan.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
