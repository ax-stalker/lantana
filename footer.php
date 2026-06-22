<?php // footer.php — included at the bottom of every page ?>

</div><!-- end .relative.z-10.pt-16 opened in header.php -->

<footer class="relative z-10 bg-green-900 text-white/70 mt-0">
  <div class="max-w-6xl mx-auto px-6 pt-14 pb-6">

    <!-- Top grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

      <!-- Brand -->
      <div class="lg:col-span-1">
        <div class="flex items-center gap-2.5 mb-3">
          <svg width="30" height="30" viewBox="0 0 36 36" fill="none">
            <path d="M18 3C18 3 6 14 6 22C6 29.2 11.4 34 18 34C24.6 34 30 29.2 30 22C30 14 18 3 18 3Z" fill="#d8b670"/>
            <path d="M18 12C18 12 11 18 11 23C11 27 14.1 30 18 30C21.9 30 25 27 25 23C25 18 18 12 18 12Z" fill="#064d35"/>
            <path d="M18 14L18 28" stroke="#d8b670" stroke-width="1.3" stroke-linecap="round" opacity="0.75"/>
          </svg>
          <div>
            <div class="font-display text-white text-lg leading-none">Lantana gardens and coffee house</div>
            <div class="text-gold-500 text-[0.6rem] tracking-[0.15em] uppercase mt-0.5">Events · Gardens · Stays</div>
          </div>
        </div>
        <p class="text-[0.83rem] leading-relaxed text-white/50 mb-4">
          A serene garden retreat in Logowa near Nyahururu — where great food, nature, family fun, and memorable experiences come together.
        </p>
        <!-- Social icons -->
        <div class="flex gap-2">
          <a href="#" class="w-9 h-9 rounded-lg bg-white/8 hover:bg-gold-500/20 flex items-center justify-center transition text-base" title="Instagram" aria-label="Instagram">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="2" width="20" height="20" rx="5"/>
              <circle cx="12" cy="12" r="5"/>
              <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/>
            </svg>
          </a>
          <a href="#" class="w-9 h-9 rounded-lg bg-white/8 hover:bg-gold-500/20 flex items-center justify-center transition text-base" title="Facebook" aria-label="Facebook">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
              <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
            </svg>
          </a>
          <a href="https://wa.me/254700000000" target="_blank" class="w-9 h-9 rounded-lg bg-white/8 hover:bg-[#25D366]/20 flex items-center justify-center transition" title="WhatsApp" aria-label="WhatsApp">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              <path d="M12 0C5.373 0 0 5.373 0 12c0 2.1.547 4.072 1.502 5.788L.057 23.99l6.305-1.654A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.876 9.876 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.106 12c0-5.454 4.44-9.894 9.894-9.894 5.455 0 9.895 4.44 9.895 9.894 0 5.454-4.44 9.894-9.895 9.894z"/>
            </svg>
          </a>
        </div>
      </div>

      <!-- Explore -->
      <div>
        <h4 class="text-gold-500 text-[0.72rem] font-bold tracking-[0.14em] uppercase mb-4">Explore</h4>
        <ul class="space-y-2.5">
          <?php
            $links = [
              ['index.php',       'Home'],
              ['about.php',       'About Us'],
              ['experiences.php', 'Experiences'],
              ['food.php',        'Food & Drinks'],
              ['camping.php',     'Camping'],
              ['gallery.php',     'Gallery'],
              ['contact.php',     'Contact'],
            ];
            foreach ($links as [$href, $label]):
          ?>
            <li><a href="<?= $href ?>" class="text-[0.83rem] text-white/55 hover:text-gold-400 transition"><?= $label ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Experiences -->
      <div>
        <h4 class="text-gold-500 text-[0.72rem] font-bold tracking-[0.14em] uppercase mb-4">Experiences</h4>
        <ul class="space-y-2.5">
          <li><a href="experiences.php#events"     class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">Events & Celebrations</a></li>
          <li><a href="experiences.php#picnics"    class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">Picnic Packages</a></li>
          <li><a href="experiences.php#games"      class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">Games & Activities</a></li>
          <li><a href="experiences.php#playground" class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">Children's Playground</a></li>
          <li><a href="camping.php"                class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">Camping & Stays</a></li>
          <li><a href="experiences.php#nearby"     class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">Nearby Attractions</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="text-gold-500 text-[0.72rem] font-bold tracking-[0.14em] uppercase mb-4">Find Us</h4>
        <ul class="space-y-3.5">
          <li class="flex gap-2.5 items-start">
            <span class="mt-0.5 text-green-400 shrink-0">
              <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
            </span>
            <span class="text-[0.83rem] text-white/55 leading-relaxed">Losogwa, near Nyahururu, Kenya</span>
          </li>
          <li class="flex gap-2.5 items-center">
            <span class="text-green-400 shrink-0">
              <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
            </span>
            <a href="tel:+254700000000" class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">+254115124345</a>
          </li>
          <li class="flex gap-2.5 items-center">
            <span class="text-green-400 shrink-0">
              <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
            </span>
            <a href="mailto:lantanaliving24@gmail.com" class="text-[0.83rem] text-white/55 hover:text-gold-400 transition">lantanaliving24@gmail.com</a>
          </li>
          <li class="flex gap-2.5 items-center">
            <span class="text-green-400 shrink-0">
              <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
            </span>
            <span class="text-[0.83rem] text-white/55">Daily · 7:00 AM – 9:00 PM</span>
          </li>
        </ul>
        <a href="https://wa.me/254115124345" target="_blank"
           class="mt-5 inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1fba5a] text-white text-[0.82rem] font-semibold px-4 py-2 rounded-full transition hover:-translate-y-px">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.1.547 4.072 1.502 5.788L.057 23.99l6.305-1.654A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.876 9.876 0 01-5.031-1.378l-.361-.214-3.741.981.998-3.648-.235-.374A9.86 9.86 0 012.106 12c0-5.454 4.44-9.894 9.894-9.894 5.455 0 9.895 4.44 9.895 9.894 0 5.454-4.44 9.894-9.895 9.894z"/></svg>
          Chat on WhatsApp
        </a>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="border-t border-white/10 pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[0.76rem] text-white/30">
      <span>&copy; <?= date('Y') ?> Lantana Gardens and coffee house, Nyahururu. All rights reserved.</span>
      
    </div>
  </div>
</footer>

<!-- ░░ GLOBAL JS ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ -->
<script>
  // Fade-in on scroll
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in'); });
  }, { threshold: 0.1 });
  document.querySelectorAll('.fade-up').forEach(el => io.observe(el));

  // Mobile menu toggle
  const toggle  = document.getElementById('menu-toggle');
  const menu    = document.getElementById('mobile-menu');
  const iconO   = document.getElementById('icon-open');
  const iconC   = document.getElementById('icon-close');
  toggle?.addEventListener('click', () => {
    menu.classList.toggle('open');
    iconO.classList.toggle('hidden');
    iconC.classList.toggle('hidden');
  });
</script>
</body>
</html>