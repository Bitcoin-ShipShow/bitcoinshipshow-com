# Expedition 01: Angor, Sidecar, Pakstr and IndeeHub

Source: https://bitcoinship.show/episodes/e001/  
Updated: 2026-12-01  

> Replay and recap of Bitcoin Shipshow E001: Angor Bitcoin crowdfunding, the Sidecar Nostr signer, Pakstr web app to Android APK, IndeeHub pay-per-second films.

Expedition 01 · Tue 6 Oct 2026

The first Bitcoin Shipshow went out live on 6 October 2026. Four builders showed working software on screen: crowdfunding with time-locked bitcoin, a Nostr signer that lives in the browser side panel, a one-command route from web app to signed Android app, and a film platform that pays filmmakers by the second.

[Watch the full recording on YouTube](https://www.youtube.com/watch?v=wkG0b-86teM)

## Chapters

- [0:00](https://www.youtube.com/watch?v=wkG0b-86teM&t=0s) Pre-show countdown
- [14:55](https://www.youtube.com/watch?v=wkG0b-86teM&t=895s) Welcome aboard and the news digest
- [21:21](https://www.youtube.com/watch?v=wkG0b-86teM&t=1281s) Angor: Bitcoin crowdfunding with time locks
- [44:59](https://www.youtube.com/watch?v=wkG0b-86teM&t=2699s) Sidecar: a Nostr signer in the side panel
- [1:12:14](https://www.youtube.com/watch?v=wkG0b-86teM&t=4334s) Pakstr: web app to signed Android APK
- [1:23:23](https://www.youtube.com/watch?v=wkG0b-86teM&t=5003s) The game: Whose Zap Is It Anyway?
- [1:32:17](https://www.youtube.com/watch?v=wkG0b-86teM&t=5537s) IndeeHub, then goodbye

## The ship's log

### Before the demos: the news digest

The show opened as a pirates’ community call. It picks up from three years of Alby community calls and is now open to anyone who builds on Bitcoin, Lightning or Nostr. Tomek thanked the crew and Freedom Tech, the first sponsor on board, and set the tone: “We are all building this harbor for this industry.”

AJ brought the month’s news, with a warning that the call “might turn into group therapy for devs.”

- **Dark Prague** was held on a boat on the river. AJ’s pick from the weekend: Shadrach’s talk *Crypto Anarchy Unleashed*. The next one is Dark Lisbon in April.
- **nostr.build** opened image editing to every plan.
- **Block** is bringing Lightning payments to x402, so AI agents can pay for things on their owner’s behalf.
- **White Noise** is testing group chats of around 200 people.
- **Routstr**, AJ’s own favourite: people with spare AI credits sell them, you pay as you go over Lightning, and it is far more anonymous than an AI subscription. It now runs with an AI agent on GrapheneOS phones.
- **Shielded Bitcoin** came up last. Nobody on the call could explain it yet, and it looked like a proposal rather than something shipped, so it went on the list for a future show.

### Angor: Bitcoin crowdfunding with time-locked UTXOs

**Angor** (Presented by Dan Gershony). Bitcoin crowdfunding on time-locked UTXOs. Open source, no backend: Nostr relays and Bitcoin indexers only.

- What: A protocol and app for raising bitcoin in stages
- How: Each investment is split into time-locked Taproot outputs, one per stage
- Investor: Can take the unspent stages back at any time
- Runs on: Desktop and mobile apps, web client at angor.io
- Backend: None run by the team: Nostr relays and Bitcoin indexers
- Links: [angor.io ↗](https://angor.io) · [GitHub ↗](https://github.com/block-core/angor) · [▶ Watch from 21:21](https://www.youtube.com/watch?v=wkG0b-86teM&t=1281s)

Dan Gershony showed Angor 2, now a desktop and mobile app (the desktop one is the more stable, for security reasons) rather than the web wallet he presented on the Alby calls. He put the idea in two sentences:

> The purpose of Angor is to protect the investors’ funds, and the way we do that is that we take your funds when you invest them. And we lock them down into time locks.
>
> — Dan Gershony, Angor

![The Angor website: Fund projects and get funded using Bitcoin, with Fund Projects and Get funded buttons](https://bitcoinship.show/img/episodes/e01-site-angor.jpg)
*The Angor site: fund projects, or get funded, with bitcoin.*

![The Angor explore page listing crowdfunding projects as cards](https://bitcoinship.show/img/episodes/e01-site-angor-explore.jpg)
*The Angor project list: every project with its funders and progress.*

#### How an Angor investment works

A founder creates a project as one of two types. **Investor projects** are for backers who expect shares or tokens. **Supporter projects**, say for an open-source tool or a new Nostr client, carry no ownership but still hold the builders to delivering. A third type is planned. From there:

1. **The founder sets the terms:** a goal (only a guide, not enforced by the protocol), a threshold, and a payout schedule, for example monthly, with investors choosing installments over three or six months.
2. **The project goes on Nostr.** It is published as a Nostr event and only counts if a matching Bitcoin transaction exists, which keeps spam out. Investors find it through relays and indexers.
3. **Each investment is split into stages.** The terms go into a Taproot contract, so the money becomes one UTXO per stage, each time-locked so the founder can only claim it when its date arrives. Over six installments, each UTXO holds about 17%.
4. **Big tickets need approval.** Small investments go straight in. Above the threshold the founder has to approve the investment, and an investor who leaves pays a penalty: the coins come back through a time lock, 90 days by default.
5. **The investor can walk away.** Any stage the founder has not claimed yet can be taken back.

Paying from an outside wallet works too: the app watches the mempool and builds the time-locked transaction once the payment lands, and a swap service lets you fund from Lightning.

![Angor desktop app on testnet showing a Pay to Fund window with a QR code and a tBTC amount](https://bitcoinship.show/img/episodes/e01-angor-pay.jpg)
*Angor on testnet during the show: the Pay to Fund window, where an investor pays from an outside wallet by QR code.*

#### The demo: one person, every role

On testnet Dan played every role. As the founder he created a project. As investor 1 he put in 0.1 tBTC over three installments. Back as the founder he claimed the first two stages. Then investor 1, “not happy with the progress of the project”, pulled the rest back in a few clicks. A second investor showed the penalty path: first the coins move into the penalty lock, then, once it expires, back to the investor’s own wallet. The web client at angor.io lists live projects with their funders, their progress and how much has been withdrawn.

#### Why there is no oracle

Tomek pushed back: why not add an independent party that checks whether the founder delivered before the next round unlocks? Dan’s answer was the core of the design. A third party holding a key means the investor no longer controls the coins, “because an oracle can always collude with the founder.”

> If you want a trustless solution, what we do with Angor is probably the best. I don’t think there is anything that gives more power to the investors.
>
> — Dan Gershony

Could a big investor pledge, lure others in, then walk out? Above the threshold their coins sit in the penalty lock for 90 days or more, so there is no incentive to do it, and “if you’re really serious about a project and funding that project and you’re committing the Bitcoin into the blockchain, you’re probably quite interested in this project being a success.”

#### Questions from the room

- **Equity?** Shares are out of scope for now. Later, tokens or shares locked elsewhere could be released by a hash lock at the moment the founder claims the bitcoin.
- **Dividends?** Paying back to the investors’ keys is an idea Dan wants to explore if there is demand.
- **Investing as a group?** A “lead investor” rule already exists in the protocol (if a big backer leaves, the people who followed them leave without a penalty) but not yet in the app.

> The backend is only Nostr and Bitcoin indexers. So there is no dependency on anything the team is running.
>
> — Dan Gershony

#### Who should raise on Angor today

Dan started Angor after the ICO era. He loved its open, 24/7 market, but “projects got millions and they did nothing and there was no accountability to deliver.” Today he would rather see “small teams building and raising, asking for $10,000 to $50,000 worth of Bitcoin, not more than that,” since the protocol is still young and bugs are still being fixed. The name comes from the series *Andor*. He also invited builders to the Angor and LNbits hackathon at Bitfest in Manchester, 19 to 22 November.

### Sidecar: a Nostr signer in the browser side panel

**Sidecar** (Presented by Daniel (dmnyc)). A Nostr signer and companion in the browser side panel, for Chrome, Firefox and the browsers built on them.

- What: A NIP-07 signer browser extension that stays open in the side panel
- Keys: Kept in the browser, encrypted with a PIN: no server, no telemetry
- Best for: Onboarding new users and running many Nostr accounts
- Also: Wallets per account, zaps, Lightning pay card, data recovery
- Browsers: Chrome, Firefox and the browsers built on them
- Links: [sidecar.top ↗](https://sidecar.top) · [▶ Watch from 44:59](https://www.youtube.com/watch?v=wkG0b-86teM&t=2699s)

Daniel has been on Nostr since December 2022 and saw little new in desktop signers (the NIP-07 browser extensions that hold your key and sign for web apps), while phones got Amber, Primal’s built-in signer and others. His real problem was onboarding friends: most sign-ups expect a wallet, or an NWC connection, before you even have an account.

> What if we onboarded you to Nostr first by getting you keys, but also explaining to you why you need keys, how to store them safely, and then how to set up the entire profile from the extension, from the signer, before you even start using a Nostr client.
>
> — Daniel, Sidecar

![The Sidecar website, A Classy Nostr Signer, with Add to Chrome and Add to Firefox buttons and the extension panel open](https://bitcoinship.show/img/episodes/e01-sidecar-site.jpg)
*Sidecar during the show: the site, with the side panel asking for a PIN, the first step of onboarding.*

![The Sidecar website showing a seasonal theme, the latest release and browser download buttons](https://bitcoinship.show/img/episodes/e01-site-sidecar-theme.jpg)
*The Sidecar site today: a seasonal theme and the latest release, for Chrome and Firefox.*

#### Onboarding before the wallet

Sidecar is a browser extension for Chrome, Firefox and the browsers built on them. It stays open in the side panel (right in Chrome, left in Firefox), so it does not vanish when you click away; there is no Safari version because Safari has no side panel.

1. **A PIN first.** Setup starts with an eight-character PIN that encrypts the keystore. “This is all self-custody. There is no server. There’s no telemetry… It’s entirely in your browser.”
2. **Then a key,** with a QR code to move it into a phone app such as Amethyst.
3. **Then a profile:** a name, a picture and a short bio, so the new user is ready before visiting any client.
4. **Then a backup:** a printable sheet, styled like an old telegram, carries the key (or an encrypted copy) as text and as a QR code.

#### What else it does

- **Undo for posts:** a short countdown lets you take a post back before it goes out, which most clients do not offer.
- **Data recovery:** some clients overwrite a profile, a follow list or a mute list without asking. Because those events were published to relays, Sidecar can pull an older version back out.
- **A wallet per account:** each account can have its own Nostr Wallet Connect wallet (Alby Hub, Rizful and others), with an encrypted backup you make on purpose, since “it’s your key to your wallet.”
- **A pay card for any site:** when a web page shows a Lightning invoice, a pay card pops up so you can pay it with Sidecar, with a daily budget per site. That works on sites that have nothing to do with Nostr, like a donate button.
- **Many accounts, one signer:** he runs “7 or 8 active accounts” for brands and projects (his dog has one too) and used to keep ten Chrome profiles, each with its own Alby extension, just to switch between them.

#### A warning before you sign something destructive

Asked whether you can see what an unusual event contains before signing, Daniel showed both answers. Every request shows its raw JSON. For known dangerous kinds Sidecar goes further: when his other app, Mutable, asked to “unfollow everyone”, Sidecar stopped it with “This action erases data” and the number of follows it would wipe.

![Sidecar signing request from mutable.top for a kind 3 follow list, with a red warning that it removes all 1,095 follows](https://bitcoinship.show/img/episodes/e01-sidecar-warning.jpg)
*Sidecar stopping an “unfollow everyone” request: “This action erases data”, with Don’t allow in red.*

> If I had just received an event that wanted to delete my entire follow list, I might just approve it.
>
> — Daniel

Per-site permissions can be loosened or tightened later: fully trusted, read-only, ask every time, or blocked. The live demo had its own twist: someone watching used the throwaway key shown on screen and edited the demo profile mid-show. He also covered highlights and comments on any web page, a GIF picker and uploads through nostr.build or your own Blossom server, alt text for images, proof-of-work posts, and an offline motorcycle game hidden inside.

#### Who builds it

Sidecar was about four months old and, by his count, 99% his own work. “My wife calls it my art project.” It is named after the cocktail (a classy Nostr signer needed a classic drink) and the motorcycle sidecar, since it rides in the sidebar. Every theme has to evoke an era: film noir, the Jazz Age, Bauhaus, wabi-sabi. “I don’t allow any ideas in the theming that are younger than like 75 years old.”

> I didn’t know how to do any of this stuff 2 years ago. This is all new. I was not a developer.
>
> — Daniel

### Pakstr: turn a web app into a signed Android APK

**Pakstr** (Presented by Ado (Freedom Tech)). An open-source command-line tool: web app in, signed Android APK out, published to Zapstore.

- What: A command-line tool that packages a web app as an Android app
- Commands: pakstr init, then pakstr run
- Signing: The APK key is derived from a Nostr nsec plus the app ID
- Builds in: A Docker image with the Android SDK, JDK and Gradle
- Next: iOS and desktop
- Links: [npm package ↗](https://www.npmjs.com/package/pakstr) · [Freedom Tech ↗](https://www.freedomtech.co) · [▶ Watch from 1:12:14](https://www.youtube.com/watch?v=wkG0b-86teM&t=4334s)

Ado from Freedom Tech, on a show like this for the first time, presented Pakstr: an open-source command-line tool that takes an existing web app, packages it as a native Android app, signs the APK and can publish it to Zapstore, the Nostr-based app store. The point is to skip a separate Android project, with its Android SDK, Gradle, signing configuration and keystore.

> So basically bring your built web application and one secret, Nostr nsec, and Pakstr handles the rest.
>
> — Ado, Pakstr

![Pakstr slide: Keep the web app. Simplify Android delivery. Web app, Pakstr, Android APK, Zapstore](https://bitcoinship.show/img/episodes/e01-pakstr-slide.jpg)
*Ado’s opening slide: keep the web app, simplify Android delivery.*

![The npm page for the pakstr package with its readme and install command](https://bitcoinship.show/img/episodes/e01-site-pakstr-npm.jpg)
*Pakstr on npm: install it with npm i pakstr.*

#### Two commands

1. **`pakstr init`** runs once. It reads the project, suggests an app ID and writes two config files: one for the app (identity, version, where the built web app lives, where the APK goes) and one for Zapstore (the publisher’s public key and store metadata: name, description, website, release notes, icons).
2. **`pakstr run`** builds the APK inside a Docker image that carries the Android SDK, JDK and Gradle, signs it, checks it carries the expected certificate, and publishes it if publishing is switched on.

“From the developer perspective, this entire release flow can be reduced to one command.”

#### One nsec signs the APK and the Zapstore release

Instead of a traditional Android keystore, the signing key is derived from a Nostr nsec plus the app ID. The same nsec and app ID always produce the same signing identity, so updates install over the old version, and the same nsec authorises the Zapstore release. That makes the nsec a production secret.

#### How the app runs, and why it is safe

- Inside the APK the web app runs in an Android WebView, with its files served locally and a proxy that forwards API calls to the configured backend.
- The WebView is locked down: file and content access are off, mixed content is blocked, and navigation stays on the packaged local origin.
- A native bridge exposes a limited set of NIP-07 signing operations. The raw private key is never exposed to JavaScript, and local keys are protected by the Android Keystore.

![Pakstr demo app showing a raw Nostr event, kind 1, Hello Nostr, with a Publish button](https://bitcoinship.show/img/episodes/e01-pakstr-phone.jpg)
*Ado’s recording of the demo app built with Pakstr: a raw Nostr note, kind 1, “Hello Nostr!”, ready to publish.*

#### On a real phone

A recording from a GrapheneOS phone showed the packaged app signing a note through Amber, an external signer, so the key never lives in the app. Remote bunkers already work and an in-app signer is coming. Developer tools hide behind a ten-second long press in the top-right corner: device info, a switch for the API address without rebuilding the APK, a log viewer, and inspection of the WebView from desktop Chrome. Next on the roadmap are iOS and desktop, with the same idea:

> Take an existing web application and make it easy to package, run, and distribute as a native application.
>
> — Ado

### The game: Whose Zap Is It Anyway?

Tom came on stage (“apologize for the prison lighting, but you know, it’s a pirate show”) with a party game. Players joined from a link in the chat or by scanning a QR code, typed answers to prompts, and everyone voted. “You don’t need to log in with Nostr, you don’t need to connect a wallet, you can just vote.” Connect a wallet and your answers can earn zaps. The prize was 5,000 sats plus every zap that had no wallet to land in, and Tom planned to pay it out with Sidecar.

![The Whose Zap Is It Anyway game on screen with a prompt and a QR code to join](https://bitcoinship.show/img/episodes/e01-game.jpg)
*Whose Zap Is It Anyway? “Things you can say at a Bitcoin meetup but not at a funeral.”*

### IndeeHub: films paid by the second over Lightning

**IndeeHub** (Presented by Zach). Streaming for independent films, paid per second over Lightning and split across cast and crew.

- What: A streaming platform where independent filmmakers sell directly to viewers
- Pricing: Per second watched, or a one-time rental, in sats or dollars
- Wallet: Built in, protected by a passkey, on the Breez SDK
- Payouts: Split in real time across the film’s cast and crew
- Status: Beta
- Links: [indeehub.studio ↗](https://indeehub.studio) · [▶ Watch from 1:32:17](https://www.youtube.com/watch?v=wkG0b-86teM&t=5537s)

Zach closed the show with IndeeHub. From the second a film is being watched, its makers are being paid, and each payment is split across the film’s own cap table: producers, cast, crew, in whatever shares they set.

> A streaming platform for independent filmmakers to monetize their work directly with their audience.
>
> — Zach, IndeeHub

![The IndeeHub website: Join the cinematic revolution, with a public beta badge](https://bitcoinship.show/img/episodes/e01-site-indeehub.jpg)
*The IndeeHub site: “Join the cinematic (r)evolution”, in public beta.*

![The IndeeHub screening room with a row of featured film posters](https://bitcoinship.show/img/episodes/e01-site-indeehub-films.jpg)
*The IndeeHub screening room: independent films to stream by the second.*

#### How pay-per-second streaming works

1. **Make a wallet.** Every viewer and filmmaker starts with a wallet, protected by a passkey and built on the Breez SDK, and picks whether to see prices in dollars or sats.
2. **Press play.** Films are priced per second, or as a one-time rental, which many viewers asked for.
3. **Pay as you watch.** Sats leave the wallet in small ticks every second, stop on pause and resume with the film.
4. **The makers get paid at once,** split across the film’s cast and crew.

Zach prefers streaming because the viewer takes less risk:

> You just watch it, and if you like it you keep watching it, and if you don’t you don’t, and if you stop watching it they stop getting paid.
>
> — Zach

![IndeeHub film page for Hummingbird: The Bitcoin Jungle Story with a per-second price and a Resume Streaming button](https://bitcoinship.show/img/episodes/e01-indeehub-film.jpg)
*IndeeHub during the show: Hummingbird: The Bitcoin Jungle Story, priced per second in sats.*

He played *Hummingbird: The Bitcoin Jungle Story*. DRM blacked out the picture in the screen share, but the wallet showed the sats ticking away. A 1,200-sat tip sent mid-film arrived split two ways, straight to the filmmakers. Payments can also run in dollar stablecoins, and the wallet takes regular bitcoin as well as Lightning.

#### Why not a subscription

His case against the current model: you pay a streaming service a flat fee every month, and it becomes the allocator, with a small number of people deciding where billions go. A filmmaker gets a licence fee, take it or leave it.

> You could have an absolute banger on something like Netflix and you don’t get paid a dime more.
>
> — Zach

#### What is next for IndeeHub

IndeeHub is still in beta, “even though it’s been years working on this, mostly because this wallet tech is new.”

- **An AI film festival** with an audience award runs on it: to rate a film you tip, and the tip goes half to the filmmakers and half to the prize pool.
- **On the backlog:** buying a film outright, and watch parties.
- **For filmmakers:** marketing through Nostr, and raising money from their own audience, who can be written into a film’s splits. He showed it by assigning a 50% royalty in a few clicks.

Tomek added that IndeeHub is a key partner of Bitcoin FilmFest.

### What came next

![Bitcoin Shipshow participants on camera at the end of the first show](https://bitcoinship.show/img/episodes/e01-goodbye.jpg)
*Saying goodbye to the stream at the end of Expedition 01.*

The zap widget on the stream undercounted (it showed 31 sats while the crew had received over 1,000), and a few streams were choppy, so the takeaway for viewers was simple: join the room live at bitcoinship.show. The show runs every first Tuesday of the month, and the public stream ends with the goodbye. Expedition 02 followed on 3 November.

Tomek hosted, AJ brought the news, Tom ran the game. Freedom Tech was the first sponsor on board. Times in this recap point to the YouTube replay: screenshots marked ▶ play the show from that moment, screenshots marked ↗ open the project’s own site.

## Links from the show

- [Angor](https://angor.io)
- [Sidecar](https://sidecar.top)
- [Pakstr on npm](https://www.npmjs.com/package/pakstr)
- [IndeeHub](https://indeehub.studio)
- [Freedom Tech](https://www.freedomtech.co)
- [Watch E001 on YouTube](https://www.youtube.com/watch?v=wkG0b-86teM)

Bitcoin Shipshow is a free monthly online Bitcoin meetup: live demos of fresh Bitcoin, Lightning and Nostr releases, on the first Tuesday of every month, 13:00 ET / 19:00 CET. Get the invite: https://bitcoinship.show/ · What is it: https://bitcoinship.show/about/
