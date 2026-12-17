<?php
/**
 * /episodes/e003/ — Expedition 03, Tue 1 Dec 2026. Public replay + recap page.
 * The page itself is partials/episode.php; this file is only the episode data.
 *
 * Sources: the public YouTube replay 68ncVIXLtGc (1:27:30, no chapters) with a
 * local Whisper transcript, and the crew's own OBS capture
 * (Videos/2026-12-01 12-04-44.mp4) for BitcoinWalk: the YouTube replay stops
 * as Endo starts (87:15). That capture ends during the BitcoinWalk Q&A, before
 * the goodbye, so nothing off the record is used. Product names are corrected
 * where the transcript garbles them (rugby / Rigby = ReGBY, arcade = Arkade,
 * we Satoshi = WeSatoshis, net 57 = NIP-52); slide text is read off the frames.
 * The ReGBY presenter's call label was "ReGBY Rep.", so no name is given.
 *
 * Images: full 16:9, never cropped; one shot of the call, the rest are the
 * projects (their demos on the show and captures of their own sites). Built by
 * Hermes/image-gen/2026-12-01-shipshow-e001-episode-page/build_episode_images.py e003.
 */
require __DIR__ . '/../../partials/boot.php';

$EP = [
    'code'        => 'E003',
    'num'         => '03',
    'slug'        => 'e003',
    'date'        => '2026-12-01',
    'date_label'  => 'Tue 1 Dec 2026',
    'published'   => '2026-12-02',
    'title'       => 'Bitcoin Shipshow E003: WeSatoshis, ReGBY, BitcoinWalk',
    'desc'        => 'Replay and recap of Bitcoin Shipshow E003: the WeSatoshis bitcoin hardware card, ReGBY 8-digit pairing codes over Nostr, and BitcoinWalk weekly walking meetups.',
    'h1'          => 'Expedition 03: WeSatoshis, ReGBY and BitcoinWalk',
    'lede'        => 'Expedition 03 went out live on 1 December 2026. A card that spends bitcoin with no phone and no app, an 8-digit code that pairs two Nostr users in under a minute, and a weekly walk that has become one of the biggest Bitcoin meetup brands, plus the news and a pirate party game.',
    'yt'          => '68ncVIXLtGc',
    'duration'    => 'PT1H27M30S',
    'upload_date' => '2026-12-02',
    'poster'      => 'img/episodes/e03-live-regby.jpg',
    'poster_alt'  => 'Bitcoin Shipshow E03 live: the ReGBY merchant and customer screens side by side during the demo',
    'og_image'    => 'https://bitcoinship.show/img/og-shipshow-e003.jpg',
    'og_image_alt'=> 'Bitcoin Shipshow Expedition 03, Tue 1 Dec 2026: replay and recap. The WeSatoshis, ReGBY and BitcoinWalk logos with screenshots of their demos and sites.',
    'chapters'    => [
        [0,    'Pre-show countdown'],
        [904,  'Welcome aboard and the news digest'],
        [1479, 'Pirate’s tears'],
        [1787, 'WeSatoshis: a bitcoin card, no phone needed'],
        [3454, 'ReGBY: 8-digit pairing codes over Nostr'],
        [4620, 'The game: a pirate’s three trials'],
        [5235, 'BitcoinWalk (the replay stops here)'],
    ],
    'guests' => [
        'wesatoshis' => [
            'name' => 'WeSatoshis', 'logo' => 'img/guests/wesatoshis.png', 't' => 1787,
            'presenter' => 'Moti',
            'line' => 'A pocket bitcoin card: a hot wallet on its own hardware, for spending on the go without a phone, a laptop or an app store.',
            'facts' => [
                ['What', 'A credit-card-sized hot wallet with its own screen and four buttons'],
                ['Inside', 'A pure SPV Bitcoin client, Arkade for fast payments, and a Nostr engine'],
                ['Pays', 'On-chain bitcoin, Lightning through Arkade or your own node (NWC), and zaps'],
                ['Also', 'Multisig signer, air-gapped cold wallet companion, top-ups to a no-KYC card'],
                ['Servers', 'None run by WeSatoshis'],
            ],
            'links' => [['wesatoshis.com', 'https://wesatoshis.com']],
        ],
        'regby' => [
            'name' => 'ReGBY', 'logo' => 'img/guests/regby.png', 't' => 3454,
            'presenter' => 'the ReGBY team (ZenTenApp)',
            'line' => 'A pairing protocol: an 8-digit code, valid for one minute, introduces two Nostr users so they can talk or pay privately.',
            'facts' => [
                ['What', 'A short-code pairing protocol on Nostr, inspired by Poland’s BLIK codes'],
                ['How', 'Encrypted Nostr DMs through a broker that holds no funds and no keys'],
                ['Code', 'Four pairs of digits, colour-coded red, green, blue, yellow; one minute, single use'],
                ['Uses', 'Paying a merchant, connecting a remote signer, opening a gate, moving data'],
                ['Status', 'Reference implementation and server are open source; almost production ready'],
            ],
            'links' => [['Demo', 'https://regby.nostr.box/'], ['GitHub', 'https://github.com/ZenTenApp/regby-middleware'], ['Protocol', 'https://github.com/ZenTenApp/regby-middleware/blob/main/docs/protocol.md']],
        ],
        'bitcoinwalk' => [
            'name' => 'BitcoinWalk', 'logo' => 'img/guests/bitcoinwalk.png', 't' => 5235,
            'presenter' => 'Endo',
            'line' => 'Weekly walking meetups for Bitcoiners: no venue, no booking, just a walk and a talk, in cities around the world.',
            'facts' => [
                ['What', 'A walking meetup every Saturday, hosted locally in many cities'],
                ['Built on', 'Nostr: every walk is a calendar event on relays, so it shows up in Nostr calendars'],
                ['App', 'Walkie Talkie on Zapstore: walk details and Nostr group chats'],
                ['For hosts', 'A free logo set per city, or a dedicated relay you can move to your own node'],
                ['Sister site', 'satwalk.org, the same walks without the word Bitcoin'],
            ],
            'links' => [['bitcoinwalk.org', 'https://bitcoinwalk.org'], ['satwalk.org', 'https://satwalk.org'], ['Walkie Talkie', 'https://zapstore.dev/apps/org.bitcoinwalk.walkietalkie']],
        ],
    ],
    /* name => [seconds into the replay | URL of the project's page, caption, alt];
       files img/episodes/e03-<name>.jpg and e03-<name>-640.jpg */
    'img_prefix' => 'e03-',
    'shots' => [
        'deck'                   => [1740, 'The deck on Expedition 03: builders, regulars and the crew, live on the call.', 'Grid of Bitcoin Shipshow participants on camera during Expedition 03, with the chat on the right'],
        'wesatoshis-hotwallet'   => [1830, 'Moti’s first slide: “Not cold storage. A hot wallet with its own hardware.”', 'WeSatoshis slide: Not cold storage. A hot wallet with its own hardware. Cold storage for savings you rarely touch, WeSatoshis for money you spend on the go'],
        'wesatoshis-engines'     => [1920, '“Three engines inside one card”: a pure SPV client, Arkade, and a Nostr engine.', 'WeSatoshis slide: Under the hood, three engines inside one card. Bitcoin pure SPV client, second layer Arkade, Nostr engine'],
        'site-wesatoshis'        => ['https://wesatoshis.com/', 'The WeSatoshis site: “Spend bitcoin with a card. Not an app.”', 'The WeSatoshis Labs website: Spend bitcoin with a card. Not an app. With the card pictured and Get yours and Watch the demo buttons'],
        'site-wesatoshis-device' => ['https://wesatoshis.com/#hardware', 'The device: a hinged cover, its own display and physical buttons.', 'The WeSatoshis device page: a render of the pocket card with its hinged cover, display and buttons'],
        'wesatoshis-card'        => [2760, 'The card itself on camera during the demo.', 'The WeSatoshis card held up to the camera, its screen lit, during the Bitcoin Shipshow demo'],
        'regby-pair'             => [4020, 'ReGBY on the show: the merchant’s code 83 79 10 28, redeemed by the customer, who now knows the merchant’s npub.', 'ReGBY demo with Merchant and Customer panes: a QR code and the code 83 79 10 28, redeemed by an npub, with the content shown on the customer side'],
        'site-regby'             => ['https://regby.nostr.box/', 'The ReGBY demo: pick Merchant or Customer and log in with a demo key, a signer or an SSH key.', 'The ReGBY demo page: Simple Pairing Communications Protocol, Merchant and Customer tabs, and login buttons'],
        'site-regby-github'      => ['https://github.com/ZenTenApp/regby-middleware', 'The open-source ReGBY middleware: the broker between merchant and customer.', 'The regby-middleware repository on GitHub with its readme diagram of merchant, broker and customer'],
        'site-bitcoinwalk'       => ['https://bitcoinwalk.org/', 'bitcoinwalk.org: “Good company. One walk at a time.”', 'The BitcoinWalk website: Good company. One walk at a time. With Find a walk and Start a walk buttons'],
        'site-satwalk'           => ['https://satwalk.org/', 'satwalk.org: the same Saturday walks, “a walk and a talk about freedom”, without the word Bitcoin.', 'The Satwalk website: every Saturday we go for a walk with our local community and talk freedom'],
        'site-walkietalkie'      => ['https://zapstore.dev/apps/org.bitcoinwalk.walkietalkie', 'Walkie Talkie, the BitcoinWalk companion app, on Zapstore.', 'The Zapstore listing for Walkie Talkie by BitcoinWalk with app screenshots'],
    ],
    'crew'  => 'Tomek hosted, AJ brought the news, Tom ran the game. Freedom Tech supports the show. Times in this recap point to the YouTube replay: screenshots marked ▶ play the show from that moment, screenshots marked ↗ open the project’s own site.',
    'links' => [
        ['WeSatoshis', 'https://wesatoshis.com'],
        ['ReGBY demo', 'https://regby.nostr.box/'],
        ['ReGBY on GitHub', 'https://github.com/ZenTenApp/regby-middleware'],
        ['BitcoinWalk', 'https://bitcoinwalk.org'],
        ['Satwalk', 'https://satwalk.org'],
        ['Freedom Tech', 'https://www.freedomtech.co'],
        ['Watch E003 on YouTube', 'https://www.youtube.com/watch?v=68ncVIXLtGc'],
    ],
    'prev'  => ['Expedition 02, 3 Nov 2026', '/episodes/e002/'],
    'next'  => ['Next: Expedition 04, Tue 5 Jan 2027', '/'],
];

