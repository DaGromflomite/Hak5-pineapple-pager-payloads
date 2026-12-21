# Interdimensional Cable/Audio

A one-shot "cast blast" for the WiFi Pineapple Pager. It streams a local file to
every Chromecast / DLNA / AirPlay device on the network **and** launches a
YouTube video on Roku / DIAL devices, hitting every cast-capable screen and
speaker at once — then reports, per device, what played vs. what's protected.

Streamlined sibling of **mirrorcast+** (shares the same engine) with a 3-tap flow
instead of a full menu.

## Flow
1. **Where are the targets?** — "On a network I joined" (client radio) or
   "Connected to the Pager's own AP" (auto-picks the interface).
2. **Pick a local file** (for Chromecast / DLNA / AirPlay) from
   `/mmc/media/interdimensional_cable`.
3. **Pick / type a YouTube link** (for Roku / DIAL) — choose a saved link, type a
   new one (optionally saving it), or use the default.
4. **Blast** — fires slowest-starting devices first (Roku/DIAL) with a short head
   start so playback converges, each tier in parallel.
5. **Per-device report** — `PLAYED` / `BLOCKED: needs pairing` /
   `BLOCKED: Roku locked` / `NO REPLY: timeout`.

## What it reaches
- **Chromecast built-in** (TVs, Nest displays & speakers, Vizio, Android TV) — the file
- **DLNA renderers** (LG webOS, many Samsung) — the file
- **Roku** (requires Control-by-mobile-apps = Permissive) — a YouTube video
- **Fire TV / generic DIAL** — a YouTube video, best-effort
- **AirPlay** — attempted; AirPlay 2 needs pairing, reported as protected

Not reachable (and reported as such): Amazon Echo (closed), phones/tablets
(senders, not receivers), Meta/VR headsets.

## Needs
`python3` (on the Pager), the media folder `/mmc/media/interdimensional_cable`
(drop `.mp4`/`.mp3` etc. there), and the Pager on the target network. Saved
YouTube links live in `.../links.txt` (`Label|URL`, one per line). Engine based
on sinXne0's mirrorcast.

## Authorized testing only
Run only on networks and devices you own or have written permission to test.
