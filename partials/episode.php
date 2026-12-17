<?php
/**
 * partials/episode.php — one public page per aired expedition.
 *
 * Each /episodes/eNNN/index.php sets $EP (the data below) and requires this
 * file. Everything visible AND the structured data come from that one array,
 * so the copy and the VideoObject cannot drift apart.
 *
 * Rules this page keeps (see tests/test_episode_pages.py):
 *   - Fully public: no gating attribute, no locked html class. It exists to be read and indexed.
 *   - No iframe in the HTML. The recording is a click-to-load facade: a still
 *     plus a link to YouTube; js/episode.js swaps in the youtube-nocookie
 *     player only after a click. Without JS the link simply opens YouTube.
 *   - No Q&A block (that lives only on /about/).
 *   - Off-record talk after the stream is never quoted here.
 *
 * $EP keys:
 *   code 'E001', num '01', slug 'e001', date 'YYYY-MM-DD', date_label,
 *   title, desc (meta), h1, lede, yt (video id), duration (ISO 8601),
 *   upload_date, poster (img path), poster_alt, og_image (absolute URL),
 *   og_image_alt, chapters [[seconds, label], ...],
 *   guests [slug => [name, logo, t, presenter, line, links, facts]]
 *   (facts = [[label, value], ...], the card's "at a glance" list),
 *   img_prefix 'e01-', shots [name => [seconds|url, caption, alt]]: a frame
 *   of the replay (seconds) or a capture of the project's own site (url);
 *   full 16:9, img/episodes/<prefix><name>.jpg + -640.jpg, never cropped,
 *   published (date of the write-up),
 *   article (trusted HTML with [[guest:slug]], [[shot:name]], [[shots:a,b]]
 *   tokens on their own lines: guest cards and screenshots sit inside the log),
 *   links [[label, url], ...], crew (string),
 *   prev / next ([label, url] or null)
 */
require_once __DIR__ . '/boot.php';

$PAGE_SLUG  = 'episodes/' . $EP['slug'];
$PAGE_TITLE = $EP['title'];
$PAGE_DESC  = $EP['desc'];
$PAGE_OG_IMAGE     = $EP['og_image'];
$PAGE_OG_IMAGE_ALT = $EP['og_image_alt'];
$PAGE_OG_TYPE      = 'video.episode';

$PAGE_URL = 'https://bitcoinship.show/episodes/' . $EP['slug'] . '/';
$WATCH    = 'https://www.youtube.com/watch?v=' . $EP['yt'];

if (!function_exists('ep_clock')) {
    function ep_clock(int $s): string {
        $h = intdiv($s, 3600); $m = intdiv($s % 3600, 60); $sec = $s % 60;
        return $h ? sprintf('%d:%02d:%02d', $h, $m, $sec) : sprintf('%d:%02d', $m, $sec);
    }
}

/* ---- the log: [[shot:name]], [[shots:a,b]] and [[guest:slug]] tokens ----
   Screenshots are full 16:9 frames of the recording (never cropped); a click
   plays the recording from that moment (js/episode.js, [data-t]). */
