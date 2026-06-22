<?php
$pageTitle  = 'About';
$activePage = 'about';
require 'header.php';
?>

<!-- Page Hero -->
<section class="relative h-72 sm:h-96 flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-about bg-green-800 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 via-green-900/50 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">About Us</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl">Our Story</h1>
  </div>
</section>

<!-- Story -->
<section class="py-20 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Who We Are</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-5">A place designed<br>for <em class="text-green-500">real moments</em></h2>
        <p class="text-green-700/75 text-[1.02rem] leading-relaxed mb-4">
          Lantana Gardens and Coffee House was born from a simple belief: that the best memories happen when people are surrounded by nature, nourished with great food, and given the space to simply be.
        </p>
        <p class="text-green-700/75 leading-relaxed mb-4">
          Nestled in Laikipia's serene highlands, our grounds offer something rare — a destination that works equally well for a quiet weekday coffee, a grand wedding celebration, or a weekend camping trip with the family.
        </p>
        <p class="text-green-700/75 leading-relaxed">
          Every corner of Lantana is intentional: the gardens are maintained to feel wild yet welcoming, the coffee house is cozy without being pretentious, and our team is here to ensure your occasion unfolds exactly as you imagined.
        </p>
      </div>
      <!-- Photo slots -->
      <div class="grid grid-cols-2 gap-3 fade-up delay-2">
        <div class="col-span-2 rounded-2xl overflow-hidden img-slot h-56"
             style="background-image:url('assets/DSC_0532 (2).webp')">
          
        </div>
        <div class="rounded-2xl overflow-hidden img-slot h-44"
             style="background-image:url('assets/DSC_0532 (2).webp')">
          
        </div>
        <div class="rounded-2xl overflow-hidden img-slot h-44"
             style="background-image:url('assets/DSC_0031 (2) (1).webp')">
          
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose -->
<section class="py-20 bg-green-50">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-12 fade-up">
      <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Why Lantana</p>
      <h2 class="font-serif text-green-900 text-4xl">Everything you need,<br><em class="text-green-500">in one place</em></h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php
        $reasons = [
          ['🌿', 'Beautiful Gardens',           'Scenic, well-maintained grounds that feel wild and welcoming at the same time.'],
          ['🛝', "Children's Playground",        'Safe dedicated play areas so families can fully relax.'],
          ['🍽️', 'Exceptional Dining',           'Breakfast, à la carte, buffet, pizza, and catering for any group size.'],
          ['☕', 'Fresh Coffee & Specialty Drinks','Kenyan single origin and specialty blends in a cozy coffee house setting.'],
          ['🎉', 'Events & Custom Setup',         'We handle décor, layout, and setup — tailored entirely to your theme.'],
          ['🧺', 'Picnic Packages',              'Fully arranged picnics for couples, families, and groups.'],
          ['♟️', 'Indoor & Outdoor Games',       'Chess, board games, football, badminton, team building activities, and more.'],
          ['🏕️', 'Camping & Overnight Stays',    'Sleep under the stars in our secure, scenic garden camping grounds.'],
          ['🌊', 'Nearby Attractions',           'Thomson Falls, Subukia Shrine, and the Subukia Viewpoint — all close by.'],
        ];
        foreach ($reasons as $i => [$emoji, $title, $desc]):
      ?>
        <div class="bg-white rounded-xl p-5 border border-green-500/10 hover:border-green-400 hover:shadow-md transition fade-up delay-<?= ($i % 3) + 1 ?>">
          <!-- All icons in this section: green-100 -->
          <!-- <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center text-xl mb-3"><?= $emoji ?></div> -->
          <h3 class="font-semibold text-green-800 text-[0.95rem] mb-1"><?= $title ?></h3>
          <p class="text-green-700/60 text-[0.83rem] leading-relaxed"><?= $desc ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Nearby Attractions -->
<section id="nearby" class="py-20 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-12 fade-up">
      <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Explore the Region</p>
      <h2 class="font-serif text-green-900 text-4xl">Nearby <em class="text-green-500">attractions</em></h2>
      <p class="text-green-700/65 mt-3 max-w-xl mx-auto">Lantana Gardens and Coffee House is the perfect basecamp for exploring some of Kenya's most beautiful highland destinations.</p>
    </div>
    <div class="grid sm:grid-cols-3 gap-6">
      <?php
        $spots = [
          ['Thomson Falls',      'Nyahururu Town',   'One of Kenya\'s most spectacular waterfalls — the Ewaso Ng\'iro river plunges into a dramatic gorge. A must-visit for nature lovers and photographers.',       'assets/images.webp'],
          ['Subukia Shrine',     '~30 min drive',    'A renowned Catholic pilgrimage destination set amid rolling green hills. The shrine draws visitors from across Kenya for prayer, reflection, and peace.',    'assets/shrine.webp'],
          ['Subukia Viewpoint', '~30 min drive',    'Stand at the edge of the Great Rift Valley and take in breathtaking panoramic views of the surrounding highland landscape.',                                   'assets/view.webp'],
        ];
        foreach ($spots as [ $name, $dist, $desc, $img]):
      ?>
        <div class="bg-white rounded-2xl overflow-hidden border border-green-500/12 hover:shadow-xl hover:-translate-y-1 transition fade-up">
          <div class="h-44 img-slot" style="background-image:url('<?= $img ?>')">
          </div>
          <div class="p-5">
            <div class="flex items-center justify-between mb-2">
              <h3 class="font-display text-green-800 font-semibold"><?= $name ?></h3>
              <span class="text-[0.68rem] font-semibold text-green-600 bg-green-50 px-2.5 py-0.5 rounded-full">📍 <?= $dist ?></span>
            </div>
            <p class="text-green-700/60 text-[0.83rem] leading-relaxed"><?= $desc ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-14 bg-gold-500">
  <div class="max-w-3xl mx-auto px-6 text-center fade-up">
    <h2 class="font-serif text-green-900 text-3xl mb-3">Come experience Lantana for yourself</h2>
    <p class="text-green-800/65 mb-6">We're open every day — drop in or book ahead.</p>
    <a href="contact.php"
       class="inline-flex items-center gap-2 bg-green-900 hover:bg-green-800 text-white font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl">
      Plan Your Visit
    </a>
  </div>
</section>

<?php require 'footer.php'; ?>