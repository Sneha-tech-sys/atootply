const counters = document.querySelectorAll(".counter");

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const counter = entry.target;
        const target = +counter.getAttribute("data-target");

        let count = 0;

        const updateCounter = () => {
          const increment = target / 100;

          if (count < target) {
            count += increment;
            counter.innerText = Math.ceil(count);
            setTimeout(updateCounter, 10);
          } else {
            counter.innerText = target;
          }
        };

        updateCounter();
        observer.unobserve(counter);
      }
    });
  },
  { threshold: 0.6 },
);

counters.forEach((counter) => {
  observer.observe(counter);
});

document.addEventListener("DOMContentLoaded", function () {
  new Swiper(".featureSwiper", {
    loop: true,
    loopFillGroupWithBlank: true,

    speed: 600,

    slidesPerView: 3.2,
    spaceBetween: 20,

    navigation: {
      nextEl: ".feature-next",
      prevEl: ".feature-prev",
    },

    breakpoints: {
      320: {
        slidesPerView: 1.3,
        spaceBetween: 10,
      },

      576: {
        slidesPerView: 2,
        spaceBetween: 15,
      },

      768: {
        slidesPerView: 4,
        spaceBetween: 20,
      },

      1200: {
        slidesPerView: 5,
        spaceBetween: 20,
      },
    },
  });
});
const heroSwiper = new Swiper(".heroSwiper", {
  loop: true,
  speed: 2000,

  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },
});
const textSwiper = new Swiper(".textSwiper", {
  loop: true,
  speed: 4000,
  slidesPerView: "auto",
  spaceBetween: 30,

  autoplay: {
    delay: 1,
    disableOnInteraction: false,
  },

  allowTouchMove: true,
});

const imglogoSwiper = new Swiper(".imglogoSwiper", {
  loop: true,
  speed: 8500,
  slidesPerView: "auto",
  spaceBetween: 30,

  autoplay: {
    delay: 1,
    disableOnInteraction: false,
  },

  allowTouchMove: true,
});

window.addEventListener("load", function () {
  new Swiper(".myProjectSlider", {
    slidesPerView: 1,
    loop: true,

    autoplay: {
      delay: 2000,
      disableOnInteraction: false,
    },

    navigation: {
      nextEl: ".myProjectSlider .swiper-button-next",
      prevEl: ".myProjectSlider .swiper-button-prev",
    },

    // pagination: {
    //   el: ".myProjectSlider .swiper-pagination",
    //   clickable: true,
    // },
  });
});
// const collectSwiper = new Swiper(".collectSwiper", {
//   slidesPerView: "auto",
//   centeredSlides: false,
//   spaceBetween: 20,
//   loop: false,

//   breakpoints: {
//     320: {
//       spaceBetween: 10,
//       allowTouchMove: true
//     },
//     768: {
//       spaceBetween: 15,
//       allowTouchMove: true
//     },
//     1024: {
//       spaceBetween: 20,
//       allowTouchMove: false
//     }
//   }
// });

// document.querySelectorAll(".collectSwiper .swiper-slide").forEach((slide, index) => { slide.addEventListener("click", function () { if (window.innerWidth < 1024) { collectSwiper.slideTo(index, 400); return; } const firstSlide = document.querySelector(".collectSwiper .swiper-slide"); if (this !== firstSlide) { firstSlide.style.transition = "all 0.4s ease"; this.style.transition = "all 0.4s ease"; firstSlide.style.opacity = "0"; this.style.opacity = "0"; setTimeout(() => { const clickedContent = this.innerHTML; const firstContent = firstSlide.innerHTML; this.innerHTML = firstContent; firstSlide.innerHTML = clickedContent; firstSlide.style.opacity = "1"; this.style.opacity = "1"; }, 200); } }); });

const collectSwiper = new Swiper(".collectSwiper", {
  slidesPerView: "auto",
  spaceBetween: 20,
  speed: 600,
  watchSlidesProgress: true,
  centeredSlides: false,
  allowTouchMove: true,
});

