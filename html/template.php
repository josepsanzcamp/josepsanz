<?php

declare(strict_types=1);

// phpcs:disable PSR1.Files.SideEffects
// phpcs:disable Generic.Files.LineLength

/**
 * Template of the website
 *
 * Usage: php template.php <lang>, prints the page of the language using the texts of
 * lang/<lang>.yaml and the CV of the t2t file named there (the same t2t of the PDFs), the
 * icons are converted to the codepoints of the Material Symbols subset (no ligatures)
 */

require __DIR__ . '/cv.php';

// The files of the website are relative to the root of the repository
$root = dirname(__DIR__);

$lang = $argv[1] ?? '';
if (!preg_match('/^[a-z]{2}$/', $lang) || !file_exists(__DIR__ . "/lang/$lang.yaml")) {
    fwrite(STDERR, "Usage: php template.php <lang>\n");
    exit(1);
}
$texts = yaml_parse_file(__DIR__ . "/lang/$lang.yaml");

$codepoints = [];
foreach (file("$root/lib/symbols/codepoints.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    [$name, $code] = explode(' ', $line);
    $codepoints[$name] = $code;
}

// Text of a dotted key, the texts are trusted and can contain inline html
function t(string $key): string|array
{
    global $texts;
    $value = $texts;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !isset($value[$part])) {
            fwrite(STDERR, "Text $key not found\n");
            exit(1);
        }
        $value = $value[$part];
    }
    return $value;
}

// Icon of the Material Symbols subset
function icon(string $name, string $class = ''): string
{
    global $codepoints;
    if (!isset($codepoints[$name])) {
        fwrite(STDERR, "Icon $name not found\n");
        exit(1);
    }
    $class = trim("icon $class");
    return "<span class=\"$class\" aria-hidden=\"true\">&#x{$codepoints[$name]};</span>";
}

// Size attributes of a local image
function size(string $file): string
{
    global $root;
    [$width, $height] = getimagesize("$root/$file");
    return "width=\"$width\" height=\"$height\"";
}

// Main part of the CV: 0 personal data, 1 education, 2 experience, 3 about, 4 languages, 5 keywords
$cv = cv_load("$root/" . t('cv'));
if (count($cv) !== 6) {
    fwrite(STDERR, "Unexpected sections in the CV\n");
    exit(1);
}

$github = 'https://github.com/josepsanzcamp';
$linkedin = 'https://linkedin.com/in/josepsanzcamp';
$email = 'josep.sanz@saltos.org';
$langs = ['ca' => 'Català', 'es' => 'Español', 'en' => 'English'];
$pdfs = ['ca' => 'catalan', 'es' => 'spanish', 'en' => 'english'];
$pdf = "pdf/cv_josep_sanz_{$pdfs[$lang]}_preview.pdf";
$fullPdf = "pdf/cv_josep_sanz_{$pdfs[$lang]}_full.pdf";
$menu = [
    'projects' => '#projects',
    'about' => '#about',
    'experience' => '#experience',
    'skills' => '#skills',
    'contact' => '#contact',
];
$sectors = ['space' => 'rocket_launch', 'astro' => 'explore', 'logistics' => 'local_shipping', 'business' => 'receipt_long', 'embedded' => 'memory'];
$projects = [
    'openrocs' => [
        'title' => 'OpenROCS 2.0',
        'license' => 'GPL',
        'image-light' => 'img/openrocs-light.png',
        'image-dark' => 'img/openrocs-dark.png',
        'links' => ['GitHub' => "$github/OpenROCS", 'SourceForge' => 'https://sourceforge.net/projects/openrocs', 'UPCommons' => 'https://upcommons.upc.edu/handle/2099.1/26215'],
    ],
    'gralla' => [
        'title' => 'Gralla',
        'license' => '',
        'image-light' => 'img/gralla-light.png',
        'image-dark' => 'img/gralla-dark.png',
        'links' => ['gralla.josepsanz.net' => 'https://gralla.josepsanz.net', 'GitHub' => "$github/gralla"],
    ],
    'rhinos' => [
        'title' => 'RhinOS',
        'license' => 'GPL-3.0',
        'image-light' => 'img/rhinos-light.png',
        'image-dark' => 'img/rhinos-dark.png',
        'links' => ['GitHub' => "$github/RhinOS", 'SourceForge' => 'https://sourceforge.net/projects/rhinos'],
    ],
];
$logos = [
    'github' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.89 1.53 2.34 1.09 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.4 9.4 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0 0 12 2Z"/></svg>',
    'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg>',
];

