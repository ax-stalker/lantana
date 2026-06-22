<?php
$pageTitle  = 'Gallery';
$activePage = 'gallery';
require 'header.php';
?>

<!-- Hero -->
<section class="relative h-60 sm:h-80 flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-gallery bg-green-800 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 via-green-900/50 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">Gallery</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl">A Glimpse Into Lantana</h1>
  </div>
</section>

<!-- Intro -->
<section class="pt-14 pb-6 bg-cream">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <p class="text-green-700/65 max-w-xl mx-auto fade-up">
      Moments of joy, celebration, and good food from around Lantana Living. For the full collection — including event highlights and daily moments — follow us on Instagram.
    </p>
  </div>
</section>

<!-- Mosaic Grid -->
<section class="py-10 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 fade-up delay-1">
      <?php
        // [src, icon, label, span classes]
        $gallery = [
          ['assets/DSC_0028 (1).webp',    'Garden Grounds',     'sm:col-span-2 sm:row-span-2 h-60 sm:h-full'],
          ['assets/DSC_0041 (2) (1).webp',     'Coffee House',       'h-44'],
          ['assets/DSC_0676.webp',    'Event Setup',        'h-44'],
          ['assets/DSC_0270.webp',    'Picnic Setup',       'h-44'],
          ['assets/DSC_0131.webp',    'Fresh Pizza',        'h-44'],
          ['assets/DSC_0031 (2) (1).webp', 'Kids Playground',    'h-44'],
          ['assets/DSC_0026 (5).webp',    'Camping Grounds',    'sm:col-span-2 h-44'],
          ['assets/DSC_0287.webp', 'Milkshakes',         'h-44'],
          ['assets/images.webp',     'Thomson Falls',      'h-44'],
          ['assets/DSC_0113.webp',   'Family Time',         'sm:col-span-2 h-44'],
          ['assets/DSC_0589.webp',     'Indoor Games',       'h-44'],
          ['assets/DSC_0380.webp',   'Ambience',     'h-44'],
        ];
        foreach ($gallery as [$src, $label, $span]):
      ?>
        <div class="<?= $span ?> rounded-2xl overflow-hidden img-slot relative group cursor-pointer"
             style="background-image:url('<?= $src ?>')">
          <div class="absolute inset-0 bg-green-900/55 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
            <span class="text-white text-sm font-semibold tracking-widest uppercase text-center px-2"><?= $label ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Instagram CTA -->
<section class="py-16 bg-green-50">
  <div class="max-w-2xl mx-auto px-6 text-center fade-up">
    <div class="w-16 h-16 bg-gradient-to-br from-[#f09433] via-[#dc2743] to-[#bc1888] rounded-2xl flex items-center justify-center mx-auto mb-5">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1.2" fill="white" stroke="none"/></svg>
    </div>
    <h2 class="font-serif text-green-900 text-3xl mb-3">See more on Instagram</h2>
    <p class="text-green-700/65 mb-7">
      Follow <strong class="text-green-800">@lantana_living</strong> for daily photos, event highlights, behind-the-scenes moments, and updates on what's happening at the gardens.
    </p>
    <a href="https://www.instagram.com/lantana_living?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2.5 bg-gradient-to-r from-[#f09433] via-[#dc2743] to-[#bc1888] text-white font-semibold px-7 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-pink-500/30">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg>
      Follow on Instagram
    </a>
  </div>
</section>

<?php require 'footer.php'; ?>