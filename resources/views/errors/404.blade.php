<x-app-layout>
    <div class="max-w-lg mx-auto py-12 px-4 text-center">
        <div class="bg-white rounded-2xl border border-gray-200/80 p-8 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4 border border-amber-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="text-xs font-extrabold uppercase tracking-widest text-amber-600 mb-1">404 &bull; Tidak Ditemukan</div>
            <h1 class="text-lg sm:text-xl font-extrabold text-ink mb-2">Halaman atau Laporan Tidak Ditemukan</h1>
            <p class="text-xs sm:text-sm text-gray-500 mb-6 leading-relaxed">
                Laporan barang atau halaman yang Anda cari mungkin telah dihapus oleh pemiliknya atau alamat URL tidak tersedia.
            </p>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-uin-500 hover:bg-uin-700 transition-colors shadow-sm">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</x-app-layout>
