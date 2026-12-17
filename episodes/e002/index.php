<?php
/**
 * /episodes/e002/ — Expedition 02, Tue 3 Nov 2026. Public replay + recap page.
 * The page itself is partials/episode.php; this file is only the episode data.
 *
 * Sources: the public YouTube replay Lexgmk2FZUY ("Expedition 002 (full
 * recording)", 1:32:17, no chapters) with a local Whisper transcript, and the
 * crew's run notes. The replay starts in the middle of AJ's news digest. The
 * public call ends at 91:36 ("I will just shut down the stream"), so nothing
 * off the record is used. Product names are corrected where the transcript
 * garbles them (app block height / block height dot com = atblockheight.com,
 * Ventiuno = Veintiuno, loot 16 = LUD-16, core rooms = quorums).
 *
 * Images: full 16:9, never cropped; replay frames have the call overlay
 * (webcam tiles, chat, zap ticker) blurred, the shared screen stays sharp.
 * Built by Hermes/image-gen/2026-12-01-shipshow-e001-episode-page/build_episode_images.py e002.
 */
require __DIR__ . '/../../partials/boot.php';

$EP = [
    'code'        => 'E002',
    'num'         => '02',
    'slug'        => 'e002',
    'date'        => '2026-11-03',
    'date_label'  => 'Tue 3 Nov 2026',
    'published'   => '2026-12-02',
    'title'       => 'Bitcoin Shipshow E002: Antidote, Brainstorm, La Crypta',
    'desc'        => 'Replay and recap of Bitcoin Shipshow E002: Antidote’s London Bitcoin hub, Brainstorm web-of-trust search on Nostr, La Crypta’s LaWallet, and Blockheight.',
    'h1'          => 'Expedition 02: Antidote, Brainstorm and La Crypta',
    'lede'        => 'Expedition 02 went out live on 3 November 2026. A London hub that turns Bitcoin builders into startups, a search engine that ranks results by the people you trust, Lightning addresses for a whole Latin American community, and meeting times set by block height, plus a painting sold before it was painted and a block-height guessing game.',
    'yt'          => 'Lexgmk2FZUY',
    'duration'    => 'PT1H32M17S',
    'upload_date' => '2026-11-30',
    'poster'      => 'img/episodes/e02-antidote-engine.jpg',
    'poster_alt'  => 'Bitcoin Shipshow E02 live: the Antidote site, The Bitcoin Start-up Engine, on the shared screen',
    'og_image'    => 'https://bitcoinship.show/img/og-shipshow-e002.jpg',
    'og_image_alt'=> 'Bitcoin Shipshow Expedition 02, Tue 3 Nov 2026: replay and recap. The Antidote, Brainstorm, La Crypta and Blockheight logos with screenshots of their sites and the game.',
    'chapters'    => [
        [0,    'The news digest and pirate’s tears'],
        [281,  'Anik Malcolm: a painting sold before it was painted'],
        [885,  'Antidote: London’s Bitcoin hub'],
        [1648, 'Brainstorm: search through the people you trust'],
        [3019, 'The game: guess the block height'],
        [3562, 'La Crypta and LaWallet'],
        [4992, 'Bitcoin events this month'],
        [5068, 'Blockheight: meeting times by block height'],
        [5478, 'Open dock and goodbye'],
    ],
    'guests' => [
        'antidote' => [
            'name' => 'Antidote', 'logo' => 'img/guests/antidote.png', 't' => 885,
            'presenter' => 'Ben Cousens',
            'line' => 'A Bitcoin startup accelerator with a home: desks, events and a media studio in London, for builders and anyone curious.',
            'facts' => [
                ['What', 'A startup accelerator for Bitcoin builders, and a London Bitcoin hub'],
                ['Space', 'One floor, 32 desks, a chill zone and a podcast studio open to anyone recording in London'],
                ['Events', 'BitDevs London, talks on freedom tech and policy, a mempool dev day'],
                ['Model', 'Invests in the startups it houses; sponsors and benefactors cover costs for now'],
                ['Next', 'Weekly open days, build-with-Bitcoin sessions for fintech developers, Project SafetyNet'],
            ],
            'links' => [['antidotebtc.com', 'https://antidotebtc.com']],
        ],
        'brainstorm' => [
            'name' => 'Brainstorm', 'logo' => 'img/guests/brainstorm.png', 't' => 1648,
            'presenter' => 'Avi Burra (NosFabrica)',
            'line' => 'Search where the results come through the people you trust: a web-of-trust engine on Nostr that filters out spam, scams and bots.',
            'facts' => [
                ['What', 'Search ranked by your web of trust, built on Nostr'],
                ['How', 'Who you follow, and who they trust, forms your trust map; results rank by how close they sit to your people'],
                ['Yours', 'The trust map belongs to you and travels to any app that plugs into the engine'],
                ['Finds', 'People, notes, media, events, places from BTC Map, music and listings'],
                ['For devs', 'A developer link at the bottom of brainstorm.world shows how to integrate it'],
            ],
            'links' => [['brainstorm.world', 'https://brainstorm.world'], ['Regulars', 'https://askregulars.world']],
        ],
        'la-crypta' => [
            'name' => 'La Crypta', 'logo' => 'img/guests/lacrypta.png', 't' => 3562,
            'presenter' => 'Agustin Kassis',
            'line' => 'A Buenos Aires Bitcoin community that teaches Bitcoin by using it, and builds open-source tools such as LaWallet.',
            'facts' => [
                ['What', 'A Bitcoin-only community and hub in Buenos Aires, in a hundred-year-old house with a crypt'],
                ['Events', 'LaBitConf, and parties where Bitcoin is the only way to pay'],
                ['LaWallet', 'Open-source Lightning addresses, NFC cards and Nostr Wallet Connect for a whole community'],
                ['Network', 'Veintiuno, a federation of more than 26 Latin American Bitcoin communities'],
                ['Builders', 'More than 60 projects across five hackathons this year'],
            ],
            'links' => [['lacrypta.ar', 'https://lacrypta.ar'], ['LaWallet', 'https://lawallet.io'], ['Veintiuno', 'https://veintiuno.lat']],
        ],
        'blockheight' => [
            'name' => 'Blockheight', 'logo' => 'img/guests/blockheight.png', 't' => 5068,
            'presenter' => 'Anik Malcolm',
            'line' => 'Set a meeting time as a Bitcoin block height, send one link, and everyone sees it in their own time zone.',
            'facts' => [
                ['What', 'A converter between dates and Bitcoin block heights, both ways'],
                ['Why', 'No more time-zone maths, or daylight-saving mix-ups, for calls across the world'],
                ['How', 'Enter a time in your zone, copy the link with the estimated block height, send it'],
                ['Status', 'A website for now, built by Anik with his son; an app is planned'],
            ],
            'links' => [['atblockheight.com', 'https://atblockheight.com'], ['Anik Malcolm', 'https://anikmalcolm.com']],
        ],
    ],
    /* name => [seconds into the replay | URL of the project's page, caption, alt];
       files img/episodes/e02-<name>.jpg and e02-<name>-640.jpg */
    'img_prefix' => 'e02-',
    'shots' => [
        'site-anik'          => ['https://anikmalcolm.com/', 'Anik Malcolm’s site: “depicting Bitcoin”, with his exhibitions, commissions and press.', 'The Anik Malcolm website with a dark hero image of a cube and the name Anik Malcolm'],
        'antidote-engine'    => [960, 'Antidote on the show: “The Bitcoin Start-up Engine”, investing in and building Bitcoin startups.', 'The Antidote website on the shared screen during the show: The Bitcoin Start-up Engine, with an Apply as Founder button'],
        'site-antidote-hub'  => ['https://antidotebtc.com/members', 'The hub: “Work in London’s Bitcoin Hub”.', 'The Antidote members page: Work in London’s Bitcoin Hub, over a photo of the space'],
        'site-brainstorm'    => ['https://brainstorm.world/', 'brainstorm.world: “Search through the people you trust.”', 'The Brainstorm search page with the tagline Search through the people you trust'],
        'brainstorm-coffee'  => [2340, 'Regulars, built on Brainstorm: Coffee Station in San Salvador, ready to rate, with places nearby.', 'The Regulars app on the shared screen: Coffee Station, a coffee shop, with a Nearby list, a map pin and a Rate this place button'],
        'game'               => [3180, 'The game: shoot the wall to reveal the clue, then guess the block height when it happened.', 'The Shipshow game board: Shoot the wall to reveal, Guess the block height, round 1 of 3'],
        'site-lacrypta'      => ['https://lacrypta.ar/en', 'La Crypta: “Building hyperbitcoinization”, from Buenos Aires.', 'The La Crypta website in English: Building Hyperbitcoinization, with Connect, Build and Invest'],
        'site-veintiuno'     => ['https://veintiuno.lat/', 'Veintiuno: “La Cruzada Bitcoiner”, Bitcoin communities across Latin America.', 'The Veintiuno website: La Cruzada Bitcoiner, Bitcoin communities in Latin America, with a map button'],
        'lawallet-interop'   => [4440, 'LaWallet on the show: “Interoperability or DEATH.”', 'The LaWallet site on the shared screen during the show: Interoperability or DEATH, with a grid of wallet logos'],
        'site-lawallet-nfc'  => ['https://lawallet.io/#nfc-cards', 'LaWallet NFC cards: branded payment cards for a community.', 'The LaWallet page: Create custom NFC cards, with a grid of card designs'],
        'site-blockheight'   => ['https://atblockheight.com/', 'Blockheight: the current block, date to block, and block to date.', 'The Blockheight website: the current block height in orange, with Date to block and Block to date converters'],
    ],
    'crew'  => 'Tomek hosted, AJ brought the news and steered the call, Tom ran the game. Freedom Tech supports the show. Times in this recap point to the YouTube replay, which starts in the middle of the news digest: screenshots marked ▶ play the show from that moment, screenshots marked ↗ open the project’s own site.',
    'links' => [
        ['Antidote', 'https://antidotebtc.com'],
        ['Brainstorm', 'https://brainstorm.world'],
        ['Regulars', 'https://askregulars.world'],
        ['La Crypta', 'https://lacrypta.ar'],
        ['LaWallet', 'https://lawallet.io'],
        ['Veintiuno', 'https://veintiuno.lat'],
        ['Blockheight', 'https://atblockheight.com'],
        ['Anik Malcolm', 'https://anikmalcolm.com'],
        ['Awesome Bitcoin Events', 'https://awesomebitcoinevents.com'],
        ['Freedom Tech', 'https://www.freedomtech.co'],
        ['Watch E002 on YouTube', 'https://www.youtube.com/watch?v=Lexgmk2FZUY'],
    ],
    'prev'  => ['Expedition 01, 6 Oct 2026', '/episodes/e001/'],
    'next'  => ['Expedition 03, 1 Dec 2026', '/episodes/e003/'],
];

