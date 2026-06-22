<?php
$pageTitle  = 'Home';
$activePage = 'index';
require 'header.php';
?>

<!-- ░░ HERO ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="relative min-h-screen flex items-center overflow-hidden">
  <!-- Background image slot — replace url with real photo -->
  <div class="absolute inset-0 hero-bg bg-green-900"
       style="background-image:url('assets/images/hero-bg.jpg');">
    <!-- Dark overlay so text is always readable -->
    <div class="absolute inset-0 bg-gradient-to-r from-green-900/88 via-green-900/70 to-green-900/30"></div>
  </div>

  <!-- Botanical right-side decoration -->
  <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
    <svg class="absolute bottom-0 right-0 w-[520px] opacity-[0.13]" viewBox="0 0 520 680" fill="none">
      <path d="M260 660C260 480 165 385 65 235" stroke="white" stroke-width="2"/>
      <path d="M125 362Q62 322 22 262Q70 278 125 362Z" fill="white" opacity="0.55"/>
      <path d="M162 300Q96 252 54 182Q102 202 162 300Z" fill="white" opacity="0.55"/>
      <path d="M185 228Q138 170 115 102Q156 128 185 228Z" fill="white" opacity="0.45"/>
      <path d="M260 660C260 480 355 385 455 235" stroke="white" stroke-width="2"/>
      <path d="M395 362Q458 322 498 262Q450 278 395 362Z" fill="white" opacity="0.55"/>
      <path d="M358 300Q424 252 466 182Q418 202 358 300Z" fill="white" opacity="0.55"/>
      <path d="M335 228Q382 170 405 102Q364 128 335 228Z" fill="white" opacity="0.45"/>
      <circle cx="408" cy="322" r="5.5" fill="#d8b670" opacity="0.5"/>
      <circle cx="450" cy="242" r="4"   fill="#d8b670" opacity="0.4"/>
      <circle cx="118" cy="280" r="4.5" fill="#d8b670" opacity="0.4"/>
    </svg>
    <!-- Sparkles -->
    <svg class="absolute top-[18%] left-[55%] opacity-25 w-44" viewBox="0 0 180 180">
      <circle cx="28"  cy="38"  r="2.5" fill="#d8b670"/>
      <circle cx="80"  cy="18"  r="1.5" fill="white"/>
      <circle cx="138" cy="55"  r="2"   fill="#d8b670"/>
      <circle cx="166" cy="28"  r="1.5" fill="white"/>
      <circle cx="58"  cy="98"  r="1.8" fill="white"/>
      <circle cx="108" cy="128" r="2.2" fill="#d8b670"/>
    </svg>
  </div>

  <div class="relative z-10 max-w-6xl mx-auto px-6 py-24">
    <div class="max-w-[640px]">
      <!-- Location pill -->
      <div class="inline-flex items-center gap-2 bg-gold-500/15 border border-gold-500/35 rounded-full px-4 py-1.5 mb-7 fade-up">
        <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
        <span class="text-gold-400 text-[0.72rem] font-bold tracking-[0.14em] uppercase">Nyahururu, Kenya</span>
      </div>

      <h1 class="font-serif text-white text-5xl sm:text-6xl leading-[1.1] mb-5 fade-up delay-1">
        Where <em class="text-gold-400 not-italic font-serif">nature</em>,<br>
        food &amp; celebration<br>come together
      </h1>

      <p class="text-white/65 text-[1.05rem] font-light leading-relaxed mb-8 max-w-[520px] fade-up delay-2">
        A serene garden retreat for families, events, and unforgettable experiences — complete with a coffee house, fresh meals, outdoor adventures, and peaceful nights under the stars.
      </p>

      <div class="flex flex-wrap gap-3 fade-up delay-3">
        <a href="contact.php"
           class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-green-900 font-semibold text-[0.9rem] px-7 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-gold-500/30">
          Book a Visit
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
        <a href="experiences.php"
           class="inline-flex items-center gap-2 bg-transparent border border-white/35 hover:border-gold-400 text-white hover:text-gold-400 font-medium text-[0.9rem] px-7 py-3.5 rounded-full transition hover:-translate-y-0.5">
          Explore Experiences
        </a>
      </div>

      <!-- Stats -->
      <div class="flex gap-8 mt-10 pt-8 border-t border-white/12 fade-up delay-4">
        <div>
          <div class="font-serif text-gold-400 text-3xl leading-none">10+</div>
          <div class="text-white/45 text-[0.73rem] mt-1 tracking-wide">Event types hosted</div>
        </div>
        <div>
          <div class="font-serif text-gold-400 text-3xl leading-none">3</div>
          <div class="text-white/45 text-[0.73rem] mt-1 tracking-wide">Nearby attractions</div>
        </div>
        <div>
          <div class="font-serif text-gold-400 text-3xl leading-none">1</div>
          <div class="text-white/45 text-[0.73rem] mt-1 tracking-wide">Unforgettable destination</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ░░ QUICK LINKS ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-10 bg-white/60 backdrop-blur-sm border-y border-green-500/10">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
      <?php
        $pills = [
          ['experiences.php', '🎉', 'Events',        'bg-green-100'],
          ['experiences.php', '🧺', 'Picnics',       'bg-green-100'],
          ['food.php',        '☕', 'Coffee House',  'bg-amber-50'],
          ['food.php',        '🍕', 'Pizza & Meals', 'bg-amber-50'],
          ['camping.php',     '🏕️', 'Camping',       'bg-green-100'],
          ['experiences.php', '🛝', 'Kids Play',     'bg-green-100'],
        ];
        foreach ($pills as [$href, $emoji, $label, $bg]):
      ?>
        <a href="<?= $href ?>"
           class="flex flex-col items-center gap-2 px-3 py-4 rounded-xl border border-green-500/12 hover:border-green-500 hover:shadow-md hover:-translate-y-1 bg-white transition fade-up group">
          <!-- <span class="w-11 h-11 rounded-xl <?= $bg ?> flex items-center justify-center text-xl group-hover:scale-110 transition"><?= $emoji ?></span> -->
          <span class="text-[0.73rem] font-semibold text-green-700 text-center leading-tight"><?= $label ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ░░ INTRO STRIP ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-20 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">

      <!-- Text -->
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Welcome to Lantana</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-5">
          A place built for<br><em class="text-green-500">real moments</em>
        </h2>
        <p class="text-green-700/70 text-[1rem] leading-relaxed mb-4">
          Nestled in the serene highlands of Laikipia, Lantana Gardens and Coffee House is a garden destination that works equally well for a quiet weekday coffee, a grand wedding celebration, or a family camping weekend.
        </p>
        <p class="text-green-700/70 text-[1rem] leading-relaxed mb-7">
          We've built a space that grows with you — where children play freely, events unfold beautifully, and every meal is made with care.
        </p>
        <a href="about.php"
           class="inline-flex items-center gap-2 text-green-600 font-semibold text-[0.9rem] hover:text-gold-600 transition group">
          Our story
          <svg class="group-hover:translate-x-1 transition" width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>

      <!-- Photo mosaic -->
      <div class="grid grid-cols-2 gap-3 fade-up delay-2">
        <!-- Slot 1 — main tall image -->
        <div class="row-span-2 rounded-2xl overflow-hidden img-slot min-h-[280px]"
             style="background-image:url('assets/DSC_0042 (1).webp');"
             aria-label="Garden photo placeholder">
        </div>
        <!-- Slot 2 -->
        <div class="rounded-2xl overflow-hidden img-slot h-[130px]"
             style="background-image:url('assets/DSC_0066 (2).webp');"
             aria-label="Coffee photo placeholder">
        </div>
        <!-- Slot 3 -->
        <div class="rounded-2xl overflow-hidden img-slot h-[130px]"
             style="background-image:url('assets/DSC_0032.webp');"
             aria-label="Events photo placeholder">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ░░ EXPERIENCES TEASE ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-20 bg-green-50">
    <div class="max-w-6xl mx-auto px-6">

        <div class="text-center mb-12 fade-up">
            <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">
                What We Offer
            </p>

            <h2 class="font-serif text-green-900 text-4xl">
                Every visit, a new <em class="text-green-500">adventure</em>
            </h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php
            $cards = [
                [
                    'fa-solid fa-calendar-days',
                    'Events & Celebrations',
                    'Weddings, graduations, birthdays, corporate functions — all customised to your theme and preferences.'
                ],
                [
                    'fa-solid fa-basket-picnic',
                    'Picnic Experiences',
                    'Fully set up picnics for couples, families, and groups in the heart of our serene gardens.'
                ],
                [
                    'fa-solid fa-mug-hot',
                    'The Coffee House',
                    'Freshly brewed Kenyan coffee, specialty drinks, and a cozy atmosphere perfect for any time of day.'
                ],
                [
                    'fa-solid fa-futbol',
                    'Outdoor Activities',
                    'Football, badminton, team building, and family games across our spacious grounds.'
                ],
                [
                    'fa-solid fa-child-reaching',
                    "Children's Playground",
                    'Safe, dedicated play areas so kids can explore freely while parents relax.'
                ],
                [
                    'fa-solid fa-campground',
                    'Garden Camping',
                    'Fall asleep to the highland breeze and wake to birdsong — camping in the heart of Lantana gardens.'
                ],
            ];

            foreach ($cards as $i => [$icon, $title, $desc]):
            ?>
                <div class="bg-white rounded-2xl p-6 border border-green-500/10 hover:border-green-400 hover:shadow-lg hover:-translate-y-1 transition fade-up delay-<?= ($i % 3) + 1 ?>">

                    <!-- <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 text-xl mb-4">
                        <i class="<?= $icon ?>"></i>
                    </div> -->

                    <h3 class="font-display text-green-800 text-[1.05rem] font-semibold mb-2">
                        <?= $title ?>
                    </h3>

                    <p class="text-green-700/60 text-[0.85rem] leading-relaxed">
                        <?= $desc ?>
                    </p>

                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-10 fade-up">
            <a href="experiences.php"
               class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold text-[0.9rem] px-7 py-3 rounded-full transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-green-500/25">

                See All Experiences

                <svg width="14"
                     height="14"
                     viewBox="0 0 14 14"
                     fill="none">
                    <path d="M3 7h8M8 4l3 3-3 3"
                          stroke="currentColor"
                          stroke-width="1.6"
                          stroke-linecap="round"
                          stroke-linejoin="round" />
                </svg>

            </a>
        </div>

    </div>