if (!function_exists('ep_figure')) {
    /* A shot is [seconds, caption, alt] (a frame of the replay: click plays from
       there) or ['https://…', caption, alt] (a capture of the project's own
       site or app: click opens that page). */
    function ep_figure(array $EP, string $watch, string $name, string $sizes): string {
        $s    = $EP['shots'][$name];
        $base = 'img/episodes/' . $EP['img_prefix'] . $name;
        $img  = '<img loading="lazy" decoding="async" src="' . e(asset($base . '.jpg')) . '"'
            . ' srcset="' . e(asset($base . '-640.jpg')) . ' 640w, ' . e(asset($base . '.jpg')) . ' 1280w"'
            . ' sizes="' . e($sizes) . '" width="1280" height="720" alt="' . e($s[2]) . '">';
        if (is_string($s[0])) {
            $host = preg_replace('/^www\./', '', (string) parse_url($s[0], PHP_URL_HOST));
            return '<figure class="ep-shot ep-shot-site">'
                . '<a class="ep-shot-link" href="' . e($s[0]) . '" target="_blank" rel="noopener">' . $img
                . '<span class="ep-shot-t">↗ ' . e($host) . '</span></a>'
                . '<figcaption>' . e($s[1]) . '</figcaption></figure>';
        }
        $t = (int) $s[0];
        return '<figure class="ep-shot">'
            . '<a class="ep-shot-link" href="' . e($watch . '&t=' . $t . 's') . '" data-t="' . $t . '" target="_blank" rel="noopener">' . $img
            . '<span class="ep-shot-t">▶ ' . e(ep_clock($t)) . ' on the show</span></a>'
            . '<figcaption>' . e($s[1]) . '</figcaption></figure>';
    }
    /* Guest card: the logo large on ink, who presented, one line, an
       "at a glance" list (facts [[label, value], ...]) and the links. */
    function ep_guestcard(array $EP, string $watch, string $slug): string {
        $g = $EP['guests'][$slug];
        $links = [];
        foreach ($g['links'] as $l) {
            $links[] = '<a href="' . e($l[1]) . '" data-goatcounter-click="guest-' . e($slug) . '" target="_blank" rel="noopener">' . e($l[0]) . ' ↗</a>';
        }
        $links[] = '<a class="ep-card-play" href="' . e($watch . '&t=' . (int) $g['t'] . 's') . '" data-t="' . (int) $g['t'] . '" target="_blank" rel="noopener">▶ Watch from ' . e(ep_clock((int) $g['t'])) . '</a>';
        $facts = '';
        foreach ($g['facts'] ?? [] as $f) {
            $facts .= '<dt>' . e($f[0]) . '</dt><dd>' . e($f[1]) . '</dd>';
        }
        return '<aside class="ep-card" aria-label="' . e($g['name']) . ' at a glance">'
            . '<div class="ep-card-mark"><img loading="lazy" src="' . e(asset($g['logo'])) . '" alt=""></div>'
            . '<div class="ep-card-body"><p class="ep-card-name">' . e($g['name']) . '</p>'
            . '<p class="ep-card-who">Presented by ' . e($g['presenter']) . '</p>'
            . '<p class="ep-card-line">' . e($g['line']) . '</p>'
            . ($facts !== '' ? '<dl class="ep-facts">' . $facts . '</dl>' : '')
            . '<p class="ep-card-links">' . implode('', $links) . '</p>'
            . '</div></aside>';
    }
}
$ARTICLE = preg_replace_callback('/^[ \t]*\[\[(shot|shots|guest):([a-z0-9,-]+)\]\][ \t\r]*$/m', function ($m) use ($EP, $WATCH) {
    if ($m[1] === 'guest') {
        return '      ' . ep_guestcard($EP, $WATCH, $m[2]);
    }
    $names = explode(',', $m[2]);
    if (count($names) === 1) {
        return '      ' . ep_figure($EP, $WATCH, $names[0], '(min-width: 900px) 760px, 100vw');
    }
    $out = '';
    foreach ($names as $n) {
        $out .= ep_figure($EP, $WATCH, $n, '(min-width: 900px) 372px, 100vw');
    }
    return '      <div class="ep-shots">' . $out . '</div>';
}, $EP['article']);

