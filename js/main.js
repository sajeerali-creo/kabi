$(function () {
  function setupDrawer(triggerSelector, drawerSelector) {
    const $trigger = $(triggerSelector);
    const $drawer = $trigger.next(drawerSelector);

    $drawer.hide();

    $trigger.on('click', function (e) {
      e.preventDefault();
      $drawer.stop(true, true).slideToggle(200);
    });

    $(document).on('click', function (e) {
      if (
        !$trigger.is(e.target) &&
        !$drawer.is(e.target) &&
        $drawer.has(e.target).length === 0
      ) {
        $drawer.slideUp(200);
      }
    });
  }

  setupDrawer('.drawer-trigger', '.drawer');
  setupDrawer('.drawer-trigger2', '.drawer2');
  setupDrawer('.drawer-trigger3', '.drawer3');
});


// aos
AOS.init();

//  slider
$(document).ready(function () {
  $(".carousel-container").each(function () {
    const $carousel = $(this);
    let currentIndex = 0;
    const $slides = $carousel.find(".carousel-slide");
    const $dots = $carousel.find(".dot");
    const $next = $carousel.find(".next");
    const $prev = $carousel.find(".prev");

    function showSlide(index) {
      $slides.removeClass("active").eq(index).addClass("active");
      $dots.removeClass("active").eq(index).addClass("active");
    }

    $next.click(function () {
      currentIndex = (currentIndex + 1) % $slides.length;
      showSlide(currentIndex);
    });

    $prev.click(function () {
      currentIndex = (currentIndex - 1 + $slides.length) % $slides.length;
      showSlide(currentIndex);
    });

    $dots.click(function () {
      currentIndex = $(this).index();
      showSlide(currentIndex);
    });

    // Optional: ensure first slide is visible initially
    showSlide(currentIndex);
  });
});


// swiper slider
if (typeof Swiper !== "undefined" && document.querySelector(".mySwiper")) {
  const swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 42,
    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    loop: true,
    breakpoints: { 768: { slidesPerView: 1 }, 1024: { slidesPerView: 4 } },
  });
}


// FAQ
// Tabs functionality
const tabs = document.querySelectorAll('.tab-button');
const sections = document.querySelectorAll('.faq-section');

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    // Handle tab active state
    tabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');

    // Show correct section
    sections.forEach(section => section.classList.remove('active'));
    document.getElementById(tab.dataset.tab).classList.add('active');
  });
});

// Only one <details> open at a time per tab
document.querySelectorAll('.faq-section').forEach(section => {
  const detailsList = section.querySelectorAll('details');

  detailsList.forEach(detail => {
    detail.addEventListener('toggle', () => {
      if (detail.open) {
        detailsList.forEach(d => {
          if (d !== detail) d.removeAttribute('open');
        });
      }
    });
  });
});

// product slder
const slides = document.querySelectorAll(".slide");
let currentIndex = 0;

if (slides.length) {
  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[index].classList.add("active");

    const currentSlide = slides[index];
    const nextBtn = currentSlide.querySelector(".next");
    const prevBtn = currentSlide.querySelector(".prev");

    if (nextBtn) nextBtn.onclick = (e) => { e.preventDefault(); currentIndex = (currentIndex + 1) % slides.length; showSlide(currentIndex); };
    if (prevBtn) prevBtn.onclick = (e) => { e.preventDefault(); currentIndex = (currentIndex - 1 + slides.length) % slides.length; showSlide(currentIndex); };
  }

  showSlide(currentIndex);
}


// Initialize first slide
showSlide(currentIndex);


// logo slider Toggle animation direction based on page direction 
const track = document.getElementById('slider-track');
if (track && document.dir === 'rtl') {
  track.classList.add('rtl');
}

// load number§
// Animate number only once when visible
// Animate number only once when visible
(function () {
  function animatePercentCounter(el) {
    if (el.dataset.animated === "1") return;

    const target = parseInt(el.getAttribute("data-target"), 10);
    if (isNaN(target)) return;

    el.dataset.animated = "1";

    const duration = 1200;
    const start = performance.now();

    function step(now) {
      const p = Math.min((now - start) / duration, 1);
      const val = Math.floor(p * target);
      el.textContent = val + "%";
      if (p < 1) requestAnimationFrame(step);
    }

    requestAnimationFrame(step);
  }

  function isInView(el) {
    const r = el.getBoundingClientRect();
    return r.top < window.innerHeight * 0.85 && r.bottom > 0;
  }

  function run() {
    document.querySelectorAll(".counter").forEach((el) => {
      if (isInView(el)) animatePercentCounter(el);
    });
  }

  // Run after everything is more likely rendered (WP/Elementor)
  window.addEventListener("load", () => {
    run();
    window.addEventListener("scroll", run, { passive: true });
  });

  // If AOS is present, also re-run after AOS refresh
  document.addEventListener("aos:in", run);
})();





// Use IntersectionObserver to trigger animation on scroll


document.addEventListener("DOMContentLoaded", () => {
  const statNumbers = document.querySelectorAll(".stat-number");

  const animateCount = (el) => {
    const target = parseInt(el.getAttribute("data-target"), 10);
    const duration = 2000; // duration in ms
    let startTime = null;

    const step = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const progress = timestamp - startTime;
      const current = Math.min(Math.floor((progress / duration) * target), target);
      el.textContent = current.toLocaleString();

      if (current < target) {
        requestAnimationFrame(step);
      }
    };

    requestAnimationFrame(step);
  };

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCount(entry.target);
        obs.unobserve(entry.target); // stop observing once triggered
      }
    });
  }, { threshold: 0.5 });

  statNumbers.forEach(num => observer.observe(num));
});



// home
