# Pineapple Pager

Everything I've made for the Hak5 WiFi Pineapple Pager, in one place — my payloads, my theme, and my captive-portal templates. It's organized by what the thing is, so you can find it without hunting.

Everything here is for work I'm authorized to do, and if you cloned this the same goes for you — only point it at networks and devices you own or have signed permission to test.

## How this repo is laid out

```
payloads/   — one folder per payload
themes/     — Pager themes
evilportal/ — captive-portal templates for the Evil Portal module
```

Inside a payload or theme folder, the current version sits at the top so it's ready to use. If an item has had more than one release, every earlier release is kept under a `versions/` folder next to it, so anyone who needs to drop back to an older build can just grab it. Items with only one release so far don't have a `versions/` folder — there's nothing earlier to go back to yet.

## Payloads

| Payload | What it does | Current | Older builds |
|---|---|---|---|
| **hidden_network_reauth** | Decloaks a hidden network's real name and grabs its handshake by forcing the connected devices to reconnect. Empty runs clean up their own capture. Runs from Recon on a selected AP. | 1.2 | 1.0, 1.1 |
| **interdimensional_cable** | One-shot cast blast — poses as AirPlay, Chromecast, DIAL and network printers at once, logs what comes looking, catches print jobs, and can push media to nearby cast devices. Has a Scan-only mode too. | 1.3.0 | 1.1.0, 1.2.0 |
| **EvilWPA_Setup** | Stands up a fake WPA access point from one menu — clone a nearby name or pick from a list, set the type/passphrase/BSSID, and it saves any handshakes it collects. | 1.0 | — |
| **venus** | Evil-twin flytrap with a live display: clone a nearby AP, watch caught devices land on an animated spiderweb, serve a captive portal, and lure clients with targeted deauth. | 1.0.0 | — |
| **venom** | Rogue WPA-Enterprise AP that captures the EAP identities and credentials devices hand over when they try to connect. | 1.0 | — |
| **respod-windows-cred** | Runs Responder on the Pager with logging and a kill switch, to catch Windows credentials off LLMNR/NBT-NS lookups. | 1.0 | — |
| **mirrorcast_plus** | The honeypot side of the cast idea: poses as AirPlay/Chromecast/DIAL/printer services, logs probes, and captures print jobs. | 1.1.0 | — |
| **ssid_chaos_plus** | Broadcasts a wall of themed network names at once — name-level only, no attack on the networks. | 1.1 | — |
| **phonephreak** | Phone-number recon: parse/validate a number, work out country and line type, list format variants, and build a pack of investigation links. | 1.0.0 | — |
| **Sherlock** | Hunts down accounts tied to a username across 80+ sites. | 1.6 | — |

Each payload folder has its own README with how to install it on the Pager and how to run it. `hidden_network_reauth` installs under `recon/access_point` and runs from Recon; the rest are user payloads.

## Themes

- **rick_and_morty** — a full Rick and Morty theme for the Pager. The folder has the theme itself, a color-palette preview, and screenshots of how it looks across the Pager's screens. See `themes/README.md`.

## Evil Portal templates

`evilportal/` holds 35 captive-portal templates for the Pager's Evil Portal module — airlines, hotels, coffee shops, carriers and more. Each is its own folder you can point the module at. See `evilportal/README.md`. These impersonate real brand login pages and are for authorized testing only.

## How these got built

The attacks, the themes and the flow are mine, worked out and tested on my own gear. I had an AI assistant help with boilerplate and with checking command syntax against the Pager's own tooling, but the design, the scope, and the on-hardware testing are mine.

## Support

If something here saved you time on a job, you can throw a few bucks my way: https://buymeacoffee.com/dagromflomite

## Legal

A lot of what's in here transmits deauthentication frames, stands up rogue access points, or captures credentials, handshakes and logins. Run it only against networks and devices you own or have written authorization to test. What you do with it is on you.
