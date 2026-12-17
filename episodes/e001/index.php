<?php
/**
 * /episodes/e001/ — Expedition 01, Tue 6 Oct 2026. Public replay + recap page.
 * The page itself is partials/episode.php; this file is only the episode data.
 *
 * Sources: the public YouTube replay wkG0b-86teM (1:43:04, its own chapters),
 * the meeting-notes transcript 06OCT2026_FullTranscript.txt (Bitcoin-ShipShow
 * org), and a local Whisper pass over 1:31:40 to the end for the IndeeHub demo,
 * which that transcript stops short of. The stream ends at "goodbye streams",
 * so nothing off the record is in the replay or on this page. Quotes are the
 * speakers' words from those transcripts; product names are corrected where
 * the transcript garbles them (Paxter = Pakstr, Angkor = Angor). On-screen
 * numbers come from the frames (the unfollow warning reads 1,095).
 *
 * Images (Tomek 2026-12-01): full 16:9, never cropped; few shots of the call,
 * mostly the projects (their demos on the show and captures of their own
 * sites). Built by Hermes/image-gen/2026-12-01-shipshow-e001-episode-page/
 * build_episode_images.py e001. In the article, [[shot:name]], [[shots:a,b]]
 * and [[guest:slug]] become a figure, a pair of figures, or the guest's card.
 */
require __DIR__ . '/../../partials/boot.php';

