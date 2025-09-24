<?php
if (!isset($pageTitle)) $pageTitle = 'Работни дни и почивни дни в България | rabotnidni.bg';
if (!isset($pageDescription)) $pageDescription = 'Пълен календар с работни дни, почивни дни, официални празници и идеи за отпуски в България.';
if (!isset($pageUrl)) $pageUrl = 'https://rabotnidni.bg/';
if (!isset($pageYear)) $pageYear = '';
if (!isset($canonicalUrl)) $canonicalUrl = $pageUrl;
$currentYear = date('Y');
$ogImage = 'https://rabotnidni.bg/assets/og-image.png';
?>
<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="language" content="bg">
<meta name="geo.region" content="BG">
<meta name="geo.country" content="BG">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:locale" content="bg_BG">
<meta property="og:site_name" content="rabotnidni.bg">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">

<!-- Favicon -->
<link rel="icon" type="image/png" href="/assets/favicon.png">
<link rel="apple-touch-icon" href="/assets/favicon.png">

<!-- Onest Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    fontFamily: {
      sans: ['Onest', 'system-ui', '-apple-system', 'sans-serif'],
    },
    extend: {
      colors: {
        brand: { 50:'#eef7ff', 100:'#d9edff', 200:'#bce0ff', 300:'#8ecdff', 400:'#53b1ff', 500:'#2b91ff', 600:'#0e6ff5', 700:'#0758d9', 800:'#0b49b0', 900:'#10408a', 950:'#0f2854' },
        holiday: '#10b981',
        vacation: '#f59e0b',
        easter: '#06b6d4',
        school: '#6366f1',
      }
    }
  }
}
</script>

<!-- Global Styles -->
<link rel="stylesheet" href="/css/style.css">

<!-- Analytics -->
<script src="https://cdn.kukie.io/s/9f445c3d-e43e-44fe-ab7c-a09b2ff2b13c/c.js" async></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-FXKW5TSCGL"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-FXKW5TSCGL');
</script>

<?php if (isset($jsonLd)): ?>
<script type="application/ld+json"><?php echo $jsonLd; ?></script>
<?php endif; ?>
<?php if (isset($breadcrumbLd)): ?>
<script type="application/ld+json"><?php echo $breadcrumbLd; ?></script>
<?php endif; ?>
<?php if (isset($faqLd)): ?>
<script type="application/ld+json"><?php echo $faqLd; ?></script>
<?php endif; ?>
</head>
<body class="bg-white text-gray-800 min-h-screen flex flex-col font-sans text-left">

<!-- Header -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left">
    <div class="flex items-center justify-between h-16">
      <!-- Logo -->
      <a href="/" class="flex items-center gap-2.5 group" title="rabotnidni.bg - Начало">
        <img src="/assets/favicon.png" alt="rabotnidni.bg" width="36" height="36" class="transition-transform group-hover:scale-105 flex-shrink-0 rounded-lg">
        <span class="text-xl font-bold hidden sm:inline" style="color:rgb(17,24,39)">rabotnidni.bg</span>
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex items-center gap-1.5" aria-label="Навигация по години">
        <?php for ($y = 2026; $y <= 2029; $y++): ?>
        <a href="/<?php echo (int)$y; ?>"
           class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors <?php echo ($pageYear == $y) ? 'bg-brand-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-brand-700'; ?>"
           title="Работни дни <?php echo (int)$y; ?>">
          <?php echo (int)$y; ?>
        </a>
        <?php endfor; ?>
      </nav>

      <!-- Mobile menu button -->
      <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors" aria-label="Отвори менюто" aria-expanded="false">
        <svg id="menuIconOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        <svg id="menuIconClose" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Mobile Nav -->
    <nav id="mobileMenu" class="md:hidden hidden pb-4" aria-label="Мобилна навигация">
      <div class="flex flex-col gap-1">
        <?php for ($y = 2026; $y <= 2029; $y++): ?>
        <a href="/<?php echo (int)$y; ?>"
           class="px-4 py-3 rounded-lg text-sm font-semibold transition-colors <?php echo ($pageYear == $y) ? 'bg-brand-600 text-white' : 'text-gray-600 hover:bg-gray-100'; ?>">
          Календар <?php echo (int)$y; ?>
        </a>
        <?php endfor; ?>
      </div>
    </nav>
  </div>
</header>