$EP['article'] = <<<'HTML'
      <h3 id="digest" data-toc="News digest">Before the demos: the news digest</h3>
      <p>The replay picks up in the middle of AJ’s news digest. The good news came first: Zach from IndeeHub, one of the guests on Expedition 01, “just shipped a baby boy”. AJ also pointed to Bitcoin Roots, a full node project that ports many Bitcoin Knots features onto versions of Bitcoin Core, and then kept it short, “because the pirate’s tears section is way bigger.” <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=0s" data-t="0">▶ 0:00</a></p>
      <h4>Pirate’s tears</h4>
      <ul class="ep-keys">
        <li><b>The PHP issues</b> that had much of the internet scrambling a few weeks earlier, and then vanished from the news cycle.</li>
        <li><b>Coldcard’s accounts:</b> a hacker got into Coldcard’s Telegram and X accounts and posted phishing from accounts that looked legitimate, and NVK’s Telegram was compromised too.</li>
        <li><b>A large hack at Binance,</b> two days before the show.</li>
        <li><b>mSecure,</b> the password manager, telling current and former customers to secure everything stored in it, from passwords to two-factor codes and passkeys.</li>
      </ul>
      <blockquote><p>It is a complete ship show out there.</p><cite>AJ</cite></blockquote>
      <p>Last, the Plan B Forum in Lugano, where some visitors complained about too much Tether on stage. AJ’s answer: “I go to a handful of talks and then I go find my people.” One of those people was the first guest.</p>

      <h3 id="anik" data-toc="Anik Malcolm">Anik Malcolm: a painting sold before it was painted</h3>
      <p>Anik Malcolm, the artist behind <i>The Whole Entire Universe</i>, told the story of Lugano. Instead of posting daily progress pictures and selling at the end, he put a painting up for sale before he had started it, with a photo of a blank canvas. He found it had never been done formally in the art world, and did not expect it to work. It sold within two hours, for 0.123 BTC, a price he had posted publicly, and the buyer bought it to display somewhere else, not for his own collection. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=281s" data-t="281">▶ 4:41</a></p>
      <blockquote class="ep-pull"><p>It’s like testament to the value that we hold as Bitcoin culture makers.</p><cite>Anik Malcolm</cite></blockquote>
