// Робота слайдера
function initSlider() {
  const slider = document.getElementById("mainSlider");
  if (!slider) {
    return;
  }

  // Елементи слайдера
  const slides = slider.getElementsByClassName("slide");
  const dots = slider.getElementsByClassName("slider-dot");
  const prevBtn = document.getElementById("prevSlideBtn");
  const nextBtn = document.getElementById("nextSlideBtn");

  if (slides.length <= 1) {
    return;
  }

  // Поточний стан
  let currentIndex = 0;

  // Показ слайда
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

  // Кнопки перемикання
  if (prevBtn) {
    prevBtn.addEventListener("click", function () {
      showSlide(currentIndex - 1);
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", function () {
      showSlide(currentIndex + 1);
    });
  }

  // Індикатори
  for (let i = 0; i < dots.length; i++) {
    dots[i].addEventListener("click", function () {
      const slideAttr = this.getAttribute("data-slide");
      const targetIndex = Number(slideAttr);
      if (!Number.isNaN(targetIndex)) {
        showSlide(targetIndex);
      }
    });
  }
}

// Ініціалізація
document.addEventListener("DOMContentLoaded", initSlider);