/* ---- structured data: VideoObject with one Clip per chapter (key moments) */
$ends = [];
$durS = 0;
if (preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $EP['duration'], $mm)) {
    $durS = (int) ($mm[1] ?? 0) * 3600 + (int) ($mm[2] ?? 0) * 60 + (int) ($mm[3] ?? 0);
}
foreach ($EP['chapters'] as $i => $c) {
    $ends[$i] = $EP['chapters'][$i + 1][0] ?? $durS;
}
$clips = [];
foreach ($EP['chapters'] as $i => $c) {
    $clips[] = [
        '@type'       => 'Clip',
        'name'        => $c[1],
        'startOffset' => $c[0],
        'endOffset'   => $ends[$i],
        'url'         => $WATCH . '&t=' . $c[0] . 's',
    ];
}
$videoLd = [
    '@context'     => 'https://' . 'schema' . '.org',
    '@type'        => 'VideoObject',
    'name'         => $EP['h1'],
    'description'  => $EP['desc'],
    'thumbnailUrl' => ['https://bitcoinship.show/' . $EP['poster'], $EP['og_image']],
    'uploadDate'   => $EP['upload_date'],
    'duration'     => $EP['duration'],
    'embedUrl'     => 'https://www.youtube-nocookie.com/embed/' . $EP['yt'],
    'contentUrl'   => $WATCH,
    'url'          => $PAGE_URL,
    'inLanguage'   => 'en',
    'publisher'    => ['@type' => 'Organization', 'name' => 'Bitcoin Shipshow', 'url' => 'https://bitcoinship.show/',
                       'logo' => ['@type' => 'ImageObject', 'url' => 'https://bitcoinship.show/icon-512.png']],
    'hasPart'      => $clips,
];
$crumbLd = [
    '@context'        => 'https://' . 'schema' . '.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Bitcoin Shipshow', 'item' => 'https://bitcoinship.show/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Expedition ' . $EP['num'], 'item' => $PAGE_URL],
    ],
];
$LD_FLAGS = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;

/* Article: the write-up itself, its screenshots, and the projects it covers. */
$shotUrls = [];
foreach ($EP['shots'] as $name => $s) {
    $shotUrls[] = 'https://bitcoinship.show/img/episodes/' . $EP['img_prefix'] . $name . '.jpg';
}
$mentions = [];
foreach ($EP['guests'] as $g) {
    $mentions[] = ['@type' => 'SoftwareApplication', 'name' => $g['name'], 'url' => $g['links'][0][1],
                   'description' => $g['line'], 'applicationCategory' => 'Bitcoin and Nostr software'];
}
$org = ['@type' => 'Organization', 'name' => 'Bitcoin Shipshow', 'url' => 'https://bitcoinship.show/',
        'logo' => ['@type' => 'ImageObject', 'url' => 'https://bitcoinship.show/icon-512.png']];
$articleLd = [
    '@context'         => 'https://' . 'schema' . '.org',
    '@type'            => 'Article',
    'headline'         => $EP['h1'],
    'description'      => $EP['desc'],
    'image'            => array_merge([$EP['og_image']], $shotUrls),
    'datePublished'    => $EP['published'] ?? $EP['upload_date'],
    'author'           => $org,
    'publisher'        => $org,
    'mainEntityOfPage' => $PAGE_URL,
    'inLanguage'       => 'en',
    'about'            => ['@type' => 'Event', 'name' => 'Bitcoin Shipshow Expedition ' . $EP['num'],
                           'startDate' => $EP['date'], 'eventAttendanceMode' => 'https://' . 'schema' . '.org/OnlineEventAttendanceMode',
                           'location' => ['@type' => 'VirtualLocation', 'url' => 'https://bitcoinship.show/'],
                           'organizer' => $org],
    'mentions'         => $mentions,
];
?><!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/head.php'; ?>
<meta name="author" content="Bitcoin Shipshow">
<meta property="og:video" content="<?= e($WATCH) ?>">
<link rel="stylesheet" href="<?= e(asset('css/episode.css')) ?>">
<script type="application/ld+json"><?= json_encode($videoLd, $LD_FLAGS) ?></script>
<script type="application/ld+json"><?= json_encode($crumbLd, $LD_FLAGS) ?></script>
<script type="application/ld+json"><?= json_encode($articleLd, $LD_FLAGS) ?></script>
<?php if (is_file(dirname(__DIR__) . '/episodes/' . $EP['slug'] . '/index.md')): ?>
<link rel="alternate" type="text/markdown" href="/episodes/<?= e($EP['slug']) ?>/index.md">
<?php endif; ?>
</head>

