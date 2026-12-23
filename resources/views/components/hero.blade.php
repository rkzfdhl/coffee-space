<main
    id="home"
    class="flex min-h-[calc(100vh-72px)] items-center px-5 py-12 sm:px-8 lg:px-10 lg:py-16">
    <div
        class="mx-auto grid w-full max-w-7xl items-center gap-10 md:grid-cols-2 lg:gap-16">
        <!-- Teks hero -->
        <div class="fade-up order-2 md:order-1">
            <span
                class="mb-4 inline-block rounded-full bg-[#D4621A]/10 px-4 py-2 text-sm font-semibold text-[#D4621A]">
                Teman Terbaik Setiap Hari
            </span>

            <h1
                class="text-4xl font-bold leading-tight text-[#2A1A0E] sm:text-5xl lg:text-6xl">
                Setiap Cangkir, <span class="text-[#D4621A]">Punya Cerita.</span>
            </h1>

            <p
                class="mt-6 max-w-lg text-sm leading-7 text-gray-600 sm:text-base">
                Nikmati aroma dan cita rasa kopi pilihan yang diracik dengan
                sepenuh hati. Temukan teman terbaik untuk setiap momenmu.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a
                    href="#menu"
                    class="rounded-full bg-[#D4621A] px-6 py-3 text-center font-semibold text-white transition hover:bg-[#b95112]">
                    Jelajahi Menu
                </a>

                <a
                    href="#about"
                    class="rounded-full border border-[#9D6638] px-6 py-3 text-center font-semibold text-[#9D6638] transition hover:bg-[#9D6638] hover:text-white">
                    Tentang Kami
                </a>
            </div>

            <div
                class="mt-10 flex flex-wrap gap-x-8 gap-y-4 text-sm text-gray-600">
                <div>
                    <p class="text-xl font-bold text-[#2A1A0E]">Fresh</p>
                    <p>Biji kopi pilihan</p>
                </div>
                <div>
                    <p class="text-xl font-bold text-[#2A1A0E]">Handmade</p>
                    <p>Diracik sepenuh hati</p>
                </div>
            </div>
        </div>

        <!-- Gambar hero -->
        <div class="fade-up order-1 md:order-2">
            <img
                src="{{ asset('images/hero.jpg') }}"
                alt="Secangkir kopi Coffee Space"
                class="mx-auto aspect-[4/3] w-full max-w-xl rounded-3xl object-cover shadow-xl md:aspect-[4/5]" />
        </div>
    </div>
</main>