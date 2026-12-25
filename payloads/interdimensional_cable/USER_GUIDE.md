# Interdimensional Cable/Audio — User Guide

A manual for future-you. If you forgot how this works, start here.

## In short — read this first

There are two kinds of devices in a room, and they accept content in two
different ways. This is the one thing to understand before anything else,
because it decides what you can send to what.

**1. File-cast devices — Chromecast, Google/Nest, most smart TVs (DLNA), AirPlay.**
These take a raw video and play it. You can hand them either a video file
sitting on the Pager, or a direct video link from the internet (a URL that ends
in something like `.mp4` or `.m3u8`). The Pager either hosts the file itself or
just points the device at the URL, and the device plays it.

**2. App devices — Roku and Fire TV.**
These will *not* take a raw video from an outside device. You cannot hand a Roku
a video file or a plain video URL and make it play — it refuses. The only thing
these devices accept over the network is a command that says "open this app and
show this item." The one app we can reliably drive that way is **YouTube**. That
is the entire reason the content on a Roku or Fire TV has to be a **YouTube
link**: it is not a choice we made, it is the only thing those devices will
accept from us. Hand them anything else and nothing happens.

So a blast sends **two separate things at once**: whatever you picked for the
file-cast devices, and a YouTube link for the Roku/Fire TV. They can be the same
idea or two completely different clips — your call, picked separately.

**Other limits worth knowing up front:**
- **Apple TVs and some newer TVs** want a pairing PIN first, so they refuse and
  show up as "needs pairing."
- **Amazon Echo/Alexa, phones, tablets, VR headsets and smart glasses** are not
  receivers at all — there is nothing to send to.
- **Wake-on-LAN** only wakes a device that is asleep but still on the network.
  Anything fully powered off or unplugged cannot be reached.
- **A plain Windows PC** will not play a video you push at it unless it is
  running VLC, Kodi, or foobar2000 (those turn it into a DLNA receiver).

Everything it does is temporary and reversible: it plays a video and turns the
volume up. It does not break, delete, or leave anything behind.

## What you need

- The Pager, powered on.
- The Pager on the same network as the TVs/speakers you want to hit — either a
  network you joined (the building WiFi) or the Pager's own WiFi with the devices
  connected to it.
- For a Roku: one setting changed on it first (see Troubleshooting).

## Running it, step by step

It asks a few short questions, then does the rest.

1. **Pick the network.**
   - "On a network I joined" — the Pager is on the room's WiFi with the TVs.
   - "Connected to the Pager's own AP" — the TVs are on the Pager's WiFi instead.
   - "Pick interface manually" — only if the first two guess wrong.