?>
<!doctype html>
<html lang="<?= $lang ?>" data-md-theme="blue" data-md-mode="light" data-mode-choice="auto">
<head>
  <meta charset="utf-8">
  <title><?= t('meta.title') ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= t('meta.description') ?>">
  <meta name="author" content="Josep Sanz Campderrós">
  <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
  <!--<link href="lib/atkinson/atkinson.css" integrity="" rel="stylesheet">-->
  <!--<link href="lib/symbols/symbols.css" integrity="" rel="stylesheet">-->
  <!--<link href="lib/material/tokens.css" integrity="" rel="stylesheet">-->
  <!--<link href="lib/material/theme.css" integrity="" rel="stylesheet">-->
  <!--<link href="css/site.css" integrity="" rel="stylesheet">-->
  <link href="lib/index.min.css" integrity="" rel="stylesheet">
  <script>
    // Early color mode to avoid a light flash, site.js keeps it updated
    try {
      const mode = localStorage.getItem('josepsanz.mode');
      const dark = mode ? mode === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
      document.documentElement.setAttribute('data-md-mode', dark ? 'dark' : 'light');
      document.documentElement.setAttribute('data-mode-choice', mode || 'auto');
    } catch (e) {}
  </script>
</head>
<body>

<header class="bar">
  <div class="wrap">
    <button class="icon-btn menu-btn" aria-label="<?= t('nav.menu') ?>" aria-expanded="false" aria-controls="menu-card" hidden><?= icon('menu') ?></button>
    <a class="who" href="#"><img src="img/profile.png" alt="" width="32" height="32"><span class="name">Josep Sanz</span></a>
    <nav class="links">
<?php foreach ($menu as $key => $href) : ?>
      <a href="<?= $href ?>" data-key="<?= $key ?>"><?= t("nav.$key") ?></a>
<?php endforeach; ?>
    </nav>
    <div class="spacer"></div>
    <button class="lang" id="lang" data-key="lang" popovertarget="lang-menu" aria-label="<?= t('nav.language') ?>"><span class="txt"><?= strtoupper($lang) ?></span><?= icon('arrow_drop_down') ?></button>
    <div class="lang-menu" id="lang-menu" popover>
<?php foreach ($langs as $code => $name) : ?>
      <a href="index.<?= $code ?>.html" lang="<?= $code ?>"<?= $code === $lang ? ' aria-current="page"' : '' ?>><?= $name ?></a>
<?php endforeach; ?>
    </div>
    <button class="icon-btn" id="mode" data-auto="<?= t('nav.mode.auto') ?>" data-light="<?= t('nav.mode.light') ?>" data-dark="<?= t('nav.mode.dark') ?>"><?= icon('contrast', 'mode-auto') ?><?= icon('light_mode', 'mode-light') ?><?= icon('dark_mode', 'mode-dark') ?></button>
    <a class="btn btn-filled btn-small" data-key="cv" href="<?= $pdf ?>"><?= t('nav.cv') ?></a>
  </div>
  <div class="menu-card" id="menu-card">
    <div class="menu-links">
<?php foreach ($menu as $key => $href) : ?>
      <a href="<?= $href ?>" data-key="<?= $key ?>" hidden><?= t("nav.$key") ?></a>
<?php endforeach; ?>
    </div>
    <div class="menu-extra">
      <div class="langs" data-key="lang" hidden>