<body class="page-episode design-<?= e($DESIGN) ?>">

<div class="fx" aria-hidden="true"></div>

<!-- ═══════════ 1 · the recording ═══════════ -->
<section class="s s-ephero" id="top">
  <div class="wrap">
    <nav class="ep-crumbs" aria-label="Breadcrumb"><a href="/">Bitcoin Shipshow</a> <span aria-hidden="true">›</span> Expedition <?= e($EP['num']) ?></nav>

    <p class="eyebrow">Expedition <?= e($EP['num']) ?> · <?= e($EP['date_label']) ?></p>
    <h1 class="ep-title"><?= e($EP['h1']) ?></h1>
    <p class="ep-lede"><?= e($EP['lede']) ?></p>

    <ul class="ep-onboard" aria-label="Projects in this expedition">
<?php foreach ($EP['guests'] as $slug => $g): ?>
      <li><a href="#<?= e($slug) ?>"><span class="ep-onboard-mark"><img src="<?= e(asset($g['logo'])) ?>" alt=""></span><span class="ep-onboard-name"><?= e($g['name']) ?></span></a></li>
<?php endforeach; ?>
    </ul>

    <div class="ep-stage">
      <a class="ep-player" href="<?= e($WATCH) ?>" data-yt="<?= e($EP['yt']) ?>" data-title="<?= e($EP['h1']) ?>"
         data-goatcounter-click="episode-<?= e($EP['slug']) ?>-play" target="_blank" rel="noopener">
        <img class="ep-poster" src="<?= e(asset($EP['poster'])) ?>" width="1600" height="900" fetchpriority="high"
             alt="<?= e($EP['poster_alt']) ?>">
        <span class="ep-play" aria-hidden="true"><svg viewBox="0 0 68 48" width="68" height="48"><path d="M66.5 7.7a8.5 8.5 0 0 0-6-6C55.3.3 34 .3 34 .3s-21.3 0-26.5 1.4a8.5 8.5 0 0 0-6 6C.1 13 .1 24 .1 24s0 11 1.4 16.3a8.5 8.5 0 0 0 6 6C12.7 47.7 34 47.7 34 47.7s21.3 0 26.5-1.4a8.5 8.5 0 0 0 6-6C67.9 35 67.9 24 67.9 24s0-11-1.4-16.3z" fill="#f00"/><path d="M45 24 27 14v20" fill="#fff"/></svg></span>
        <span class="ep-play-note">Play the full recording · <?= e(ep_clock($durS)) ?> · loads YouTube</span>
      </a>

      <div class="ep-chapters">
        <p class="ep-chapters-cap">Jump to</p>
        <ol>
<?php foreach ($EP['chapters'] as $c): ?>
          <li><a href="<?= e($WATCH . '&t=' . $c[0] . 's') ?>" data-t="<?= (int) $c[0] ?>" target="_blank" rel="noopener"><span class="ep-t"><?= e(ep_clock((int) $c[0])) ?></span> <?= e($c[1]) ?></a></li>
<?php endforeach; ?>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ 2 · the write-up, guests and screenshots inline ═══════════ -->
<section class="s s-log" id="recap">
  <div class="wrap">
    <h2 class="h"><span class="h-mark">The ship's log</span></h2>
    <div class="ep-logcols">
    <nav class="ep-toc" aria-label="In this recap">
      <p class="ep-toc-cap">In this recap</p>
<?php
preg_match_all('/<h3 id="([a-z0-9-]+)"(?: data-toc="([^"]*)")?>(.*?)<\/h3>/', $ARTICLE, $TOC, PREG_SET_ORDER);
foreach ($TOC as $h):
    $g = $EP['guests'][$h[1]] ?? null;
    $label = $g ? $g['name'] : ($h[2] !== '' ? $h[2] : trim(preg_replace('/:.*$/', '', strip_tags($h[3]))));
