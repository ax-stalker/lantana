<?php
$pageTitle  = 'Camping';
$activePage = 'camping';
require 'header.php';
?>

<!-- Hero -->
<section class="relative h-72 sm:h-[28rem] flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-camping bg-green-900 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/95 via-green-900/55 to-green-900/10"></div>
  </div>
  <!-- Stars decoration -->
  <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
    <svg class="absolute top-[12%] left-[10%] opacity-30 w-40" viewBox="0 0 180 120">
      <circle cx="20"  cy="20" r="2"   fill="#d8b670"/>
      <circle cx="70"  cy="40" r="1.4" fill="white"/>
      <circle cx="120" cy="15" r="1.8" fill="#d8b670"/>
      <circle cx="160" cy="50" r="1.4" fill="white"/>
      <circle cx="40"  cy="70" r="1.6" fill="white"/>
      <circle cx="100" cy="80" r="2"   fill="#d8b670"/>
    </svg>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">Garden Stays</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl mb-2">Camping at Lantana</h1>
    <p class="text-white/60 max-w-md text-[0.95rem]">Sleep under a canopy of stars, right in the heart of Nyahururu's serene highlands.</p>
  </div>
</section>

<!-- Intro -->
<section class="py-16 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">An Intimate Escape</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-4">
          Wake up to<br><em class="text-green-500">birdsong & mist</em>
        </h2>
        <p class="text-green-700/70 leading-relaxed mb-4">
          There's something about falling asleep to the sound of the Nyahururu highlands and waking to mist drifting over the gardens that no hotel room can replicate. Our camping grounds offer a secure, scenic setting for an overnight experience unlike any other.
        </p>
        <p class="text-green-700/70 leading-relaxed mb-6">
          Whether you're planning a romantic getaway, a family adventure, or a group trip with friends, our team takes care of the setup so you can simply arrive and unwind.
        </p>
        <div class="flex flex-wrap gap-2">
          <?php foreach (['Couples Retreats','Family Camping','School & Group Trips','Corporate Getaways'] as $t): ?>
            <span class="bg-green-100 text-green-700 text-[0.78rem] font-medium px-3 py-1 rounded-full"><?= $t ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="rounded-2xl overflow-hidden img-slot h-80 fade-up delay-2"
           style="background-image:url('assets/DSC_0028 (1).webp')">
      </div>
    </div>
  </div>
</section>

<!-- Features -->
<section class="py-20 bg-green-900 relative overflow-hidden">
  <div class="absolute inset-0 img-slot opacity-15"
       style="background-image:url('assets/images/camping-bonfire.jpg')"></div>
  <div class="absolute inset-0 bg-gradient-to-b from-green-900/40 via-green-900/85 to-green-900"></div>

  <div class="relative z-10 max-w-6xl mx-auto px-6">
    <div class="text-center mb-12 fade-up">
      <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">What's Included</p>
      <h2 class="font-serif text-white text-4xl">A complete <em class="text-gold-400">outdoor experience</em></h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php
        $features = [
          ['⛺', 'Secure Camping Grounds', 'Spacious, well-maintained sites within our fenced gardens — safe, private, and serene.'],
          ['🔥', 'Bonfire Evenings',       'Gather around the fire under the stars for storytelling, music, and roasted treats.'],
          ['🌿', 'Nature Activities',      'Morning walks, birdwatching, and guided garden tours to start your day right.'],
          ['👥', 'Group Adventures',       'Ideal for school trips, team getaways, and family reunions with a difference.'],
          ['☕', 'Morning Coffee',         'Wake up to freshly brewed Kenyan coffee, just steps from your tent.'],
          ['🍽️', 'Meals on Site',          'Breakfast, dinner, or full board options available from our kitchen.'],
          ['🚿', 'Clean Facilities',       'Access to clean washrooms and basic amenities throughout your stay.'],
          ['🌌', 'Stargazing',             'Nyahururu\'s clear highland skies make for spectacular night views.'],
        ];
        foreach ($features as $i => [$icon, $title, $desc]):
      ?>
        <!-- All camping feature icons: gold tone for consistency -->
        <div class="bg-white/5 border border-white/10 hover:bg-white/10 rounded-2xl p-5 transition fade-up delay-<?= ($i % 4) + 1 ?>">
          <!-- <div class="w-11 h-11 bg-gold-500/15 rounded-xl flex items-center justify-center text-xl mb-3"><?= $icon ?></div> -->
          <h3 class="text-gold-400 font-semibold text-[0.92rem] mb-1.5"><?= $title ?></h3>
          <p class="text-white/50 text-[0.8rem] leading-relaxed"><?= $desc ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Gallery strip -->
<section class="py-16 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-10 fade-up">
      <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">A Taste of Camping Life</p>
      <h2 class="font-serif text-green-900 text-4xl">Evenings to <em class="text-green-500">remember</em></h2>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 fade-up delay-1">
      <?php
        $shots = [
          ['assets/DSC_0033.webp', '⛺', 'Evenings'],
          ['assets/DSC_0293.webp', '🔥', 'Milkshakes'],
          ['assets/DSC_0270.webp', '🌌', 'Romantic dates'],
          ['assets/DSC_0035 (2).webp', '🌿', 'Relaxing environment'],
        ];
        foreach ($shots as [$src, $icon, $label]):
      ?>
        <div class="rounded-xl overflow-hidden img-slot h-40 relative group cursor-pointer"
             style="background-image:url('<?= $src ?>')">
          <!-- <div class="w-full h-full bg-green-700/20 flex items-center justify-center text-4xl text-white/30"><?= $icon ?></div> -->
          <div class="absolute inset-0 bg-green-900/55 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
            <span class="text-white text-xs font-semibold tracking-widest uppercase"><?= $label ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-16 bg-gold-500">
  <div class="max-w-3xl mx-auto px-6 text-center fade-up">
    <h2 class="font-serif text-green-900 text-4xl mb-3">Book your camping experience</h2>
    <p class="text-green-800/70 mb-7">Reach out to check availability and plan your stay under the Nyahururu sky.</p>
    <div class="flex flex-wrap gap-3 justify-center">
      <a href="contact.php"
         class="inline-flex items-center gap-2 bg-green-900 hover:bg-green-800 text-white font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl">
        Plan Your Stay
      </a>
      <a href="https://wa.me/254700000000" target="_blank"
         class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1fba5a] text-white font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.1.547 4.072 1.502 5.788L.057 23.99l6.305-1.654A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.876 9.876 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.106 12c0-5.454 4.44-9.894 9.894-9.894 5.455 0 9.895 4.44 9.895 9.894 0 5.454-4.44 9.894-9.895 9.894z"/></svg>
        Chat on WhatsApp
      </a>
    </div>
  </div>
</section>

<?php require 'footer.php'; ?>