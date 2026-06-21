<section class="journey-section" aria-label="A Journey of Care">
<style>
    .journey-section{background:#fdf6e7;padding:40px 60px 70px;font-family:'Poppins',sans-serif;}
    .journey-sec-title{font-size:1.75rem;font-weight:700;color:#3d5a1a;text-align:center;margin-bottom:6px;}
    .journey-sec-sub{text-align:center;color:#999;font-size:.82rem;margin-top:4px;margin-bottom:40px;}
    .timeline{position:relative;}
    .timeline::before{content:'';position:absolute;left:17px;top:0;bottom:0;width:2px;background:rgba(58,92,30,.15);}
    .t-item{display:flex;gap:14px;margin-bottom:24px;position:relative;z-index:1;}
    .t-icon{width:36px;height:36px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.78rem;color:var(--green-dark);flex-shrink:0;box-shadow:0 2px 10px rgba(0,0,0,.1);}
    .t-year{font-size:.72rem;font-weight:700;color:var(--green-dark);}
    .t-event{font-size:.8rem;font-weight:700;color:var(--text-dark);}
    .t-desc{font-size:.7rem;color:#999;line-height:1.5;}
    .journey-img{width:100%;height:360px;border-radius:20px;background:linear-gradient(to bottom,#ede0c0,#d8c898);display:flex;align-items:center;justify-content:center;font-size:4rem;overflow:hidden;}
    .journey-img img{width:100%;height:100%;object-fit:cover;border-radius:20px;}
    .j-feat{display:flex;align-items:flex-start;gap:12px;margin-bottom:18px;}
    .j-icon{width:36px;height:36px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.82rem;color:var(--green-dark);flex-shrink:0;}
    .j-title{font-size:.84rem;font-weight:700;color:var(--text-dark);}
    .j-desc{font-size:.72rem;color:#aaa;line-height:1.5;}
    @media(max-width:991px){.journey-section{padding:50px 20px 60px;}.journey-sec-title{font-size:1.35rem;}}
    @media(max-width:575px){.journey-section{padding:36px 14px 50px;}.journey-sec-title{font-size:1.1rem;line-height:1.3;}.journey-sec-sub{font-size:.75rem;margin-bottom:24px;}.journey-img{height:220px;}}
</style>
<h2 class="journey-sec-title">
    <span>🌿</span> A Journey of Care, Innovation &amp; Trust <span>🌿</span>
</h2>
<p class="journey-sec-sub">Every milestone reflects our promise to keep your baby happy, healthy &amp; comfortable.</p>

<div class="row align-items-center gy-4 mt-2">
    <div class="col-lg-4">
        <div class="timeline">
            <div class="t-item">
                <div class="t-icon"><i class="fas fa-baby-carriage"></i></div>
                <div><div class="t-year">1995</div><div class="t-event">The First Step</div><div class="t-desc">Our very first diaper, designed for gentle care and comfort.</div></div>
            </div>
            <div class="t-item">
                <div class="t-icon"><i class="fas fa-child"></i></div>
                <div><div class="t-year">2006</div><div class="t-event">Better Fit for Babies</div><div class="t-desc">Enhanced fit and softness for active little explorers.</div></div>
            </div>
            <div class="t-item">
                <div class="t-icon"><i class="fas fa-tint"></i></div>
                <div><div class="t-year">2015</div><div class="t-event">Advanced Absorption</div><div class="t-desc">Introduced up to 12 hours of dryness.</div></div>
            </div>
            <div class="t-item">
                <div class="t-icon"><i class="fas fa-leaf"></i></div>
                <div><div class="t-year">2020</div><div class="t-event">Eco-Friendly Commitment</div><div class="t-desc">Introducing sustainable materials for a better planet.</div></div>
            </div>
            <div class="t-item">
                <div class="t-icon"><i class="fas fa-star"></i></div>
                <div><div class="t-year">2024</div><div class="t-event">Smarter Than Ever</div><div class="t-desc">Innovative comfort with breathable &amp; hypoallergenic care.</div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="journey-img">
            <img src="{{ asset('images/banner.jpeg') }}" alt="Mom and baby"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div style="display:none;flex-direction:column;align-items:center;gap:10px;color:#8a7050;">
                <span style="font-size:4.5rem;">👩‍👶</span>
                <span style="font-size:.75rem;font-weight:600;">Mom &amp; Baby</span>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="j-feat"><div class="j-icon"><i class="fas fa-cloud"></i></div><div><div class="j-title">Cloud-Soft Comfort</div><div class="j-desc">Made with ultra-soft materials that feel like a gentle hug.</div></div></div>
        <div class="j-feat"><div class="j-icon"><i class="fas fa-tint"></i></div><div><div class="j-title">Up to 12hrs Absorption</div><div class="j-desc">Locks in wetness for long-lasting dryness and comfort.</div></div></div>
        <div class="j-feat"><div class="j-icon"><i class="fas fa-wind"></i></div><div><div class="j-title">Breathable &amp; Airy</div><div class="j-desc">Allows air to circulate and keeps baby's skin fresh.</div></div></div>
        <div class="j-feat"><div class="j-icon"><i class="fas fa-check-circle"></i></div><div><div class="j-title">Dermatologically Tested</div><div class="j-desc">Safe, hypoallergenic and gentle on sensitive skin.</div></div></div>
        <div class="j-feat"><div class="j-icon"><i class="fas fa-shield-alt"></i></div><div><div class="j-title">Leakage Protection</div><div class="j-desc">Secure fit with double-leak guards for worry-free movement.</div></div></div>
    </div>
</div>
</section>