[[shot:site-anik]]
      <p>On Lugano itself, he hopes a more Bitcoin-centric organisation, maybe with a smaller budget, will make the next edition “much realer”. AJ asked about <i>The Whole Entire Universe</i>, which was screened at Bitcoin FilmFest. It is a multi-year project, “I see it pretty much as my life’s work”, and he recently noticed that White Paper Day and the Genesis block, 3 January, are 64 days apart: 64 is the key number in the piece.</p>

      <h3 id="antidote">Antidote: London’s Bitcoin hub</h3>
[[guest:antidote]]
      <p>Ben Cousens, a former venture capitalist and now Chief Strategy Officer at ZBD, described Antidote as two things. First, a startup accelerator for Bitcoin builders, with an incubator for founders. Second, a London Bitcoin hub, because coming back from America he was “disgusted” to find the UK had so few Bitcoin spaces. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=931s" data-t="931">▶ 15:31</a></p>
[[shots:antidote-engine,site-antidote-hub]]
      <blockquote class="ep-pull"><p>I’m a broad church Bitcoiner, which means that like I think that just getting together and meeting IRL and discussing things gets more stuff done.</p><cite>Ben Cousens, Antidote</cite></blockquote>
      <h4>What happens there</h4>
      <ul class="ep-keys">
        <li><b>BitDevs London</b> now meets at Antidote, after moving around the city for years.</li>
        <li><b>Politics and policy:</b> Steve Baker, a reasonably well-known British politician, came in to talk about freedom and freedom technology.</li>
        <li><b>A mempool dev day,</b> a whole day of developers, Ben’s favourite day of the year at Antidote.</li>
        <li><b>The space:</b> one floor with 32 desks (down from 40, to make room for events and a chill zone), and a podcast and media studio built by Charlie, the community lead, open to anyone recording media in London.</li>
      </ul>
      <h4>What’s next</h4>
      <p>A more regular rhythm, maybe one day a week when anyone can turn up and work, with breakfast, a lunchtime chat and the pub at the end of the day. Sessions to help London’s fintech developers build apps with Bitcoin, using tools like the Breeze SDK. And a news night that Ben called BitDevs for people who aren’t technical, which AJ jokingly said sounded a lot like her digest. The business model: Antidote makes money from the shares it holds in its startups; for now it loses money, so a benefactor or corporate sponsorship model is coming.</p>
      <h4>Project SafetyNet</h4>
      <p>Asked from the call about Project SafetyNet, Ben shared some fresh news for the show: two engineers are on it, the team and company will be unveiled in January as part of an Antidote cohort, and an MVP is hoped for in about six months. The idea is to create multisig quorums with friends and family, using Apple devices at the most basic level. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=1473s" data-t="1473">▶ 24:33</a></p>

      <h3 id="brainstorm">Brainstorm: search through the people you trust</h3>
