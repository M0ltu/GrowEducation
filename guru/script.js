// Animasi fade-in saat halaman dimuat
document.addEventListener("DOMContentLoaded", () => {
  const elements = document.querySelectorAll(".main h1, .main p, .card");

  elements.forEach((el, i) => {
    el.style.opacity = 0;
    el.style.transform = "translateY(20px)";
    setTimeout(() => {
      el.style.transition = "all 0.6s ease";
      el.style.opacity = 1;
      el.style.transform = "translateY(0)";
    }, 200 * i);
  });
});

// === Popup Profil dengan Overlay ===
const profileBtn = document.getElementById("profileBtn");
const profilePopup = document.getElementById("profilePopup");
const overlay = document.getElementById("overlay");

// Saat klik profil
profileBtn.addEventListener("click", (e) => {
  e.stopPropagation();
  const isOpen = profilePopup.style.display === "block";

  if (!isOpen) {
    profilePopup.style.display = "block";
    overlay.classList.add("show");
  } else {
    profilePopup.style.display = "none";
    overlay.classList.remove("show");
  }
});

// Tutup jika klik di luar popup
document.addEventListener("click", (e) => {
  if (!profilePopup.contains(e.target) && e.target !== profileBtn) {
    profilePopup.style.display = "none";
    overlay.classList.remove("show");
  }
});


// Tutup popup jika klik di luar area
document.addEventListener("click", (e) => {
  if (!profilePopup.contains(e.target) && e.target !== profileBtn) {
    profilePopup.style.display = "none";
  }
});


