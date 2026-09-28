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
function arrangeUserDots() {
  const map = document.querySelector(".user-map");
  const userDots = document.querySelectorAll(".user-dot");

  if (!map || !userDots.length) return;

  const mapWidth = map.clientWidth;
  const mapHeight = map.clientHeight;

  const dotSize = 90;

  // Center of the available user area
  const centerX = mapWidth / 2;
  const centerY = mapHeight / 2;

  // Keep dots inside the left/map area
  const radiusX = Math.min(mapWidth * 0.38, 220);
  const radiusY = Math.min(mapHeight * 0.38, 200);

  // Golden angle gives a natural scattered arrangement
  const goldenAngle = Math.PI * (3 - Math.sqrt(5));

  userDots.forEach((dot, index) => {
    const total = userDots.length;

    // Spread dots from inside toward outside
    const radius = Math.sqrt(index + 0.5) / Math.sqrt(total);

    const angle = index * goldenAngle;

    const x =
      centerX +
      Math.cos(angle) * radiusX * radius -
      dotSize / 2;

    const y =
      centerY +
      Math.sin(angle) * radiusY * radius -
      dotSize / 2;

    dot.style.left = `${x}px`;
    dot.style.top = `${y}px`;
  });
}

arrangeUserDots();

window.addEventListener("resize", arrangeUserDots);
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
  userDots.forEach((el) => {
    el.classList.remove("active");
  });

  if (userDots[index]) {
    userDots[index].classList.add("active");
  }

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


document.querySelectorAll(".mega-left .nav-link").forEach((item) => {
  item.addEventListener("click", function () {
    if (window.innerWidth < 992) {
      megaLeft.classList.add("hide");
      megaRight.classList.add("active");
    }
  });
});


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

// gsap.registerPlugin(ScrollTrigger);

// const cards = gsap.utils.toArray(".solution-card");
// const numbers = gsap.utils.toArray(".timeline-item");

// const mm = gsap.matchMedia();

// mm.add(
//   {
//     // Desktop / tablet
//     desktop: "(min-width: 768px)",

//     // Mobile
//     mobile: "(max-width: 767.98px)",
//   },
//   (context) => {
//     const { desktop, mobile } = context.conditions;

//     if (mobile) {
   
//       gsap.set(cards, {
//         clearProps: "all",
//       });

//       cards.forEach((card) => {
//         gsap.set(card, {
//           clearProps: "all",
//           opacity: 1,
//           visibility: "visible",
//           y: 0,
//           x: 0,
//           zIndex: "auto",
//         });
//       });

//       numbers.forEach((item) => {
//         item.classList.remove("active");
//       });

//       if (numbers[0]) {
//         numbers[0].classList.add("active");
//       }

//       return;
//     }


//     if (desktop) {

//       // Initial state
//       cards.forEach((card, i) => {
//         gsap.set(card, {
//           y: i === 0 ? 0 : 80,
//           opacity: i === 0 ? 1 : 0,
//           autoAlpha: i === 0 ? 1 : 0,
//           zIndex: cards.length - i,
//         });
//       });

//       numbers.forEach((item) => {
//         item.classList.remove("active");
//       });

//       if (numbers[0]) {
//         numbers[0].classList.add("active");
//       }

//       const scrollDistance = (cards.length - 1) * 600;

//       const tl = gsap.timeline({
//         scrollTrigger: {
//           trigger: ".choice-slider",
//           start: "top top",
//           end: `+=${scrollDistance}`,
//           pin: true,
//           scrub: 1,
//           anticipatePin: 1,
//           invalidateOnRefresh: true,
//         },
//       });

//       tl.to({}, {
//         duration: 1,
//       });

//       cards.forEach((card, i) => {

//         if (i === 0) return;

//         tl.to(cards[i - 1], {
//           y: -80,
//           opacity: 0,
//           autoAlpha: 0,
//           duration: 1,
//         });

//         tl.to(
//           card,
//           {
//             y: 0,
//             opacity: 1,
//             autoAlpha: 1,
//             duration: 1,
//           },
//           "<"
//         );
//       });


//       tl.to({}, {
//         duration: 1.5,
//       });

//       ScrollTrigger.create({
//         trigger: ".choice-slider",
//         start: "top top",
//         end: `+=${scrollDistance}`,
//         scrub: true,

//         onUpdate: (self) => {

//           const progress = self.progress;

//           let activeIndex = Math.floor(
//             progress * cards.length
//           );

//           if (activeIndex >= cards.length) {
//             activeIndex = cards.length - 1;
//           }

//           if (activeIndex < 0) {
//             activeIndex = 0;
//           }

//           if (
//             numbers[activeIndex] &&
//             !numbers[activeIndex].classList.contains("active")
//           ) {

//             numbers.forEach((item) => {
//               item.classList.remove("active");
//             });

//             numbers[activeIndex].classList.add("active");
//           }
//         },
//       });

//       ScrollTrigger.refresh();
//     }
//   }
// );

gsap.registerPlugin(ScrollTrigger);

const cards = gsap.utils.toArray(".solution-card");
const numbers = gsap.utils.toArray(".timeline-item");

const mm = gsap.matchMedia();

