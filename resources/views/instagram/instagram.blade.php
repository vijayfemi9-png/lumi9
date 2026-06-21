<section class="gallery-section" aria-label="Gallery">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<style>
    .gallery-section{background:#fdf6e7;padding:60px 24px 50px;position:relative;margin-top:-60px;overflow-x:clip;}
    .ig-wrap{max-width:1200px;margin:0 auto;display:flex;flex-direction:column;gap:20px;}
    .ig-title-area{text-align:center;padding:10px 0 4px;}
    .gallery-sec-title{font-size:1.55rem;font-weight:800;color:#6d7e2d;text-align:center;margin-bottom:8px;line-height:1.35;}
    .gallery-sec-title .sec-title-icon{margin:0 10px;display:inline-block;vertical-align:middle;}
    .gallery-sec-title .sec-title-icon img{height:36px;width:auto;object-fit:contain;display:block;}
    .gallery-sec-sub{text-align:center;color:#5a7a1a;font-size:.9rem;margin-bottom:0;}
    .ig-slider-area{background:#fdf6e7;border-radius:18px;padding:28px 24px 18px;position:relative;overflow:visible;}
    .ig-swiper{width:100%;overflow:visible !important;}
    .ig-card{background:#fdf6e7;border-radius:14px;border:2px solid #8aa74b;box-shadow:none;display:flex;flex-direction:column;position:relative;padding:6px;transition:transform .35s ease;}
    .swiper-slide-active .ig-card{transform:scale(1.08);box-shadow:none;z-index:5;}
    .ig-card-img{width:100%;aspect-ratio:1/1;overflow:hidden;background:#f5f0e8;border:2px solid #8aa74b;border-radius:10px;}
    .ig-card-img img{width:100%;height:100%;object-fit:cover;display:block;}
    .ig-card-paw{position:absolute;top:-7px;right:-10px;width:42px;height:42px;background:#fdf6e7;border:2.5px solid #8aa74b;border-radius:50%;display:flex;align-items:center;justify-content:center;z-index:4;padding:7px;box-shadow:0 2px 8px rgba(96,121,25,.15);}
    .ig-card-paw img{width:100%;height:100%;display:block;object-fit:contain;}
    .ig-card-info{padding:9px 10px 11px;text-align:center;}
    .ig-card-name{font-size:.82rem;font-weight:700;color:#3d5016;margin-bottom:6px;}
    .ig-card-heart{background:none;border:none;cursor:pointer;font-size:1.25rem;color:#8aa74b;padding:0;}
    .swiper-button-prev,.swiper-button-next{color:#8aa74b;background:#fff;width:32px;height:32px;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,.14);}
    .swiper-button-prev::after,.swiper-button-next::after{font-size:12px;font-weight:900;}
    .swiper-button-prev{left:2px;}
    .swiper-button-next{right:2px;}
    @media(max-width:991px){
        .gallery-section{padding:50px 16px 40px;}
        .gallery-sec-title{font-size:1.25rem;}
        .ig-slider-area{border-radius:14px;padding:10px;}
    }
    @media(max-width:575px){
        .gallery-section{padding:40px 12px 32px;margin-top:-20px;}
        .gallery-sec-title{font-size:1rem;line-height:1.3;}
        .gallery-sec-sub{font-size:.78rem;}
        .ig-slider-area{border-radius:12px;padding:8px;}
        .ig-card{border-radius:10px;}
        .ig-card-name{font-size:.76rem;}
    }
</style>

<div class="ig-wrap">

    <div class="ig-title-area">
        <h2 class="gallery-sec-title">
            <span class="sec-title-icon"><img src="{{ asset('images/baby_paw-2.png') }}" alt="paw"></span>
            Every Expression, Wrapped in Comfort
            <span class="sec-title-icon"><img src="{{ asset('images/baby_paw-2.png') }}" alt="paw"></span>
        </h2>
        <p class="gallery-sec-sub">From giggles to tiny yawns, we've got comfort covered.</p>
    </div>

    <div class="ig-slider-area">
        <div class="swiper ig-swiper">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="ig-card">
                        <span class="ig-card-paw"><img src="{{ asset('images/baby_paw.png') }}" alt="paw"></span>
                        <div class="ig-card-img"><img src="{{ asset('images/baby.png') }}" alt="Ultra Soft Comfort"></div>
                        <div class="ig-card-info"><p class="ig-card-name">Ultra Soft Comfort</p><button class="ig-card-heart">♡</button></div>
                    </div>
                </div>

            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    new Swiper('.ig-swiper', {
        slidesPerView: 5,
        spaceBetween: 28,
        loop: true,
        grabCursor: true,
        centeredSlides: true,
        navigation: { prevEl: '.swiper-button-prev', nextEl: '.swiper-button-next' },
        breakpoints: {
            0:   { slidesPerView: 2, spaceBetween: 16, centeredSlides: true },
            576: { slidesPerView: 3, spaceBetween: 20, centeredSlides: true },
            992: { slidesPerView: 5, spaceBetween: 28, centeredSlides: true }
        }
    });
});
</script>

</section>
