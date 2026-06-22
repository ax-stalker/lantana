<?php
$pageTitle  = 'Menu';
$activePage = 'menu';
require 'header.php';
?>

<!-- Hero -->
<section class="relative h-52 sm:h-72 flex items-end overflow-hidden">
  <div class="absolute inset-0 hero-food bg-amber-900 bg-cover bg-center">
    <div class="absolute inset-0 bg-gradient-to-t from-green-900/92 via-green-900/55 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-6xl mx-auto px-6 pb-8 fade-up">
    <p class="text-gold-400 text-[0.72rem] font-bold tracking-[0.16em] uppercase mb-1">Lantana Living</p>
    <h1 class="font-serif text-white text-4xl sm:text-5xl">Our Menu</h1>
  </div>
</section>

<!-- Filter Pills -->
<div class="sticky top-16 z-40 bg-white/95 backdrop-blur border-b border-green-500/10 shadow-sm">
  <div class="max-w-6xl mx-auto px-6 py-3 overflow-x-auto">
    <div class="flex gap-2 whitespace-nowrap" id="filter-pills">
      <?php
        $categories = [
          ['all',        '🍽️', 'All Items'],
          ['coffee',     '☕', 'Coffee'],
          ['breakfast',  '🌅', 'Breakfast'],
          ['mains',      '🥘', 'Mains'],
          ['pizza',      '🍕', 'Pizza'],
          ['milkshakes', '🥤', 'Milkshakes & Drinks'],
          ['buffet',     '🥗', 'Buffet & Catering'],
        ];
        foreach ($categories as [$key, $icon, $label]):
      ?>
        <button
          data-filter="<?= $key ?>"
          class="filter-pill inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[0.8rem] font-semibold border transition
                 <?= $key === 'all' ? 'bg-green-500 text-white border-green-500' : 'bg-white text-green-700 border-green-200 hover:border-green-400' ?>">
          <?= $icon ?> <?= $label ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Menu Items Grid -->
