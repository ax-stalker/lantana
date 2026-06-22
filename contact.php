<?php
$pageTitle  = 'Contact';
$activePage = 'contact';
require 'header.php';
?>

<!-- Hero -->
<section class="relative h-60 sm:h-80 flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-contact bg-green-800 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 via-green-900/50 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">Get in Touch</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl">Visit Lantana Living</h1>
  </div>
</section>

<!-- Contact Details -->
<section class="py-16 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-12">

      <!-- Left: details -->
      <div class="fade-up">
        <p class="text-gold-600 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-2">Reach Us</p>
        <h2 class="font-serif text-green-900 text-4xl leading-[1.18] mb-6">
          We'd love to<br><em class="text-green-500">host you</em>
        </h2>

        <div class="space-y-5 mb-8">
          <?php
            $contacts = [
              ['📍', 'Location',       'Lantana Living, Nyahururu<br>Nyandarua County, Kenya', null],
              ['📞', 'Phone',          '+254 115 124 345', 'tel:+254115124345'],
              ['💬', 'WhatsApp',       'Chat with us directly', 'https://wa.me/254115124345'],
              ['✉️', 'Email',          'lantanaliving24@gmail.com', 'mailto:hello@lantanaliving.co.ke'],
             
            ];
            foreach ($contacts as [$icon, $label, $value, $link]):
          ?>
            <div class="flex items-start gap-4">
              <!-- All contact icons: green tone for consistency -->
              <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-xl shrink-0"><?= $icon ?></div>
              <div>
                <div class="text-gold-700 text-[0.7rem] font-bold tracking-[0.12em] uppercase mb-1"><?= $label ?></div>
                <?php if ($link): ?>
                  <a href="<?= $link ?>" target="<?= str_starts_with($link, 'http') ? '_blank' : '_self' ?>" class="text-green-800 font-semibold text-[1.02rem] hover:text-gold-600 transition"><?= $value ?></a>
                <?php else: ?>
                  <div class="text-green-800 font-semibold text-[1.02rem] leading-relaxed"><?= $value ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Quick action buttons -->
        <div class="flex flex-wrap gap-3">
          <a href="https://wa.me/254115124345" target="_blank"
             class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1fba5a] text-white font-semibold px-6 py-3 rounded-full transition hover:-translate-y-0.5">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.1.547 4.072 1.502 5.788L.057 23.99l6.305-1.654A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.876 9.876 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.106 12c0-5.454 4.44-9.894 9.894-9.894 5.455 0 9.895 4.44 9.895 9.894 0 5.454-4.44 9.894-9.895 9.894z"/></svg>
            Chat on WhatsApp
          </a>
          <a href="tel:+254115124345"
             class="inline-flex items-center gap-2 border border-green-500/30 hover:border-green-500 text-green-700 hover:text-green-900 font-medium px-6 py-3 rounded-full transition">
            <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
            Call Us
          </a>
        </div>
      </div>

      <!-- Right: map -->
      <div class="fade-up delay-2">
        <div class="rounded-2xl overflow-hidden border border-green-500/12 h-full min-h-[420px] relative">
          <!--
            ── GOOGLE MAP EMBED ──
            Replace the iframe src below with your actual location embed URL from Google Maps:
            Maps → Share → Embed a map → copy the src URL into this iframe.
          -->
          <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2055991.8825093424!2d35.9362793!3d-0.549308!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x178761004325cfb7%3A0x44f2c521fd523a69!2sLantana%20Gardens%20And%20Coffee%20House%20-%20Nyahururu!5e1!3m2!1sen!2ske!4v1781512870677!5m2!1sen!2ske" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Directions note -->
<section class="py-14 bg-green-50">
  <div class="max-w-4xl mx-auto px-6 text-center fade-up">
    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl mx-auto mb-4">🧭</div>
    <h2 class="font-serif text-green-900 text-2xl mb-3">Finding us</h2>
    <p class="text-green-700/65 leading-relaxed max-w-xl mx-auto">
      Lantana Living is located in Losogwa near Nyahururu, easily accessible from the town centre and close to landmark attractions including Thomson Falls. If you need turn-by-turn directions, message us on WhatsApp and we'll guide you there.
    </p>
  </div>
</section>

<!-- CTA -->
<section class="py-16 bg-gold-500">
  <div class="max-w-3xl mx-auto px-6 text-center fade-up">
    <h2 class="font-serif text-green-900 text-4xl mb-3">We can't wait to welcome you</h2>
    <p class="text-green-800/70 mb-7">Open daily - drop in or reach out ahead of your visit.</p>
    <div class="flex flex-wrap gap-3 justify-center">
      <a href="https://wa.me/254115124345" target="_blank"
         class="inline-flex items-center gap-2 bg-green-900 hover:bg-green-800 text-white font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5 hover:shadow-xl">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.1.547 4.072 1.502 5.788L.057 23.99l6.305-1.654A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.876 9.876 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.106 12c0-5.454 4.44-9.894 9.894-9.894 5.455 0 9.895 4.44 9.895 9.894 0 5.454-4.44 9.894-9.895 9.894z"/></svg>
        Chat on WhatsApp
      </a>
      <a href="mailto:lantanaliving24@gmail.com"
         class="inline-flex items-center gap-2 border border-green-900/30 hover:border-green-900 text-green-900 font-semibold px-8 py-3.5 rounded-full transition hover:-translate-y-0.5">
        Send an Email
      </a>
    </div>
  </div>
</section>

<?php require 'footer.php'; ?>