[[guest:brainstorm]]
      <p>Avi Burra, one of the co-founders of NosFabrica, put it in one line: <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=1743s" data-t="1743">▶ 29:03</a></p>
      <blockquote class="ep-pull"><p>Brainstorm is search where the results come through the people you trust.</p><cite>Avi Burra, Brainstorm</cite></blockquote>
      <p>The problem: “Every search box and every feed that exists today is flooded with spam, scams, and slop.” The old fix was one central company deciding for everyone who is real, and that no longer works when identity is free and captchas fail. Brainstorm turns it around. You tell it who you trust, it follows who those people trust, and it builds a map of the internet from your own perspective. Search for a restaurant, a book, a podcast or a person, and results rank by how close they sit to your people, “not by who paid more or who gamed the algorithm”.</p>
      <blockquote><p>And your trust map belongs to you. It doesn’t belong to us.</p><cite>Avi Burra</cite></blockquote>
[[shot:site-brainstorm]]
      <h4>The demo</h4>
      <ul class="ep-keys">
        <li><b>No login needed:</b> anyone can search at brainstorm.world and get the “house perspective”. A search for the show found its account, notes, media and the next Shipshow event.</li>
        <li><b>Places:</b> a search for coffee listed places from the BTC Map API, such as Coffee Station in El Salvador, which accepts bitcoin.</li>
        <li><b>Listings:</b> a coffee listing showed up because the seller is followed by people in Avi’s network; the purchase itself happens off Brainstorm, on a marketplace, paid in bitcoin.</li>
        <li><b>Events and notes:</b> Luma events are pulled in, and notes from accounts he does not follow surface when they sit close enough in his trust network.</li>
        <li><b>Fake accounts:</b> type a well-known name and the impostors used to come up first; a web-of-trust score shows which one the people you know actually follow.</li>
      </ul>
      <h4>Regulars, an app built on Brainstorm</h4>
      <p>At askregulars.world, a pilot app reads every BTC Map restaurant. Avi switched his location to San Salvador and gave Coffee Station five stars. Ratings are weighted by how far the rater sits from you in the trust graph, so a thousand bots spamming a place with good or bad ratings won’t show up. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=2289s" data-t="2289">▶ 38:09</a></p>