<?php foreach ($langs as $code => $name) : ?>
        <a href="index.<?= $code ?>.html" lang="<?= $code ?>"<?= $code === $lang ? ' aria-current="page"' : '' ?>><?= $name ?></a>
<?php endforeach; ?>
      </div>
      <a class="btn btn-filled" data-key="cv" href="<?= $pdf ?>" hidden><?= icon('download') ?><?= t('nav.cv') ?></a>
    </div>
  </div>
</header>

<section class="hero" id="home">
  <div class="wrap">
    <div>
      <span class="chip"><?= icon('work', 'fill') ?><?= t('hero.role') ?></span>
      <h1><?= t('hero.title') ?></h1>
      <p class="lead"><?= t('hero.lead') ?></p>
      <div class="ctas">
        <a class="btn btn-filled" href="<?= $pdf ?>"><?= icon('download') ?><?= t('hero.cv') ?></a>
        <a class="btn btn-tonal" href="#contact"><?= icon('mail') ?><?= t('hero.contact') ?></a>
        <a class="btn btn-text" href="<?= $github ?>" target="_blank" rel="noopener"><?= icon('open_in_new') ?>GitHub</a>
      </div>
    </div>
    <div class="portrait">
      <div class="ring"><img src="img/profile.png" alt="Josep Sanz Campderrós" <?= size('img/profile.png') ?>></div>
      <div class="float f1"><?= icon('terminal') ?><?= t('hero.linux') ?></div>
      <div class="float f2"><?= icon('star', 'fill') ?><?= t('hero.saltos') ?></div>
      <div class="float f3"><?= icon('verified', 'fill') ?><?= t('hero.free') ?></div>
    </div>
  </div>
</section>

<div class="sectors">
  <div class="wrap">
<?php foreach ($sectors as $key => $name) : ?>
    <span><?= icon($name) ?><?= t("hero.sectors.$key") ?></span>
<?php endforeach; ?>
  </div>
</div>

<section class="sec" id="projects">
  <div class="wrap">
    <div class="head">
      <span class="eyebrow"><?= t('projects.eyebrow') ?></span>
      <h2><?= t('projects.title') ?></h2>
      <p><?= t('projects.lead') ?></p>
    </div>
    <article class="card feature">
      <div class="media"><div class="shot">
        <img class="light-only" src="img/saltos-light.webp" alt="<?= t('projects.shot') ?>" <?= size('img/saltos-light.webp') ?>>
        <img class="dark-only" src="img/saltos-dark.webp" alt="<?= t('projects.shot') ?>" <?= size('img/saltos-dark.webp') ?> loading="lazy">
      </div></div>
      <div class="body">
        <h3>SaltOS 4 <span class="badge">MIT</span></h3>
        <p><?= t('projects.saltos') ?></p>
        <div class="out">
          <a href="https://www.saltos.org" target="_blank" rel="noopener"><?= icon('open_in_new') ?>saltos.org</a>
          <a href="<?= $github ?>/SaltOS4" target="_blank" rel="noopener"><?= icon('open_in_new') ?>GitHub</a>
          <a href="<?= $github ?>/SaltOS" target="_blank" rel="noopener"><?= icon('open_in_new') ?>GitHub (<?= t('projects.v3') ?>)</a>
          <a href="https://sourceforge.net/projects/saltos/" target="_blank" rel="noopener"><?= icon('open_in_new') ?>SourceForge (<?= t('projects.v3') ?>)</a>
        </div>
      </div>
    </article>
    <div class="grid3">
<?php foreach ($projects as $key => $project) : ?>
      <article class="card">
        <div class="media"><div class="pepe">
            <img class="light-only" src="<?= $project['image-light'] ?>" alt="<?= $project['title'] ?>" <?= size($project['image-light']) ?> loading="lazy">
            <img class="dark-only" src="<?= $project['image-dark'] ?>" alt="<?= $project['title'] ?>" <?= size($project['image-dark']) ?> loading="lazy">
        </div></div>
        <div class="body">
          <h3><?= $project['title'] ?><?php if ($project['license']) : ?> <span class="badge"><?= $project['license'] ?></span><?php endif; ?></h3>
          <p><?= t("projects.$key") ?></p>
          <div class="out">