</section>

<!-- ░░ FOOD TEASER ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-20 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <!-- Photo slot -->
      <div class="grid grid-cols-2 gap-3 fade-up">
        <div class="col-span-2 rounded-2xl overflow-hidden img-slot h-52"
             style="background-image:url('assets/DSC_0131.webp')">
        </div>
        <div class="rounded-2xl overflow-hidden img-slot h-36"
             style="background-image:url('assets/DSC_0067.webp')">
        </div>
        <div class="rounded-2xl overflow-hidden img-slot h-36"
             style="background-image:url('assets/DSC_0033 (2).webp')">
        </div>
      </div>
      <!-- Text -->
      <div class="fade-up delay-2">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Coffee House & Restaurant</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-5">
          Food that feels<br><em class="text-green-500">like home</em>
        </h2>
        <p class="text-green-700/70 leading-relaxed mb-4">
          From the first sip of freshly brewed Kenyan coffee to a long family lunch — every meal at Lantana is made with care and served with warmth.
        </p>
        <p class="text-green-700/70 leading-relaxed mb-7">
          Our coffee house serves espresso classics and specialty blends. Our kitchen delivers breakfasts, à la carte meals, buffet spreads, freshly made pizza, and signature milkshakes.
        </p>
        <div class="flex gap-3 flex-wrap">
          <a href="food.php"
             class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-green-900 font-semibold text-[0.9rem] px-6 py-3 rounded-full transition hover:-translate-y-0.5">
            Food & Drinks
          </a>
          <a href="camping.php"
             class="inline-flex items-center gap-2 border border-green-500/30 hover:border-green-500 text-green-700 hover:text-green-900 font-medium text-[0.9rem] px-6 py-3 rounded-full transition">
            Explore Camping
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ░░ CAMPING TEASE ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-20 relative overflow-hidden">
  <div class="absolute inset-0 bg-green-900">
    <div class="absolute inset-0 img-slot opacity-30"
         style="background-image:url('assets/images/camping-bg.jpg')"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-green-900/95 to-green-900/60"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6">
    <div class="max-w-xl fade-up">
      <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Garden Stays</p>
      <h2 class="font-serif text-white text-4xl leading-[1.18] mb-5">
        Sleep under<br><em class="text-gold-400">a canopy of stars</em>
      </h2>
      <p class="text-white/60 leading-relaxed mb-7">
        Wake up to birdsong and morning mist — our camping grounds offer an intimate connection with nature right in the heart of Nyahururu. Bonfires, nature walks, and highland air included.
      </p>
      <a href="camping.php"
         class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-green-900 font-semibold text-[0.9rem] px-7 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-gold-500/30">
        Explore Camping
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- ░░ GALLERY TEASE ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-20 bg-green-50">
  <div class="max-w-6xl mx-auto px-6">

    <div class="flex items-end justify-between mb-8 fade-up">
      <div>
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">Gallery</p>
        <h2 class="font-serif text-green-900 text-3xl">
          A glimpse into <em class="text-green-500">Lantana</em>
        </h2>
      </div>

      <a href="gallery.php"
         class="hidden sm:inline-flex items-center gap-1.5 text-green-600 hover:text-gold-600 font-semibold text-sm transition group">
        See all photos
        <svg class="group-hover:translate-x-1 transition" width="14" height="14" viewBox="0 0 14 14" fill="none">
          <path d="M3 7h8M8 4l3 3-3 3"
                stroke="currentColor"
                stroke-width="1.6"
                stroke-linecap="round"
                stroke-linejoin="round"/>
        </svg>
      </a>
    </div>

    <!-- Responsive mosaic gallery -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 auto-rows-[120px] sm:auto-rows-[140px] lg:auto-rows-[150px] gap-2.5 fade-up delay-1">

      <?php
        $gItems = [
          ['assets/DSC_0028 (1).webp', 'col-span-2 row-span-2', 'Gardens'],
          ['assets/DSC_0270 (1).webp', 'col-span-2 row-span-1', 'Picnics'],
          ['assets/DSC_0331.webp', 'col-span-2 row-span-1', 'Ambience'],
          ['assets/DSC_0031 (2) (1).webp', 'col-span-2 row-span-1', 'Playground'],
          ['assets/DSC_0574.webp', 'col-span-2 row-span-1', 'Gardens'],
        ];

        foreach ($gItems as [$src, $span, $label]):
      ?>

        <div class="<?= $span ?> rounded-xl overflow-hidden relative group cursor-pointer bg-center bg-cover"
             style="background-image:url('<?= $src ?>')">

          <div class="absolute inset-0 bg-green-900/20 flex items-center justify-center text-4xl text-white/30"></div>

          <div class="absolute inset-0 bg-green-900/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
            <span class="text-white text-xs font-semibold tracking-widest uppercase">
              <?= $label ?>
            </span>
          </div>

        </div>

      <?php endforeach; ?>

    </div>

    <div class="mt-6 text-center fade-up">
      <a href="https://www.instagram.com/lantana_living?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="
         target="_blank"
         rel="noopener"
         class="inline-flex items-center gap-2.5 bg-gradient-to-r from-[#f09433] via-[#dc2743] to-[#bc1888] text-white font-semibold text-sm px-6 py-2.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-pink-500/30">

        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <rect x="2" y="2" width="20" height="20" rx="5"/>
          <circle cx="12" cy="12" r="5"/>
          <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/>
        </svg>

        Follow us on Instagram for more
      </a>
    </div>

  </div>
</section>

<!-- ░░ CTA BAND ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<section class="py-16 bg-gold-500">
  <div class="max-w-4xl mx-auto px-6 text-center fade-up">
    <h2 class="font-serif text-green-900 text-4xl mb-3">Ready to create your perfect experience?</h2>
    <p class="text-green-800/70 mb-7 text-[1rem]">Call us, send a WhatsApp message, or visit us at Nyahururu.</p>
    <div class="flex flex-wrap gap-3 justify-center">
      <a href="contact.php"
         class="inline-flex items-center gap-2 bg-green-900 hover:bg-green-800 text-white font-semibold px-7 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl">
        Get in Touch
      </a>
      <a href="https://wa.me/254700000000" target="_blank"
         class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1fba5a] text-white font-semibold px-7 py-3.5 rounded-full transition hover:-translate-y-0.5">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.1.547 4.072 1.502 5.788L.057 23.99l6.305-1.654A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.876 9.876 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.106 12c0-5.454 4.44-9.894 9.894-9.894 5.455 0 9.895 4.44 9.895 9.894 0 5.454-4.44 9.894-9.895 9.894z"/></svg>
        Chat on WhatsApp
      </a>
    </div>
  </div>
</section>

<?php require 'footer.php'; ?>