[[shot:brainstorm-coffee]]
      <p>Part of the demo stalled: Avi had asked the team for a code freeze, but “someone was rather enthusiastic” about pushing code during the show. For developers, the link at the bottom of brainstorm.world explains how to plug Brainstorm into your own app.</p>

      <h3 id="game">The game: guess the block height</h3>
      <p>Each round showed a moment in history hidden behind a wall. Players, signed in with Nostr if they wanted their avatar on deck, fired a pirate ship’s cannon to reveal the clue, then had 45 seconds to guess the block height when it happened. Round one was “the slap heard around the world” at the Oscars, round two the Olympics, where the best guess was 136 blocks off. The top three met in a final showdown, with a cannon to fire pirates at each other. The prize was 10,000 sats; CoinOS was down that day, so the winner, Eric, was paid by hand. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=3019s" data-t="3019">▶ 50:19</a></p>
[[shot:game]]

      <h3 id="la-crypta">La Crypta: Bitcoin by experience, and LaWallet</h3>
[[guest:la-crypta]]
      <p>Agustin Kassis, a Bitcoiner since 2013, brought La Crypta from Buenos Aires: Lightning payments, point-of-sale systems, cards and events, including LaBitConf, “one of the oldest Bitcoin conferences in the world”. Their method is simple: <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=3562s" data-t="3562">▶ 59:22</a></p>
      <blockquote class="ep-pull"><p>The way we actually address this is by teaching people Bitcoin through experience. I believe that it’s the best way to do it.</p><cite>Agustin Kassis, La Crypta</cite></blockquote>
      <p>Nobody learned the internet in a workshop or from a book, he said. At their Halloween party about 200 people came, and Bitcoin was the only way to get a drink or food: “There’s no way you actually going to come here and get out without actually experiencing Bitcoin.” And yes, they are keeping the name. They are the only Bitcoin community with “crypto” in its name, and everyone who knows them knows they are Bitcoin maxis; it suits the house too, a hundred-year-old building with a crypt in the basement.</p>
