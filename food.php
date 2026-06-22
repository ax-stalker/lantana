<?php
$pageTitle  = 'Food & Drinks';
$activePage = 'food';
require 'header.php';
?>

<!-- Hero -->
<section class="relative h-72 sm:h-96 flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-food bg-amber-900 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/92 via-green-900/50 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">Coffee House & Restaurant</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl">Food & Drinks</h1>
  </div>
</section>

<!-- Intro -->
<section class="py-16 bg-cream">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <div class="max-w-2xl mx-auto fade-up">
      <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Made with Care</p>
      <h2 class="font-serif text-green-900 text-4xl mb-4">Food that feels <em class="text-green-500">like home</em></h2>
      <p class="text-green-700/70 leading-relaxed">
        From the first sip of freshly brewed Kenyan coffee to a long family lunch — every meal at Lantana is prepared with quality ingredients and served with warmth. Whether you're here for a quick coffee, a full meal, or catering for a hundred guests, we've got you covered.
      </p>
    </div>
  </div>
</section>

<!-- Coffee House feature -->
<section class="py-16 bg-green-50">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">The Coffee House</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-4">Your favourite<br><em class="text-green-500">cup, perfected</em></h2>
        <p class="text-green-700/70 leading-relaxed mb-5">
          Our coffee house is a cozy, unhurried space — perfect for morning meetings, catch-ups with friends, or simply finding a quiet corner to think. We serve freshly brewed Kenyan single origin alongside a full range of espresso classics and specialty blends.
        </p>
        <!-- All icons in this section: amber/gold tones -->
        <div class="grid grid-cols-2 gap-2.5">
          <?php
            $coffees = [
              ['☕','Kenyan Single Origin'],['☕','Espresso'],['☕','Cappuccino'],
              ['☕','Latte'],['☕','Americano'],['☕','Mocha'],
              ['☕','Macchiato'],['☕','Specialty Blends'],
            ];
            foreach ($coffees as [$icon, $name]):
          ?>
            <div class="flex items-center gap-2.5 bg-amber-50 rounded-xl px-3 py-2.5 border border-amber-200/60">
              <span class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center text-sm shrink-0"><?= $icon ?></span>
              <span class="text-green-800 text-[0.83rem] font-medium"><?= $name ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="space-y-3 fade-up delay-2">
        <div class="rounded-2xl overflow-hidden img-slot h-64"
             style="background-image:url('assets/DSC_0395.webp')">
        </div>
        <div class="rounded-2xl overflow-hidden img-slot h-40"
             style="background-image:url('assets/DSC_0066 (2).webp')">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Dining -->
<section class="py-16 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <!-- Photo -->
      <div class="space-y-3 fade-up lg:order-1 order-2">
        <div class="rounded-2xl overflow-hidden img-slot h-64"
             style="background-image:url('assets/DSC_0678.webp')">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div class="rounded-2xl overflow-hidden img-slot h-40"
               style="background-image:url('assets/DSC_0279 (1).webp')">
          </div>
          <div class="rounded-2xl overflow-hidden img-slot h-40"
               style="background-image:url('assets/DSC_0270.webp')">
          </div>
        </div>
      </div>
      <!-- Text -->
      <div class="lg:order-2 order-1 fade-up delay-2">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Dining</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-4">A menu for<br><em class="text-green-500">every occasion</em></h2>
        <p class="text-green-700/70 leading-relaxed mb-5">
          Our kitchen serves individuals, families, and large groups alike. Whether you're after a light breakfast before a hike to Thomson Falls or a full buffet for your corporate lunch, we prepare everything fresh.
        </p>
        <div class="space-y-2.5 mb-6">
          <?php
            $dining = [
              ['✦', 'Breakfast Options',      'Start your morning right with a full spread.'],
              ['✦', 'À la Carte Meals',       'Order exactly what you want, made fresh.'],
              ['✦', 'Buffet Service',          'Perfect for groups, events, and celebrations.'],
              ['✦', 'Corporate Lunches',       'Professional catering for business occasions.'],
              ['✦', 'Family Meals',             'Portions and menus designed for the whole family.'],
              ['✦', 'Special Event Catering', 'Full catering packages for your event at Lantana.'],
            ];
            foreach ($dining as [$icon, $title, $desc]):
          ?>
            <div class="flex gap-3 items-start">
              <!-- Dining icons: amber tone -->
              <span class="w-9 h-9 bg-amber-50 border border-green-500/10 rounded-xl flex items-center justify-center text-base shrink-0"><?= $icon ?></span>
              <div>
                <div class="text-green-800 font-semibold text-[0.88rem]"><?= $title ?></div>
                <div class="text-green-700/55 text-[0.8rem]"><?= $desc ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Pizza Feature -->
