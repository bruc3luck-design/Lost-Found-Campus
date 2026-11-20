<x-app-layout>
    <div class="max-w-lg mx-auto py-12 px-4 text-center">
        <div class="bg-white rounded-2xl border border-gray-200/80 p-8 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div class="text-xs font-extrabold uppercase tracking-widest text-rose-600 mb-1">403 &bull; Akses Dibatasi</div>
            <h1 class="text-lg sm:text-xl font-extrabold text-ink mb-2">Anda Tidak Memiliki Izin Akses</h1>
            <p class="text-xs sm:text-sm text-gray-500 mb-6 leading-relaxed">
                {{ $exception->getMessage() ?: 'Halaman atau laporan barang ini belum disetujui oleh administrator atau hanya dapat diakses oleh pemilik laporan.' }}
            </p>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-uin-500 hover:bg-uin-700 transition-colors shadow-sm">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</x-app-layout>