$EP = [
    'code'        => 'E001',
    'num'         => '01',
    'slug'        => 'e001',
    'date'        => '2026-10-06',
    'date_label'  => 'Tue 6 Oct 2026',
    'published'   => '2026-12-01',
    'title'       => 'Bitcoin Shipshow E001: Angor, Sidecar, Pakstr, IndeeHub',
    'desc'        => 'Replay and recap of Bitcoin Shipshow E001: Angor Bitcoin crowdfunding, the Sidecar Nostr signer, Pakstr web app to Android APK, IndeeHub pay-per-second films.',
    'h1'          => 'Expedition 01: Angor, Sidecar, Pakstr and IndeeHub',
    'lede'        => 'The first Bitcoin Shipshow went out live on 6 October 2026. Four builders showed working software on screen: crowdfunding with time-locked bitcoin, a Nostr signer that lives in the browser side panel, a one-command route from web app to signed Android app, and a film platform that pays filmmakers by the second.',
    'yt'          => 'wkG0b-86teM',
    'duration'    => 'PT1H43M4S',
    'upload_date' => '2026-10-07',
    'poster'      => 'img/episodes/e01-live-zap-board.jpg',
    'poster_alt'  => 'Bitcoin Shipshow E01 live: the Whose Zap Is It Anyway game board with a QR code, the guests on camera and the zap chat on the sea backdrop',
    'og_image'    => 'https://bitcoinship.show/img/og-shipshow-e001.jpg',
    'og_image_alt'=> 'Bitcoin Shipshow Expedition 01, Tue 6 Oct 2026: replay and recap. The Angor, Sidecar, Pakstr and IndeeHub logos and screenshots of their sites.',
    'chapters'    => [
        [0,    'Pre-show countdown'],
        [895,  'Welcome aboard and the news digest'],
        [1281, 'Angor: Bitcoin crowdfunding with time locks'],
        [2699, 'Sidecar: a Nostr signer in the side panel'],
        [4334, 'Pakstr: web app to signed Android APK'],
        [5003, 'The game: Whose Zap Is It Anyway?'],
        [5537, 'IndeeHub, then goodbye'],
    ],
    'guests' => [
        'angor' => [
            'name' => 'Angor', 'logo' => 'img/guests/angor.png', 't' => 1281,
            'presenter' => 'Dan Gershony',
            'line' => 'Bitcoin crowdfunding on time-locked UTXOs. Open source, no backend: Nostr relays and Bitcoin indexers only.',
            'facts' => [
                ['What', 'A protocol and app for raising bitcoin in stages'],
                ['How', 'Each investment is split into time-locked Taproot outputs, one per stage'],
                ['Investor', 'Can take the unspent stages back at any time'],
                ['Runs on', 'Desktop and mobile apps, web client at angor.io'],
                ['Backend', 'None run by the team: Nostr relays and Bitcoin indexers'],
            ],
            'links' => [['angor.io', 'https://angor.io'], ['GitHub', 'https://github.com/block-core/angor']],
        ],
        'sidecar' => [
            'name' => 'Sidecar', 'logo' => 'img/guests/sidecar-mark.png', 't' => 2699,
            'presenter' => 'Daniel (dmnyc)',
            'line' => 'A Nostr signer and companion in the browser side panel, for Chrome, Firefox and the browsers built on them.',
            'facts' => [
                ['What', 'A NIP-07 signer browser extension that stays open in the side panel'],
                ['Keys', 'Kept in the browser, encrypted with a PIN: no server, no telemetry'],
                ['Best for', 'Onboarding new users and running many Nostr accounts'],
                ['Also', 'Wallets per account, zaps, Lightning pay card, data recovery'],
                ['Browsers', 'Chrome, Firefox and the browsers built on them'],
            ],
            'links' => [['sidecar.top', 'https://sidecar.top']],
        ],
        'pakstr' => [
            'name' => 'Pakstr', 'logo' => 'img/guests/pakstr.png', 't' => 4334,
            'presenter' => 'Ado (Freedom Tech)',
            'line' => 'An open-source command-line tool: web app in, signed Android APK out, published to Zapstore.',
            'facts' => [
                ['What', 'A command-line tool that packages a web app as an Android app'],
                ['Commands', 'pakstr init, then pakstr run'],
                ['Signing', 'The APK key is derived from a Nostr nsec plus the app ID'],
                ['Builds in', 'A Docker image with the Android SDK, JDK and Gradle'],
                ['Next', 'iOS and desktop'],
            ],
            'links' => [['npm package', 'https://www.npmjs.com/package/pakstr'], ['Freedom Tech', 'https://www.freedomtech.co']],
        ],
        'indeehub' => [
            'name' => 'IndeeHub', 'logo' => 'img/guests/indeehub.png', 't' => 5537,
            'presenter' => 'Zach',
            'line' => 'Streaming for independent films, paid per second over Lightning and split across cast and crew.',
            'facts' => [
                ['What', 'A streaming platform where independent filmmakers sell directly to viewers'],
                ['Pricing', 'Per second watched, or a one-time rental, in sats or dollars'],
                ['Wallet', 'Built in, protected by a passkey, on the Breez SDK'],
                ['Payouts', 'Split in real time across the film’s cast and crew'],
                ['Status', 'Beta'],
            ],
            'links' => [['indeehub.studio', 'https://indeehub.studio']],
        ],
    ],
    /* name => [seconds into the replay | URL of the project's page, caption, alt];
       files img/episodes/e01-<name>.jpg and e01-<name>-640.jpg */
    'img_prefix' => 'e01-',
    'shots' => [
        'site-angor'          => ['https://angor.io/', 'The Angor site: fund projects, or get funded, with bitcoin.', 'The Angor website: Fund projects and get funded using Bitcoin, with Fund Projects and Get funded buttons'],
        'site-angor-explore'  => ['https://angor.io/explore', 'The Angor project list: every project with its funders and progress.', 'The Angor explore page listing crowdfunding projects as cards'],
        'angor-pay'           => [1770, 'Angor on testnet during the show: the Pay to Fund window, where an investor pays from an outside wallet by QR code.', 'Angor desktop app on testnet showing a Pay to Fund window with a QR code and a tBTC amount'],
        'sidecar-site'        => [2850, 'Sidecar during the show: the site, with the side panel asking for a PIN, the first step of onboarding.', 'The Sidecar website, A Classy Nostr Signer, with Add to Chrome and Add to Firefox buttons and the extension panel open'],
        'site-sidecar-theme'  => ['https://sidecar.top/', 'The Sidecar site today: a seasonal theme and the latest release, for Chrome and Firefox.', 'The Sidecar website showing a seasonal theme, the latest release and browser download buttons'],
        'sidecar-warning'     => [4125, 'Sidecar stopping an “unfollow everyone” request: “This action erases data”, with Don’t allow in red.', 'Sidecar signing request from mutable.top for a kind 3 follow list, with a red warning that it removes all 1,095 follows'],
        'pakstr-slide'        => [4440, 'Ado’s opening slide: keep the web app, simplify Android delivery.', 'Pakstr slide: Keep the web app. Simplify Android delivery. Web app, Pakstr, Android APK, Zapstore'],
        'site-pakstr-npm'     => ['https://www.npmjs.com/package/pakstr', 'Pakstr on npm: install it with npm i pakstr.', 'The npm page for the pakstr package with its readme and install command'],
        'pakstr-phone'        => [4760, 'Ado’s recording of the demo app built with Pakstr: a raw Nostr note, kind 1, “Hello Nostr!”, ready to publish.', 'Pakstr demo app showing a raw Nostr event, kind 1, Hello Nostr, with a Publish button'],
        'game'                => [5280, 'Whose Zap Is It Anyway? “Things you can say at a Bitcoin meetup but not at a funeral.”', 'The Whose Zap Is It Anyway game on screen with a prompt and a QR code to join'],
        'site-indeehub'       => ['https://indeehub.studio/', 'The IndeeHub site: “Join the cinematic (r)evolution”, in public beta.', 'The IndeeHub website: Join the cinematic revolution, with a public beta badge'],
        'indeehub-film'       => [5700, 'IndeeHub during the show: Hummingbird: The Bitcoin Jungle Story, priced per second in sats.', 'IndeeHub film page for Hummingbird: The Bitcoin Jungle Story with a per-second price and a Resume Streaming button'],
        'site-indeehub-films' => ['https://indeehub.studio/screening-room', 'The IndeeHub screening room: independent films to stream by the second.', 'The IndeeHub screening room with a row of featured film posters'],
        'goodbye'             => [6120, 'Saying goodbye to the stream at the end of Expedition 01.', 'Bitcoin Shipshow participants on camera at the end of the first show'],
    ],
    'crew'  => 'Tomek hosted, AJ brought the news, Tom ran the game. Freedom Tech was the first sponsor on board. Times in this recap point to the YouTube replay: screenshots marked ▶ play the show from that moment, screenshots marked ↗ open the project’s own site.',
    'links' => [
        ['Angor', 'https://angor.io'],
        ['Sidecar', 'https://sidecar.top'],
        ['Pakstr on npm', 'https://www.npmjs.com/package/pakstr'],
        ['IndeeHub', 'https://indeehub.studio'],
        ['Freedom Tech', 'https://www.freedomtech.co'],
        ['Watch E001 on YouTube', 'https://www.youtube.com/watch?v=wkG0b-86teM'],
    ],
    'prev'  => null,
    'next'  => ['Expedition 02, 3 Nov 2026', '/episodes/e002/'],
];