document
  .querySelectorAll(".collectSwiper .swiper-slide")
  .forEach((slide, index) => {
    slide.addEventListener("click", function () {
      if (window.innerWidth < 1024) {
        collectSwiper.slideTo(index, 500);
        return;
      }

      const firstSlide = document.querySelector(".collectSwiper .swiper-slide");
      const slides = document.querySelectorAll(".collectSwiper .swiper-slide");
      const lastSlide = slides[slides.length - 1];

      if (this === firstSlide) return;

      // Store contents
      const activeContent = firstSlide.innerHTML;
      const clickedContent = this.innerHTML;
      const lastContent = lastSlide.innerHTML;

      firstSlide.style.transition = "opacity 0.3s ease";
      this.style.transition = "opacity 0.3s ease";
      lastSlide.style.transition = "opacity 0.3s ease";

      firstSlide.style.opacity = "0";
      this.style.opacity = "0";
      lastSlide.style.opacity = "0";

      setTimeout(() => {
        if (this === lastSlide) {
          firstSlide.innerHTML = lastContent;
          lastSlide.innerHTML = activeContent;
        } else {
          this.innerHTML = lastContent;
          lastSlide.innerHTML = activeContent;
          firstSlide.innerHTML = clickedContent;
        }

        document
          .querySelectorAll(".collectSwiper .swiper-slide")
          .forEach((s) => {
            s.classList.remove("active-slide");
          });
        firstSlide.classList.add("active-slide");

        firstSlide.style.opacity = "1";
        this.style.opacity = "1";
        lastSlide.style.opacity = "1";

        collectSwiper.update();
      }, 300);
    });
  });

const swiper = new Swiper(".testimonialSwiper", {
  loop: true,

  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
});

//tesimonialt-slider
const userDots = document.querySelectorAll(".user-dot");

userDots.forEach((dot, index) => {
  dot.addEventListener("click", () => {
    swiper.slideToLoop(index);
    updateActive(index);
  });
});

swiper.on("slideChange", function () {
  updateActive(swiper.realIndex);
});

function updateActive(index) {
  userDots.forEach((el) => el.classList.remove("active"));
  userDots[index].classList.add("active");
}

//tabination
document.querySelectorAll(".precision-tabs .nav-link").forEach((tab) => {
  tab.addEventListener("shown.bs.tab", function (e) {
    const target = e.target.getAttribute("data-bs-target");

    document.querySelectorAll(".image-tab-pane").forEach((img) => {
      img.classList.remove("show", "active");
    });

    document.querySelector(target + "-img").classList.add("show", "active");

    // heading change
    const heading = document.getElementById("precisionHeading");

    if (target === "#precision1") {
      heading.textContent = "Precision Engineering That Performs";
    }

    if (target === "#precision2") {
      heading.textContent = "Quality Assurance That Builds Trust";
    }
  });
});

const mobileToggle = document.getElementById("mobileToggle");
const mobileNav = document.getElementById("mobileNav");

const megaToggle = document.getElementById("megaToggle");
const megaMenu = document.getElementById("megaMenu");

const megaClose = document.getElementById("megaClose");
const mobileClose = document.getElementById("mobileClose");

mobileToggle.addEventListener("click", () => {
  mobileNav.classList.add("active");
});
mobileClose.addEventListener("click", () => {
  mobileNav.classList.remove("active");
});

megaToggle.addEventListener("click", (e) => {
  e.preventDefault();

  if (window.innerWidth < 992) {
    megaMenu.classList.toggle("active");
  } else {
    megaMenu.classList.add("active");
  }
});

// CLOSE MEGA (desktop)
megaClose.addEventListener("click", () => {
  megaMenu.classList.remove("active");
});

// OUTSIDE CLICK (desktop only)
document.addEventListener("click", (e) => {
  if (
    window.innerWidth >= 992 &&
    !megaMenu.contains(e.target) &&
    !megaToggle.contains(e.target)
  ) {
    megaMenu.classList.remove("active");
  }
});

