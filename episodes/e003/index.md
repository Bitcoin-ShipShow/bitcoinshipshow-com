# Expedition 03: WeSatoshis, ReGBY and BitcoinWalk

Source: https://bitcoinship.show/episodes/e003/  
Updated: 2026-12-02  

> Replay and recap of Bitcoin Shipshow E003: the WeSatoshis bitcoin hardware card, ReGBY 8-digit pairing codes over Nostr, and BitcoinWalk weekly walking meetups.

Expedition 03 · Tue 1 Dec 2026

Expedition 03 went out live on 1 December 2026. A card that spends bitcoin with no phone and no app, an 8-digit code that pairs two Nostr users in under a minute, and a weekly walk that has become one of the biggest Bitcoin meetup brands, plus the news and a pirate party game.

[Watch the full recording on YouTube](https://www.youtube.com/watch?v=68ncVIXLtGc)

## Chapters

- [0:00](https://www.youtube.com/watch?v=68ncVIXLtGc&t=0s) Pre-show countdown
- [15:04](https://www.youtube.com/watch?v=68ncVIXLtGc&t=904s) Welcome aboard and the news digest
- [24:39](https://www.youtube.com/watch?v=68ncVIXLtGc&t=1479s) Pirate’s tears
- [29:47](https://www.youtube.com/watch?v=68ncVIXLtGc&t=1787s) WeSatoshis: a bitcoin card, no phone needed
- [57:34](https://www.youtube.com/watch?v=68ncVIXLtGc&t=3454s) ReGBY: 8-digit pairing codes over Nostr
- [1:17:00](https://www.youtube.com/watch?v=68ncVIXLtGc&t=4620s) The game: a pirate’s three trials
- [1:27:15](https://www.youtube.com/watch?v=68ncVIXLtGc&t=5235s) BitcoinWalk (the replay stops here)

## The ship's log

### Before the demos: the news digest

Tomek opened the third expedition with his camera still lost somewhere, and the usual promise: every first Tuesday of the month, show what has been shipped in Bitcoin, Nostr and Lightning over the last month. AJ took the news, after first reassuring everyone that the crew are “not intelligence agents”.

![Grid of Bitcoin Shipshow participants on camera during Expedition 03, with the chat on the right](https://bitcoinship.show/img/episodes/e03-deck.jpg)
*The deck on Expedition 03: builders, regulars and the crew, live on the call.*

- **A song about the Coldcard exploit.** Crypto Donkey, a UK developer who won a NosFabrica hackathon earlier in the year, also makes music and AI videos. His track *Random Number Generator*, about the Coldcard exploit, was played at the Saturday night party at Bitfest, “old-school Prodigy vibes”, and the crew played 20 seconds of it on the show.
- **Sidecar,** one of the guests on Expedition 01, shipped a release that publishes articles and recipes: a tab with previews, markdown with ingredients and directions, and cover images.
- **The Electronic Frontier Foundation** published a piece on how tech companies treat privacy, timely with camera glasses like the Ray-Ban Metas turning up everywhere.
- **A library of privacy tools** for sovereign people, which AJ admitted is on a “never-ending to-do list”.

#### Pirate’s tears

AJ’s segment for things that made her sad, mad or roll her eyes. First: Bitfest was a great event and “also a super spreader event”, with 20 to 25 people down the week after, AJ among them. Second: a dating site for Bitcoiners, which she called an online honeypot: “you’re more likely to join it and then end up having your details hacked.”

### WeSatoshis: a bitcoin card that needs no phone

**WeSatoshis** (Presented by Moti). A pocket bitcoin card: a hot wallet on its own hardware, for spending on the go without a phone, a laptop or an app store.

- What: A credit-card-sized hot wallet with its own screen and four buttons
- Inside: A pure SPV Bitcoin client, Arkade for fast payments, and a Nostr engine
- Pays: On-chain bitcoin, Lightning through Arkade or your own node (NWC), and zaps
- Also: Multisig signer, air-gapped cold wallet companion, top-ups to a no-KYC card
- Servers: None run by WeSatoshis
- Links: [wesatoshis.com ↗](https://wesatoshis.com) · [▶ Watch from 29:47](https://www.youtube.com/watch?v=68ncVIXLtGc&t=1787s)

Moti came aboard with WeSatoshis, and started by clearing up the most common mix-up about it:

> Many people confuse, this is not a cold storage, it’s a hot wallet.
>
> — Moti, WeSatoshis

You keep savings on a hardware wallet already, so why not use dedicated hardware for spending too? His case: on the go we are locked into Google and Apple, who decide which apps go in or out, fake wallet apps slip into the stores, countries decide which apps are allowed, and the phone is online and open to attack around the clock. Bitcoin is decentralized, yet “we access it from a centralized system.” The card needs no permission, is online only when you pay, and does everything “without ever need a laptop or a mobile phone.”

![WeSatoshis slide: Not cold storage. A hot wallet with its own hardware. Cold storage for savings you rarely touch, WeSatoshis for money you spend on the go](https://bitcoinship.show/img/episodes/e03-wesatoshis-hotwallet.jpg)
*Moti’s first slide: “Not cold storage. A hot wallet with its own hardware.”*

![WeSatoshis slide: Under the hood, three engines inside one card. Bitcoin pure SPV client, second layer Arkade, Nostr engine](https://bitcoinship.show/img/episodes/e03-wesatoshis-engines.jpg)
*“Three engines inside one card”: a pure SPV client, Arkade, and a Nostr engine.*

#### Three engines inside one card

1. **A pure SPV Bitcoin client.** It talks to Bitcoin nodes directly and checks block headers on the card, instead of asking an Electrum server or a wallet company. “WeSatoshis does not run any servers.”
2. **Arkade, a second layer,** built into the firmware: fast, low-cost payments, including Lightning invoices paid through atomic swaps, with the keys still on the card.
3. **A Nostr engine:** Lightning through Nostr Wallet Connect to your own node, plus zaps and contacts over Nostr relays.

![The WeSatoshis Labs website: Spend bitcoin with a card. Not an app. With the card pictured and Get yours and Watch the demo buttons](https://bitcoinship.show/img/episodes/e03-site-wesatoshis.jpg)
*The WeSatoshis site: “Spend bitcoin with a card. Not an app.”*

![The WeSatoshis device page: a render of the pocket card with its hinged cover, display and buttons](https://bitcoinship.show/img/episodes/e03-site-wesatoshis-device.jpg)
*The device: a hinged cover, its own display and physical buttons.*

#### The demo

The card is the size of a credit card, with four buttons (up, down, back, OK) and a version with a cover. The first screen switches between three balances: your own node over NWC, Arkade, and native bitcoin. On camera Moti received a Lightning payment, paid an invoice, and zapped a friend from his Nostr contacts 250 sats, all from the card.

![The WeSatoshis card held up to the camera, its screen lit, during the Bitcoin Shipshow demo](https://bitcoinship.show/img/episodes/e03-wesatoshis-card.jpg)
*The card itself on camera during the demo.*

- **A multisig signer:** the card can be one key in a 2-of-3.
- **A cold wallet companion:** switched to signer mode, it holds no keys and talks to an air-gapped wallet by QR. Moti built a transaction moving 21,000 sats from cold storage to his spending balance, with the fee suggested from the mempool, signed it on the air-gapped device and broadcast it from the card, “without computers and without a mobile”.
- **A card for shops that don’t take bitcoin:** top up a no-KYC prepaid Mastercard from the card’s balance, then pay anywhere.
- **Swaps:** someone in the chat asked him to mention it, and yes, the card can swap.
- **Wi-Fi from a QR code:** use a phone hotspot, or scan the Wi-Fi QR code of the restaurant you are in.
- **A tiny miner:** from the tools menu, once the battery passes 95% it starts mining on its own chip. “It’s not powerful,” he said, but it mines.

The point of all of it is a smaller attack surface: desktops and phones run browsers and everything else next to your wallet, so they “always will be hacked again and again”, while a device that does one thing, and is online only when you pay, is much harder to attack. Asked about a metal version, he said metal devices are too expensive to make for now; cards can be engraved to order. WeSatoshis lists the card at €119 on its site, and he plans to bring it to Bitcoin FilmFest.

### ReGBY: pair two Nostr users with an 8-digit code

**ReGBY** (Presented by the ReGBY team (ZenTenApp)). A pairing protocol: an 8-digit code, valid for one minute, introduces two Nostr users so they can talk or pay privately.

- What: A short-code pairing protocol on Nostr, inspired by Poland’s BLIK codes
- How: Encrypted Nostr DMs through a broker that holds no funds and no keys
- Code: Four pairs of digits, colour-coded red, green, blue, yellow; one minute, single use
- Uses: Paying a merchant, connecting a remote signer, opening a gate, moving data
- Status: Reference implementation and server are open source; almost production ready
- Links: [Demo ↗](https://regby.nostr.box/) · [GitHub ↗](https://github.com/ZenTenApp/regby-middleware) · [Protocol ↗](https://github.com/ZenTenApp/regby-middleware/blob/main/docs/protocol.md) · [▶ Watch from 57:34](https://www.youtube.com/watch?v=68ncVIXLtGc&t=3454s)

Next on deck was ReGBY, from ZenTenApp and the Freedom Tech portfolio: a pairing protocol for npubs that uses short codes, carried over Nostr direct messages (NIP-04 and NIP-17) through a broker. The demo played two people at once, a merchant on the left and a customer on the right.

#### How a ReGBY payment works

1. **The merchant asks for a code.** The app sends a DM to a relay; the server replies with eight digits, in four pairs. The code lives for one minute.
2. **The merchant reads it out.** “Two six, three eight, three six, one six.”
3. **The customer types it in.** The app sends the number, and the server answers with what the merchant attached: nothing, or for example a Lightning invoice.
4. **Both sides now know each other’s npub.** The merchant sees that the code was redeemed and by whom, and from then on the two can send receipts or anything else by private DM, without ReGBY.

![ReGBY demo with Merchant and Customer panes: a QR code and the code 83 79 10 28, redeemed by an npub, with the content shown on the customer side](https://bitcoinship.show/img/episodes/e03-regby-pair.jpg)
*ReGBY on the show: the merchant’s code 83 79 10 28, redeemed by the customer, who now knows the merchant’s npub.*

#### Why numbers, not QR codes

QR codes are fine, he said, but they fail in two ways. Light and distance get in the way, and a large payload is hard to scan. And many people simply avoid them:

> A lot of people are afraid of scanning QR or just interacting with the QR. It’s a mental barrier.
>
> — ReGBY

With a code, “there is no mental barrier as well, everyone knows numbers.” A code can sit under a QR code as a companion, so the user picks. The colours behind the name, red, green, blue and yellow, label the four pairs: if the customer mishears, they can ask “what was blue again?”

![The ReGBY demo page: Simple Pairing Communications Protocol, Merchant and Customer tabs, and login buttons](https://bitcoinship.show/img/episodes/e03-site-regby.jpg)
*The ReGBY demo: pick Merchant or Customer and log in with a demo key, a signer or an SSH key.*

![The regby-middleware repository on GitHub with its readme diagram of merchant, broker and customer](https://bitcoinship.show/img/episodes/e03-site-regby-github.jpg)
*The open-source ReGBY middleware: the broker between merchant and customer.*

#### Beyond payments

A Nostr client that offers a remote signer today shows a QR code or a long connection string; with ReGBY it could show four pairs of digits, and a signer like Amber would only need a field to type them in. The same goes for opening a gate, a vending machine, or moving data between your own laptop and phone.

> The idea is to make the user not deal with long strings, not deal with environmental barriers, not deal with any fear of something that looks weird. Simply numbers.
>
> — ReGBY

#### Replay attacks, and the BLIK question

Playing the attacker, he redeemed a code that had already been used: the attacker got “code expired” and nothing else, no npubs and no content. The real merchant only saw a warning to confirm with the customer. Every demo run took five Nostr events in total, all encrypted DMs, and the server is gated so only the participants involved get their events.

Tomek asked whether it works like BLIK, the Polish payment codes, where you give the merchant a code from your bank. “Yes, it’s inspired by BLIK,” came the answer, “but because it’s centrally controlled, we didn’t like that, so that’s why we took it and used Nostr instead.” The broker is still a central service for now, but it is open source, and a decentralized version, to be called Glue Codes, is in the works. The protocol is being fine-tuned, a library for apps and websites is coming, and the team is “almost production ready”.

### The game: a pirate’s three trials

Tom brought a new game, joined by QR code: “an epic journey of tragedy and betrayal, but also empowerment and joy” for a pirate with some issues. Round one, type words from the Bitcoin white paper as fast as you can (“transaction” came out on top). Round two, teams of three steer a boat together and dodge the central bank boats. The final, for the top five: nudge falling drinks into your pirate’s mouth. The prize was 5,000 sats and the Shipshow championship belt, and Eric won it, his second win.

### BitcoinWalk: a walk and a talk, every Saturday

**BitcoinWalk** (Presented by Endo). Weekly walking meetups for Bitcoiners: no venue, no booking, just a walk and a talk, in cities around the world.

- What: A walking meetup every Saturday, hosted locally in many cities
- Built on: Nostr: every walk is a calendar event on relays, so it shows up in Nostr calendars
- App: Walkie Talkie on Zapstore: walk details and Nostr group chats
- For hosts: A free logo set per city, or a dedicated relay you can move to your own node
- Sister site: satwalk.org, the same walks without the word Bitcoin
- Links: [bitcoinwalk.org ↗](https://bitcoinwalk.org) · [satwalk.org ↗](https://satwalk.org) · [Walkie Talkie ↗](https://zapstore.dev/apps/org.bitcoinwalk.walkietalkie) · [▶ Watch from 1:27:15](https://www.youtube.com/watch?v=68ncVIXLtGc&t=5235s)

The YouTube replay stops as Endo starts, so this part is written from the crew’s own recording of the call. Tomek introduced BitcoinWalk as a worldwide initiative where people just walk and talk, and said he had joined walks in several countries. Endo kept it simple:

> A walking meetup that doesn’t require a venue, so you don’t need to make a booking. You just need to get out there, get with your tribe and go for a walk and have a chat.
>
> — Endo, BitcoinWalk

“Away from the screen, away from the noise, and just focus on the signal.” He started it about five years ago as an event on meetup.com, then bought the domain and ran a WordPress site. In September he rebuilt it natively on Nostr, about a week before the PHP vulnerabilities hit the news, so he “didn’t have to stress much”.

![The BitcoinWalk website: Good company. One walk at a time. With Find a walk and Start a walk buttons](https://bitcoinship.show/img/episodes/e03-site-bitcoinwalk.jpg)
*bitcoinwalk.org: “Good company. One walk at a time.”*

![The Satwalk website: every Saturday we go for a walk with our local community and talk freedom](https://bitcoinship.show/img/episodes/e03-site-satwalk.jpg)
*satwalk.org: the same Saturday walks, “a walk and a talk about freedom”, without the word Bitcoin.*

#### Why walking works

To Endo a walk is “a kind of a mini conference”, every Saturday, so he does not have to wait for the next big event. He has met hundreds of people on walks, and he finds it the best format for newcomers: in a loud pub it is hard to focus, while on a relaxed walk you can talk to the person next to you, or just listen and chip in. Hosts now walk every Saturday in many cities.

> We are all united by this common denominator of 21 million, and then that makes the conversation so much easier.
>
> — Endo

#### How it is built

- **Every walk is a Nostr calendar event** on relays, so walks show up automatically in Nostr event apps such as Club Orange and Satlantis.
- **satwalk.org** is a second door, “a bit of a Trojan horse”: the same Saturday walks, but the word Bitcoin does not appear once, to bring in people who would not come to a Bitcoin event.
- **Free branding:** add /logo after any city page and you get a set of logos to use as you like, on stickers or merch.
- **A premium tier** gives a city a dedicated relay that the hosts can later move onto their own node, so the walks would keep running if the domain or his server went down. “I’m trying here to decentralize and to make this project independent from myself.”

![The Zapstore listing for Walkie Talkie by BitcoinWalk with app screenshots](https://bitcoinship.show/img/episodes/e03-site-walkietalkie.jpg)
*Walkie Talkie, the BitcoinWalk companion app, on Zapstore.*

#### Walkie Talkie

The companion app, on Zapstore, shows the details of your next walk and a set of Nostr group chats: a global one, one for your city, one for hosts, and a chat bot that talks about Bitcoin and the walks. On his list: a proximity mesh chat, like BitChat, so people on the same walk can share things even before they are connected. One of the crew summed it up: “you basically have created the biggest brand for Bitcoin meetups active today.”

Tomek hosted, AJ brought the news, Tom ran the game. Freedom Tech supports the show. Times in this recap point to the YouTube replay: screenshots marked ▶ play the show from that moment, screenshots marked ↗ open the project’s own site.

## Links from the show

- [WeSatoshis](https://wesatoshis.com)
- [ReGBY demo](https://regby.nostr.box/)
- [ReGBY on GitHub](https://github.com/ZenTenApp/regby-middleware)
- [BitcoinWalk](https://bitcoinwalk.org)
- [Satwalk](https://satwalk.org)
- [Freedom Tech](https://www.freedomtech.co)
- [Watch E003 on YouTube](https://www.youtube.com/watch?v=68ncVIXLtGc)

Bitcoin Shipshow is a free monthly online Bitcoin meetup: live demos of fresh Bitcoin, Lightning and Nostr releases, on the first Tuesday of every month, 13:00 ET / 19:00 CET. Get the invite: https://bitcoinship.show/ · What is it: https://bitcoinship.show/about/
