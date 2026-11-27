<!doctype html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fantox Car Wash | Premium Car Care in Dhaka</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">

  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

  <style>
    :root {
      --bg: #070d18;
      --panel: #0d1628;
      --line: rgba(212, 175, 55, .2);
      --gold: #d4af37;
      --gold2: #f5d67b;
      --mute: #a8b6cc;
    }

    html { scroll-behavior: smooth; scroll-padding-top: 90px; }

    body {
      background: var(--bg);
      color: #e8edf5;
      font-family: Inter, system-ui, sans-serif;
      overflow-x: hidden;
    }

    h1, h2, h3, h4, .display { font-family: Outfit, Inter, sans-serif; }

    .gold-bg {
      background: linear-gradient(135deg, var(--gold), var(--gold2));
      color: #0b1220;
    }

    .gold-text {
      background: linear-gradient(90deg, var(--gold), var(--gold2), var(--gold));
      background-size: 200% auto;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      animation: shine 6s linear infinite;
    }

    .glass {
      background: rgba(255, 255, 255, .05);
      backdrop-filter: blur(14px);
      border: 1px solid var(--line);
      box-shadow: 0 18px 40px rgba(0, 0, 0, .28);
    }

    .lift { transition: transform .35s ease, border-color .35s ease, box-shadow .35s ease; }
    .lift:hover {
      transform: translateY(-6px);
      border-color: rgba(212, 175, 55, .5);
      box-shadow: 0 28px 55px rgba(0, 0, 0, .4);
    }

    .nav {
      backdrop-filter: blur(20px);
      background: rgba(7, 13, 24, .9);
      border-bottom: 1px solid var(--line);
    }

    .nav-link { color: #cbd5e5; font-weight: 500; transition: color .2s; }
    .nav-link:hover, .nav-link:focus-visible { color: var(--gold2); }

    .hero {
      position: relative;
      min-height: auto;
      display: flex;
      align-items: center;
      overflow: hidden;
      background:
        radial-gradient(circle at 8% 15%, rgba(212, 175, 55, .16), transparent 42%),
        radial-gradient(circle at 88% 12%, rgba(59, 130, 246, .16), transparent 45%),
        linear-gradient(135deg, #070d18, #0b1220 50%, #101a2e);
    }

    .hero-title {
      font-size: clamp(2.2rem, 8vw, 4.8rem);
      line-height: 1.05;
      letter-spacing: -.03em;
      color: #fff;
    }

    .hero-img {
      border-radius: 1.5rem;
      border: 1px solid var(--line);
      box-shadow: 0 35px 80px rgba(0, 0, 0, .55);
    }

    .hero-glow {
      position: absolute;
      inset: -20px;
      border-radius: 2.5rem;
      background: linear-gradient(135deg, rgba(212, 175, 55, .35), rgba(59, 130, 246, .2));
      filter: blur(38px);
    }

    .float-card {
      position: absolute;
      left: 12px;
      bottom: 20px;
      z-index: 3;
      animation: floaty 5s ease-in-out infinite alternate;
    }

    .icon-box {
      width: 54px;
      height: 54px;
      display: grid;
      place-items: center;
      border-radius: 18px;
      font-size: 1.3rem;
      color: #0b1220;
      background: linear-gradient(135deg, var(--gold), var(--gold2));
    }

    .price-hot {
      background: linear-gradient(135deg, var(--gold), var(--gold2));
      color: #0b1220;
      box-shadow: 0 25px 55px rgba(212, 175, 55, .28);
    }

    .step-line {
      position: absolute;
      top: 30px;
      left: 12%;
      right: 12%;
      height: 2px;
      background: repeating-linear-gradient(90deg, var(--gold) 0 8px, transparent 8px 16px);
      opacity: .4;
    }

    .ribbon {
      position: absolute;
      top: 16px;
      right: -34px;
      transform: rotate(40deg);
      padding: 4px 40px;
      font-size: .7rem;
      font-weight: 800;
    }

    details.faq {
      border: 1px solid var(--line);
      background: rgba(255, 255, 255, .04);
      border-radius: 1rem;
      padding: 1rem 1.25rem;
      transition: border-color .3s;
    }

    details.faq[open] { border-color: rgba(212, 175, 55, .55); }

    details.faq summary {
      cursor: pointer;
      font-weight: 600;
      color: #fff;
      list-style: none;
      display: flex;
      justify-content: space-between;
      gap: 1rem;
    }

    details.faq summary::-webkit-details-marker { display: none; }
    details.faq summary::after { content: "+"; color: var(--gold2); font-size: 1.4rem; line-height: 1; }
    details.faq[open] summary::after { content: "–"; }

    .field {
      width: 100%;
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .14);
      border-radius: .9rem;
      padding: .8rem 1rem;
      color: #fff;
    }

    .field:focus { outline: 2px solid var(--gold); outline-offset: 1px; }
    .field option { color: #111; }

    .fab {
      position: fixed;
      right: 16px;
      bottom: 16px;
      z-index: 60;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .fab a {
      width: 52px;
      height: 52px;
      display: grid;
      place-items: center;
      border-radius: 50%;
      font-size: 1.3rem;
      box-shadow: 0 12px 28px rgba(0, 0, 0, .45);
    }

    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity .8s ease, transform .8s cubic-bezier(.22, 1, .36, 1);
    }

    .reveal.visible { opacity: 1; transform: none; }

    @keyframes shine { to { background-position: 200% center; } }
    @keyframes floaty { from { transform: translateY(0); } to { transform: translateY(-12px); } }

    @media (prefers-reduced-motion: reduce) {
      * { animation: none !important; transition: none !important; }
      .reveal { opacity: 1; transform: none; }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <header class="nav sticky top-0 z-50">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 lg:px-8">
      <a href="#home" class="flex shrink-0 items-center gap-3">
        <span class="gold-bg grid size-11 shrink-0 place-items-center rounded-2xl">
          <i class="fa-solid fa-car-side text-lg"></i>
        </span>

        <span class="leading-tight">
          <span class="display block text-base font-extrabold text-white sm:text-lg">Fantox Car Wash</span>
          <span class="hidden text-xs text-slate-400 sm:block">Premium Car Care</span>
        </span>
      </a>

      <nav class="hidden items-center gap-6 lg:flex xl:gap-7">
        <a class="nav-link" href="#services">Services</a>
        <a class="nav-link" href="#pricing">Pricing</a>
        <a class="nav-link" href="#process">How it works</a>
        <a class="nav-link" href="#gallery">Gallery</a>
        <a class="nav-link" href="#faq">FAQ</a>
      
      </nav>

      <div class="flex items-center gap-2">
        <a
          href="#contact"
          class="gold-bg display hidden rounded-full px-5 py-2.5 text-sm font-extrabold shadow-lg transition hover:scale-105 sm:inline-flex"
        >
          <i class="fa-solid fa-phone mr-1"></i> Book / Contact
        </a>
      <h4 class="text-red-500 shadow-xl rounded-2xl p-2 shadow-yellow-300 text-xs sm:text-sm md:text-base lg:text-lg text-center whitespace-nowrap">
    10-6 PM
</h4>
        <button
          type="button"
          id="mobile-menu-button"
          aria-controls="mobile-menu"
          aria-expanded="false"
          aria-label="Toggle navigation menu"
          class="grid size-11 shrink-0 cursor-pointer place-items-center rounded-xl border border-white/20 text-white transition hover:bg-white/10 lg:hidden"
        >
          <svg id="menu-open-icon" class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>

          <svg id="menu-close-icon" class="hidden size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden border-t border-white/10 bg-[#070d18] lg:hidden">
      <div class="mx-auto max-w-7xl space-y-1 px-4 py-3">
        <a href="#services" class="block rounded-xl px-4 py-3 font-medium text-slate-300 transition hover:bg-white/10 hover:text-amber-300">Services</a>
        <a href="#pricing" class="block rounded-xl px-4 py-3 font-medium text-slate-300 transition hover:bg-white/10 hover:text-amber-300">Pricing</a>
        <a href="#process" class="block rounded-xl px-4 py-3 font-medium text-slate-300 transition hover:bg-white/10 hover:text-amber-300">How it works</a>
        <a href="#gallery" class="block rounded-xl px-4 py-3 font-medium text-slate-300 transition hover:bg-white/10 hover:text-amber-300">Gallery</a>
        <a href="#faq" class="block rounded-xl px-4 py-3 font-medium text-slate-300 transition hover:bg-white/10 hover:text-amber-300">FAQ</a>

        <a href="#contact" class="gold-bg display mt-2 block rounded-xl px-4 py-3 text-center font-extrabold shadow-lg">
          <i class="fa-solid fa-phone mr-2"></i> Book / Contact
        </a>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section id="home" class="hero px-4 py-14 sm:py-16 lg:px-10">
    <div class="mx-auto grid w-full max-w-7xl items-center gap-10 lg:grid-cols-2 lg:gap-14">
      <div class="text-center lg:text-left">
        <span class="glass inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-bold text-amber-200 sm:px-5">
          <i class="fa-solid fa-bolt"></i> Premium Car Care in Dhaka
        </span>

        <h1 class="hero-title mt-5 font-black sm:mt-6">
          Make Your Car
          <span class="gold-text block">Shine Like New</span>
        </h1>

        <p class="mx-auto mt-5 max-w-xl text-base text-slate-300 sm:text-lg lg:mx-0">
          Professional exterior washing, deep interior cleaning and premium auto detailing — so every drive feels fresh, comfortable and impressive.
        </p>

        <div class="mt-7 flex flex-wrap justify-center gap-3 sm:gap-4 lg:justify-start">
          <a href="#contact" class="gold-bg display rounded-full px-6 py-3 text-base font-extrabold shadow-xl transition hover:scale-105 sm:px-8 sm:py-3.5 sm:text-lg">Book Now</a>
          <a href="#pricing" class="glass rounded-full px-6 py-3 text-base font-semibold text-white transition hover:border-amber-300 sm:px-8 sm:py-3.5 sm:text-lg">See Pricing</a>
        </div>

        <div class="mt-8 grid max-w-lg gap-3 sm:grid-cols-3 sm:gap-4 lg:mx-0">
          <div class="glass rounded-2xl p-4 text-center">
            <i class="fa-solid fa-shield-halved text-2xl text-amber-300"></i>
            <p class="mt-2 text-sm font-bold text-white">Safe Cleaning</p>
          </div>

          <div class="glass rounded-2xl p-4 text-center">
            <i class="fa-solid fa-clock text-2xl text-amber-300"></i>
            <p class="mt-2 text-sm font-bold text-white">Fast Service</p>
          </div>

          <div class="glass rounded-2xl p-4 text-center">
            <i class="fa-solid fa-thumbs-up text-2xl text-amber-300"></i>
            <p class="mt-2 text-sm font-bold text-white">Customer First</p>
          </div>
        </div>
      </div>

      <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
        <div class="hero-glow"></div>

        <img
          src="https://images.unsplash.com/photo-1663433340126-1868f62ca7a8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
          alt="Fantox Car Wash premium car care"
          class="hero-img relative z-2 aspect-4/3 w-full object-cover sm:aspect-16/10"
        >

        <div class="float-card glass rounded-2xl px-4 py-3 sm:px-5">
          <p class="text-amber-300" aria-hidden="true">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </p>

          <p class="text-xs font-bold text-white sm:text-sm">Loved by Dhaka drivers</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats -->
  <section class="relative z-10 mx-auto -mt-6 max-w-6xl px-4 sm:-mt-10 sm:px-6">
    <div class="glass reveal grid grid-cols-2 gap-4 rounded-3xl p-5 text-center sm:gap-6 sm:p-8 md:grid-cols-4">
      <div>
        <p class="display gold-text text-2xl font-black sm:text-4xl"><span data-count="5000">0</span>+</p>
        <p class="mt-1 text-xs text-slate-300 sm:text-sm">Cars washed</p>
      </div>

      <div>
        <p class="display gold-text text-2xl font-black sm:text-4xl"><span data-count="1800">0</span>+</p>
        <p class="mt-1 text-xs text-slate-300 sm:text-sm">Happy customers</p>
      </div>

      <div>
        <p class="display gold-text text-2xl font-black sm:text-4xl"><span data-count="30">0</span> min</p>
        <p class="mt-1 text-xs text-slate-300 sm:text-sm">Average wash time</p>
      </div>

      <div>
        <p class="display gold-text text-2xl font-black sm:text-4xl"><span data-count="5">0</span>★</p>
        <p class="mt-1 text-xs text-slate-300 sm:text-sm">Service quality</p>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
    <div class="reveal mx-auto max-w-3xl text-center">
      <h2 class="display text-2xl font-black text-white sm:text-4xl lg:text-5xl">Premium Services</h2>

      <p class="mt-3 text-base sm:mt-4 sm:text-lg" style="color: var(--mute)">
        Careful detailing, professional cleaning and customer-focused service to restore your vehicle’s shine.
      </p>
    </div>

    <div class="mt-8 grid gap-4 sm:mt-12 sm:gap-6 md:grid-cols-2 lg:grid-cols-3">
      <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
        <div class="icon-box"><i class="fa-solid fa-star"></i></div>
        <h3 class="mt-5 text-lg font-bold text-white sm:text-xl">Premium Exterior Wash</h3>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Body, windows, wheels and tires cleaned to remove dust, road grime and stains.</p>
      </div>

      <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
        <div class="icon-box"><i class="fa-solid fa-spray-can-sparkles"></i></div>
        <h3 class="mt-5 text-lg font-bold text-white sm:text-xl">Deep Interior Cleaning</h3>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Seats, carpets, dashboard and door panels cleaned for a fresh, hygienic cabin.</p>
      </div>

      <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
        <div class="icon-box"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
        <h3 class="mt-5 text-lg font-bold text-white sm:text-xl">Professional Detailing</h3>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Detailed cleaning and finishing that improves shine and overall presentation.</p>
      </div>

      <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
        <div class="icon-box"><i class="fa-solid fa-droplet"></i></div>
        <h3 class="mt-5 text-lg font-bold text-white sm:text-xl">Wax & Polish</h3>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">A glossy protective layer that brings back depth of color and repels dust.</p>
      </div>

      <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
        <div class="icon-box"><i class="fa-solid fa-gear"></i></div>
        <h3 class="mt-5 text-lg font-bold text-white sm:text-xl">Engine Bay Cleaning</h3>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Safe degreasing and dusting of the engine bay for a clean, well-kept look.</p>
      </div>

      <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
        <div class="icon-box"><i class="fa-solid fa-wind"></i></div>
        <h3 class="mt-5 text-lg font-bold text-white sm:text-xl">Odor & Sanitizing</h3>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Removes smoke, food and damp smells and sanitizes high-touch surfaces.</p>
      </div>
    </div>
  </section>

  <!-- Pricing -->
  <section id="pricing" class="py-16 sm:py-20" style="background: var(--panel)">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
      <div class="reveal mb-8 text-center sm:mb-12">
        <h2 class="display text-2xl font-black text-white sm:text-4xl lg:text-5xl">Simple Pricing</h2>
        <p class="mx-auto mt-3 max-w-xl text-base sm:text-lg" style="color: var(--mute)">Transparent pricing for a spotless, refreshed vehicle.</p>
      </div>

      <div class="grid gap-5 sm:gap-8 md:grid-cols-3">
        <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
          <div class="flex items-center justify-between gap-3">
            <h3 class="text-lg font-bold text-white sm:text-xl">Normal Wash</h3>
            <i class="fa-solid fa-car shrink-0 text-2xl text-amber-300"></i>
          </div>

          <p class="display mt-5 text-4xl font-black text-white sm:mt-6 sm:text-5xl">৳300</p>
          <p class="mt-2 text-sm text-slate-400 sm:text-base">Perfect for regular cleaning</p>

          <ul class="mt-5 space-y-3 text-sm text-slate-300 sm:mt-6 sm:text-base">
            <li><i class="fa-solid fa-check mr-2 text-amber-300"></i> Exterior wash</li>
            <li><i class="fa-solid fa-check mr-2 text-amber-300"></i> Wheels & tires cleaning</li>
            <li><i class="fa-solid fa-check mr-2 text-amber-300"></i> Window cleaning</li>
          </ul>

          <a href="#contact" class="mt-7 block rounded-full border border-amber-300/40 py-3 text-center font-bold text-amber-200 transition hover:bg-amber-300 hover:text-slate-900">Book this</a>
        </div>

        <div class="reveal price-hot lift relative min-w-0 overflow-hidden rounded-3xl p-6 sm:p-8 md:-mt-4 md:pb-12">
          <span class="ribbon bg-[#0b1220] text-amber-200">POPULAR</span>

          <div class="flex items-center justify-between gap-3">
            <h3 class="text-lg font-bold sm:text-xl">Harder Wash</h3>
            <i class="fa-solid fa-crown shrink-0 text-2xl"></i>
          </div>

          <p class="display mt-5 text-4xl font-black sm:mt-6 sm:text-5xl">৳500</p>
          <p class="mt-2 text-sm opacity-80 sm:text-base">Best for deep cleaning</p>

          <ul class="mt-5 space-y-3 text-sm sm:mt-6 sm:text-base">
            <li><i class="fa-solid fa-check mr-2"></i> Full exterior wash</li>
            <li><i class="fa-solid fa-check mr-2"></i> Deep interior cleaning</li>
            <li><i class="fa-solid fa-check mr-2"></i> Dashboard & door panels</li>
            <li><i class="fa-solid fa-check mr-2"></i> Premium finishing</li>
          </ul>

          <a href="#contact" class="mt-7 block rounded-full bg-[#0b1220] py-3 text-center font-bold text-amber-200 transition hover:scale-105">Book this</a>
        </div>

        <div class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-8">
          <div class="flex items-center justify-between gap-3">
            <h3 class="text-lg font-bold text-white sm:text-xl">Detailing Package</h3>
            <i class="fa-solid fa-gem shrink-0 text-2xl text-amber-300"></i>
          </div>

          <p class="display mt-5 text-3xl font-black text-white sm:mt-6 sm:text-4xl">Call for price</p>
          <p class="mt-2 text-sm text-slate-400 sm:text-base">Wax, polish & full detailing</p>

          <ul class="mt-5 space-y-3 text-sm text-slate-300 sm:mt-6 sm:text-base">
            <li><i class="fa-solid fa-check mr-2 text-amber-300"></i> Everything in Harder Wash</li>
            <li><i class="fa-solid fa-check mr-2 text-amber-300"></i> Wax & polish</li>
            <li><i class="fa-solid fa-check mr-2 text-amber-300"></i> Odor & sanitizing</li>
          </ul>

          <a href="#contact" class="mt-7 block rounded-full border border-amber-300/40 py-3 text-center font-bold text-amber-200 transition hover:bg-amber-300 hover:text-slate-900">Ask for a quote</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Process -->
  <section id="process" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
    <div class="reveal mb-8 text-center sm:mb-14">
      <h2 class="display text-2xl font-black text-white sm:text-4xl lg:text-5xl">How It Works</h2>
      <p class="mx-auto mt-3 max-w-xl text-base sm:text-lg" style="color: var(--mute)">Four easy steps from dusty to spotless.</p>
    </div>

    <div class="relative grid gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-10">
      <div class="step-line hidden lg:block"></div>

      <div class="reveal relative text-center">
        <div class="gold-bg display relative mx-auto grid size-14 place-items-center rounded-full text-lg font-black shadow-xl sm:size-16 sm:text-xl">1</div>
        <h4 class="mt-4 font-bold text-white">Book</h4>
        <p class="mt-1 text-sm text-slate-400">Call us or send a request below.</p>
      </div>

      <div class="reveal relative text-center">
        <div class="gold-bg display relative mx-auto grid size-14 place-items-center rounded-full text-lg font-black shadow-xl sm:size-16 sm:text-xl">2</div>
        <h4 class="mt-4 font-bold text-white">Drop off</h4>
        <p class="mt-1 text-sm text-slate-400">Bring your car to our Kawlar center.</p>
      </div>

      <div class="reveal relative text-center">
        <div class="gold-bg display relative mx-auto grid size-14 place-items-center rounded-full text-lg font-black shadow-xl sm:size-16 sm:text-xl">3</div>
        <h4 class="mt-4 font-bold text-white">We clean</h4>
        <p class="mt-1 text-sm text-slate-400">Our team washes and details with care.</p>
      </div>

      <div class="reveal relative text-center">
        <div class="gold-bg display relative mx-auto grid size-14 place-items-center rounded-full text-lg font-black shadow-xl sm:size-16 sm:text-xl">4</div>
        <h4 class="mt-4 font-bold text-white">Drive away</h4>
        <p class="mt-1 text-sm text-slate-400">Pick up a car that shines like new.</p>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section id="gallery" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 sm:pb-20 lg:px-8">
    <div class="reveal mb-8 text-center sm:mb-10">
      <h2 class="display text-2xl font-black text-white sm:text-4xl lg:text-5xl">Our Work Gallery</h2>
      <p class="mx-auto mt-3 max-w-2xl text-base sm:text-lg" style="color: var(--mute)">Clean details, glossy finishes and professional care.</p>
    </div>

    <!-- Mobile: 2 columns with fixed ratios | Desktop: 4 columns, every row 14rem tall -->
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:auto-rows-[14rem] lg:grid-cols-4">

      <!-- Big image -->
      <div class="reveal glass group relative col-span-2 aspect-video min-w-0 overflow-hidden rounded-2xl sm:rounded-3xl lg:col-span-2 lg:row-span-2 lg:aspect-auto">
        <img
          src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRmXQN3TIkPhK0pKd0mf6QvOcaRuhvN7NzP0EqB1XInyw&s=10"
          alt="Car wash service"
          loading="lazy"
          class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent p-4 sm:p-5">
          <p class="display text-sm font-bold text-white sm:text-lg">Exterior Wash</p>
        </div>
      </div>

      <!-- Small image 1 -->
      <div class="reveal glass group relative aspect-square min-w-0 overflow-hidden rounded-2xl sm:rounded-3xl lg:aspect-auto">
        <img
          src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSMSreOZKbGtUx-lJB60I2rapjOZRvB-xZ_BHGUl6KhPg&s=10"
          alt="Car detailing"
          loading="lazy"
          class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent p-3 sm:p-4">
          <p class="display text-xs font-bold text-white sm:text-base">Detailing</p>
        </div>
      </div>

      <!-- Small image 2 -->
      <div class="reveal glass group relative aspect-square min-w-0 overflow-hidden rounded-2xl sm:rounded-3xl lg:aspect-auto">
        <img
          src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRvzDInwIvShzds2Do6Jtota3fdJL7RXNWzEOtY0mrow&s=10"
          alt="Car cleaning"
          loading="lazy"
          class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent p-3 sm:p-4">
          <p class="display text-xs font-bold text-white sm:text-base">Interior Cleaning</p>
        </div>
      </div>

      <!-- Wide image -->
      <div class="reveal glass group relative col-span-2 aspect-video min-w-0 overflow-hidden rounded-2xl sm:rounded-3xl lg:col-span-2 lg:aspect-auto">
        <img
          src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9v-1w5oswQSWtLjPGgg6Zu3O2uzLCiC7m8fONOHElhQ&s=10"
          alt="Car polishing"
          loading="lazy"
          class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent p-3 sm:p-4">
          <p class="display text-sm font-bold text-white sm:text-base">Wax & Polish</p>
        </div>
      </div>

    </div>
  </section>

  <!-- Why Us -->
  <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 sm:pb-20 lg:px-8">
    <div class="reveal overflow-hidden rounded-3xl border shadow-2xl" style="border-color: var(--line); background: #0b1220">
      <div class="grid lg:grid-cols-2">
        <div class="p-6 sm:p-8 md:p-12 lg:p-16">
          <h2 class="display text-2xl font-black text-white sm:text-3xl lg:text-4xl">Why Choose Fantox?</h2>

          <p class="mt-4 text-base sm:mt-5 sm:text-lg" style="color: var(--mute)">
            We go beyond ordinary car cleaning with careful attention, reliable service and a customer-first experience.
          </p>

          <div class="mt-7 grid gap-3 sm:mt-8 sm:grid-cols-2 sm:gap-4">
            <div class="glass min-w-0 rounded-2xl p-4 sm:p-5">
              <i class="fa-solid fa-medal text-xl text-amber-300"></i>
              <h4 class="mt-3 font-bold text-white">Quality Care</h4>
              <p class="mt-1 text-sm text-slate-300">Detail-focused cleaning for every vehicle.</p>
            </div>

            <div class="glass min-w-0 rounded-2xl p-4 sm:p-5">
              <i class="fa-solid fa-users text-xl text-amber-300"></i>
              <h4 class="mt-3 font-bold text-white">Expert Team</h4>
              <p class="mt-1 text-sm text-slate-300">Professional and dependable service.</p>
            </div>

            <div class="glass min-w-0 rounded-2xl p-4 sm:p-5">
              <i class="fa-solid fa-leaf text-xl text-amber-300"></i>
              <h4 class="mt-3 font-bold text-white">Safe Products</h4>
              <p class="mt-1 text-sm text-slate-300">Paint-safe, gentle cleaning materials.</p>
            </div>

            <div class="glass min-w-0 rounded-2xl p-4 sm:p-5">
              <i class="fa-solid fa-tags text-xl text-amber-300"></i>
              <h4 class="mt-3 font-bold text-white">Fair Prices</h4>
              <p class="mt-1 text-sm text-slate-300">Clear pricing, no hidden charges.</p>
            </div>
          </div>
        </div>

        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQCJNR_xhgA6n1VzSNqoQ-4ShltP1cBD2Ob7rzW55zAvA&s=10" alt="Fantox Car Wash" class="h-64 w-full object-cover sm:h-80 lg:h-full">
      </div>
    </div>
  </section>

  <!-- Reviews -->
  <section id="reviews" class="py-16 sm:py-20" style="background: var(--panel)">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="reveal mb-8 text-center sm:mb-12">
        <h2 class="display text-2xl font-black text-white sm:text-4xl lg:text-5xl">What Clients Say</h2>
        <p class="mx-auto mt-3 max-w-2xl text-base sm:text-lg" style="color: var(--mute)">Customer satisfaction is at the heart of everything we do.</p>
      </div>

      <ul class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
        <li class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-7">
          <p class="text-amber-300" aria-hidden="true">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </p>

          <blockquote class="mt-4 text-sm text-slate-300 sm:text-base">“Excellent service and very professional team. My car looked completely new after the wash.”</blockquote>

          <div class="mt-5 flex items-center gap-3 sm:mt-6">
            <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?auto=format&fit=crop&q=80&w=200" alt="Customer" class="size-11 shrink-0 rounded-full object-cover">
            <div class="min-w-0">
              <p class="truncate font-semibold text-white">Rahim Ahmed</p>
              <p class="text-xs text-slate-400">Dhaka</p>
            </div>
          </div>
        </li>

        <li class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-7">
          <p class="text-amber-300" aria-hidden="true">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </p>

          <blockquote class="mt-4 text-sm text-slate-300 sm:text-base">“Interior cleaning was amazing. The car feels fresh and comfortable again.”</blockquote>

          <div class="mt-5 flex items-center gap-3 sm:mt-6">
            <img src="https://images.unsplash.com/photo-1601412436009-d964bd02edbc?auto=format&fit=crop&q=80&w=200" alt="Customer" class="size-11 shrink-0 rounded-full object-cover">
            <div class="min-w-0">
              <p class="truncate font-semibold text-white">Sadia Islam</p>
              <p class="text-xs text-slate-400">Dhaka</p>
            </div>
          </div>
        </li>

        <li class="reveal glass lift min-w-0 rounded-3xl p-6 sm:p-7">
          <p class="text-amber-300" aria-hidden="true">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </p>

          <blockquote class="mt-4 text-sm text-slate-300 sm:text-base">“Great value and high-quality detailing. Highly recommended for premium car care.”</blockquote>

          <div class="mt-5 flex items-center gap-3 sm:mt-6">
            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=200" alt="Customer" class="size-11 shrink-0 rounded-full object-cover">
            <div class="min-w-0">
              <p class="truncate font-semibold text-white">Tanvir Hasan</p>
              <p class="text-xs text-slate-400">Dhaka</p>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="mx-auto max-w-3xl px-4 py-16 sm:px-6 sm:py-20">
    <div class="reveal mb-8 text-center sm:mb-10">
      <h2 class="display text-2xl font-black text-white sm:text-4xl lg:text-5xl">Common Questions</h2>
    </div>

    <div class="reveal space-y-3 sm:space-y-4">
      <details class="faq">
        <summary>How long does a wash take?</summary>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">A normal wash takes about 30 minutes. A harder wash with interior cleaning takes around 60–90 minutes, depending on your car’s condition.</p>
      </details>

      <details class="faq">
        <summary>Do I need to book in advance?</summary>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Walk-ins are welcome, but booking by phone helps us keep your waiting time short, especially on weekends.</p>
      </details>

      <details class="faq">
        <summary>Is the cleaning safe for my paint?</summary>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Yes. We use paint-safe products and soft materials to avoid scratches and swirl marks.</p>
      </details>

      <details class="faq">
        <summary>Which payment methods do you accept?</summary>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Cash and mobile banking (bKash / Nagad). Ask our team for the current payment number.</p>
      </details>

      <details class="faq">
        <summary>Do you wash SUVs and microbuses?</summary>
        <p class="mt-3 text-sm text-slate-300 sm:text-base">Yes. Larger vehicles may cost slightly more — call us for an exact price.</p>
      </details>
    </div>
  </section>

  <!-- Contact -->
  <section
    id="contact"
    class="relative overflow-hidden py-16 sm:py-20"
    style="background: linear-gradient(135deg, #070d18, #101a2e 45%, #1a2a4d)"
  >
    <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:gap-12 sm:px-6 lg:grid-cols-2 lg:px-8">
      <div class="reveal min-w-0">
        <span class="glass inline-flex items-center rounded-full px-4 py-2.5 text-sm text-amber-200 sm:px-5">
          <i class="fa-solid fa-headset mr-2"></i> Contact Us
        </span>

        <h2 class="display mt-4 text-2xl font-black text-white sm:mt-5 sm:text-4xl lg:text-5xl">Book Your Car Wash Today</h2>

        <p class="mt-3 text-base text-slate-300 sm:mt-4 sm:text-lg">
          Visit Fantox Car Wash or send a request and we will confirm your slot.
        </p>

        <div class="mt-6 space-y-3 sm:mt-8 sm:space-y-4">
          <div class="glass flex min-w-0 items-start gap-4 rounded-2xl p-4 sm:p-5">
            <i class="fa-solid fa-location-dot shrink-0 text-2xl text-amber-300"></i>
            <div class="min-w-0">
              <h3 class="font-bold text-white">Location</h3>
              <p class="text-sm text-slate-300 sm:text-base">Kawlar, 1230, Dhaka, Bangladesh</p>
            </div>
          </div>

          <div class="glass flex min-w-0 items-start gap-4 rounded-2xl p-4 sm:p-5">
            <i class="fa-solid fa-phone shrink-0 text-2xl text-amber-300"></i>
            <div class="min-w-0">
              <h3 class="font-bold text-white">Call Us</h3>
              <a href="tel:+8801643977847" class="break-all text-sm text-slate-300 sm:text-base">+880 1643-977847</a>
            </div>
          </div>

          <div class="glass flex min-w-0 items-start gap-4 rounded-2xl p-4 sm:p-5">
            <i class="fa-solid fa-envelope shrink-0 text-2xl text-amber-300"></i>
            <div class="min-w-0">
              <h3 class="font-bold text-white">Email</h3>
              <a href="mailto:info@fantoxcarwash.com" class="break-all text-sm text-slate-300 sm:text-base">info@fantoxcarwash.com</a>
            </div>
          </div>

          <div class="glass flex min-w-0 items-start gap-4 rounded-2xl p-4 sm:p-5">
            <i class="fa-solid fa-clock shrink-0 text-2xl text-amber-300"></i>
            <div class="min-w-0">
              <h3 class="font-bold text-white">Opening hours</h3>
              <p class="text-sm text-slate-300 sm:text-base">Every day, 8:00 AM – 9:00 PM</p>
            </div>
          </div>
        </div>
      </div>

      <div class="reveal glass min-w-0 rounded-3xl p-5 sm:p-8">
        <h3 class="display text-xl font-bold text-white sm:text-2xl">Quick booking request</h3>

        <p class="mt-1 text-sm text-slate-400">Fill this in and we will call you back.</p>

        <div class="mt-5 space-y-3 sm:mt-6 sm:space-y-4">
          <input id="bName" class="field" placeholder="Your name" autocomplete="name">

          <input id="bPhone" class="field" placeholder="Phone number" type="tel" autocomplete="tel">

          <select id="bService" class="field">
            <option>Normal Wash – ৳300</option>
            <option>Harder Wash – ৳500</option>
            <option>Detailing Package</option>
          </select>

          <input id="bDate" class="field" type="date">

          <button
            type="button"
            onclick="sendBooking()"
            class="gold-bg display w-full cursor-pointer rounded-full py-3.5 text-base font-extrabold shadow-xl transition hover:scale-[1.02] sm:text-lg"
          >
            <i class="fa-brands fa-whatsapp mr-2"></i> Send on WhatsApp
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-[#050a12] py-12 text-slate-300 sm:py-14">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:gap-10 sm:px-6 md:grid-cols-3 lg:px-8">
      <div class="min-w-0">
        <div class="flex items-center gap-3">
          <span class="gold-bg grid size-11 shrink-0 place-items-center rounded-2xl">
            <i class="fa-solid fa-car-side"></i>
          </span>

          <span class="display text-lg font-extrabold text-white sm:text-xl">Fantox Car Wash</span>
        </div>

        <p class="mt-4 text-sm sm:text-base">
          Premium car washing, interior cleaning and auto detailing services in Dhaka.
        </p>
      </div>

      <div class="min-w-0">
        <h4 class="font-bold text-amber-300">Quick Links</h4>

        <ul class="mt-4 space-y-2 text-sm sm:text-base">
          <li><a href="#home" class="link link-hover">Home</a></li>
          <li><a href="#services" class="link link-hover">Services</a></li>
          <li><a href="#pricing" class="link link-hover">Pricing</a></li>
          <li><a href="#faq" class="link link-hover">FAQ</a></li>
          <li><a href="#contact" class="link link-hover">Contact</a></li>
        </ul>
      </div>

      <div class="min-w-0">
        <h4 class="font-bold text-amber-300">Follow Us</h4>

        <div class="mt-4 flex gap-3 sm:gap-4">
          <a href="#" aria-label="Facebook" class="grid size-11 place-items-center rounded-full bg-white/10 transition hover:bg-amber-300 hover:text-slate-900"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="YouTube" class="grid size-11 place-items-center rounded-full bg-white/10 transition hover:bg-amber-300 hover:text-slate-900"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" aria-label="X" class="grid size-11 place-items-center rounded-full bg-white/10 transition hover:bg-amber-300 hover:text-slate-900"><i class="fa-brands fa-x-twitter"></i></a>
        </div>
      </div>
    </div>

    <div class="mx-auto mt-8 max-w-7xl border-t border-white/10 px-4 pt-6 text-center text-xs sm:mt-10 sm:px-6 sm:text-sm lg:px-8">
      Copyright © {{ date('Y') }} Mahin Software Limited. All rights reserved.
    </div>
  </footer>

  <!-- Floating buttons -->
  <div class="fab">
    <a href="https://wa.me/8801643977847" target="_blank" rel="noopener" aria-label="WhatsApp" class="bg-green-500 text-white">
      <i class="fa-brands fa-whatsapp"></i>
    </a>

    <a href="tel:+8801643977847" aria-label="Call" class="gold-bg">
      <i class="fa-solid fa-phone"></i>
    </a>
  </div>

  <script>
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuOpenIcon = document.getElementById('menu-open-icon');
    const menuCloseIcon = document.getElementById('menu-close-icon');

    function closeMobileMenu() {
      mobileMenu.classList.add('hidden');
      menuOpenIcon.classList.remove('hidden');
      menuCloseIcon.classList.add('hidden');
      mobileMenuButton.setAttribute('aria-expanded', 'false');
    }

    mobileMenuButton.addEventListener('click', () => {
      const isOpen = !mobileMenu.classList.contains('hidden');

      mobileMenu.classList.toggle('hidden', isOpen);
      menuOpenIcon.classList.toggle('hidden', !isOpen);
      menuCloseIcon.classList.toggle('hidden', isOpen);
      mobileMenuButton.setAttribute('aria-expanded', String(!isOpen));
    });

    document.querySelectorAll('#mobile-menu a').forEach((link) => {
      link.addEventListener('click', closeMobileMenu);
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 1024) closeMobileMenu();
    });

    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach((element) => io.observe(element));

    const co = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const element = entry.target;
        const end = Number(element.dataset.count);
        const startTime = performance.now();

        const tick = (time) => {
          const progress = Math.min((time - startTime) / 1400, 1);
          element.textContent = Math.floor(end * progress).toLocaleString();
          if (progress < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
        co.unobserve(element);
      });
    }, { threshold: 0.6 });

    document.querySelectorAll('[data-count]').forEach((element) => co.observe(element));

    // Booking -> WhatsApp (01643977847)
    function sendBooking() {
      const name = document.getElementById('bName').value.trim();
      const phone = document.getElementById('bPhone').value.trim();
      const service = document.getElementById('bService').value;
      const date = document.getElementById('bDate').value || 'Any day';

      if (!name || !phone) {
        alert('Please enter your name and phone number.');
        return;
      }

      const message = `Hello Fantox Car Wash! I'd like to book.\nName: ${name}\nPhone: ${phone}\nService: ${service}\nDate: ${date}`;

      window.open(
        'https://wa.me/8801643977847?text=' + encodeURIComponent(message),
        '_blank'
      );
    }
  </script>
</body>
</html>