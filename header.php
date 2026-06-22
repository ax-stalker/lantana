<?php
// header.php — included at the top of every page
// Usage: define $pageTitle and $activePage before including this file
// e.g. $pageTitle = "About"; $activePage = "about";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'Lantana Gardens and Coffee House') ?> — Lantana Gardens and Coffee House - Nyahururu</title>
  <meta name="description" content="Lantana Gardens and Coffee House — A serene garden retreat in Nyahururu offering events, picnics, camping, fresh food, and unforgettable experiences." />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            green: {
              50:  '#f0faf4',
              100: '#d9f0e4',
              200: '#b3e0c9',
              300: '#7cc9a8',
              400: '#44a980',
              500: '#0a6f4d',   /* brand primary */
              600: '#085e40',
              700: '#064d35',
              800: '#043d29',
              900: '#032e1f',
            },
            gold: {
              50:  '#fdfaf0',
              100: '#fdf4e3',
              200: '#fae8be',
              300: '#f0cc82',
              400: '#e3b055',
              500: '#d8b670',   /* brand gold */
              600: '#c9a84c',
              700: '#b8913e',
              800: '#9a7632',
              900: '#7a5d28',
            },
            cream: '#faf8f2',
          },
          fontFamily: {
            sans:    ['DM Sans', 'sans-serif'],
            serif:   ['DM Serif Display', 'serif'],
            display: ['Playfair Display', 'serif'],
          },
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display:ital@0;1&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet" />
  <style>
    /* Artsy background — fixed, visible on all pages */
    body { background-color: #faf8f2; }

    .bg-botanical {
      position: fixed; inset: 0; z-index: 0;
      pointer-events: none; overflow: hidden;
    }
    .bg-botanical svg { position: absolute; }

    /* Fade-in animation */
    .fade-up {
      opacity: 0; transform: translateY(22px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .fade-up.in { opacity: 1; transform: translateY(0); }

    /* Stagger delays */
    .delay-1 { transition-delay: 0.1s; }
    .delay-2 { transition-delay: 0.2s; }
    .delay-3 { transition-delay: 0.3s; }
    .delay-4 { transition-delay: 0.4s; }
    .delay-5 { transition-delay: 0.5s; }

    /* Hero bg image slot */
    .hero-bg {
      background-image: url('assets/images/hero-bg.jpg');
      background-size: cover;
      background-position: center;
    }

    /* Page-specific hero slots */
    .hero-about    { background-image: url('assets/images/hero-about.jpg'); }
    .hero-exp      { background-image: url('assets/images/hero-experiences.jpg'); }
    .hero-food     { background-image: url('assets/images/hero-food.jpg'); }
    .hero-camping  { background-image: url('assets/images/hero-camping.jpg'); }
    .hero-gallery  { background-image: url('assets/images/hero-gallery.jpg'); }
    .hero-contact  { background-image: url('assets/images/hero-contact.jpg'); }

    /* Image slots for content sections — add real src via inline style */
    .img-slot {
      background-color: #d0ece0;
      background-size: cover;
      background-position: center;
    }

    /* Mobile menu */
    #mobile-menu { display: none; }
    #mobile-menu.open { display: block; }
  </style>
</head>
<body class="font-sans text-green-900 antialiased">

<!-- ░░ ARTSY BACKGROUND ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<div class="bg-botanical" aria-hidden="true">
  <!-- Large leaf — top right -->
  <svg width="440" height="440" viewBox="0 0 440 440" style="top:-70px;right:-90px;opacity:0.048;">
    <path d="M220 18 C348 18 418 128 418 220 C418 342 312 418 220 418 C88 418 22 308 22 220 C22 88 92 18 220 18Z" fill="none" stroke="#0a6f4d" stroke-width="1.5"/>
    <path d="M220 18 Q345 65 385 195 Q415 278 348 352 Q285 418 220 418 Q148 378 94 300 Q28 205 85 98 Q138 28 220 18Z" fill="#0a6f4d" opacity="0.35"/>
    <line x1="220" y1="18" x2="220" y2="418" stroke="#0a6f4d" stroke-width="1.2" opacity="0.5"/>
    <path d="M220 90 Q288 145 305 215" fill="none" stroke="#0a6f4d" stroke-width="0.9" opacity="0.45"/>
    <path d="M220 155 Q275 188 288 248" fill="none" stroke="#0a6f4d" stroke-width="0.9" opacity="0.45"/>
    <path d="M220 90 Q152 145 135 215" fill="none" stroke="#0a6f4d" stroke-width="0.9" opacity="0.45"/>
    <path d="M220 155 Q165 188 152 248" fill="none" stroke="#0a6f4d" stroke-width="0.9" opacity="0.45"/>
  </svg>

  <!-- Coffee cup — left centre -->
  <svg width="155" height="155" viewBox="0 0 160 160" style="top:36%;left:-28px;opacity:0.052;transform:rotate(-10deg);">
    <rect x="28" y="52" width="82" height="72" rx="10" fill="none" stroke="#0a6f4d" stroke-width="2.2"/>
    <path d="M110 67 Q142 67 142 94 Q142 122 110 117" fill="none" stroke="#0a6f4d" stroke-width="2.2"/>
    <ellipse cx="69" cy="48" rx="40" ry="8" fill="none" stroke="#0a6f4d" stroke-width="1.8"/>
    <path d="M48 124 H92" stroke="#0a6f4d" stroke-width="1.8" stroke-linecap="round"/>
    <path d="M58 38 Q63 22 58 12" fill="none" stroke="#0a6f4d" stroke-width="1.8" stroke-linecap="round"/>
    <path d="M76 32 Q81 15 76 5"  fill="none" stroke="#0a6f4d" stroke-width="1.8" stroke-linecap="round"/>
  </svg>

  <!-- Pizza slice — bottom left -->
  <svg width="195" height="195" viewBox="0 0 200 200" style="bottom:7%;left:4%;opacity:0.046;transform:rotate(14deg);">
    <path d="M100 8 L188 172 Q100 192 12 172 Z" fill="#0a6f4d" opacity="0.45"/>
    <path d="M100 8 L188 172 Q100 192 12 172 Z" fill="none" stroke="#0a6f4d" stroke-width="2.2"/>
    <path d="M100 8 Q132 92 188 172" stroke="#d8b670" stroke-width="1.8" fill="none" opacity="0.65"/>
    <circle cx="78"  cy="112" r="8.5" fill="#d8b670" opacity="0.55"/>
    <circle cx="118" cy="132" r="7"   fill="#d8b670" opacity="0.55"/>
    <circle cx="98"  cy="152" r="7.5" fill="#d8b670" opacity="0.55"/>
    <path d="M28 164 Q100 178 172 164" stroke="#0a6f4d" stroke-width="2.2" fill="none" stroke-dasharray="5 4"/>
  </svg>

  <!-- Fern cluster — top centre-right -->
  <svg width="260" height="190" viewBox="0 0 260 190" style="top:22%;left:44%;opacity:0.032;transform:rotate(7deg);">
    <path d="M130 182 C130 145 92 115 52 72" fill="none" stroke="#0a6f4d" stroke-width="1.8"/>
    <path d="M72 122 Q42 102 20 82  Q48 89  72 122Z" fill="#0a6f4d" opacity="0.5"/>
    <path d="M92 102 Q58 76  34 54  Q65 64  92 102Z" fill="#0a6f4d" opacity="0.5"/>
    <path d="M108 76  Q80 50  58 28  Q86 40 108 76Z"  fill="#0a6f4d" opacity="0.42"/>
    <path d="M130 182 C130 145 168 115 208 72" fill="none" stroke="#0a6f4d" stroke-width="1.8"/>
    <path d="M188 122 Q218 102 240 82  Q212 89 188 122Z" fill="#0a6f4d" opacity="0.5"/>
    <path d="M168 102 Q202 76  226 54  Q195 64 168 102Z" fill="#0a6f4d" opacity="0.5"/>
    <path d="M152 76  Q180 50  202 28  Q174 40 152 76Z"  fill="#0a6f4d" opacity="0.42"/>
  </svg>

  <!-- Milkshake — right centre -->
  <svg width="120" height="172" viewBox="0 0 120 172" style="top:54%;right:2%;opacity:0.050;transform:rotate(5deg);">
    <path d="M36 48 L16 155 Q60 172 104 155 L84 48Z" fill="none" stroke="#0a6f4d" stroke-width="2.2"/>
    <path d="M36 48 L16 155 Q60 172 104 155 L84 48Z" fill="#0a6f4d" opacity="0.12"/>
    <ellipse cx="60" cy="48" rx="26" ry="11" fill="#0a6f4d" opacity="0.28"/>
    <path d="M60 37 Q65 18 63 8" stroke="#0a6f4d" stroke-width="1.8" fill="none" stroke-linecap="round"/>
    <circle cx="46" cy="98"  r="5" fill="#d8b670" opacity="0.5"/>
    <circle cx="76" cy="118" r="4" fill="#d8b670" opacity="0.5"/>
  </svg>

  <!-- Tent — bottom centre -->
  <svg width="172" height="136" viewBox="0 0 172 136" style="bottom:28%;left:32%;opacity:0.038;transform:rotate(-4deg);">
    <path d="M86 8 L166 128 H6 Z"  fill="#0a6f4d" opacity="0.38"/>
    <path d="M86 8 L166 128 H6 Z"  fill="none" stroke="#0a6f4d" stroke-width="2.2"/>
    <path d="M66 128 Q86 96 106 128Z" fill="#d8b670" opacity="0.38"/>
    <line x1="86" y1="8" x2="86" y2="128" stroke="#0a6f4d" stroke-width="1.3" opacity="0.45"/>
    <line x1="6"  y1="128" x2="166" y2="128" stroke="#0a6f4d" stroke-width="1.8"/>
  </svg>

  <!-- Shuttlecock — lower left -->
  <svg width="85" height="115" viewBox="0 0 90 120" style="top:68%;left:17%;opacity:0.046;transform:rotate(28deg);">
    <circle cx="45" cy="90" r="13" fill="none" stroke="#0a6f4d" stroke-width="2"/>
    <path d="M45 77 L20 18 M45 77 L35 16 M45 77 L45 14 M45 77 L55 16 M45 77 L70 18" stroke="#0a6f4d" stroke-width="1.4" fill="none"/>
    <path d="M20 18 Q35 12 55 16 Q70 16 70 18 Q65 26 45 24 Q25 26 20 18Z" fill="#0a6f4d" opacity="0.28"/>
  </svg>

  <!-- Dot grid — bottom right -->
  <svg width="210" height="210" viewBox="0 0 210 210" style="bottom:18%;right:14%;opacity:0.038;">
    <defs>
      <pattern id="dotgrid" x="0" y="0" width="21" height="21" patternUnits="userSpaceOnUse">
        <circle cx="3" cy="3" r="2" fill="#0a6f4d"/>
      </pattern>
    </defs>
    <rect width="210" height="210" fill="url(#dotgrid)"/>
  </svg>
</div>

<!-- ░░ NAV ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<header class="fixed top-0 left-0 right-0 z-50 bg-green-900/95 backdrop-blur-md border-b border-gold-500/20">
  <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">

    <!-- Logo -->
    <a href="index.php" class="flex items-center gap-2.5 no-underline">
      <svg width="34" height="34" viewBox="0 0 36 36" fill="none">
        <path d="M18 3C18 3 6 14 6 22C6 29.2 11.4 34 18 34C24.6 34 30 29.2 30 22C30 14 18 3 18 3Z" fill="#d8b670"/>
        <path d="M18 12C18 12 11 18 11 23C11 27 14.1 30 18 30C21.9 30 25 27 25 23C25 18 18 12 18 12Z" fill="#064d35"/>
        <path d="M18 14L18 28" stroke="#d8b670" stroke-width="1.3" stroke-linecap="round" opacity="0.75"/>
        <path d="M18 20Q15 23 13 26" stroke="#d8b670" stroke-width="0.9" fill="none" stroke-linecap="round" opacity="0.6"/>
        <path d="M18 20Q21 23 23 26" stroke="#d8b670" stroke-width="0.9" fill="none" stroke-linecap="round" opacity="0.6"/>
      </svg>
      <div class="leading-tight">
        <div class="font-display text-white text-[1.15rem] leading-none">Lantana Gardens and Coffee House</div>
        <div class="font-sans text-gold-500 text-[0.6rem] tracking-[0.16em] uppercase mt-0.5">Events · Gardens · Stays</div>
      </div>
    </a>

    <!-- Desktop nav -->
    <nav class="hidden md:flex items-center gap-1">
      <?php
        $pages = [
          'index.php'        => 'Home',
          'about.php'        => 'About',
          'experiences.php'  => 'Experiences',
          'food.php'         => 'Food & Drinks',
          'camping.php'      => 'Camping',
          'gallery.php'      => 'Gallery',
          'contact.php'      => 'Contact',
        ];
        foreach ($pages as $file => $label):
          $isActive = ($activePage ?? '') === pathinfo($file, PATHINFO_FILENAME);
          $cls = $isActive
            ? 'text-gold-500 bg-gold-500/10'
            : 'text-white/75 hover:text-gold-400 hover:bg-gold-500/8';
      ?>
        <a href="<?= $file ?>"
           class="<?= $cls ?> text-[0.8rem] font-medium px-3 py-2 rounded-lg tracking-wide transition-all duration-200">
          <?= $label ?>
        </a>
      <?php endforeach; ?>
      <a href="contact.php"
         class="ml-2 bg-gold-500 hover:bg-gold-600 text-green-900 text-[0.82rem] font-semibold px-5 py-2 rounded-full transition-all duration-200 hover:-translate-y-px hover:shadow-lg hover:shadow-gold-500/30">
        Book a Visit
      </a>
    </nav>

    <!-- Mobile hamburger -->
    <button id="menu-toggle" class="md:hidden text-white p-2 rounded-lg hover:bg-white/10 transition" aria-label="Toggle menu">
      <svg id="icon-open"  width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M3 6h16M3 11h16M3 16h16" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
      <svg id="icon-close" width="22" height="22" viewBox="0 0 22 22" fill="none" class="hidden"><path d="M5 5l12 12M17 5L5 17" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
    </button>
  </div>

  <!-- Mobile menu -->
  <div id="mobile-menu" class="md:hidden bg-green-900 border-t border-white/10 px-6 pb-4">
    <?php foreach ($pages as $file => $label):
      $isActive = ($activePage ?? '') === pathinfo($file, PATHINFO_FILENAME);
      $cls = $isActive ? 'text-gold-500' : 'text-white/80 hover:text-gold-400';
    ?>
      <a href="<?= $file ?>" class="<?= $cls ?> block py-2.5 text-sm font-medium border-b border-white/8 transition"><?= $label ?></a>
    <?php endforeach; ?>
    <a href="contact.php" class="mt-3 block w-full text-center bg-gold-500 text-green-900 font-semibold py-2.5 rounded-full text-sm transition hover:bg-gold-600">
      Book a Visit
    </a>
  </div>
</header>

<!-- Page content starts here — each page wraps in position:relative z-10 -->
<div class="relative z-10 pt-16">