$EP['article'] = <<<'HTML'
      <h3 id="digest" data-toc="News digest">Before the demos: the news digest</h3>
      <p>Tomek opened the third expedition with his camera still lost somewhere, and the usual promise: every first Tuesday of the month, show what has been shipped in Bitcoin, Nostr and Lightning over the last month. AJ took the news, after first reassuring everyone that the crew are “not intelligence agents”. <a class="ep-at" href="https://www.youtube.com/watch?v=68ncVIXLtGc&amp;t=904s" data-t="904">▶ 15:04</a></p>
[[shot:deck]]
      <ul class="ep-keys">
        <li><b>A song about the Coldcard exploit.</b> Crypto Donkey, a UK developer who won a NosFabrica hackathon earlier in the year, also makes music and AI videos. His track <i>Random Number Generator</i>, about the Coldcard exploit, was played at the Saturday night party at Bitfest, “old-school Prodigy vibes”, and the crew played 20 seconds of it on the show.</li>
        <li><b>Sidecar,</b> one of the guests on Expedition 01, shipped a release that publishes articles and recipes: a tab with previews, markdown with ingredients and directions, and cover images.</li>
        <li><b>The Electronic Frontier Foundation</b> published a piece on how tech companies treat privacy, timely with camera glasses like the Ray-Ban Metas turning up everywhere.</li>
        <li><b>A library of privacy tools</b> for sovereign people, which AJ admitted is on a “never-ending to-do list”.</li>
      </ul>
      <h4>Pirate’s tears</h4>
      <p>AJ’s segment for things that made her sad, mad or roll her eyes. First: Bitfest was a great event and “also a super spreader event”, with 20 to 25 people down the week after, AJ among them. Second: a dating site for Bitcoiners, which she called an online honeypot: “you’re more likely to join it and then end up having your details hacked.” <a class="ep-at" href="https://www.youtube.com/watch?v=68ncVIXLtGc&amp;t=1479s" data-t="1479">▶ 24:39</a></p>

      <h3 id="wesatoshis">WeSatoshis: a bitcoin card that needs no phone</h3>
