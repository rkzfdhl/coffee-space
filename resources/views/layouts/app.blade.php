<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />

    <title>Coffee Space | Temukan Kopi Favoritmu</title>
  </head>

  <body class="bg-[#F5F5F5] text-[#2A1A0E]">
    @yield('content')
  </body>
      <script>
      const menuToggle = document.getElementById("menu-toggle");
      const mobileMenu = document.getElementById("mobile-menu");

      menuToggle.addEventListener("click", () => {
        const isHidden = mobileMenu.classList.toggle("hidden");

        menuToggle.setAttribute("aria-expanded", String(!isHidden));
        menuToggle.setAttribute(
          "aria-label",
          isHidden ? "Buka navigasi" : "Tutup navigasi",
        );
        menuToggle.textContent = isHidden ? "☰" : "✕";
      });

      // Tutup menu setelah pengguna memilih navigasi
      document
        .querySelectorAll(".mobile-link, #mobile-menu > ul a")
        .forEach((link) => {
          link.addEventListener("click", () => {
            mobileMenu.classList.add("hidden");
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.setAttribute("aria-label", "Buka navigasi");
            menuToggle.textContent = "☰";
          });
        });

      // Tahun otomatis
      document.getElementById("year").textContent = new Date().getFullYear();

      // Animasi saat elemen masuk ke layar
      const animatedElements = document.querySelectorAll(".fade-up");

      if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.add("show");
                observer.unobserve(entry.target);
              }
            });
          },
          { threshold: 0.15 },
        );

        animatedElements.forEach((element) => observer.observe(element));
      } else {
        animatedElements.forEach((element) => element.classList.add("show"));
      }
    </script>
</html>
