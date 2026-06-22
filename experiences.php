<?php
$pageTitle  = 'Experiences';
$activePage = 'experiences';
require 'header.php';
?>

<!-- Hero -->
<section class="relative h-72 sm:h-96 flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-exp bg-green-800 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 via-green-900/50 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">What We Offer</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl">Experiences</h1>
  </div>
</section>

<!-- Events & Celebrations -->
<section id="events" class="py-20 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Events & Celebrations</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-4">Your celebration,<br><em class="text-green-500">beautifully set</em></h2>
        <p class="text-green-700/70 leading-relaxed mb-5">
          Our grounds are designed for gatherings of all kinds. From intimate baby showers to large corporate functions, we provide the space, setup, and support to bring your vision to life — customised entirely to your theme and preferences.
        </p>
        <div class="grid grid-cols-2 gap-2.5 mb-6">
          <?php
            $events = ['Weddings','Graduations','Birthday Parties','Baby Showers','Corporate Functions','Family Gatherings','Team Building','Private Dinners'];
            foreach ($events as $ev):
          ?>
            <!-- All event icons: green-100 -->
            <div class="flex items-center gap-2.5 bg-green-50 rounded-xl px-3.5 py-2.5 border border-green-500/10">
              <span class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center text-sm shrink-0">✦</span>
              <span class="text-green-800 text-[0.84rem] font-medium"><?= $ev ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <a href="contact.php"
           class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-full transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-green-500/25">
          Enquire About Your Event
        </a>
      </div>
      <!-- Photo slots -->
      <div class="space-y-3 fade-up delay-2">
        <div class="rounded-2xl overflow-hidden img-slot h-60"
             style="background-image:url('assets/DSC_0029 (5).webp')">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div class="rounded-2xl overflow-hidden img-slot h-40"
               style="background-image:url('assets/DSC_0010 (1).webp')">
          </div>
          <div class="rounded-2xl overflow-hidden img-slot h-40"
               style="background-image:url('assets/DSC_0366 (1).webp')">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Picnics -->
<section id="picnics" class="py-20 bg-green-50">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <!-- Photo -->
      <div class="rounded-2xl overflow-hidden img-slot h-80 lg:order-1 order-2 fade-up delay-2"
           style="background-image:url('assets/DSC_0270.webp')">
      </div>
      <!-- Text -->
      <div class="lg:order-2 order-1 fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Picnic Experiences</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-4">The perfect<br><em class="text-green-500">outdoor escape</em></h2>
        <p class="text-green-700/70 leading-relaxed mb-4">
          We handle the setup so you can focus entirely on the moment. Whether you're planning a romantic afternoon for two or a group gathering with friends and family, our picnic setups are designed to delight.
        </p>
        <p class="text-green-700/70 leading-relaxed mb-6">
          Each picnic is arranged in our serene gardens — think blankets, shade, fresh refreshments, and total peace.
        </p>
        <div class="flex flex-wrap gap-2 mb-6">
          <?php foreach (['Couples','Families','Friend Groups','Corporate Outings'] as $t): ?>
            <span class="bg-green-100 text-green-700 text-[0.78rem] font-medium px-3 py-1 rounded-full"><?= $t ?></span>
          <?php endforeach; ?>
        </div>
        <a href="contact.php"
           class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-full transition hover:-translate-y-0.5">
          Book a Picnic
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Games & Activities -->
<section id="games" class="py-20 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-12 fade-up">
      <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Games & Activities</p>
      <h2 class="font-serif text-green-900 text-4xl">Fun for <em class="text-green-500">everyone</em></h2>
    </div>
    <div class="grid md:grid-cols-2 gap-6">
      <!-- Indoor -->
      <div class="bg-white rounded-2xl p-7 border border-green-500/12 fade-up">
        <!-- <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl mb-4">♟️</div> -->
        <h3 class="font-display text-green-800 text-xl font-semibold mb-3">Indoor Games</h3>
        <p class="text-green-700/65 text-sm leading-relaxed mb-4">Unwind inside with games that bring people together — great for when the weather calls for a cozy afternoon.</p>
        <div class="flex flex-wrap gap-2">
          <?php foreach (['Chess','Snakes & Ladders','Board Games','Card Games'] as $g): ?>
            <span class="bg-green-50 border border-green-200 text-green-700 text-[0.78rem] font-medium px-3 py-1 rounded-full"><?= $g ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <!-- Outdoor -->
      <div class="bg-white rounded-2xl p-7 border border-green-500/12 fade-up delay-1">
        <!-- <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl mb-4">⚽</div> -->
        <h3 class="font-display text-green-800 text-xl font-semibold mb-3">Outdoor Activities</h3>
        <p class="text-green-700/65 text-sm leading-relaxed mb-4">Our spacious grounds are made for movement. Bring the whole team for structured activities or casual family play.</p>
        <div class="flex flex-wrap gap-2">
          <?php foreach (['Football','Badminton','Skipping Rope','Team Building','Family Fun Games'] as $g): ?>
            <span class="bg-green-50 border border-green-200 text-green-700 text-[0.78rem] font-medium px-3 py-1 rounded-full"><?= $g ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Children's Playground -->
<section id="playground" class="py-20 bg-green-50">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Family Friendly</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-4">Kids play,<br><em class="text-green-500">parents relax</em></h2>
        <p class="text-green-700/70 leading-relaxed mb-4">
          Lantana Living is genuinely family-friendly. Our dedicated playground areas are safe, well-maintained, and give children the freedom to explore and play independently.
        </p>
        <p class="text-green-700/70 leading-relaxed mb-6">
          While the little ones are busy, parents can settle into a coffee, enjoy a meal, or simply breathe in the garden air. Everyone's taken care of.
        </p>
        <div class="flex gap-3 flex-wrap">
          <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm font-medium px-4 py-2 rounded-full">
            <span class="w-5 h-5 bg-green-200 rounded-full flex items-center justify-center text-xs">✓</span>
            Safe play areas
          </span>
          <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm font-medium px-4 py-2 rounded-full">
            <span class="w-5 h-5 bg-green-200 rounded-full flex items-center justify-center text-xs">✓</span>
            All ages welcome
          </span>
          <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm font-medium px-4 py-2 rounded-full">
            <span class="w-5 h-5 bg-green-200 rounded-full flex items-center justify-center text-xs">✓</span>
            Visible from dining area
          </span>
        </div>
      </div>
      <div class="rounded-2xl overflow-hidden img-slot h-80 fade-up delay-2"
           style="background-image:url('assets/DSC_0031 (2).webp')">
        <div class="w-full h-full bg-green-400/20 flex items-center justify-center text-8xl text-white/30">🛝</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-14 bg-gold-500">
  <div class="max-w-3xl mx-auto px-6 text-center fade-up">
    <h2 class="font-serif text-green-900 text-3xl mb-3">Ready to make memories?</h2>
    <p class="text-green-800/65 mb-6">Get in touch to plan your event, picnic, or group outing at Lantana.</p>
    <a href="contact.php"
       class="inline-flex items-center gap-2 bg-green-900 hover:bg-green-800 text-white font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl">
      Plan Your Visit
    </a>
  </div>
</section>

<?php require 'footer.php'; ?>