const megaLeft = document.getElementById("megaLeft");
const megaRight = document.getElementById("megaRight");
const backBtn = document.getElementById("backBtn");

// when any tab clicked (Products list)
document.querySelectorAll(".mega-left .nav-link").forEach((item) => {
  item.addEventListener("click", function () {
    if (window.innerWidth < 992) {
      megaLeft.classList.add("hide");
      megaRight.classList.add("active");
    }
  });
});

// back button
backBtn.addEventListener("click", () => {
  megaLeft.classList.remove("hide");
  megaRight.classList.remove("active");
});

window.addEventListener("load", function () {
  setTimeout(function () {
    let popup = new bootstrap.Modal(document.getElementById("welcomePopup"));
    popup.show();
  }, 5000); // 5 seconds
});

const partnerSwiper = new Swiper(".partnerSwiper", {
  effect: "fade",

  fadeEffect: {
    crossFade: true,
  },

  loop: true,

  speed: 1200,

  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },
});

gsap.registerPlugin(ScrollTrigger);


const cards = gsap.utils.toArray(".solution-card");
const numbers = gsap.utils.toArray(".timeline-item");

// 1. Initial State Setup
cards.forEach((card, i) => {
  gsap.set(card, {
    y: i === 0 ? 0 : 80,
    opacity: i === 0 ? 1 : 0,
    autoAlpha: i === 0 ? 1 : 0,
    zIndex: cards.length - i // Keeps the current card on top
  });
});

// Set first timeline item active initially
numbers.forEach(item => item.classList.remove("active"));
if (numbers[0]) numbers[0].classList.add("active");

// 2. Dynamic scroll distance
const scrollDistance = (cards.length - 1) * 600;

// 3. Main Card Animation Timeline
const tl = gsap.timeline({
  scrollTrigger: {
    trigger: ".choice-slider",
    start: "top top",
    end: `+=${scrollDistance}`,
    pin: true,
    scrub: 1,
    anticipatePin: 1,
    invalidateOnRefresh: true
  }
});

// Hold first card longer at the start
tl.to({}, { duration: 1 });

cards.forEach((card, i) => {
  if (i === 0) return; // Skip the first card

  // Animate previous card OUT
  tl.to(cards[i - 1], {
    y: -80,
    opacity: 0,
    autoAlpha: 1,
    duration: 1
  });

  // Animate current card IN (at the same time as previous goes out)
  tl.to(card, {
    y: 0,
    opacity: 1,
    autoAlpha: 1,
    duration: 1
  }, "<");
});

// Hold last card longer at the end
tl.to({}, { duration: 1.5 });


// 4. SEPARATE ScrollTrigger for the Timeline Numbers (Fixes reverse scrolling bug)
// This maps the scroll progress to the numbers independently of the card animations.
ScrollTrigger.create({
  trigger: ".choice-slider",
  start: "top top",
  end: `+=${scrollDistance}`,
  scrub: true, // Syncs perfectly with scroll
  onUpdate: (self) => {
    // self.progress goes from 0 to 1 based on scroll position
    const progress = self.progress;
    
    // Calculate which index should be active. 
    // Adjust the math slightly so the numbers change exactly when the cards swap.
    let activeIndex = Math.floor(progress * cards.length);
    
    // Clamp the index so it doesn't go out of bounds
    if (activeIndex >= cards.length) activeIndex = cards.length - 1;
    if (activeIndex < 0) activeIndex = 0;

    // Update classes only if the index has changed (prevents unnecessary DOM updates)
    if (!numbers[activeIndex].classList.contains("active")) {
      numbers.forEach(item => item.classList.remove("active"));
      numbers[activeIndex].classList.add("active");
    }
  }
});

// Refresh ScrollTrigger to calculate the new pin distances
ScrollTrigger.refresh();