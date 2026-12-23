<section
    id="menu"
    class="scroll-mt-20 bg-[#D4621A] px-5 py-16 sm:px-8 lg:px-10 lg:py-24">
    <div class="mx-auto max-w-7xl">
        <!-- Judul menu -->
        <div class="mx-auto mb-10 max-w-2xl text-center sm:mb-14">
            <span
                class="text-sm font-semibold uppercase tracking-[0.2em] text-white/80">
                Pilihan Barista
            </span>

            <h2
                class="mt-3 text-3xl font-bold text-white sm:text-4xl lg:text-5xl">
                Our Favourite Menu
            </h2>

            <p class="mt-4 text-sm leading-7 text-white/85 sm:text-base">
                Temukan kopi favoritmu dan nikmati setiap teguk dengan suasana
                yang nyaman.
            </p>
        </div>

        <!-- Daftar Menu -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Americano -->
            <article
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5] shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#D4621A] hover:shadow-lg">
                <img
                    src="{{ asset('images/americano.jpg') }}"
                    alt="Americano"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2A1A0E]">Americano</h3>
                        <span class="shrink-0 text-sm font-bold text-[#D4621A]">Rp18.000</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Espresso dengan air yang menghasilkan cita rasa kopi kuat dan
                        clean.
                    </p>
                </div>
            </article>

            <!-- Cafe Latte -->
            <article
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5] shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#D4621A] hover:shadow-lg">
                <img
                    src="{{ asset('images/caffe-latte.jpg') }}"
                    alt="Cafe Latte"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2A1A0E]">Cafe Latte</h3>
                        <span class="shrink-0 text-sm font-bold text-[#D4621A]">Rp22.000</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Perpaduan espresso dan susu lembut dengan rasa yang seimbang.
                    </p>
                </div>
            </article>

            <!-- Cappuccino -->
            <article
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5] shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#D4621A] hover:shadow-lg">
                <img
                    src="{{ asset('images/cappuccino.jpg') }}"
                    alt="Cappuccino"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2A1A0E]">Cappuccino</h3>
                        <span class="shrink-0 text-sm font-bold text-[#D4621A]">Rp22.000</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Espresso dengan susu dan foam lembut untuk rasa kopi yang
                        seimbang.
                    </p>
                </div>
            </article>

            <!-- Caramel Macchiato -->
            <article
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5] shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#D4621A] hover:shadow-lg">
                <img
                    src="{{ asset('images/caramel-macchiato.jpg') }}"
                    alt="Caramel Macchiato"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2A1A0E]">
                            Caramel Macchiato
                        </h3>
                        <span class="shrink-0 text-sm font-bold text-[#D4621A]">Rp25.000</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Espresso, susu, dan karamel dengan perpaduan rasa manis dan
                        pahit.
                    </p>
                </div>
            </article>

            <!-- Cafe Mocha -->
            <article
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5] shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#D4621A] hover:shadow-lg">
                <img
                    src="{{ asset('images/cafe-mocha.jpg') }}"
                    alt="Cafe Mocha"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2A1A0E]">Cafe Mocha</h3>
                        <span class="shrink-0 text-sm font-bold text-[#D4621A]">Rp24.000</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Kombinasi espresso, cokelat, dan susu dengan rasa creamy.
                    </p>
                </div>
            </article>

            <!-- Kopi Susu Gula Aren -->
            <article
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5] shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#D4621A] hover:shadow-lg">
                <img
                    src="{{ asset('images/kopi-susu-aren.jpg') }}"
                    alt="Kopi Susu Gula Aren"
                    class="aspect-[4/3] w-full object-cover"
                    loading="lazy" />

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2A1A0E]">
                            Kopi Susu Aren
                        </h3>
                        <span class="shrink-0 text-sm font-bold text-[#D4621A]">Rp20.000</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-gray-600">
                        Kopi, susu, dan gula aren dengan cita rasa manis khas
                        Indonesia.
                    </p>
                </div>
            </article>
        </div>

        <!-- Tombol lihat semua -->
        <div class="mt-10 text-center">
            <a
                href="{{ url('/menu') }}"
                class="inline-block rounded-full border-2 border-white px-7 py-3 font-semibold text-white transition hover:bg-white hover:text-[#D4621A]">
                Lihat Menu Lainnya
            </a>
        </div>
    </div>
</section>