[[shots:site-lacrypta,site-veintiuno]]
      <h4>LaWallet: Lightning addresses for everyone</h4>
      <p>LaWallet is what La Crypta uses to onboard people who know nothing about Bitcoin. Email has been around since 1971 and everyone understands a name, an @ and a domain, so Lightning addresses (LUD-16) are the door: send sats as easily as an email. LaWallet gives every member a Lightning address, connects wallets through Nostr Wallet Connect and runs Bolt Card NFC cards, all open source. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=4048s" data-t="4048">▶ 67:28</a></p>
[[shots:lawallet-interop,site-lawallet-nfc]]
      <ul class="ep-keys">
        <li><b>For communities:</b> Veintiuno, a federation of more than 26 Latin American communities, is the target. The goal: every community runs its own node and stack and hands out instant wallets and cards, then users run their own nodes and serve family and friends.</li>
        <li><b>Admin:</b> users, cards and addresses on your own domain; an address can point to another Lightning address or to your own wallet through NWC; login with passkeys.</li>
        <li><b>At the Halloween party:</b> guests got an NFC card with a QR code and sats back from their ticket, even if they had paid in fiat, so they could pay with the card as easily as with fiat.</li>
        <li><b>Standards:</b> NWC, LUD-21 for payment verification, Bolt Cards, NIP-05, NIP-57 zaps, LUD-16 and NIP-46; next on his wish list, LUD-22 webhooks for payments.</li>
        <li><b>Stack:</b> TypeScript, Next.js, React, Tailwind, Prisma and Postgres, deployable for free on Vercel or Netlify, with support for Umbrel and Start9 (the Umbrel app was about to be merged). There is a web app, plus Android and iOS apps.</li>
      </ul>
      <h4>Easy mode in El Salvador</h4>
      <p>La Crypta counts about 70 very active members in Buenos Aires. Asked about circular economies, Agustin pointed to Berlin, El Salvador, with about 160 merchants: on one trip he onboarded three merchants in a week by himself, “easy mode” compared with Buenos Aires, where most people don’t care. La Crypta also works as a hub for builders: more than 60 projects took part in its five hackathons this year. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=4798s" data-t="4798">▶ 79:58</a></p>

      <h3 id="events" data-toc="Events this month">Where to meet Bitcoiners in November</h3>
      <p>Tomek pointed to the Bitcoin Circular Economies Summit in El Salvador two weeks after the show, and to Awesome Bitcoin Events, his open directory of Bitcoin events and meetups, with about 30 events in November alone: Bitfest in Manchester, Mexico, and a Bitcoin event in Rome on 14 November. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=4992s" data-t="4992">▶ 83:12</a></p>

      <h3 id="blockheight">Blockheight: meeting times by block height</h3>
[[guest:blockheight]]
      <p>Anik came back for a quick pitch, for something he has been building with his son. Everyone he talks to has the same problem: a call with people in different parts of the world, a time-zone calculation, and someone turning up an hour late, especially when countries switch daylight saving on different weekends. <a class="ep-at" href="https://www.youtube.com/watch?v=Lexgmk2FZUY&amp;t=5130s" data-t="5130">▶ 85:30</a></p>
      <blockquote class="ep-pull"><p>But we have block heights.</p><cite>Anik Malcolm</cite></blockquote>
      <p>You enter the time you want, say Wednesday at eight in your own time zone, and Blockheight turns it into an estimated block height. Copy the link with that block height and send it: “you just send one link to a group of people and they see it in their local time zone.” It is a website for now, which he keeps on his phone like an app; a real app is planned. AJ said she and Anik already schedule their calls this way. It also works backwards, from past blocks down to negative numbers before the Genesis block, just for fun.</p>
[[shot:site-blockheight]]
HTML;

require __DIR__ . '/../../partials/episode.php';