$EP['article'] = <<<'HTML'
      <h3 id="digest" data-toc="News digest">Before the demos: the news digest</h3>
      <p>The show opened as a pirates’ community call. It picks up from three years of Alby community calls and is now open to anyone who builds on Bitcoin, Lightning or Nostr. Tomek thanked the crew and Freedom Tech, the first sponsor on board, and set the tone: “We are all building this harbor for this industry.” <a class="ep-at" href="https://www.youtube.com/watch?v=wkG0b-86teM&amp;t=895s" data-t="895">▶ 14:55</a></p>
      <p>AJ brought the month’s news, with a warning that the call “might turn into group therapy for devs.”</p>
      <ul class="ep-keys">
        <li><b>Dark Prague</b> was held on a boat on the river. AJ’s pick from the weekend: Shadrach’s talk <i>Crypto Anarchy Unleashed</i>. The next one is Dark Lisbon in April.</li>
        <li><b>nostr.build</b> opened image editing to every plan.</li>
        <li><b>Block</b> is bringing Lightning payments to x402, so AI agents can pay for things on their owner’s behalf.</li>
        <li><b>White Noise</b> is testing group chats of around 200 people.</li>
        <li><b>Routstr</b>, AJ’s own favourite: people with spare AI credits sell them, you pay as you go over Lightning, and it is far more anonymous than an AI subscription. It now runs with an AI agent on GrapheneOS phones.</li>
        <li><b>Shielded Bitcoin</b> came up last. Nobody on the call could explain it yet, and it looked like a proposal rather than something shipped, so it went on the list for a future show.</li>
      </ul>

      <h3 id="angor">Angor: Bitcoin crowdfunding with time-locked UTXOs</h3>