?>
      <a href="#<?= e($h[1]) ?>"><span class="ep-toc-ico"><?php if ($g): ?><img src="<?= e(asset($g['logo'])) ?>" alt="" loading="lazy"><?php else: ?>⚓<?php endif; ?></span><?= e($label) ?></a>
<?php endforeach; ?>
    </nav>
    <article class="ep-article">
<?= $ARTICLE ?>
    </article>
    </div>
    <p class="ep-crew"><?= e($EP['crew']) ?></p>
  </div>
</section>

<!-- ═══════════ 4 · links and the next expedition ═══════════ -->
<section class="s s-epnext" id="next">
  <div class="wrap">
    <h2 class="h"><span class="h-mark">Links from the show</span></h2>
    <ul class="ep-links">
<?php foreach ($EP['links'] as $l): ?>
      <li><a href="<?= e($l[1]) ?>" target="_blank" rel="noopener"><?= e($l[0]) ?></a></li>
<?php endforeach; ?>
    </ul>

    <div class="ep-join">
      <p class="ep-join-head">The next expedition is on the first Tuesday of the month, 13:00 ET · 19:00 CET.</p>
      <form class="signup" id="signup" data-signup method="POST" action="/gate/gate.php">
        <input type="hidden" name="slug" value="shipshow">
        <input type="hidden" name="consent" value="1">
        <input type="hidden" name="design" value="<?= e($DESIGN) ?>">
<?= utm_fields() ?>
        <input class="hp" type="text" name="company" tabindex="-1" autocomplete="off" aria-hidden="true">
        <p class="signup-head">Give your email, <span class="mark">get the invite</span></p>
        <div class="signup-row">
          <input class="signup-input" type="email" name="email" required
                 placeholder="you@wherever.com" autocomplete="email" aria-label="Your email address">
          <button class="signup-btn" type="submit">Send it ⚡</button>
        </div>
        <p class="signup-note">Free, monthly, one email per show. The room link arrives by email and is
          never posted on the public site. Unsubscribe any time.</p>
        <p class="formerror" data-error hidden></p>
      </form>
      <div class="sent" data-sent hidden>
        <h3 class="sent-head" data-sent="head">Check your <em>inbox</em></h3>
        <p class="sent-sub" data-sent="sub">Your call invitation is on its way by email.</p>
        <p class="sent-when" data-sent="when"></p>
      </div>
    </div>

    <nav class="ep-nav" aria-label="Other expeditions">
<?php if (!empty($EP['prev'])): ?>
      <a class="ep-nav-prev" href="<?= e($EP['prev'][1]) ?>">← <?= e($EP['prev'][0]) ?></a>
<?php endif; ?>
<?php if (!empty($EP['next'])): ?>
      <a class="ep-nav-next" href="<?= e($EP['next'][1]) ?>"><?= e($EP['next'][0]) ?> →</a>
<?php endif; ?>
    </nav>

    <p class="pagefoot">BITCOIN SHIPSHOW · monthly online Bitcoin meetup · live demos, not pitches ·
      <a href="/about/">What is this?</a> · <a href="https://www.youtube.com/@BitcoinShipshow">YouTube</a> ·
      <a href="https://x.com/bitcoinshipshow">@bitcoinshipshow</a> ·
      <a href="/privacy-policy/">Privacy</a> · <a href="/terms-of-service/">Terms</a></p>
  </div>
</section>

<script src="<?= e(asset('js/shipshow.js')) ?>"></script>
<script src="<?= e(asset('js/episode.js')) ?>"></script>
<script data-goatcounter="https://bitcoinshipshow.goatcounter.com/count" async src="//gc.zgo.at/count.js"></script>
</body>
</html>
