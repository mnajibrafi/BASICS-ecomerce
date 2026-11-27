<x-app-layout>
    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <section class="surface-card relative isolate overflow-hidden bg-gradient-to-br from-white via-white to-[#9FC0BD]/30 px-6 py-14 sm:px-12 sm:py-20">
                <div class="absolute -right-20 -top-20 -z-10 h-72 w-72 rounded-full bg-[#9FC0BD]/30 blur-3xl" aria-hidden="true"></div>
                <div class="max-w-2xl">
                    <span class="inline-flex rounded-full bg-[#9FC0BD]/25 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-[#0B3D42]">BASICS essentials</span>
                    <h1 class="mt-6 text-4xl font-semibold tracking-tight text-[#0B3D42] sm:text-6xl">Sederhana. Nyaman. Selalu tepat.</h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-gray-600">Temukan pakaian esensial yang dirancang untuk menemani setiap hari, dengan kualitas dan kenyamanan yang terasa.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="btn-primary">Jelajahi koleksi <span aria-hidden="true">→</span></a>
                        @guest
                            <a href="{{ route('register') }}" class="btn-secondary">Buat akun</a>
                        @endguest
                    </div>
                </div>
                <div class="mt-12 grid gap-3 border-t border-[#0B3D42]/10 pt-6 sm:grid-cols-3">
                    <p class="text-sm font-medium text-[#0B3D42]">Pilihan esensial, mudah dipadukan</p>
                    <p class="text-sm font-medium text-[#0B3D42]">Pengalaman belanja yang praktis</p>
                    <p class="text-sm font-medium text-[#0B3D42]">Pesanan dapat dilacak kapan saja</p>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