[[guest:angor]]
      <p>Dan Gershony showed Angor 2, now a desktop and mobile app (the desktop one is the more stable, for security reasons) rather than the web wallet he presented on the Alby calls. He put the idea in two sentences:</p>
      <blockquote class="ep-pull"><p>The purpose of Angor is to protect the investors’ funds, and the way we do that is that we take your funds when you invest them. And we lock them down into time locks.</p><cite>Dan Gershony, Angor</cite></blockquote>
[[shots:site-angor,site-angor-explore]]
      <h4>How an Angor investment works</h4>
      <p>A founder creates a project as one of two types. <b>Investor projects</b> are for backers who expect shares or tokens. <b>Supporter projects</b>, say for an open-source tool or a new Nostr client, carry no ownership but still hold the builders to delivering. A third type is planned. From there:</p>
      <ol class="ep-steps">
        <li><b>The founder sets the terms:</b> a goal (only a guide, not enforced by the protocol), a threshold, and a payout schedule, for example monthly, with investors choosing installments over three or six months.</li>
        <li><b>The project goes on Nostr.</b> It is published as a Nostr event and only counts if a matching Bitcoin transaction exists, which keeps spam out. Investors find it through relays and indexers.</li>
        <li><b>Each investment is split into stages.</b> The terms go into a Taproot contract, so the money becomes one UTXO per stage, each time-locked so the founder can only claim it when its date arrives. Over six installments, each UTXO holds about 17%.</li>
        <li><b>Big tickets need approval.</b> Small investments go straight in. Above the threshold the founder has to approve the investment, and an investor who leaves pays a penalty: the coins come back through a time lock, 90 days by default.</li>
        <li><b>The investor can walk away.</b> Any stage the founder has not claimed yet can be taken back.</li>
      </ol>
      <p>Paying from an outside wallet works too: the app watches the mempool and builds the time-locked transaction once the payment lands, and a swap service lets you fund from Lightning. <a class="ep-at" href="https://www.youtube.com/watch?v=wkG0b-86teM&amp;t=1281s" data-t="1281">▶ 21:21</a></p>
[[shot:angor-pay]]
      <h4>The demo: one person, every role</h4>
      <p>On testnet Dan played every role. As the founder he created a project. As investor 1 he put in 0.1 tBTC over three installments. Back as the founder he claimed the first two stages. Then investor 1, “not happy with the progress of the project”, pulled the rest back in a few clicks. A second investor showed the penalty path: first the coins move into the penalty lock, then, once it expires, back to the investor’s own wallet. The web client at angor.io lists live projects with their funders, their progress and how much has been withdrawn.</p>
      <h4>Why there is no oracle</h4>
      <p>Tomek pushed back: why not add an independent party that checks whether the founder delivered before the next round unlocks? Dan’s answer was the core of the design. A third party holding a key means the investor no longer controls the coins, “because an oracle can always collude with the founder.”</p>
      <blockquote><p>If you want a trustless solution, what we do with Angor is probably the best. I don’t think there is anything that gives more power to the investors.</p><cite>Dan Gershony</cite></blockquote>
      <p>Could a big investor pledge, lure others in, then walk out? Above the threshold their coins sit in the penalty lock for 90 days or more, so there is no incentive to do it, and “if you’re really serious about a project and funding that project and you’re committing the Bitcoin into the blockchain, you’re probably quite interested in this project being a success.”</p>
      <h4>Questions from the room</h4>
      <ul class="ep-keys">
        <li><b>Equity?</b> Shares are out of scope for now. Later, tokens or shares locked elsewhere could be released by a hash lock at the moment the founder claims the bitcoin.</li>
        <li><b>Dividends?</b> Paying back to the investors’ keys is an idea Dan wants to explore if there is demand.</li>
        <li><b>Investing as a group?</b> A “lead investor” rule already exists in the protocol (if a big backer leaves, the people who followed them leave without a penalty) but not yet in the app.</li>
      </ul>
      <blockquote><p>The backend is only Nostr and Bitcoin indexers. So there is no dependency on anything the team is running.</p><cite>Dan Gershony</cite></blockquote>
      <h4>Who should raise on Angor today</h4>
      <p>Dan started Angor after the ICO era. He loved its open, 24/7 market, but “projects got millions and they did nothing and there was no accountability to deliver.” Today he would rather see “small teams building and raising, asking for $10,000 to $50,000 worth of Bitcoin, not more than that,” since the protocol is still young and bugs are still being fixed. The name comes from the series <i>Andor</i>. He also invited builders to the Angor and LNbits hackathon at Bitfest in Manchester, 19 to 22 November.</p>

      <h3 id="sidecar">Sidecar: a Nostr signer in the browser side panel</h3>
