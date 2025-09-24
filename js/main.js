// Mobile menu toggle
(function() {
  var btn = document.getElementById('mobileMenuBtn');
  var menu = document.getElementById('mobileMenu');
  var iconOpen = document.getElementById('menuIconOpen');
  var iconClose = document.getElementById('menuIconClose');

  if (btn && menu) {
    btn.addEventListener('click', function() {
      var isOpen = !menu.classList.contains('hidden');
      menu.classList.toggle('hidden');
      iconOpen.classList.toggle('hidden');
      iconClose.classList.toggle('hidden');
      btn.setAttribute('aria-expanded', !isOpen);
    });
  }
})();

// Copy page URL
function copyPageUrl() {
  var url = window.location.href;
  var btn = document.getElementById('copyLinkBtn');
  var text = document.getElementById('copyLinkText');

  if (navigator.clipboard) {
    navigator.clipboard.writeText(url).then(function() {
      text.textContent = 'Копирано!';
      btn.classList.remove('bg-gray-600', 'hover:bg-gray-700');
      btn.classList.add('bg-green-600', 'hover:bg-green-700');
      setTimeout(function() {
        text.textContent = 'Копирай линк';
        btn.classList.remove('bg-green-600', 'hover:bg-green-700');
        btn.classList.add('bg-gray-600', 'hover:bg-gray-700');
      }, 2000);
    });
  } else {
    // Fallback
    var input = document.createElement('input');
    input.value = url;
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);
    text.textContent = 'Копирано!';
    setTimeout(function() { text.textContent = 'Копирай линк'; }, 2000);
  }
}
