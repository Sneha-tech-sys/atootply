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
        slidesPerView: 3,
        spaceBetween: 20,
      },

      1200: {
        slidesPerView: 4,
        spaceBetween: 20,
      }
    }
  });

});
const heroSwiper = new Swiper('.heroSwiper', {
  loop: true,
  speed: 2000, 

  autoplay: {
    delay: 2000, 
    disableOnInteraction: false,
  }
});
const textSwiper = new Swiper('.textSwiper', {
  loop: true,
  speed: 4000,
  slidesPerView: 'auto',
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
  allowTouchMove: true
});

document.querySelectorAll(".collectSwiper .swiper-slide").forEach((slide, index) => {
  slide.addEventListener("click", function () {

    if (window.innerWidth < 1024) {
      collectSwiper.slideTo(index, 500);
      return;
    }

    const firstSlide = document.querySelector(".collectSwiper .swiper-slide");
    const slides = document.querySelectorAll(".collectSwiper .swiper-slide");
    const lastSlide = slides[slides.length - 1];
    
    // If clicking the active (first) slide, do nothing
    if (this === firstSlide) return;

    // Store contents
    const activeContent = firstSlide.innerHTML;
    const clickedContent = this.innerHTML;
    const lastContent = lastSlide.innerHTML;

    // Fade out affected slides
    firstSlide.style.transition = "opacity 0.3s ease";
    this.style.transition = "opacity 0.3s ease";
    lastSlide.style.transition = "opacity 0.3s ease";
    
    firstSlide.style.opacity = "0";
    this.style.opacity = "0";
    lastSlide.style.opacity = "0";

    setTimeout(() => {
      // If clicking the last slide
      if (this === lastSlide) {
        // Active content goes to last position, last content becomes active
        firstSlide.innerHTML = lastContent;
        lastSlide.innerHTML = activeContent;
      } 
      // If clicking any other slide (not first, not last)
      else {
        // Move last slide's content to clicked position
        this.innerHTML = lastContent;
        // Move active content to last position
        lastSlide.innerHTML = activeContent;
        // Move clicked content to active position
        firstSlide.innerHTML = clickedContent;
      }

      // Update active class
      document.querySelectorAll(".collectSwiper .swiper-slide").forEach(s => {
        s.classList.remove("active-slide");
      });
      firstSlide.classList.add("active-slide");

      // Fade back in
      firstSlide.style.opacity = "1";
      this.style.opacity = "1";
      lastSlide.style.opacity = "1";

      collectSwiper.update();

    }, 300);

  });
});



const swiper = new Swiper('.testimonialSwiper', {
  loop: true,

  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  }
});

//tesimonialt-slider
const userDots = document.querySelectorAll('.user-dot');

userDots.forEach((dot, index) => {
  dot.addEventListener('click', () => {
    swiper.slideToLoop(index);
    updateActive(index);
  });
});

swiper.on('slideChange', function () {
  updateActive(swiper.realIndex);
});

function updateActive(index) {
  userDots.forEach(el => el.classList.remove('active'));
  userDots[index].classList.add('active');
}

