<link rel="stylesheet" href="{{asset('css/home/category-card.css')}}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<div class="container6">
        <div class="container">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper s1">
                        
                            {{$slot}}
                        
                    </div>
                    <div class="swiper-pagination b1"></div>
            </div>
        </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    function scrollToSection(){
        document.getElementById("starter-page").scrollIntoView({behavior: "smooth"});
    }
    var swiper = new Swiper(".mySwiper", {
      slidesPerView: 3,
      spaceBetween: 25,
      loop: true,
      centerSlide: 'true',
      fade: 'true',
      grabCursor: 'true',
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
        dynamicBullets: true,
      },
    breakpoints:{
        0:{
            slidesPerView: 1,
        },
        520:{
            slidesPerView: 2,
        },
        950:{
            slidesPerView: 3,
        }
    },
    });
        const navMenu = document.querySelector('nav ul');
    </script>