<section class="py-14 bg-cream">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4" id="menu-grid">

      <?php
        // ── MENU DATA ──────────────────────────────────────────────
        // Each item: [category, icon, name, desc, price_note]
        // Price notes are placeholders — update with real prices
        $items = [
          // COFFEE
          ['coffee', '☕', 'Freshly Brewed Kenyan Coffee', 'Single origin from Kenya\'s finest highlands — full bodied, rich and smooth.',              'Ksh. —'],
          ['coffee', '☕', 'Espresso',                     'A concentrated shot of pure Arabica — intense, bold, and beautifully balanced.',             'Ksh. —'],
          ['coffee', '☕', 'Cappuccino',                   'Equal parts espresso, steamed milk, and velvety foam — a timeless classic.',                 'Ksh. —'],
          ['coffee', '☕', 'Latte',                        'Smooth espresso with generous steamed milk and a delicate layer of foam.',                   'Ksh. —'],
          ['coffee', '☕', 'Americano',                    'Espresso diluted with hot water — clean, bold, and perfect with or without milk.',            'Ksh. —'],
          ['coffee', '☕', 'Mocha',                        'Espresso, chocolate, and steamed milk — indulgent and perfectly balanced.',                  'Ksh. —'],
          ['coffee', '☕', 'Macchiato',                    'Espresso "stained" with a touch of foamed milk — small, bold, and beautiful.',               'Ksh. —'],
          ['coffee', '☕', 'Specialty Blend',              'Ask our barista about today\'s house specialty — seasonal and crafted with care.',            'Ksh. —'],

          // BREAKFAST
          ['breakfast', '🌅', 'Full Breakfast Plate',      'Eggs your way, toast, sausage, tomatoes, and a beverage of your choice.',                    'Ksh. —'],
          ['breakfast', '🥚', 'Egg Dishes',                'Scrambled, fried, poached, or omelette — made fresh to your preference.',                   'Ksh. —'],
          ['breakfast', '🥞', 'Pancakes & Waffles',        'Light, fluffy, served with fruit, syrup, or cream.',                                         'Ksh. —'],
          ['breakfast', '🥑', 'Avocado on Toast',          'Thick-cut toast with seasoned avocado — simple, wholesome, and satisfying.',                 'Ksh. —'],
          ['breakfast', '🫖', 'Tea & Pastries',            'Kenyan tea with a selection of freshly baked pastries.',                                     'Ksh. —'],

          // MAINS
          ['mains', '🍗', 'Grilled Chicken',               'Juicy, well-seasoned grilled chicken served with sides of your choice.',                     'Ksh. —'],
          ['mains', '🥩', 'Nyama Choma',                   'Kenyan classic — slow-roasted meat served with kachumbari and ugali.',                       'Ksh. —'],
          ['mains', '🍚', 'Rice & Stew',                   'Slow-cooked stew over steamed rice — hearty, filling, and full of flavour.',                 'Ksh. —'],
          ['mains', '🥗', 'Garden Salad',                  'Fresh vegetables tossed with a house dressing — light and crisp.',                           'Ksh. —'],
          ['mains', '🌮', 'Wraps & Sandwiches',            'Freshly made wraps and sandwiches — great for a quick lunch.',                              'Ksh. —'],
          ['mains', '🥘', 'Daily Special',                 'Ask your server — our chefs prepare a fresh special each day using seasonal ingredients.',   'Ksh. —'],

          // PIZZA
          ['pizza', '🍕', 'Margherita',                    'Classic tomato base, fresh mozzarella, and basil — simple and perfect.',                    'Ksh. —'],
          ['pizza', '🍕', 'BBQ Chicken',                   'Smoky BBQ sauce, tender chicken, red onion, and melted cheese.',                            'Ksh. —'],
          ['pizza', '🍕', 'Vegetarian',                    'A colourful selection of fresh vegetables on a rich tomato base.',                           'Ksh. —'],
          ['pizza', '🍕', 'Pepperoni',                     'Generous pepperoni slices, mozzarella, and tomato — a crowd favourite.',                    'Ksh. —'],
          ['pizza', '🍕', 'Meat Feast',                    'Chicken, beef, and pepperoni piled high on a rich tomato and cheese base.',                 'Ksh. —'],
          ['pizza', '🍕', 'Custom Build',                  'Choose your own base, sauce, and toppings — your pizza, your way.',                         'Ksh. —'],

          // MILKSHAKES & DRINKS
          ['milkshakes', '🥤', 'Chocolate Milkshake',      'Rich, creamy, and deeply satisfying. Made fresh to order.',                                  'Ksh. —'],
          ['milkshakes', '🍓', 'Strawberry Milkshake',     'Sweet, fruity, and perfectly thick. A timeless favourite.',                                  'Ksh. —'],
          ['milkshakes', '🍌', 'Banana Milkshake',         'Smooth, naturally sweet, and filling.',                                                     'Ksh. —'],
          ['milkshakes', '🍊', 'Fresh Juice',              'Freshly squeezed seasonal fruits — pure and natural.',                                      'Ksh. —'],
          ['milkshakes', '🥭', 'Smoothie',                 'Blended fresh fruit with your choice of base — milk, yogurt, or coconut.',                  'Ksh. —'],
          ['milkshakes', '🍹', 'Mocktail',                 'Creative alcohol-free cocktail-style drinks. Ask for today\'s special.',                    'Ksh. —'],
          ['milkshakes', '🥤', 'Soft Drinks',              'Full range of sodas and cold beverages.',                                                   'Ksh. —'],
          ['milkshakes', '🫖', 'Hot Chocolate',            'Rich, velvety, and warming — perfect on a cool Nyahururu evening.',                         'Ksh. —'],

          // BUFFET
          ['buffet', '🥗', 'Breakfast Buffet',             'A full spread of morning dishes — perfect for groups and events.',                          'Per person'],
          ['buffet', '🥘', 'Lunch Buffet',                 'Rotating selection of mains, sides, and salads. Great for corporate events.',               'Per person'],
          ['buffet', '🍽️', 'Event Catering Package',       'Full catering for your event at Lantana — menu planning, setup, and service included.',   'Quote basis'],
          ['buffet', '💼', 'Corporate Lunch Package',      'Professional catering tailored for business meetings and functions.',                       'Quote basis'],
          ['buffet', '👨‍👩‍👧', 'Family Meal Package',          'Generous portions designed to feed the whole family — great value.',                     'Ksh. —'],
        ];
      ?>

      <?php foreach ($items as [$cat, $icon, $name, $desc, $price]): ?>
        <div class="menu-item bg-white rounded-2xl p-5 border border-green-500/10 hover:border-gold-400 hover:shadow-md transition"
             data-category="<?= $cat ?>">
          <div class="flex items-start justify-between mb-3">
            <!-- All menu icons: amber/gold consistent within the filtered view -->
            <div class="w-11 h-11 bg-amber-50 border border-amber-100 rounded-xl flex items-center justify-center text-xl shrink-0"><?= $icon ?></div>
            <span class="text-gold-700 text-[0.78rem] font-bold bg-gold-100 px-2.5 py-0.5 rounded-full"><?= $price ?></span>
          </div>
          <h3 class="font-semibold text-green-800 text-[0.92rem] mb-1"><?= $name ?></h3>
          <p class="text-green-700/58 text-[0.8rem] leading-relaxed"><?= $desc ?></p>
        </div>
      <?php endforeach; ?>

    </div>

    <!-- Empty state -->
    <div id="no-results" class="hidden text-center py-20">
      <div class="text-5xl mb-4">🍽️</div>
      <p class="text-green-700/60 text-lg">No items in this category yet.</p>
    </div>

    <!-- Pricing note -->
    <div class="mt-10 bg-amber-50 border border-amber-200 rounded-2xl p-5 text-center fade-up">
      <p class="text-green-800/70 text-[0.85rem]">
        💡 <strong>Prices coming soon.</strong> For current pricing or to place a group/event order, please
        <a href="contact.php" class="text-green-600 font-semibold hover:text-gold-600 underline">contact us</a> or
        <a href="https://wa.me/254700000000" class="text-green-600 font-semibold hover:text-gold-600 underline">chat on WhatsApp</a>.
      </p>
    </div>
  </div>
</section>

<script>
  const pills = document.querySelectorAll('.filter-pill');
  const items = document.querySelectorAll('.menu-item');
  const noResults = document.getElementById('no-results');

  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      const filter = pill.dataset.filter;

      // Update pill styles
      pills.forEach(p => {
        p.classList.remove('bg-green-500','text-white','border-green-500');
        p.classList.add('bg-white','text-green-700','border-green-200');
      });
      pill.classList.add('bg-green-500','text-white','border-green-500');
      pill.classList.remove('bg-white','text-green-700','border-green-200');

      // Filter items
      let visible = 0;
      items.forEach(item => {
        const match = filter === 'all' || item.dataset.category === filter;
        item.style.display = match ? '' : 'none';
        if (match) visible++;
      });

      noResults.classList.toggle('hidden', visible > 0);
    });
  });
</script>

<?php require 'footer.php'; ?>