<section class="py-16 bg-green-900 relative overflow-hidden">
  <div class="absolute inset-0 img-slot opacity-20"
       style="background-image:url('assets/images/pizza-bg.jpg')"></div>
  <div class="absolute inset-0 bg-gradient-to-r from-green-900/95 via-green-900/80 to-green-900/60"></div>
  <div class="relative z-10 max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <div class="fade-up">
        <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Freshly Made</p>
        <h2 class="font-serif text-white text-4xl leading-[1.18] mb-4">
          Pizza made the<br><em class="text-gold-400">right way</em>
        </h2>
        <p class="text-white/65 leading-relaxed mb-6">
          Hand-crafted with quality local ingredients and baked fresh to order. Our pizzas are perfect for sharing — whether it's a family meal, a group event, or just you treating yourself on a quiet afternoon.
        </p>
        <a href="contact.php"
           class="inline-flex items-center gap-2 bg-gold-500 hover:bg-gold-600 text-green-900 font-semibold px-6 py-3 rounded-full transition hover:-translate-y-0.5">
          Make an order
        </a>
      </div>
      <div class="rounded-2xl overflow-hidden img-slot h-72 fade-up delay-2"
           style="background-image:url('assets/DSC_0131.webp')">
      </div>
    </div>
  </div>
</section>

<!-- Drinks / Milkshakes -->
<section class="py-16 bg-green-50">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-10 fade-up">
      <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Drinks & Refreshments</p>
      <h2 class="font-serif text-green-900 text-4xl">Something for <em class="text-green-500">every thirst</em></h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php
        $drinks = [
          ['🥤', 'Signature Milkshakes',  'Rich, creamy, and made to delight — our milkshakes are a guest favourite. Ask about seasonal flavours.'],
          ['🍊', 'Fresh Juices',          'Freshly squeezed and blended from seasonal fruits — pure, natural refreshment.'],
          ['🥭', 'Smoothies',             'Wholesome, filling, and delicious. A great start to the day or a midday boost.'],
          ['🍹', 'Mocktails',             'Creative, alcohol-free cocktail-style drinks that look and taste spectacular.'],
          ['🥤', 'Soft Drinks',           'A full range of sodas and cold drinks to pair with your meal.'],
          ['🫖', 'Hot Beverages',         'Tea, hot chocolate, and other warming drinks alongside our coffee selection.'],
        ];
        foreach ($drinks as $i => [, $title, $desc]):
      ?>
        <div class="bg-white rounded-2xl p-5 border border-amber-200/50 hover:border-amber-400 hover:shadow-md transition fade-up delay-<?= ($i % 3) + 1 ?>">
          <!-- Drinks icons: amber tone consistent across this section -->
          <!-- <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center text-xl mb-3 border border-amber-100"><?= $icon ?></div> -->
          <h3 class="font-semibold text-green-800 text-[0.95rem] mb-1.5"><?= $title ?></h3>
          <p class="text-green-700/60 text-[0.82rem] leading-relaxed"><?= $desc ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-10 text-center fade-up">
      <a href="contact.php"
         class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-green-500/25">
        Make an order
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M8 4l3 3-3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </div>
  </div>
</section>

<?php require 'footer.php'; ?>