[[guest:sidecar]]
      <p>Daniel has been on Nostr since December 2022 and saw little new in desktop signers (the NIP-07 browser extensions that hold your key and sign for web apps), while phones got Amber, Primal’s built-in signer and others. His real problem was onboarding friends: most sign-ups expect a wallet, or an NWC connection, before you even have an account.</p>
      <blockquote class="ep-pull"><p>What if we onboarded you to Nostr first by getting you keys, but also explaining to you why you need keys, how to store them safely, and then how to set up the entire profile from the extension, from the signer, before you even start using a Nostr client.</p><cite>Daniel, Sidecar</cite></blockquote>
[[shots:sidecar-site,site-sidecar-theme]]
      <h4>Onboarding before the wallet</h4>
      <p>Sidecar is a browser extension for Chrome, Firefox and the browsers built on them. It stays open in the side panel (right in Chrome, left in Firefox), so it does not vanish when you click away; there is no Safari version because Safari has no side panel. <a class="ep-at" href="https://www.youtube.com/watch?v=wkG0b-86teM&amp;t=2699s" data-t="2699">▶ 44:59</a></p>
      <ol class="ep-steps">
        <li><b>A PIN first.</b> Setup starts with an eight-character PIN that encrypts the keystore. “This is all self-custody. There is no server. There’s no telemetry… It’s entirely in your browser.”</li>
        <li><b>Then a key,</b> with a QR code to move it into a phone app such as Amethyst.</li>
        <li><b>Then a profile:</b> a name, a picture and a short bio, so the new user is ready before visiting any client.</li>
        <li><b>Then a backup:</b> a printable sheet, styled like an old telegram, carries the key (or an encrypted copy) as text and as a QR code.</li>
      </ol>
      <h4>What else it does</h4>
      <ul class="ep-keys">
        <li><b>Undo for posts:</b> a short countdown lets you take a post back before it goes out, which most clients do not offer.</li>
        <li><b>Data recovery:</b> some clients overwrite a profile, a follow list or a mute list without asking. Because those events were published to relays, Sidecar can pull an older version back out.</li>
        <li><b>A wallet per account:</b> each account can have its own Nostr Wallet Connect wallet (Alby Hub, Rizful and others), with an encrypted backup you make on purpose, since “it’s your key to your wallet.”</li>
        <li><b>A pay card for any site:</b> when a web page shows a Lightning invoice, a pay card pops up so you can pay it with Sidecar, with a daily budget per site. That works on sites that have nothing to do with Nostr, like a donate button.</li>
        <li><b>Many accounts, one signer:</b> he runs “7 or 8 active accounts” for brands and projects (his dog has one too) and used to keep ten Chrome profiles, each with its own Alby extension, just to switch between them.</li>
      </ul>
      <h4>A warning before you sign something destructive</h4>
      <p>Asked whether you can see what an unusual event contains before signing, Daniel showed both answers. Every request shows its raw JSON. For known dangerous kinds Sidecar goes further: when his other app, Mutable, asked to “unfollow everyone”, Sidecar stopped it with “This action erases data” and the number of follows it would wipe.</p>
