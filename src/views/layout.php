<?php
/** @var string $content @var string $title @var string $active @var ?array $user @var int $otherLists @var bool $hasGifts @var array $flashes */
$current = static fn(string $key): string => $active === $key ? ' aria-current="page"' : '';

// Menüpunkte: [Ziel, aktiv-Schlüssel, Text oben, Text Tableiste, Icon]. Nur, was es gerade gibt.
$nav = [];
if ($user) {
    if ($user['can_wish']) {
        $nav[] = ['/', 'home', 'Meine Liste', 'Meine Liste', 'list'];
        if ($otherLists > 0) {
            $nav[] = ['/listen', 'people', 'Andere Listen', 'Andere', 'users'];
        }
    } elseif ($otherLists === 1) {
        $nav[] = ['/', 'people', 'Wunschliste', 'Wunschliste', 'list'];
    } else {
        $nav[] = ['/', 'people', 'Wunschlisten', 'Wunschlisten', 'users'];
    }
    if ($otherLists > 0 || $hasGifts) {
        $nav[] = ['/schenken', 'gifts', 'Was ich schenke', 'Ich schenke', 'gift'];
    }
}
$tabbar = count($nav) > 1;
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" content="#f3ede8" media="(prefers-color-scheme: light)" data-color="#f3ede8" data-light="#f3ede8" data-dark="#161412">
<meta name="theme-color" content="#161412" media="(prefers-color-scheme: dark)" data-color="#161412" data-light="#f3ede8" data-dark="#161412">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · Wunschliste</title>
<?php $description = 'Wunschliste für Familie und Freunde: Wünsche sammeln und Geschenke heimlich absprechen, ohne dass der Beschenkte etwas merkt.'; ?>
<meta name="description" content="<?= e($description) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Wunschliste">
<meta property="og:locale" content="de_DE">
<meta property="og:title" content="<?= e($title) ?> · Wunschliste">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:image" content="<?= e(absolute_url('/assets/og.png')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Geschenk-Symbol und der Schriftzug Wunschliste auf dunklem Grund">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= e(asset('favicon.svg')) ?>" type="image/svg+xml">
<script src="<?= e(asset('theme.js')) ?>"></script>
<link rel="stylesheet" href="<?= e(asset('app.css')) ?>">
<script src="<?= e(asset('app.js')) ?>" defer></script>
</head>
<body class="<?= $tabbar ? 'has-tabbar' : 'no-tabbar' ?>">
<a class="skip" href="#main">Zum Inhalt springen</a>
<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="<?= e(base_path()) ?>/"><?= icon('gift', 'brand-mark') ?><span>Wunschliste</span></a>
    <?php // Ohne JS bleibt der Knopf versteckt, die Seite folgt dann einfach dem System. ?>
    <button type="button" class="btn-icon theme-toggle" data-theme-toggle hidden title="Darstellung: Automatisch" aria-label="Darstellung: Automatisch"><?= icon('theme-auto') ?></button>
    <?php if ($user): ?>
      <?php if ($tabbar): ?>
        <nav class="mainnav" aria-label="Hauptmenü">
          <?php foreach ($nav as [$path, $key, $label]): ?>
            <a href="<?= e(url($path)) ?>"<?= $current($key) ?>><?= e($label) ?></a>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>
      <form class="account" method="post" action="<?= e(base_path()) ?>/abmelden">
        <?= Csrf::field() ?>
        <span class="account-name"><?= avatar($user['name'], 'avatar-sm') ?><span><?= e($user['name']) ?></span></span>
        <button type="submit" class="btn-icon" title="Abmelden" aria-label="Abmelden"><?= icon('logout') ?></button>
      </form>
    <?php endif; ?>
  </div>
</header>

<main id="main" class="wrap main">
  <div id="flashes" class="flashes" aria-live="polite">
    <?php foreach ($flashes as $f): ?>
      <p class="flash flash-<?= in_array($f['type'], ['error', 'info'], true) ? $f['type'] : 'success' ?>" role="<?= $f['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($f['message']) ?></p>
    <?php endforeach; ?>
  </div>
  <?= $content ?>
</main>

<?php if ($tabbar): ?>
<nav class="tabbar" aria-label="Hauptmenü">
  <?php foreach ($nav as [$path, $key, , $label, $icon]): ?>
    <a href="<?= e(url($path)) ?>"<?= $current($key) ?>><?= icon($icon) ?><span><?= e($label) ?></span></a>
  <?php endforeach; ?>
</nav>
<?php endif; ?>
</body>
</html>