[[guest:wesatoshis]]
      <p>Moti came aboard with WeSatoshis, and started by clearing up the most common mix-up about it:</p>
      <blockquote class="ep-pull"><p>Many people confuse, this is not a cold storage, it’s a hot wallet.</p><cite>Moti, WeSatoshis</cite></blockquote>
      <p>You keep savings on a hardware wallet already, so why not use dedicated hardware for spending too? His case: on the go we are locked into Google and Apple, who decide which apps go in or out, fake wallet apps slip into the stores, countries decide which apps are allowed, and the phone is online and open to attack around the clock. Bitcoin is decentralized, yet “we access it from a centralized system.” The card needs no permission, is online only when you pay, and does everything “without ever need a laptop or a mobile phone.” <a class="ep-at" href="https://www.youtube.com/watch?v=68ncVIXLtGc&amp;t=1787s" data-t="1787">▶ 29:47</a></p>
[[shots:wesatoshis-hotwallet,wesatoshis-engines]]
      <h4>Three engines inside one card</h4>
      <ol class="ep-steps">
        <li><b>A pure SPV Bitcoin client.</b> It talks to Bitcoin nodes directly and checks block headers on the card, instead of asking an Electrum server or a wallet company. “WeSatoshis does not run any servers.”</li>
        <li><b>Arkade, a second layer,</b> built into the firmware: fast, low-cost payments, including Lightning invoices paid through atomic swaps, with the keys still on the card.</li>
        <li><b>A Nostr engine:</b> Lightning through Nostr Wallet Connect to your own node, plus zaps and contacts over Nostr relays.</li>
      </ol>