[[shot:sidecar-warning]]
      <blockquote><p>If I had just received an event that wanted to delete my entire follow list, I might just approve it.</p><cite>Daniel</cite></blockquote>
      <p>Per-site permissions can be loosened or tightened later: fully trusted, read-only, ask every time, or blocked. The live demo had its own twist: someone watching used the throwaway key shown on screen and edited the demo profile mid-show. He also covered highlights and comments on any web page, a GIF picker and uploads through nostr.build or your own Blossom server, alt text for images, proof-of-work posts, and an offline motorcycle game hidden inside.</p>
      <h4>Who builds it</h4>
      <p>Sidecar was about four months old and, by his count, 99% his own work. “My wife calls it my art project.” It is named after the cocktail (a classy Nostr signer needed a classic drink) and the motorcycle sidecar, since it rides in the sidebar. Every theme has to evoke an era: film noir, the Jazz Age, Bauhaus, wabi-sabi. “I don’t allow any ideas in the theming that are younger than like 75 years old.”</p>
      <blockquote><p>I didn’t know how to do any of this stuff 2 years ago. This is all new. I was not a developer.</p><cite>Daniel</cite></blockquote>

      <h3 id="pakstr">Pakstr: turn a web app into a signed Android APK</h3>
[[guest:pakstr]]
      <p>Ado from Freedom Tech, on a show like this for the first time, presented Pakstr: an open-source command-line tool that takes an existing web app, packages it as a native Android app, signs the APK and can publish it to Zapstore, the Nostr-based app store. The point is to skip a separate Android project, with its Android SDK, Gradle, signing configuration and keystore.</p>
      <blockquote class="ep-pull"><p>So basically bring your built web application and one secret, Nostr nsec, and Pakstr handles the rest.</p><cite>Ado, Pakstr</cite></blockquote>
[[shots:pakstr-slide,site-pakstr-npm]]
      <h4>Two commands</h4>
      <ol class="ep-steps">
        <li><b><code>pakstr init</code></b> runs once. It reads the project, suggests an app ID and writes two config files: one for the app (identity, version, where the built web app lives, where the APK goes) and one for Zapstore (the publisher’s public key and store metadata: name, description, website, release notes, icons).</li>
        <li><b><code>pakstr run</code></b> builds the APK inside a Docker image that carries the Android SDK, JDK and Gradle, signs it, checks it carries the expected certificate, and publishes it if publishing is switched on.</li>
      </ol>
      <p>“From the developer perspective, this entire release flow can be reduced to one command.” <a class="ep-at" href="https://www.youtube.com/watch?v=wkG0b-86teM&amp;t=4334s" data-t="4334">▶ 1:12:14</a></p>
      <h4>One nsec signs the APK and the Zapstore release</h4>
      <p>Instead of a traditional Android keystore, the signing key is derived from a Nostr nsec plus the app ID. The same nsec and app ID always produce the same signing identity, so updates install over the old version, and the same nsec authorises the Zapstore release. That makes the nsec a production secret.</p>
      <h4>How the app runs, and why it is safe</h4>
      <ul class="ep-keys">
        <li>Inside the APK the web app runs in an Android WebView, with its files served locally and a proxy that forwards API calls to the configured backend.</li>
        <li>The WebView is locked down: file and content access are off, mixed content is blocked, and navigation stays on the packaged local origin.</li>
        <li>A native bridge exposes a limited set of NIP-07 signing operations. The raw private key is never exposed to JavaScript, and local keys are protected by the Android Keystore.</li>
      </ul>
[[shot:pakstr-phone]]
      <h4>On a real phone</h4>
      <p>A recording from a GrapheneOS phone showed the packaged app signing a note through Amber, an external signer, so the key never lives in the app. Remote bunkers already work and an in-app signer is coming. Developer tools hide behind a ten-second long press in the top-right corner: device info, a switch for the API address without rebuilding the APK, a log viewer, and inspection of the WebView from desktop Chrome. Next on the roadmap are iOS and desktop, with the same idea:</p>
      <blockquote><p>Take an existing web application and make it easy to package, run, and distribute as a native application.</p><cite>Ado</cite></blockquote>

      <h3 id="game">The game: Whose Zap Is It Anyway?</h3>
      <p>Tom came on stage (“apologize for the prison lighting, but you know, it’s a pirate show”) with a party game. Players joined from a link in the chat or by scanning a QR code, typed answers to prompts, and everyone voted. “You don’t need to log in with Nostr, you don’t need to connect a wallet, you can just vote.” Connect a wallet and your answers can earn zaps. The prize was 5,000 sats plus every zap that had no wallet to land in, and Tom planned to pay it out with Sidecar. <a class="ep-at" href="https://www.youtube.com/watch?v=wkG0b-86teM&amp;t=5003s" data-t="5003">▶ 1:23:23</a></p>