2. **Wake, Scan or Blast?** The menu opens on **Wake**:
   - **"Wake - power on devices, no cast"** — scans the network and sends
     Wake-on-LAN to every device, playing nothing. It's self-contained (the scan
     happens as part of this step), and reports how many devices it found and
     woke. Use it to turn the room on without casting. A device only wakes if
     Wake-on-LAN is enabled on it (an LG TV needs Quick Start+ and "Turn on via
     Wi-Fi").
   - **"Scan - show devices, no attack"** — just looks. Set how long to search
     (5–120 seconds; twenty is fine) and it lists what's on the network and
     sends nothing. The TVs and speakers you can cast to come first, with what
     each one is and how it can be cast (a file, or YouTube on a Roku), then
     everything else it saw (printers, router, and so on). Use this to see the
     room before you fire.
   - **"Blast - cast to every device"** — the real thing; continue with the
     steps below.
   - **"Exit"** — quit.

3. **Pick what the FILE-CAST devices play** (Chromecast / DLNA / AirPlay). The list gives you:
   - any **video files on the Pager**,
   - any **stream URLs you've saved**,
   - **"Type a stream URL (http/https)"** — paste a direct video link; it then
     offers to save it for next time,
   - Cancel.

4. **Pick what the ROKU / FIRE TV play** — a YouTube link:
   - any **saved links**,
   - **"Type a new link"** — paste one, with the same offer to save it,
   - **"Rick Astley (default)"** — the built-in full-length, ad-free clip.
   
   (Why only YouTube here? See "read this first.")

5. **Set how long to search** (5–60 seconds). Twenty is a good default.

6. It does the rest: wakes sleeping devices, finds everything, shows you **both**
   of your picks to confirm, then fires at all of them and maxes the volume. A
   report follows.

7. The menu comes back. "Blast" again, "Scan" again, or "Exit".

## Reading the report

One line per device it found:

- **PLAYED** — it worked; the video is on that screen.
- **BLOCKED: needs pairing** — the device wants a PIN/pairing first (Apple TVs,
  some newer TVs).
- **BLOCKED: Roku locked** — the Roku's setting is still in the locked mode. See
  Troubleshooting.
- **NO REPLY** — no answer in time: off, slow, or not a real target.

That report is useful on its own — it's a map of which screens are wide open and
which are locked down.

## Plain-English glossary

- **Cast** — send a video to a screen over the network and tell it to play, the
  way a phone "casts" to a TV. No cable, no pairing on most devices.
- **File-cast device** — one that accepts a raw video and plays it (Chromecast,
  Nest, DLNA TVs, AirPlay). These can take a Pager file or a direct URL.
- **App device** — one that only accepts "open this app with this item," not a
  raw video (Roku, Fire TV). For these the item has to be a YouTube video.
- **Direct media URL / stream URL** — a web link that points straight at a video
  file (ends in `.mp4`, `.m3u8`, and the like), not a web *page* about a video. A
  normal YouTube page is not a direct URL, which is a second reason it only works
  through the YouTube app on Roku/Fire TV.
- **Chromecast / Google Cast** — Google's casting system; in Chromecasts, Nest
  devices, most Android TVs and many newer smart TVs.
- **DLNA** — an older, very common standard for handing a video from one device
  to another. Most smart TVs speak it, as do VLC, Kodi, and foobar2000.
- **AirPlay** — Apple's version. Newer Apple TVs insist on pairing first.
- **Roku ECP** — the Roku's control-over-the-network feature; off by default in a
  locked mode until you flip one setting.
- **DIAL** — a simple "launch this app" standard used by Fire TV and others; how
  we open YouTube on them. Best-effort.
- **Wake-on-LAN (WoL)** — a way to turn a sleeping device back on with a special
  network message. Only works on devices asleep-but-listening, never ones that
  are fully off.
- **Serve / host the file** — the Pager acts as a tiny web server holding the
  video, so devices with no internet can still stream it straight from the Pager.
- **Interface** — which network connection the Pager uses (its own WiFi vs. one
  it joined). The first two menu choices pick this for you.

## What works and what doesn't

**Usually works:**
- Smart TVs that speak DLNA (LG confirmed; many Samsung/Sony).
- Roku TVs and sticks, once the one setting is flipped (YouTube clip only).
- Chromecast, Google/Nest, Android TVs (Google Cast) — file or direct URL.
- A PC running VLC, Kodi, or foobar2000 set up to receive (DLNA).

**Won't work:**
- Amazon Echo / Alexa — closed, no open receiver.
- Phones and tablets — they send, they don't receive.
- Meta/VR headsets and smart glasses — not receivers.
- Apple TVs / some new TVs that demand pairing first.
- A plain Windows PC with nothing installed (needs VLC/Kodi/foobar).
- Anything fully powered off or unplugged (Wake-on-LAN can't help).

## Troubleshooting

**The Roku says BLOCKED, or nothing happens on it.**
On the Roku: Settings → System → Advanced system settings → Control by mobile
apps → Network access → set it to **Permissive**. The wording varies slightly by
model; look for "Control by mobile apps." Then run the blast again.

**A Roku ignores a file or a plain video link.**
Expected — Rokus only take a YouTube link (see "read this first"). Give it a
YouTube link, not a file or a `.mp4` URL.

**It found nothing.**
Make sure the Pager is on the same network as the devices, and that the first
menu choice matches where they are (room WiFi vs. the Pager's own AP). Try a
longer search time.

**A device plays but stays quiet.**
The volume command is best-effort; some devices ignore it. Raise the volume on
that one by hand.

**I want a different default.**
Run it, choose "Type a new link" (or "Type a stream URL"), paste it, and say yes
when it offers to save. It'll be in the list next time.

## Where things live

- Video files the Pager hosts: `/mmc/media/interdimensional_cable/`
  (the default rickroll is `rickroll.mp4`).
- Saved YouTube links: `links.txt` in that folder.
- Saved stream URLs: `streams.txt` in that folder.
- Tunable settings are at the top of `payload.sh` (Wake-on-LAN wait, timing).

## One rule

Only run this where you're allowed to — a lab or room set up for this kind of
testing, with permission for the devices in it. That's what it's built for.