[[shots:site-wesatoshis,site-wesatoshis-device]]
      <h4>The demo</h4>
      <p>The card is the size of a credit card, with four buttons (up, down, back, OK) and a version with a cover. The first screen switches between three balances: your own node over NWC, Arkade, and native bitcoin. On camera Moti received a Lightning payment, paid an invoice, and zapped a friend from his Nostr contacts 250 sats, all from the card.</p>
[[shot:wesatoshis-card]]
      <ul class="ep-keys">
        <li><b>A multisig signer:</b> the card can be one key in a 2-of-3.</li>
        <li><b>A cold wallet companion:</b> switched to signer mode, it holds no keys and talks to an air-gapped wallet by QR. Moti built a transaction moving 21,000 sats from cold storage to his spending balance, with the fee suggested from the mempool, signed it on the air-gapped device and broadcast it from the card, “without computers and without a mobile”.</li>
        <li><b>A card for shops that don’t take bitcoin:</b> top up a no-KYC prepaid Mastercard from the card’s balance, then pay anywhere.</li>
        <li><b>Swaps:</b> someone in the chat asked him to mention it, and yes, the card can swap.</li>
        <li><b>Wi-Fi from a QR code:</b> use a phone hotspot, or scan the Wi-Fi QR code of the restaurant you are in.</li>
        <li><b>A tiny miner:</b> from the tools menu, once the battery passes 95% it starts mining on its own chip. “It’s not powerful,” he said, but it mines.</li>
      </ul>
      <p>The point of all of it is a smaller attack surface: desktops and phones run browsers and everything else next to your wallet, so they “always will be hacked again and again”, while a device that does one thing, and is online only when you pay, is much harder to attack. Asked about a metal version, he said metal devices are too expensive to make for now; cards can be engraved to order. WeSatoshis lists the card at €119 on its site, and he plans to bring it to Bitcoin FilmFest.</p>

      <h3 id="regby">ReGBY: pair two Nostr users with an 8-digit code</h3>
[[guest:regby]]
      <p>Next on deck was ReGBY, from ZenTenApp and the Freedom Tech portfolio: a pairing protocol for npubs that uses short codes, carried over Nostr direct messages (NIP-04 and NIP-17) through a broker. The demo played two people at once, a merchant on the left and a customer on the right. <a class="ep-at" href="https://www.youtube.com/watch?v=68ncVIXLtGc&amp;t=3454s" data-t="3454">▶ 57:34</a></p>
      <h4>How a ReGBY payment works</h4>
      <ol class="ep-steps">
        <li><b>The merchant asks for a code.</b> The app sends a DM to a relay; the server replies with eight digits, in four pairs. The code lives for one minute.</li>
        <li><b>The merchant reads it out.</b> “Two six, three eight, three six, one six.”</li>
        <li><b>The customer types it in.</b> The app sends the number, and the server answers with what the merchant attached: nothing, or for example a Lightning invoice.</li>
        <li><b>Both sides now know each other’s npub.</b> The merchant sees that the code was redeemed and by whom, and from then on the two can send receipts or anything else by private DM, without ReGBY.</li>
      </ol>
[[shot:regby-pair]]
      <h4>Why numbers, not QR codes</h4>
      <p>QR codes are fine, he said, but they fail in two ways. Light and distance get in the way, and a large payload is hard to scan. And many people simply avoid them:</p>
      <blockquote><p>A lot of people are afraid of scanning QR or just interacting with the QR. It’s a mental barrier.</p><cite>ReGBY</cite></blockquote>
      <p>With a code, “there is no mental barrier as well, everyone knows numbers.” A code can sit under a QR code as a companion, so the user picks. The colours behind the name, red, green, blue and yellow, label the four pairs: if the customer mishears, they can ask “what was blue again?”</p>
