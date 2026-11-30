<?php
/**
 * /live/ is retired (Tomek, 2026-10-07: "this works strange... should redirect
 * to main page anyway").
 *
 * It was the next-expedition screen: the countdown, the E02 lineup, and where
 * the stream and the replays land. All of that lives on the homepage now, so
 * this redirect keeps every existing link working - the Satlantis /
 * NIP-52 event descriptions, the reminder emails, and anything posted before
 * today.
 *
 * 2026-10-31: it is still THE call link, and a bare 301 made link-preview bots
 * read the homepage card. It now returns a tiny 200 page carrying the general
 * call card (not per-episode) and sends people to the homepage at once.
 *
 * The last full version of the page is archived in the project folder at
 * _archive/2026-10-07-live-page-retired/index.php
 */
$img  = 'https://bitcoinship.show/img/og-shipshow-call.jpg';
$alt  = 'Bitcoin Shipshow: a folded newspaper paper boat on a bright paper-cut sea. Monthly, live, a pirates\' community call.';
$desc = 'Monthly, live, a pirates\' community call. First Tuesday of every month, 13:00 ET / 19:00 CET. Bitcoin, Lightning and Nostr builders.';
$ttl  = 'Bitcoin Shipshow - Pirates\' Community Call';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: public, max-age=300');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($ttl) ?></title>
<meta name="description" content="<?= htmlspecialchars($desc) ?>">
<meta name="robots" content="noindex,follow">
<meta http-equiv="refresh" content="0; url=https://bitcoinship.show/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Bitcoin Shipshow">
<meta property="og:url" content="https://bitcoinship.show/live/">
<meta property="og:title" content="<?= htmlspecialchars($ttl) ?>">
<meta property="og:description" content="<?= htmlspecialchars($desc) ?>">
<meta property="og:image" content="<?= $img ?>">
<meta property="og:image:secure_url" content="<?= $img ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1600">
<meta property="og:image:height" content="900">
<meta property="og:image:alt" content="<?= htmlspecialchars($alt) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($ttl) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($desc) ?>">
<meta name="twitter:image" content="<?= $img ?>">
<meta name="twitter:image:alt" content="<?= htmlspecialchars($alt) ?>">
<script>location.replace('https://bitcoinship.show/');</script>
</head>
<body>
<p><a href="https://bitcoinship.show/">Bitcoin Shipshow</a></p>
</body>
</html>