mm.add(
  {
    // Mobile
    mobile: "(max-width: 767.98px)",

    // Desktop (everything above 768px) → uses .choice-slider (previous behavior)
    desktop: "(min-width: 768px)",

    // ONLY 1200px – 1300px → uses #scrollmain (new behavior)
    pinnedRange: "(min-width: 1200px) and (max-width: 1300px)",
  },
  (context) => {
    const { mobile, desktop, pinnedRange } = context.conditions;

    /* =========================================================
       MOBILE  →  same as previous code
    ========================================================= */
    if (mobile) {
      gsap.set(cards, {
        clearProps: "all",
      });

      cards.forEach((card) => {
        gsap.set(card, {
          clearProps: "all",
          opacity: 1,
          visibility: "visible",
          y: 0,
          x: 0,
          zIndex: "auto",
        });
      });

      numbers.forEach((item) => {
        item.classList.remove("active");
      });

      if (numbers[0]) {
        numbers[0].classList.add("active");
      }

      return;
    }

    /* =========================================================
       DESKTOP (all widths except 1200–1300)
       → uses .choice-slider exactly like previous code
    ========================================================= */
    if (desktop && !pinnedRange) {
      // Initial state
      cards.forEach((card, i) => {
        gsap.set(card, {
          y: i === 0 ? 0 : 80,
          opacity: i === 0 ? 1 : 0,
          autoAlpha: i === 0 ? 1 : 0,
          zIndex: cards.length - i,
        });
      });

      numbers.forEach((item) => {
        item.classList.remove("active");
      });

      if (numbers[0]) {
        numbers[0].classList.add("active");
      }

      const scrollDistance = (cards.length - 1) * 600;

      const tl = gsap.timeline({
        scrollTrigger: {
          trigger: ".choice-slider",
          start: "top top",
          end: `+=${scrollDistance}`,
          pin: true,
          scrub: 1,
          anticipatePin: 1,
          invalidateOnRefresh: true,
        },
      });

      tl.to({}, {
        duration: 1,
      });

      cards.forEach((card, i) => {
        if (i === 0) return;

        tl.to(cards[i - 1], {
          y: -80,
          opacity: 0,
          autoAlpha: 0,
          duration: 1,
        });

        tl.to(
          card,
          {
            y: 0,
            opacity: 1,
            autoAlpha: 1,
            duration: 1,
          },
          "<"
        );
      });

      tl.to({}, {
        duration: 1.5,
      });

      ScrollTrigger.create({
        trigger: ".choice-slider",
        start: "top top",
        end: `+=${scrollDistance}`,
        scrub: true,

        onUpdate: (self) => {
          const progress = self.progress;

          let activeIndex = Math.floor(progress * cards.length);

          if (activeIndex >= cards.length) {
            activeIndex = cards.length - 1;
          }

          if (activeIndex < 0) {
            activeIndex = 0;
          }

          if (
            numbers[activeIndex] &&
            !numbers[activeIndex].classList.contains("active")
          ) {
            numbers.forEach((item) => {
              item.classList.remove("active");
            });

            numbers[activeIndex].classList.add("active");
          }
        },
      });

      ScrollTrigger.refresh();
    }

    /* =========================================================
       ONLY 1200px – 1300px  →  uses #scrollmain
    ========================================================= */
    if (pinnedRange) {
      // Initial state
      cards.forEach((card, i) => {
        gsap.set(card, {
          y: i === 0 ? 0 : 80,
          opacity: i === 0 ? 1 : 0,
          autoAlpha: i === 0 ? 1 : 0,
          zIndex: cards.length - i,
        });
      });

      numbers.forEach((item) => {
        item.classList.remove("active");
      });

      if (numbers[0]) {
        numbers[0].classList.add("active");
      }

      const scrollDistance = (cards.length - 1) * 600;

      const tl = gsap.timeline({
        scrollTrigger: {
          trigger: "#scrollmain",       // ← ID where scroll stops
          start: "top top",
          end: `+=${scrollDistance}`,
          pin: true,
          scrub: 1,
          anticipatePin: 1,
          invalidateOnRefresh: true,
        },
      });

      tl.to({}, {
        duration: 1,
      });

      cards.forEach((card, i) => {
        if (i === 0) return;

        tl.to(cards[i - 1], {
          y: -80,
          opacity: 0,
          autoAlpha: 0,
          duration: 1,
        });

        tl.to(
          card,
          {
            y: 0,
            opacity: 1,
            autoAlpha: 1,
            duration: 1,
          },
          "<"
        );
      });

      tl.to({}, {
        duration: 1.5,
      });

      ScrollTrigger.create({
        trigger: "#scrollmain",         // ← same ID
        start: "top top",
        end: `+=${scrollDistance}`,
        scrub: true,

        onUpdate: (self) => {
          const progress = self.progress;

          let activeIndex = Math.floor(progress * cards.length);

          if (activeIndex >= cards.length) {
            activeIndex = cards.length - 1;
          }

          if (activeIndex < 0) {
            activeIndex = 0;
          }

          if (
            numbers[activeIndex] &&
            !numbers[activeIndex].classList.contains("active")
          ) {
            numbers.forEach((item) => {
              item.classList.remove("active");
            });

            numbers[activeIndex].classList.add("active");
          }
        },
      });

      ScrollTrigger.refresh();
    }
  }
);