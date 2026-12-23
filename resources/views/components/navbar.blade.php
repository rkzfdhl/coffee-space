<nav
    class="sticky top-0 z-50 bg-[#9D6638] shadow-md mx-auto flex items-center justify-between px-5 py-4 lg:px-20">
    <!-- Logo -->
    <a
        href="#"
        class="shrink-0 text-xl font-bold text-[#F5F5F5] sm:text-2xl">
        Coffee <span class="text-[#2A1A0E]">Space</span>
    </a>

    <!-- Navigasi desktop -->
    <ul
        class="hidden items-center gap-8 font-medium text-[#EBEDE3] md:flex">
        <li><a href="#" class="nav-link relative after:absolute after:bottom-0 after:left-0
          after:h-[2px] after:w-full after:origin-center
          after:scale-x-0 after:bg-[#EBEDE3]
          after:transition-transform after:duration-300
          hover:after:scale-x-100">Home</a></li>
        <li><a href="#menu" class="nav-link relative after:absolute after:bottom-0 after:left-0
          after:h-[2px] after:w-full after:origin-center
          after:scale-x-0 after:bg-[#EBEDE3]
          after:transition-transform after:duration-300
          hover:after:scale-x-100">Menu</a></li>
        <li><a href="#about" class="nav-link relative after:absolute after:bottom-0 after:left-0
          after:h-[2px] after:w-full after:origin-center
          after:scale-x-0 after:bg-[#EBEDE3]
          after:transition-transform after:duration-300
          hover:after:scale-x-100">About</a></li>
        <li><a href="#contact" class="nav-link relative after:absolute after:bottom-0 after:left-0
          after:h-[2px] after:w-full after:origin-center
          after:scale-x-0 after:bg-[#EBEDE3]
          after:transition-transform after:duration-300
          hover:after:scale-x-100">Contact</a></li>
    </ul>

    <!-- Tombol desktop -->

    <!-- Tombol hamburger mobile -->
    <button
        id="menu-toggle"
        type="button"
        class="flex h-10 w-10 items-center justify-center rounded-lg text-2xl text-white hover:bg-[#80502B] md:hidden"
        aria-label="Buka navigasi"
        aria-expanded="false"
        aria-controls="mobile-menu">
        ☰
    </button>
</nav>

<!-- Navigasi mobile -->
<div
    id="mobile-menu"
    class="bg-[#9D6638] hidden border-t border-white/20 px-5 pt-2 pb-5 md:hidden">
    <ul class="flex flex-col gap-1 font-medium text-white">
        <li>
            <a href="#home" class="mobile-link">Home</a>
        </li>
        <li>
            <a href="#menu" class="mobile-link">Menu</a>
        </li>
        <li>
            <a href="#tentang" class="mobile-link">About</a>
        </li>
        <li>
            <a href="#kontak" class="mobile-link">Contact</a>
        </li>
    </ul>
</div>