//tabination
document.querySelectorAll('.precision-tabs .nav-link').forEach(tab => {
  tab.addEventListener('shown.bs.tab', function (e) {
    const target = e.target.getAttribute('data-bs-target');

    document.querySelectorAll('.image-tab-pane').forEach(img => {
      img.classList.remove('show', 'active');
    });

    document.querySelector(target + '-img').classList.add('show', 'active');

    // heading change
    const heading = document.getElementById('precisionHeading');

    if (target === '#precision1') {
      heading.textContent = 'Precision Engineering That Performs';
    }

    if (target === '#precision2') {
      heading.textContent = 'Quality Assurance That Builds Trust';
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
document.querySelectorAll('.mega-left .nav-link').forEach(item => {
    item.addEventListener('click', function () {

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
// .main-header {
//   position: absolute;
//   top: 0;
//   left: 0;
//   width: 100%;
//   z-index: 999;

//   .main-nav {
//     width: 100%;
//     padding: 20px 0;
//     background: transparent;
//   }

  // .navbar .container {
  //   display: flex;
  //   align-items: center;
  //   justify-content: space-between;
  // }

  // .nav-link {
  //   color: $b-fourth !important;
  //   font-weight: 500;
  //   letter-spacing: 0.8px;
  //   font-family: "Althy";
  //   transition: $transition-base;

  //   &.active {
  //     color: $y-primary !important;
  //   }
  // }
// .mega-menu-wrapper {
//   position: fixed;
//   top: 0;
//   left: -100%;
//   width: 90%;
//   background: #FFFDF9;
//   z-index: 9999;
//   transition: left 0.4s ease; 
//   padding: 60px;
//   overflow-y: auto;

//   &.active {
//     left: 0; 
//   }
// }
// .mega-close {
//   position: absolute;
//   top: 20px;
//   right: 25px;
//   font-size: 30px;
//   background: none;
//   border: none;
//   cursor: pointer;
//   background-color: #FFF7E6;
//   border-radius: 50%;
//   width: 50px;
// }

// .mega-left {
//   .nav-link {
//     font-size: 30px;
//     color: $b-dark !important;
//     padding: 10px 0;
//     font-size: $font-family-main;
//     &.active {
//       color: $y-primary !important;
//       background: none;
//     }
//   }
// }
//  .contact-info {
//     background: #FFFAEF;
//     padding: 25px;
//     border-radius: 12px;
//     height: 100%;

//     .info-box {
//       display: flex;
//       align-items: center; 
//       gap: 15px;
//       margin-bottom: 15px;
//       padding: 5px;
//        align-items: flex-start; 

//       .icon {
//         font-size: 21px;
//          color: $white;
//         background-color: $y-primary;
//         border-radius:50% ;
//         width:30px;
//         height: 30px;
//         justify-content: center;
//         display: flex;
//       }

//       p {
//         margin-bottom: 5px;
//         font-size: 18px;
//         color: $y-primary;
//         font-family: $font-family-main;
//       }

//       h6 {
//         margin: 2px 0 0;
//         font-size: 14.6px;
//       }
//     }
   
//     .social {
//       margin-top: 20px;
//       .social-icon {
//         color: $white;
//         background-color: $y-primary;
//         border-radius:50% ;
//         font-size: 16px;
//         width:30px;
//         height: 30px;
//         justify-content: center;
//         display: flex;
//       }
//     }
//     .address-btn {       
//       background-color: $y-yellow-light;
//       text-decoration: none;
//       padding: 8px 8px;
//       color: $b-fourth;
//       gap:5px;
//       display: inline-flex;
//       font-size: 14px;
//       margin-top: -30px;

//       .btn-icon {
//         height: auto;
//         align-items: center;
//         color: $y-primary !important;
//         font-weight: 600;
//         border: none !important;
//         justify-content: center;
//       }
//       ul li a {
//         color: $b-five;
//       }
//     }
//   }
// .mega-menu .dropdown-menu {
//   left: auto;
//   left: 0;
//   width: 90%;
// }
// @media (max-width: 991px) {
//   .mega-menu .dropdown-menu {
//     position: static;
//     width: 100%;
//   }

//   .mega-left {
//     border-right: none;
//   }
// }
//   .nav-left {
//     flex: 1;
//   }

//   .logo-center {
//     flex: 0;
//     text-align: center;
//   }

//   .logo-img {
//     width: 120px;
//   }

//   .nav-right {
//     flex: 1;
//     display: flex;
//     justify-content: flex-end;
//   }

//   .header-btn {
//     position: relative;
//     border: 1px solid $b-fourth;
//     color: $b-fourth;
//     font-family: "Althy";
//     background: transparent;
//     padding: 10px 26px;
//     overflow: hidden;
//     z-index: 1;
//     transition: color 0.9s ease;
//     border-radius: 1px;

//     &::before {
//       content: "";
//       position: absolute;
//       top: 50%;
//       left: 50%;
//       width: 0;
//       height: 0;
//       background: $y-primary;
//       border-radius: 50%;
//       transform: translate(-50%, -50%);
//       transition: all 0.9s ease;
//       z-index: -1;
//     }

//     &:hover {
      
//     }

//     &:hover::before {
//       width: 300%;
//       height: 300%;
//     }
//   }
// }