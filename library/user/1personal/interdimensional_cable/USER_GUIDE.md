# Interdimensional Cable/Audio — User Guide

A manual for future-you. If you forgot how this works, start here.

## What it does, in one breath

You run it from the WiFi Pineapple Pager. It finds every screen and speaker on
the network that will accept a video from a stranger, wakes up any that are
asleep, and makes all of them play the same thing at the same time, at full
volume. The default clip is a full-length rickroll with no ads. You can swap in
any YouTube link.

This is for a room where you have permission to test. Everything it does is
temporary and reversible: it plays a video and turns the volume up. It does not
break anything, delete anything, or leave anything behind.

## What you need

- The Pager, powered on.
- The Pager on the same network as the TVs/speakers you want to hit. That's
  either a network you joined (like the building WiFi) or the Pager's own WiFi
  with the devices connected to it.
- For a Roku specifically: one setting changed on the Roku (see Troubleshooting).

## Running it, step by step

The payload asks you three or four short questions, then does the rest.

1. **Pick the network.**
   - "On a network I joined" — use this when the Pager is connected to the room's
     WiFi alongside the TVs.
   - "Connected to the Pager's own AP" — use this when the TVs are connected to
     the Pager's own WiFi instead.
   - "Pick interface manually" — only if the first two guess wrong.

2. **Pick the video.** You get a short list:
   - Any links you've saved before.
   - "Type a new link" — paste any YouTube link. It offers to save it for next time.
   - "Rick Astley (default)" — the built-in full-length, ad-free rickroll.

3. **Set how long to search** (5 to 60 seconds). Twenty is a good default. Longer
   finds more devices but makes you wait.

4. It does the rest on its own: wakes sleeping devices, finds everything, and
   fires the video at all of them. Then it shows you a report of what played and
   what didn't.

5. "Blast again" repeats it. "Exit" stops.

## Reading the report

For each device it found, you get one line:

- **PLAYED** — it worked. The video is on that screen.
- **BLOCKED: needs pairing** — the device wants a PIN or a pairing handshake
  first, so it refused. (Apple TVs and some newer TVs do this.)
- **BLOCKED: Roku locked** — the Roku's setting is still in the locked mode. See
  Troubleshooting.
- **NO REPLY** — the device didn't answer in time. It may be off, slow, or not a
  real target.

That report is useful on its own: it's a map of which screens in the room are
wide open and which are locked down.

## Plain-English glossary

The payload and the report use some jargon. Here's what it means.

- **Cast** — send a video to a screen over the network and tell it to play,
  the way your phone "casts" to a TV. No cable, no pairing on most devices.
- **Chromecast / Google Cast** — Google's casting system. Built into Chromecasts,
  Google/Nest devices, and most Android TVs and newer smart TVs.
- **DLNA** — an older, very common standard that lets one device hand a video to
  another over the network. Most smart TVs (LG, many Samsung/Sony) speak it, and
  so do media players like VLC, Kodi, and foobar2000 on a computer.
- **AirPlay** — Apple's version. Newer Apple TVs insist on pairing first, so they
  usually show up as "needs pairing."
- **Roku ECP** — the Roku's remote-control-over-the-network feature. It's off by
  default in a locked mode; you flip one setting to let it accept commands.
- **DIAL** — a simple "launch this app" standard used by Fire TV and some others.
  We use it to open YouTube and play a clip. Best-effort; it doesn't always take.
- **Wake-on-LAN (WoL)** — a trick to turn a sleeping device back on by sending it
  a special network message. It only wakes devices that are asleep but still
  listening. A device that's fully unplugged or hard-off can't be woken.
- **Magic packet** — the specific "wake up" message Wake-on-LAN sends.
- **Serve / host the file** — the Pager acts as a tiny web server and holds the
  video, so devices with no internet can still stream it straight from the Pager.
- **Interface** — which network connection the Pager uses (its own WiFi vs. a
  network it joined). The first two menu choices pick this for you.

## What works and what doesn't

**Usually works:**
- Smart TVs that speak DLNA (LG confirmed, many Samsung/Sony).
- Roku TVs and sticks, once the one setting is flipped (YouTube clip).
- Chromecast, Google/Nest, Android TVs (Google Cast).
- A computer running VLC, Kodi, or foobar2000 set up to receive (they speak DLNA).

**Won't work:**
- Amazon Echo / Alexa speakers — closed system, no open receiver.
- Phones and tablets — they send to screens, they don't receive.
- Meta/VR headsets and smart glasses — not network receivers.
- Apple TVs and some new TVs that demand pairing first.
- A plain Windows PC with nothing installed — Windows shares files but won't play
  one you push at it. It needs VLC, Kodi, or foobar2000 to be a target.
- Anything fully powered off or unplugged (Wake-on-LAN can't help there).

## Troubleshooting

**The Roku says BLOCKED, or nothing happens on it.**
On the Roku: Settings → System → Advanced system settings → Control by mobile
apps → Network access → set it to **Permissive**. On some Rokus this lives under
a slightly different name, but you're looking for "Control by mobile apps." After
that, run the blast again.

**It found nothing.**
Make sure the Pager is actually on the same network as the devices. Check the
first menu choice — if you joined the room WiFi, pick "network I joined"; if the
TVs are on the Pager's WiFi, pick "the Pager's own AP." Then try a longer search
time.

**A device plays but stays quiet.**
The volume command is best-effort and some devices ignore it. The video is still
playing; you may need to raise the volume by hand on that one.

**I want a different default video.**
Run it, choose "Type a new link," paste the YouTube link, and say yes when it
offers to save it. It'll be in the list next time.

## Where things live

- The video files it hosts: `/mmc/media/interdimensional_cable/` on the Pager.
  The default rickroll is `rickroll.mp4`.
- Your saved links: `links.txt` in that same folder.
- Settings you can tweak are at the top of `payload.sh` (how long to wait for
  woken devices, timing between device groups).

## One rule

Only run this where you're allowed to — a lab or room set up for this kind of
testing, with permission for the devices in it. That's what it's built for.
