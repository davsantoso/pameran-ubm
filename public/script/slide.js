// --- Slide ---
(function () {
  const slider = document.getElementById("heroSlider");
  const slides = Array.from(slider.querySelectorAll(".slide"));
  const prevBtn = slider.querySelector(".prev");
  const nextBtn = slider.querySelector(".next");
  const dotsWrap = slider.querySelector(".dots");

  let current = 0;
  let timer = null;
  const INTERVAL = 3000; // 3 detik

  // Build dots
  slides.forEach((_, i) => {
    const b = document.createElement("button");
    b.setAttribute("aria-label", "Go to slide " + (i + 1));
    b.addEventListener("click", () => go(i));
    dotsWrap.appendChild(b);
  });

  function setActive(idx) {
    slides.forEach((s, i) => s.classList.toggle("is-active", i === idx));
    Array.from(dotsWrap.children).forEach((d, i) =>
      d.classList.toggle("is-active", i === idx)
    );
  }

  function go(idx) {
    current = (idx + slides.length) % slides.length;
    setActive(current);
    restartAutoplay();
  }

  function next() {
    go(current + 1);
  }
  function prev() {
    go(current - 1);
  }

  function startAutoplay() {
    stopAutoplay();
    timer = setInterval(next, INTERVAL);
  }
  function stopAutoplay() {
    if (timer) clearInterval(timer);
  }
  function restartAutoplay() {
    startAutoplay();
  }

  // Events
  nextBtn.addEventListener("click", next);
  prevBtn.addEventListener("click", prev);

  // Pause on hover
  slider.addEventListener("mouseenter", stopAutoplay);
  slider.addEventListener("mouseleave", startAutoplay);

  // Keyboard
  slider.addEventListener("keydown", (e) => {
    if (e.key === "ArrowRight") next();
    if (e.key === "ArrowLeft") prev();
  });
  slider.tabIndex = 0; // make focusable

  // Init
  setActive(current);
  startAutoplay();
})();