[[shots:site-regby,site-regby-github]]
      <h4>Beyond payments</h4>
      <p>A Nostr client that offers a remote signer today shows a QR code or a long connection string; with ReGBY it could show four pairs of digits, and a signer like Amber would only need a field to type them in. The same goes for opening a gate, a vending machine, or moving data between your own laptop and phone.</p>
      <blockquote><p>The idea is to make the user not deal with long strings, not deal with environmental barriers, not deal with any fear of something that looks weird. Simply numbers.</p><cite>ReGBY</cite></blockquote>
      <h4>Replay attacks, and the BLIK question</h4>
      <p>Playing the attacker, he redeemed a code that had already been used: the attacker got “code expired” and nothing else, no npubs and no content. The real merchant only saw a warning to confirm with the customer. Every demo run took five Nostr events in total, all encrypted DMs, and the server is gated so only the participants involved get their events.</p>
      <p>Tomek asked whether it works like BLIK, the Polish payment codes, where you give the merchant a code from your bank. “Yes, it’s inspired by BLIK,” came the answer, “but because it’s centrally controlled, we didn’t like that, so that’s why we took it and used Nostr instead.” The broker is still a central service for now, but it is open source, and a decentralized version, to be called Glue Codes, is in the works. The protocol is being fine-tuned, a library for apps and websites is coming, and the team is “almost production ready”.</p>

      <h3 id="game">The game: a pirate’s three trials</h3>
      <p>Tom brought a new game, joined by QR code: “an epic journey of tragedy and betrayal, but also empowerment and joy” for a pirate with some issues. Round one, type words from the Bitcoin white paper as fast as you can (“transaction” came out on top). Round two, teams of three steer a boat together and dodge the central bank boats. The final, for the top five: nudge falling drinks into your pirate’s mouth. The prize was 5,000 sats and the Shipshow championship belt, and Eric won it, his second win. <a class="ep-at" href="https://www.youtube.com/watch?v=68ncVIXLtGc&amp;t=4620s" data-t="4620">▶ 1:17:00</a></p>

      <h3 id="bitcoinwalk">BitcoinWalk: a walk and a talk, every Saturday</h3>
[[guest:bitcoinwalk]]
      <p>The YouTube replay stops as Endo starts, so this part is written from the crew’s own recording of the call. Tomek introduced BitcoinWalk as a worldwide initiative where people just walk and talk, and said he had joined walks in several countries. Endo kept it simple:</p>
      <blockquote class="ep-pull"><p>A walking meetup that doesn’t require a venue, so you don’t need to make a booking. You just need to get out there, get with your tribe and go for a walk and have a chat.</p><cite>Endo, BitcoinWalk</cite></blockquote>
      <p>“Away from the screen, away from the noise, and just focus on the signal.” He started it about five years ago as an event on meetup.com, then bought the domain and ran a WordPress site. In September he rebuilt it natively on Nostr, about a week before the PHP vulnerabilities hit the news, so he “didn’t have to stress much”.</p>
[[shots:site-bitcoinwalk,site-satwalk]]
      <h4>Why walking works</h4>
      <p>To Endo a walk is “a kind of a mini conference”, every Saturday, so he does not have to wait for the next big event. He has met hundreds of people on walks, and he finds it the best format for newcomers: in a loud pub it is hard to focus, while on a relaxed walk you can talk to the person next to you, or just listen and chip in. Hosts now walk every Saturday in many cities.</p>
      <blockquote><p>We are all united by this common denominator of 21 million, and then that makes the conversation so much easier.</p><cite>Endo</cite></blockquote>
      <h4>How it is built</h4>
      <ul class="ep-keys">
        <li><b>Every walk is a Nostr calendar event</b> on relays, so walks show up automatically in Nostr event apps such as Club Orange and Satlantis.</li>
        <li><b>satwalk.org</b> is a second door, “a bit of a Trojan horse”: the same Saturday walks, but the word Bitcoin does not appear once, to bring in people who would not come to a Bitcoin event.</li>
        <li><b>Free branding:</b> add /logo after any city page and you get a set of logos to use as you like, on stickers or merch.</li>
        <li><b>A premium tier</b> gives a city a dedicated relay that the hosts can later move onto their own node, so the walks would keep running if the domain or his server went down. “I’m trying here to decentralize and to make this project independent from myself.”</li>
      </ul>
[[shot:site-walkietalkie]]
      <h4>Walkie Talkie</h4>
      <p>The companion app, on Zapstore, shows the details of your next walk and a set of Nostr group chats: a global one, one for your city, one for hosts, and a chat bot that talks about Bitcoin and the walks. On his list: a proximity mesh chat, like BitChat, so people on the same walk can share things even before they are connected. One of the crew summed it up: “you basically have created the biggest brand for Bitcoin meetups active today.”</p>
HTML;

require __DIR__ . '/../../partials/episode.php';
