<?php
/**
 * /presenting/ - guidelines for projects presenting on the show (Tomek, 2026-11-29).
 * Evergreen checklist plus a "next expedition" box. Update the $NEXT block every episode
 * (date, times, stream, show post, project posts). Same shell styling as partials/legal.php.
 * Internal source of the guidelines: officers-cabin 07-decisions/SPEAKER-GUIDELINES.md.
 */
require_once __DIR__ . '/../partials/boot.php';
$PAGE_SLUG  = 'presenting';
$PAGE_TITLE = 'Presenting on Bitcoin Shipshow — Bitcoin Shipshow';
$PAGE_DESC  = 'Everything a project needs to present on Bitcoin Shipshow: date and time, room link, stream, posts to share, and how the 90-minute community call runs.';

$ROOM = 'https://honey.hivetalk.org/meet/shipshow';
$NEXT = [
    'name'   => 'Expedition 003',
    'date'   => 'Tuesday 1 December 2026',
    'times'  => '18:00 UTC · 13:00 ET · 19:00 CET',
    'stream' => 'https://www.youtube.com/watch?v=68ncVIXLtGc',
    // Posts to share, per row: [name, site or null, [[label, url], ...]]. Empty list = "coming soon".
    'posts'  => [
        ['The whole show', null, [
            ['X · Shipshow', 'https://x.com/bitcoinshipshow/status/2122369072327500114'],
            ['Nostr · Shipshow', 'https://njump.me/note1r7llft3ar6472n7k7s27v44hknv843e7xk2sunm7nymqud6vk5nq4raugy'],
            ['LinkedIn · Tomek', 'https://www.linkedin.com/feed/update/urn:li:share:7533018835403259904/'],
            ['YouTube · stream', 'https://www.youtube.com/watch?v=68ncVIXLtGc'],
            ['X · live in 1 hour', 'https://x.com/bitcoinshipshow/status/2127808698672357573'],
            ['Nostr · live in 1 hour', 'https://njump.me/note1526jkpn9gtx3ng40yrkt3c2a43tffclmca5ylmeevq2cfhkn57pq4rql9h'],
        ]],
        ['ReGBY', 'https://regby.nostr.box/', [
            ['X · Shipshow', 'https://x.com/bitcoinshipshow/status/2127520450171273285'],
            ['Nostr · Shipshow', 'https://njump.me/note1glp2kpt6q4ep92nfteletn4yucjkh9penmwjk5t9d8l9gx4ck6mqvuzacs'],
        ]],
        ['WeSatoshis', 'https://wesatoshis.com', [
            ['X · Shipshow', 'https://x.com/bitcoinshipshow/status/2118665268457001069'],
            ['X · Tomek', 'https://x.com/itsTomekK/status/2123420229162205216'],
            ['Nostr · Shipshow', 'https://njump.me/note1qfm74gvy3cgw4kcevg0026kntf4hycxgqplfc7nrfcpvp866nxas0l8e9e'],
            ['YouTube · post', 'https://www.youtube.com/post/UgkxaX-T36WUZ5-QEZom0MfFkv9dsaPb9xxC'],
            ['X · Shipshow, card features', 'https://x.com/bitcoinshipshow/status/2127359036261622006'],
            ['Nostr · Shipshow, card features', 'https://njump.me/note1z25peyrjc54c70qszjngmgaw829hdde25wmgj88f8vu7e2wnrpgqawetvt'],
        ]],
        ['BitcoinWalk', 'https://bitcoinwalk.org', [
            ['X · Shipshow', 'https://x.com/bitcoinshipshow/status/2127081372888002564'],
            ['Nostr · Shipshow', 'https://njump.me/note1erlckcfcnsqpp0y996vgx9fg6lqas6vgvjxxqqe6v9xd2pth78usdkn523'],
        ]],
    ],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
<style>
  .design-corsair .s-pres {
    background: var(--co-parch); background-image: var(--co-foxing); color: var(--co-ink);
    min-height: 100svh; padding: 34px 22px 80px; font-variant-numeric: lining-nums;
  }
  .s-pres .wrap { max-width: 760px; margin: 0 auto; }
  .s-pres .back { display: inline-block; font-size: 18px; font-weight: 700; letter-spacing: .04em; margin-bottom: 26px; }
  .design-corsair .s-pres .h-mark { background: var(--co-ink); color: var(--co-gold); box-shadow: 10px 10px 0 0 var(--co-blood); }
  .s-pres .lead { margin-top: 22px; font-size: 19px; line-height: 1.6; }
  .s-pres h2 {
    font-family: "Pirata One", serif; font-weight: 400; font-size: clamp(28px, 5vw, 38px);
    line-height: 1.05; margin: 44px 0 14px; border-top: 4px solid var(--co-ink); padding-top: 18px;
  }
  .s-pres .next { background: var(--co-ink); color: var(--co-parch); padding: 22px 24px; margin-top: 30px; box-shadow: 8px 8px 0 0 var(--co-blood); }
  .s-pres .next .ep { color: var(--co-gold); font-size: 14px; letter-spacing: .16em; text-transform: uppercase; font-weight: 700; }
  .s-pres .next .when { font-size: clamp(24px, 4.6vw, 32px); font-weight: 700; line-height: 1.2; margin: 8px 0 4px; }
  .s-pres .next .tz { font-size: 19px; color: var(--co-gold); font-weight: 700; }
  .s-pres .next dl { margin: 18px 0 0; display: grid; grid-template-columns: max-content 1fr; gap: 10px 16px; font-size: 17px; line-height: 1.45; }
  .s-pres .next dt { font-weight: 700; color: var(--co-gold); }
  .s-pres .next dd { margin: 0; word-break: break-word; }
  .s-pres ol.rules { list-style: none; counter-reset: r; padding: 0; margin: 0; }
  .s-pres ol.rules li { counter-increment: r; position: relative; padding: 14px 0 14px 58px; border-bottom: 2px dashed var(--co-parch-dk); font-size: 18px; line-height: 1.55; }
  .s-pres ol.rules li::before {
    content: counter(r); position: absolute; left: 0; top: 12px; width: 40px; height: 40px;
    background: var(--co-ink); color: var(--co-gold); font-weight: 700; font-size: 20px;
    display: flex; align-items: center; justify-content: center;
  }
  .s-pres ol.rules b { display: block; font-size: 19px; margin-bottom: 2px; }
  .s-pres table { width: 100%; border-collapse: collapse; font-size: 17px; }
  .s-pres th, .s-pres td { text-align: left; padding: 10px 8px; border-bottom: 2px solid var(--co-parch-dk); vertical-align: top; }
  .s-pres th { font-size: 13px; letter-spacing: .14em; text-transform: uppercase; }
  .s-pres ul.plinks { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px; }
  .s-pres table.posts td:first-child { width: 34%; }
  .s-pres p { font-size: 18px; line-height: 1.6; margin: 0 0 12px; }
  .design-corsair .s-pres a { color: var(--co-ink); border-bottom: 2px dashed var(--co-blood); text-decoration: none; }
  .design-corsair .s-pres a:hover { border-bottom-style: solid; }
  .design-corsair .s-pres a { font-weight: 700; }
  .design-corsair .s-pres .next a { color: #fff; border-bottom: 2px solid var(--co-gold); }
  body.page-presenting.design-corsair { background: var(--co-parch); }
  .s-pres .ahoy { font-family: "Pirata One", serif; font-size: 40px; margin-top: 40px; }
  @media (max-width: 520px) {
    .s-pres .next dl { grid-template-columns: 1fr; gap: 2px 0; }
    .s-pres .next dd { margin-bottom: 10px; }
    .s-pres ol.rules li { padding-left: 52px; font-size: 17px; }
  }
</style>
</head>

<body class="page-presenting design-<?= e($DESIGN) ?>">
<div class="fx" aria-hidden="true"></div>

<section class="s s-pres" id="top">
  <div class="wrap">

    <a class="back" href="/">← Back to bitcoinship.show</a>

    <h1 class="h"><span class="h-mark">Presenting on Bitcoin Shipshow</span></h1>
    <p class="lead">Welcome aboard! You're bringing your ship to a live pirates' community call where Bitcoin, Lightning and Nostr builders demo what they make. Here is everything you need, on one page.</p>

    <div class="next">
      <div class="ep">Next: <?= e($NEXT['name']) ?></div>
      <div class="when"><?= e($NEXT['date']) ?></div>
      <div class="tz"><?= e($NEXT['times']) ?> · 90&nbsp;minutes</div>
      <dl>
        <dt>Room</dt>
        <dd><a href="<?= e($ROOM) ?>"><?= e(preg_replace('#^https://#', '', $ROOM)) ?></a></dd>
        <dt>Stream</dt>
        <dd><a href="<?= e($NEXT['stream']) ?>">YouTube live</a></dd>
        <dt>Calendar</dt>
        <dd>Leave your email on <a href="/">bitcoinship.show</a> and the invite lands in your calendar.</dd>
      </dl>
    </div>

    <h2>Posts to share</h2>
    <p>Repost, quote or share any of these on your socials. Thank you!</p>
    <table class="posts">
      <thead><tr><th>Ship</th><th>Posts</th></tr></thead>
      <tbody>
<?php foreach ($NEXT['posts'] as [$name, $site, $links]): ?>
        <tr>
          <td><?php if ($site): ?><a href="<?= e($site) ?>"><?= e($name) ?></a><?php else: ?><b><?= e($name) ?></b><?php endif; ?></td>
          <td><?php if ($links): ?><ul class="plinks"><?php foreach ($links as [$label, $url]): ?><li><a href="<?= e($url) ?>"><?= e($label) ?></a></li><?php endforeach; ?></ul><?php else: ?>coming soon<?php endif; ?></td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table>

    <h2>How it works</h2>
    <ol class="rules">
      <li><b>Share the show</b>Share the posts above on your socials: the ones about your project and the ones about the whole show. It helps a lot!</li>
      <li><b>Bring your crew</b>It's a community call, so invite your team and your users.</li>
      <li><b>90 minutes</b>You're free to leave anytime, but we'd love everyone to stay till the end.</li>
      <li><b>Come on time</b>Join the room at the start time. The link is in the box above.</li>
      <li><b>Screen-share</b>Showing your app, website or project on screen works best. Demoing hardware? A second phone or camera pointed at the device works too.</li>
      <li><b>About 15 minutes per project</b>If you finish sooner, the rest is time for questions 🙂</li>
      <li><b>Order of the ships</b>We set it just before the call. If you have a strong preference, just tell us.</li>
      <li><b>Join the chat</b>During the call, drop links to your project and to where people can reach you.</li>
    </ol>

    <h2>Questions?</h2>
    <p>Write to <a href="mailto:hello@bitcoinship.show">hello@bitcoinship.show</a>, or find us on <a href="https://x.com/bitcoinshipshow">X</a> and <a href="https://njump.me/npub1mtjn0yp705hvgszssf2ddjpzk3zzjzgvu58dwwpkxqud0hde6fxss7cwyw">Nostr</a>.</p>

    <p class="ahoy">Ahoy, pirate! 🏴‍☠️</p>

    <a class="back" href="/">← Back to bitcoinship.show</a>
  </div>
</section>

<script data-goatcounter="https://bitcoinshipshow.goatcounter.com/count" async src="//gc.zgo.at/count.js"></script>
</body>
</html>
