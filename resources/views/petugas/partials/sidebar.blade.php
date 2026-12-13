<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[260px] -translate-x-full flex-col border-r border-[#8793A8]/20 bg-[#16294A] transition-[width,transform] duration-200 lg:translate-x-0 group-data-[state=collapsed]/sidebar:w-[76px]">
    <div class="flex h-20 items-center gap-3 px-5 group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-2">
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#dashboard' : route('staff.dashboard') }}" aria-label="Klinik Sehat" class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#8FB4E3] font-bold text-[#0C1B33]">K</a>
        <div class="min-w-0 group-data-[state=collapsed]/sidebar:hidden">
            <strong class="block">Klinik Sehat</strong>
            <small class="text-[9px] tracking-[.15em] text-[#8793A8]">PANEL PETUGAS</small>
        </div>
    </div>

    <nav aria-label="Menu utama" class="grid gap-2 px-3 group-data-[state=collapsed]/sidebar:px-2">
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#dashboard' : route('staff.dashboard') }}" data-section-link="dashboard" @if (($activeSection ?? 'dashboard') === 'dashboard') aria-current="page" @endif title="Dashboard" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? 'dashboard') === 'dashboard' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h8v8H3zm10 0h8v5h-8zm0 7h8v11h-8zM3 13h8v8H3z"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Dashboard</span>
        </a>
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#antrean' : route('staff.queues') }}" data-section-link="queues" @if (($activeSection ?? '') === 'queues') aria-current="page" @endif title="Antrean Pasien" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? '') === 'queues' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h3v3H4zm6 0h10v2H10zm-6 6h3v3H4zm6 0h10v2H10zm-6 6h3v3H4zm6 0h10v2H10z"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Antrean Pasien</span>
        </a>
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#selesai-diperiksa' : route('staff.completed') }}" data-section-link="completed" @if (($activeSection ?? '') === 'completed') aria-current="page" @endif title="Pasien Selesai Diperiksa" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? '') === 'completed' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="m9.2 16.6-4-4 1.4-1.4 2.6 2.6 8.2-8.2 1.4 1.4zM4 20h16v-2H4z"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Selesai Diperiksa</span>
        </a>
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#pasien-dibatalkan' : route('staff.cancelled') }}" data-section-link="cancelled" @if (($activeSection ?? '') === 'cancelled') aria-current="page" @endif title="Pasien Dibatalkan" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? '') === 'cancelled' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2a8 8 0 0 1 5.7 13.6L6.4 6.3A8 8 0 0 1 12 4ZM4 12a8 8 0 0 1 .9-3.7l11.1 11A8 8 0 0 1 4 12Z"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Dibatalkan</span>
        </a>
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#dokter' : route('staff.doctors') }}" data-section-link="doctors" @if (($activeSection ?? '') === 'doctors') aria-current="page" @endif title="Jadwal Dokter" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? '') === 'doctors' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0z"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Jadwal Dokter</span>
        </a>
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#jam-pelayanan' : route('staff.hours') }}" data-section-link="clinic-hours" @if (($activeSection ?? '') === 'clinic-hours') aria-current="page" @endif title="Jam Pelayanan" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? '') === 'clinic-hours' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Jam Pelayanan</span>
        </a>
        <a href="{{ ($activeSection ?? 'dashboard') === 'dashboard' ? '#laporan' : route('staff.reports') }}" data-section-link="reports" @if (($activeSection ?? '') === 'reports') aria-current="page" @endif title="Laporan Kunjungan" class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm group-data-[state=collapsed]/sidebar:justify-center group-data-[state=collapsed]/sidebar:px-0 {{ ($activeSection ?? '') === 'reports' ? 'bg-[#8FB4E3] font-bold text-[#0C1B33]' : 'text-[#8793A8] hover:bg-[#8FB4E3]/10 hover:text-[#EEF1F6]' }}">
            <svg class="size-5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h16v2H4zm1-2V9h3v8zm5 0V4h3v13zm5 0v-6h3v6z"/></svg>
            <span class="group-data-[state=collapsed]/sidebar:hidden">Laporan Kunjungan</span>
        </a>
    </nav>

    <div class="mt-auto border-t border-[#8793A8]/20 p-4 group-data-[state=collapsed]/sidebar:px-2">
        <div class="flex items-center gap-3 group-data-[state=collapsed]/sidebar:justify-center">
            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#8FB4E3] text-xs font-bold text-[#0C1B33]">AP</span>
            <div class="min-w-0 flex-1 group-data-[state=collapsed]/sidebar:hidden">
                <strong data-staff-name class="block truncate text-sm">Petugas</strong>
                <small class="text-xs text-[#8793A8]">Petugas Klinik</small>
            </div>
            <button type="button" aria-label="Menu akun admin" class="text-xl text-[#8793A8] group-data-[state=collapsed]/sidebar:hidden">···</button>
        </div>
    </div>
</aside>