<?php foreach ($project['links'] as $text => $href) : ?>
            <a href="<?= $href ?>" target="_blank" rel="noopener"><?= icon('open_in_new') ?><?= $text ?></a>
<?php endforeach; ?>
          </div>
        </div>
      </article>
<?php endforeach; ?>
    </div>
    <div class="more">
      <p><?= t('projects.more') ?></p>
      <a class="btn btn-tonal btn-small" href="<?= $github ?>?tab=repositories" target="_blank" rel="noopener"><?= icon('open_in_new') ?><?= t('projects.github') ?></a>
    </div>
  </div>
</section>

<section class="sec alt" id="about">
  <div class="wrap about">
    <div>
      <div class="head">
        <span class="eyebrow"><?= t('about.eyebrow') ?></span>
        <h2><?= t('about.title') ?></h2>
      </div>
      <ul class="facts prose">
<?php foreach (t('about.facts') as $bullet) : ?>
        <li><?= icon('check_circle', 'fill') ?><span><?= $bullet ?></span></li>
<?php endforeach; ?>
      </ul>
    </div>
    <div class="side">
      <div class="panel">
        <h3><?= icon('school') ?><?= htmlspecialchars($cv[1]['title']) ?></h3>
        <ul>
<?php foreach ($cv[1]['bullets'] as $bullet) : ?>
          <li><?= $bullet ?></li>
<?php endforeach; ?>
        </ul>
      </div>
      <div class="panel">
        <h3><?= icon('translate') ?><?= htmlspecialchars($cv[4]['title']) ?></h3>
        <ul>
<?php foreach ($cv[4]['bullets'] as $bullet) : ?>
          <li><?= $bullet ?></li>
<?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="sec" id="experience">
  <div class="wrap">
    <div class="head head-actions">
      <div>
        <span class="eyebrow"><?= t('experience.eyebrow') ?></span>
        <h2><?= t('experience.title') ?></h2>
        <p><?= t('experience.lead') ?></p>
      </div>
      <button type="button" class="btn btn-tonal btn-small" id="toggle-jobs" aria-controls="jobs" hidden>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M7 9l5-5 5 5M7 15l5 5 5-5"/>
          <path d="M7 4l5 5 5-5M7 20l5-5 5 5"/>
        </svg>
        <span><?= t('experience.expand') ?></span>
        <span><?= t('experience.collapse') ?></span>
      </button>
    </div>
    <ol class="timeline prose" id="jobs">
<?php foreach ($cv[2]['subs'] as $index => $sub) : ?>
<?php $job = cv_job($sub['title']); $detail = count($sub['bullets']) > 0; ?>
      <li<?= $index === 0 ? ' class="now"' : '' ?>>
        <details class="job<?= $detail ? ' has-detail' : '' ?>"<?= $detail ? '' : ' data-static' ?>>
          <summary>
            <span class="company"><?= $job['company'] ?><?php if ($job['note']) : ?> <span class="note">(<?= $job['note'] ?>)</span><?php endif; ?></span>
            <span class="years"><?= $job['years'] ?><?= $detail ? icon('expand_more') : '' ?></span>
            <span class="role"><?= rtrim(implode(' ', $sub['paras']), ':') ?></span>
          </summary>
<?php if ($detail) : ?>
          <div class="detail">
            <ul>
<?php foreach ($sub['bullets'] as $bullet) : ?>
              <li><?= $bullet ?></li>
<?php endforeach; ?>
            </ul>
          </div>
<?php endif; ?>
        </details>
      </li>
<?php endforeach; ?>
    </ol>
    <div class="more">
      <p><?= t('experience.pdf') ?></p>
      <a class="btn btn-tonal btn-small" href="<?= $fullPdf ?>"><?= icon('download') ?><?= t('experience.cv') ?></a>
    </div>
  </div>
</section>