[[shot:game]]

      <h3 id="indeehub">IndeeHub: films paid by the second over Lightning</h3>
[[guest:indeehub]]
      <p>Zach closed the show with IndeeHub. From the second a film is being watched, its makers are being paid, and each payment is split across the film’s own cap table: producers, cast, crew, in whatever shares they set. <a class="ep-at" href="https://www.youtube.com/watch?v=wkG0b-86teM&amp;t=5537s" data-t="5537">▶ 1:32:17</a></p>
      <blockquote class="ep-pull"><p>A streaming platform for independent filmmakers to monetize their work directly with their audience.</p><cite>Zach, IndeeHub</cite></blockquote>
[[shots:site-indeehub,site-indeehub-films]]
      <h4>How pay-per-second streaming works</h4>
      <ol class="ep-steps">
        <li><b>Make a wallet.</b> Every viewer and filmmaker starts with a wallet, protected by a passkey and built on the Breez SDK, and picks whether to see prices in dollars or sats.</li>
        <li><b>Press play.</b> Films are priced per second, or as a one-time rental, which many viewers asked for.</li>
        <li><b>Pay as you watch.</b> Sats leave the wallet in small ticks every second, stop on pause and resume with the film.</li>
        <li><b>The makers get paid at once,</b> split across the film’s cast and crew.</li>
      </ol>
      <p>Zach prefers streaming because the viewer takes less risk:</p>
      <blockquote><p>You just watch it, and if you like it you keep watching it, and if you don’t you don’t, and if you stop watching it they stop getting paid.</p><cite>Zach</cite></blockquote>
[[shot:indeehub-film]]
      <p>He played <i>Hummingbird: The Bitcoin Jungle Story</i>. DRM blacked out the picture in the screen share, but the wallet showed the sats ticking away. A 1,200-sat tip sent mid-film arrived split two ways, straight to the filmmakers. Payments can also run in dollar stablecoins, and the wallet takes regular bitcoin as well as Lightning.</p>
      <h4>Why not a subscription</h4>
      <p>His case against the current model: you pay a streaming service a flat fee every month, and it becomes the allocator, with a small number of people deciding where billions go. A filmmaker gets a licence fee, take it or leave it.</p>
      <blockquote><p>You could have an absolute banger on something like Netflix and you don’t get paid a dime more.</p><cite>Zach</cite></blockquote>
      <h4>What is next for IndeeHub</h4>
      <p>IndeeHub is still in beta, “even though it’s been years working on this, mostly because this wallet tech is new.”</p>
      <ul class="ep-keys">
        <li><b>An AI film festival</b> with an audience award runs on it: to rate a film you tip, and the tip goes half to the filmmakers and half to the prize pool.</li>
        <li><b>On the backlog:</b> buying a film outright, and watch parties.</li>
        <li><b>For filmmakers:</b> marketing through Nostr, and raising money from their own audience, who can be written into a film’s splits. He showed it by assigning a 50% royalty in a few clicks.</li>
      </ul>
      <p>Tomek added that IndeeHub is a key partner of Bitcoin FilmFest.</p>

      <h3 id="next">What came next</h3>
[[shot:goodbye]]
      <p>The zap widget on the stream undercounted (it showed 31 sats while the crew had received over 1,000), and a few streams were choppy, so the takeaway for viewers was simple: join the room live at bitcoinship.show. The show runs every first Tuesday of the month, and the public stream ends with the goodbye. Expedition 02 followed on 3 November.</p>
HTML;

require __DIR__ . '/../../partials/episode.php';
