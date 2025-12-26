 const navbar = document.querySelector(".navbar");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 50) {
                navbar.classList.add("navbar-scrolled");
                navbar.classList.remove("navbar-transparent");
            } else {
                navbar.classList.add("navbar-transparent");
                navbar.classList.remove("navbar-scrolled");
            }
        });

// ============= Slider js start ==========

 $(document).ready(function(){
    $('.slider').slick({
      slidesToShow: 2,      // একসাথে 4টা image দেখাবে
      slidesToScroll: 1,    // একসাথে 1টা slide হবে
      autoplay: true,       // auto slide চালু
      autoplaySpeed: 2000,  // প্রতি 2 সেকেন্ডে slide হবে
      infinite: true,       // continuous loop
      arrows: true,         // left-right arrow
      dots: false,          // navigation dots off
      responsive: [
        {
          breakpoint: 1024,
          settings: { slidesToShow: 3 }
        },
        {
          breakpoint: 768,
          settings: { slidesToShow: 2 }
        },
        {
          breakpoint: 480,
          settings: { slidesToShow: 1 }
        }
      ]
    });
  });

// ============= Slider js end ==========