<section class="sec alt" id="skills">
  <div class="wrap">
    <div class="head head-actions">
      <div>
        <span class="eyebrow"><?= t('skills.eyebrow') ?></span>
        <h2><?= t('skills.title') ?></h2>
        <p><?= t('skills.lead') ?></p>
      </div>
      <div class="skill-search" role="search" hidden>
        <div class="field">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="10" cy="10" r="6"/><path d="M15 15l6 6"/>
          </svg>
          <input type="search" id="skill-query" aria-label="<?= t('skills.search') ?>" placeholder="<?= t('skills.search') ?>" autocomplete="off">
          <button type="button" class="icon-btn" aria-label="<?= t('skills.clear') ?>" hidden><?= icon('close') ?></button>
        </div>
        <output for="skill-query" data-matches="<?= t('skills.matches') ?>" data-empty="<?= t('skills.empty') ?>"></output>
      </div>
    </div>
    <div class="skills">
<?php foreach ($cv[5]['bullets'] as $bullet) : ?>
<?php $group = cv_keywords($bullet); ?>
      <div class="panel">
        <h3><?= $group['group'] ?></h3>
        <div class="tags"><?php foreach ($group['items'] as $item) : ?><span><?= $item ?></span><?php endforeach; ?></div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" id="contact">
  <div class="wrap">
    <div class="head">
      <span class="eyebrow"><?= t('contact.eyebrow') ?></span>
      <h2><?= t('contact.title') ?></h2>
      <p><?= t('contact.lead') ?></p>
    </div>
    <div class="contact">
      <form class="form panel" id="contact-form" action="https://contactme.saltos.org/php/contact_me.php" method="post" novalidate data-sent="<?= t('contact.sent') ?>" data-error="<?= t('contact.error') ?>">
        <input type="text" name="website" hidden autocomplete="off" tabindex="-1" aria-hidden="true">
        <div class="row2">
          <div class="field">
            <label for="name"><?= t('contact.name') ?></label>
            <input id="name" name="name" maxlength="100" type="text" autocomplete="name" required title="<?= t('contact.required_name') ?>">
          </div>
          <div class="field">
            <label for="email"><?= t('contact.email') ?></label>
            <input id="email" name="email" maxlength="254" type="email" autocomplete="email">
          </div>
        </div>
        <div class="field">
          <label for="phone"><?= t('contact.phone') ?></label>
          <input id="phone" name="phone" maxlength="40" type="tel" autocomplete="tel">
        </div>
        <div class="field">
          <label for="message"><?= t('contact.message') ?></label>
          <textarea id="message" name="message" maxlength="4000" rows="6" required title="<?= t('contact.required_message') ?>"></textarea>
        </div>
        <div id="notice" aria-live="polite"></div>
        <div><button type="submit" class="btn btn-filled" id="send"><?= icon('send') ?><?= t('contact.send') ?></button></div>
      </form>
      <div class="reach">
        <a href="mailto:<?= $email ?>"><span class="logo"><?= icon('mail') ?></span><span><b><?= t('contact.mail') ?></b><small><?= $email ?></small></span></a>
        <a href="<?= $github ?>" target="_blank" rel="noopener"><span class="logo"><?= $logos['github'] ?></span><span><b>GitHub</b><small><?= t('contact.github') ?></small></span></a>
        <a href="<?= $linkedin ?>" target="_blank" rel="noopener"><span class="logo"><?= $logos['linkedin'] ?></span><span><b>LinkedIn</b><small><?= t('contact.linkedin') ?></small></span></a>
      </div>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="wrap">
    <span><?= t('footer.copyright') ?></span>
    <nav>
<?php foreach ($langs as $code => $name) : ?>
      <a href="index.<?= $code ?>.html" lang="<?= $code ?>"><?= $name ?></a>
<?php endforeach; ?>
    </nav>
  </div>
</footer>

<!--<script src="js/site.js" integrity=""></script>-->
<script src="lib/index.min.js" integrity=""></script>

</body>
</html>
