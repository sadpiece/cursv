function initSlider() {
  const slider = document.getElementById("mainSlider");
  if (!slider) {
    return;
  }

  const slides = slider.getElementsByClassName("slide");
  const dots = slider.getElementsByClassName("slider-dot");
  const prevBtn = document.getElementById("prevSlideBtn");
  const nextBtn = document.getElementById("nextSlideBtn");

  if (slides.length <= 1) {
    return;
  }

  let currentIndex = 0;
  let autoSlideTimer = null;

  function showSlide(index) {
    if (index >= slides.length) {
      currentIndex = 0;
    } else if (index < 0) {
      currentIndex = slides.length - 1;
    } else {
      currentIndex = index;
    }

    for (let i = 0; i < slides.length; i++) {
      slides[i].classList.remove("active");
    }

    for (let i = 0; i < dots.length; i++) {
      dots[i].classList.remove("active");
    }

    slides[currentIndex].classList.add("active");
    if (dots[currentIndex]) {
      dots[currentIndex].classList.add("active");
    }
  }

  function startAutoSlide() {
    stopAutoSlide();
    autoSlideTimer = window.setInterval(function () {
      showSlide(currentIndex + 1);
    }, 5000);
  }

  function stopAutoSlide() {
    if (autoSlideTimer !== null) {
      window.clearInterval(autoSlideTimer);
      autoSlideTimer = null;
    }
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", function () {
      showSlide(currentIndex - 1);
      startAutoSlide();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", function () {
      showSlide(currentIndex + 1);
      startAutoSlide();
    });
  }

  for (let i = 0; i < dots.length; i++) {
    dots[i].addEventListener("click", function () {
      const slideAttr = this.getAttribute("data-slide");
      const targetIndex = Number(slideAttr);
      if (!Number.isNaN(targetIndex)) {
        showSlide(targetIndex);
        startAutoSlide();
      }
    });
  }

  slider.addEventListener("mouseenter", stopAutoSlide);
  slider.addEventListener("mouseleave", startAutoSlide);

  startAutoSlide();
}

document.addEventListener("DOMContentLoaded", initSlider);