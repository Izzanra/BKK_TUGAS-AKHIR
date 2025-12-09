// Inisialisasi Animation on Scroll (AOS)
document.addEventListener("DOMContentLoaded", function () {
  AOS.init({
    duration: 800, // Durasi animasi
    offset: 100, // Jarak trigger animasi
    once: true, // Animasi hanya sekali play
  });
});

// Navbar Change on Scroll
const navbar = document.querySelector(".navbar");

window.addEventListener("scroll", () => {
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});

// Tooltip Bootstrap (Optional)
const tooltipTriggerList = document.querySelectorAll(
  '[data-bs-toggle="tooltip"]'
);
const tooltipList = [...tooltipTriggerList].map(
  (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
);

// Efek sederhana saat button di klik (Ripple effect simulation)
document.querySelectorAll(".btn").forEach((button) => {
  button.addEventListener("click", function (e) {
    let x = e.clientX - e.target.offsetLeft;
    let y = e.clientY - e.target.offsetTop;

    // Logika tambahan bisa dimasukkan di sini jika ingin efek ripple JS manual
    // Namun CSS hover state sudah cukup powerful
  });
});

// SCRIPT AGAR DROPDOWN MUNCUL SAAT HOVER (PROFESIONAL STYLE)
document.addEventListener("DOMContentLoaded", function () {
  // Ambil layar desktop saja (lebar > 991px)
  if (window.innerWidth > 991) {
    document
      .querySelectorAll(".navbar .nav-item.dropdown")
      .forEach(function (everyitem) {
        // Saat Mouse Masuk
        everyitem.addEventListener("mouseenter", function (e) {
          let el_link = this.querySelector("a[data-bs-toggle]");
          if (el_link != null) {
            let nextEl = el_link.nextElementSibling;
            el_link.classList.add("show");
            nextEl.classList.add("show");
            // Putar panah custom
            let arrow = el_link.querySelector(".custom-arrow");
            if (arrow) arrow.style.transform = "rotate(180deg)";
          }
        });

        // Saat Mouse Keluar
        everyitem.addEventListener("mouseleave", function (e) {
          let el_link = this.querySelector("a[data-bs-toggle]");
          if (el_link != null) {
            let nextEl = el_link.nextElementSibling;
            el_link.classList.remove("show");
            nextEl.classList.remove("show");
            // Kembalikan panah
            let arrow = el_link.querySelector(".custom-arrow");
            if (arrow) arrow.style.transform = "rotate(0deg)";
          }
        });
      });
  }
});

// SCRIPT CERDAS: HOVER (Desktop) & CLICK (Mobile)
document.addEventListener("DOMContentLoaded", function () {
  // Cek ukuran layar. Jika Desktop (> 991px), aktifkan Hover
  if (window.innerWidth > 991) {
    document
      .querySelectorAll(".navbar .nav-item.dropdown")
      .forEach(function (everyitem) {
        // Masuk area (Mouse Enter)
        everyitem.addEventListener("mouseenter", function (e) {
          let el_link = this.querySelector("a[data-bs-toggle]");
          if (el_link != null) {
            let nextEl = el_link.nextElementSibling;
            el_link.classList.add("show");
            nextEl.classList.add("show");
            // Putar panah
            let arrow = el_link.querySelector(".custom-arrow");
            if (arrow) arrow.style.transform = "rotate(180deg)";
          }
        });

        // Keluar area (Mouse Leave)
        everyitem.addEventListener("mouseleave", function (e) {
          let el_link = this.querySelector("a[data-bs-toggle]");
          if (el_link != null) {
            let nextEl = el_link.nextElementSibling;
            el_link.classList.remove("show");
            nextEl.classList.remove("show");
            // Balikkan panah
            let arrow = el_link.querySelector(".custom-arrow");
            if (arrow) arrow.style.transform = "rotate(0deg)";
          }
        });
      });
  }
  // Jika HP (< 991px), biarkan default Bootstrap (Klik) bekerja
});
