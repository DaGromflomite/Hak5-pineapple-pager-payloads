# Interdimensional Cable/Audio

A one-shot "cast blast" for the WiFi Pineapple Pager. It streams a local file to
every Chromecast / DLNA / AirPlay device on the network **and** launches a
YouTube video on Roku / DIAL devices, hitting every cast-capable screen and
speaker at once — then reports, per device, what played vs. what's protected.

Streamlined sibling of **mirrorcast+** (shares the same engine) with a 3-tap flow
instead of a full menu.

## Two device families (the key limitation, read first)
Devices fall into two groups that accept content in two different ways, and this
decides what you can send to each:

- **File-cast devices — Chromecast / Nest / DLNA TVs / AirPlay.** They accept a
  raw video, so you can give them a **file hosted on the Pager** *or* a **direct
  `http(s)` media URL** (e.g. `.mp4` / `.m3u8`) they fetch themselves.
- **App devices — Roku / Fire TV.** They will **not** accept a raw video or a
  plain video URL. The only thing they take over the network is "launch this app
  with this item," and the app we can reliably drive is **YouTube**. That is the
  sole reason the content for these devices must be a **YouTube link** — it's all
  they will accept from us, not a choice on our side.

So a blast carries **two independent picks fired at once**: the file/URL for the
file-cast devices, and a YouTube link for the Roku/Fire TV. They can differ.

See `USER_GUIDE.md` for the plain-English version and the rest of the limits
(pairing-only devices, closed devices like Echo, Wake-on-LAN caveats, Windows).

## Flow
1. **Where are the targets?** — "On a network I joined" (client radio) or
   "Connected to the Pager's own AP" (auto-picks the interface).
2. **Wake, Scan or Blast?** — the menu opens on **Wake** (highlighted):
   - **Wake** — scans the network and sends Wake-on-LAN to every device, casting
     nothing. Self-contained (the scan is part of this step); reports how many it
     found and woke. Use it to power the room on without playing anything.
   - **Scan** — finds what's on the network and sends nothing, listing the TVs and
     speakers you can cast to first (with what each one is and how it can be cast —
     a file, or YouTube on a Roku), then everything else it saw.
   - **Blast** — runs the cast (wakes first, then casts to everything).
   - **Exit** — quits.

   The menu comes back after each run.
3. **Pick what the file-cast devices play** (Chromecast / DLNA / AirPlay) — a
   local file from `/mmc/media/interdimensional_cable`, a saved stream URL, or a
   freshly typed direct `http(s)` media URL (optionally saved to `streams.txt`).
4. **Pick / type a YouTube link** (for Roku / DIAL) — choose a saved link, type a
   new one (optionally saving it), or use the default. *(Blast path only.)*
5. **Blast** — fires slowest-starting devices first (Roku/DIAL) with a short head
   start so playback converges, each tier in parallel.
6. **Per-device report** — `PLAYED` / `BLOCKED: needs pairing` /
   `BLOCKED: Roku locked` / `NO REPLY: timeout`.

## Blast behavior (automatic — no per-device setup)
- **Wake-on-LAN first** — before scanning, it ARP-sweeps the /24 and sends WoL
  magic packets to every MAC, so sleeping-but-networked devices power on and join
  the cast. It also remembers MACs seen earlier in the session (RAM only, cleared
  on power-off), sends a direct packet to each known address as well as the
  broadcast, and repeats the burst, so a device that already dozed off still gets
  woken. (WoL only turns devices *on*; it disrupts nothing. A device wakes only if
  Wake-on-LAN is enabled on it — e.g. an LG TV needs Quick Start+ and "Turn on via
  Wi-Fi". Truly powered-off/unplugged devices can't be reached.)
- **Max volume on every target** — Chromecast/Nest get `SET_VOLUME` 1.0, DLNA gets
  `RenderingControl SetVolume` 100 (best-effort), Roku TVs get a `VolumeUp` burst.
  Always on; every discovered device, no opt-in. (AirPlay/DIAL have no clean volume path.)
- **Convergent timing** — fires slowest-starting devices first (Roku/DIAL) with a
  head start, then Chromecast, then near-instant DLNA/AirPlay last, each tier in
  parallel, so playback lands at close to the same moment.
- **Default video** is a full-length ad-free rickroll; saved links let you swap it.

Tunables at the top of payload.sh: `BLAST_WAKE_WAIT` (WoL boot wait, default 6s),
`BLAST_LEAD_SLOW` (4s), `BLAST_LEAD_MED` (1s), `MAXVOL` (set in run_blast).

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
