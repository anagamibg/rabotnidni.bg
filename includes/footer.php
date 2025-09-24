<!-- Social Share -->
<section class="bg-white border-t border-b border-gray-200 py-10 mt-14">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-lg font-bold text-gray-800 mb-5">Сподели с приятели и колеги</h2>
    <div class="flex items-center justify-center gap-3 flex-wrap">
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($pageUrl); ?>"
         target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1877F2] text-white rounded-lg text-sm font-semibold hover:bg-[#166fe5] transition-colors"
         title="Сподели във Facebook">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        Facebook
      </a>
      <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($pageUrl); ?>&amp;text=<?php echo urlencode($pageTitle); ?>"
         target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-5 py-2.5 bg-black text-white rounded-lg text-sm font-semibold hover:bg-gray-800 transition-colors"
         title="Сподели в X (Twitter)">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        X
      </a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($pageUrl); ?>"
         target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0A66C2] text-white rounded-lg text-sm font-semibold hover:bg-[#004182] transition-colors"
         title="Сподели в LinkedIn">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        LinkedIn
      </a>
      <button onclick="copyPageUrl()" id="copyLinkBtn"
              class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-600 text-white rounded-lg text-sm font-semibold hover:bg-gray-700 transition-colors"
              title="Копирай линка">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
        <span id="copyLinkText">Копирай линк</span>
      </button>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 mt-auto">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left py-12 sm:py-14">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
      <!-- About -->
      <div>
        <a href="/" class="inline-flex items-center gap-2.5 mb-4">
          <img src="/assets/favicon.png" alt="rabotnidni.bg" width="28" height="28" class="rounded-lg">
          <span class="text-lg font-bold text-white">rabotnidni.bg</span>
        </a>
        <p class="text-sm leading-relaxed">Пълна информация за работните дни, почивните дни и официалните празници в България. Календари с идеи за отпуски и удължени почивки.</p>
      </div>

      <!-- Navigation -->
      <div>
        <h3 class="text-white font-semibold mb-4">Календари</h3>
        <ul class="space-y-2.5 text-sm">
          <?php for ($y = 2026; $y <= 2029; $y++): ?>
          <li><a href="/<?php echo (int)$y; ?>" class="hover:text-white transition-colors">Работни дни <?php echo (int)$y; ?></a></li>
          <?php endfor; ?>
        </ul>
      </div>

      <!-- Info -->
      <div>
        <h3 class="text-white font-semibold mb-4">Информация</h3>
        <p class="text-sm leading-relaxed mb-4">Данните за официалните празници и почивни дни са съгласно Кодекса на труда на Република България (чл. 154).</p>
        <p class="text-sm leading-relaxed">Календарите включват и идеи как да оптимизирате отпуските си за максимална почивка.</p>
      </div>
    </div>

  </div>

  <!-- Anagami Footer -->
  <div class="border-t border-gray-800">
    <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
        <div class="flex flex-col items-start gap-3">
          <p class="text-gray-400">Създадено от <a href="https://www.anagami.bg/en/" target="_blank" rel="noopener noreferrer" class="text-white font-semibold hover:text-brand-400 transition-colors">Anagami Digital Accounting</a></p>
          <p class="text-gray-500">&copy; <?php echo date('Y'); ?> rabotnidni.bg</p>
          <p class="text-gray-400 flex items-center gap-2">
            <a href="https://www.facebook.com/anagami.bg" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Facebook</a>
            <span class="text-gray-600">|</span>
            <a href="https://www.linkedin.com/company/anagami-bg/" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">LinkedIn</a>
            <span class="text-gray-600">|</span>
            <a href="https://www.instagram.com/anagami_bg/" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Instagram</a>
          </p>
        </div>
        <div class="flex flex-col items-start md:items-end gap-3 text-left md:text-right">
          <p class="text-gray-500">Anagami е запазена марка на АААкаунтинг Плюс ЕООД, ЕИК: 204467213<br>гр. София 1000, бул. Цар Освободител 14, Landmark Centre</p>
          <p class="text-gray-400 flex items-center gap-2">
            <a href="https://www.anagami.bg/kontakti/" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Контакти</a>
            <span class="text-gray-600">|</span>
            <a href="/privacy-policy" class="hover:text-white transition-colors">Защита на личните данни</a>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Network Bar -->
  <div class="bg-gray-950 border-t border-gray-800">
    <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-center gap-x-6 gap-y-1 text-xs">
      <a href="https://e-fakturi.bg" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white transition-colors">e-fakturi.bg</a>
      <a href="https://e-pdf.bg" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white transition-colors">e-pdf.bg</a>
      <a href="https://e-kalkulator.bg" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white transition-colors">e-kalkulator.bg</a>
      <a href="https://e-dokumenti.bg" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white transition-colors">e-dokumenti.bg</a>
      <a href="https://generatorzaparoli.bg" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-white transition-colors">generatorzaparoli.bg</a>
      <a href="https://rabotnidni.bg" class="text-gray-500 hover:text-white transition-colors">rabotnidni.bg</a>
    </div>
  </div>
</footer>

<script src="/js/main.js"></script>
</body>
</html>
