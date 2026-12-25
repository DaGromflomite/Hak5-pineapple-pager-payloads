# Changelog — Interdimensional Cable/Audio & mirrorcast+ cast-blast

## v1.4.0 (2026-12-25) — Wake-only action + smarter wake

- **New menu action: "Wake - power on devices, no cast"** (now the first choice).
  It scans the network and sends Wake-on-LAN to every device it finds, but casts
  nothing. Self-contained — the scan is part of selecting Wake, so you never have
  to run Scan or Blast first. Reports how many devices it found and woke.
- **Smarter wake.** A device that is already fully asleep drops out of the ARP
  table, so a one-shot scan can't see it. The wake now remembers every MAC it has
  seen while the Pager is on and wakes that list too, sends a direct packet to
  each known address on top of the broadcast, and repeats the burst three times
  (Wi-Fi drops packets). The boot wait before a blast went from 6s to 12s so slow
  panels (e.g. an LG) have time to come up.
- **Remembered-MAC list is RAM-only.** It lives in `/tmp` (cleared on every
  power-off/reboot), so nothing carries across days or across networks.
- **Startup authorization prompt removed** — the payload goes straight to the menu.

The wake only *sends* the power-on signal; a device wakes only if Wake-on-LAN is
enabled on it (for an LG TV: Quick Start+ and "Turn on via Wi-Fi"). Nothing about
any specific device is baked in — it wakes whatever is on whatever network it runs
on. v1.3.0 is kept under `versions/1.3.0/` for downgrade.

## v1.3.0 (2026-12-21) — Scan: see the room without casting

The payload now opens on a menu instead of jumping straight to the blast:

- **Scan - show devices, no attack** (highlighted first) — just looks. It finds
  what's on the network and sends nothing. The TVs and speakers you can actually
  cast to are listed first, each with what kind of device it is and how it can
  be cast (a file from the Pager, or for Roku a YouTube video). Everything else
  it saw — printers, the router, and so on — comes after. Before, one TV could
  flood the list with its own entries and push the real targets off the bottom;
  now the targets always come first.
- **Blast - cast to every device** — the same blast as before, nothing changed.
- **Exit**.

This is a change to the menu only. The part that does the finding and casting is
untouched. Scan decides "can be cast to" the same way the blast decides what to
fire at, so what you see in the scan is what a blast would hit.

## v1.2.0 (2026-12-21) — Kodi (JSON-RPC) cast target

Adds Kodi as a discovered, castable target (see "Kodi (JSON-RPC)" under
Casting). Purely additive: every other device path is unchanged from v1.1.0,
which stays available as a tagged fallback for downgrade.

Features added this build (both payloads share the engine, mirrorcast.py):

## Casting
- **Local-file streaming** — Pager hosts the file over HTTP with Range (206)
  support so Chromecast/DLNA/AirPlay stream it with no internet.
- **Roku via YouTube** — ECP deep-link `POST /launch/837?contentId=<id>&mediaType=video`,
  with a Home keypress first so it re-launches and plays reliably (requires the
  Roku's "Control by mobile apps" = Permissive).
- **Fire TV / generic DIAL** — best-effort YouTube launch (`v=<id>` to the DIAL app).
- **Kodi (JSON-RPC)** — finds Kodi by its `_xbmc-jsonrpc-h._tcp` mDNS service
  and plays a media URL with `Player.Open` (HTTP POST to `/jsonrpc`), plus
  max-volume via `Application.SetVolume`. Zero-cred by design: a Kodi with HTTP
  control off doesn't advertise that service, and one that needs a password
  reports BLOCKED. Purely additive — the existing cast/blast paths are
  untouched. Verified against a live local JSON-RPC server; real-Kodi field
  test still pending.
- **DLNA control-URL fix** — scan handoff switched to a 0x1f delimiter so an empty
  app_url no longer swallows the AVTransport control URL (bash whitespace-IFS bug).

## The blast
- **Wake-on-LAN** — ARP-sweeps the /24 and sends WoL magic packets before scanning,
  so sleeping-but-networked devices power on and join. Benign (powers devices on only).
- **Max volume, all devices** — Chromecast/Nest SET_VOLUME 1.0, DLNA RenderingControl
  SetVolume 100 (best-effort), Roku VolumeUp burst. Always on, every device, no opt-in.
- **Convergent fire order** — slowest-starting first (Roku/DIAL) + head start, then
  Chromecast, then DLNA/AirPlay, each tier fired in parallel.
- **Per-device report** — PLAYED / BLOCKED: needs pairing / BLOCKED: Roku locked /
  NO REPLY: timeout, so the run doubles as an exposed-vs-protected map.

## Sources
- **File-cast side takes a URL too** — the file picker now offers a local Pager
  file, a saved stream URL, or a freshly typed direct `http(s)` media URL
  (`.mp4`/`.m3u8`/...). When a URL is chosen the devices fetch it themselves and
  the Pager skips hosting. Saved to `streams.txt`, selectable next time.
- **Why Roku/Fire TV stay YouTube-only** — those devices refuse a raw video or a
  plain URL; they only accept "launch app + item," and YouTube is the app we can
  drive. Documented up front in README + USER_GUIDE.

## Usability
- **Saved YouTube links** — pick from `links.txt`, type a new one (optionally save it),
  or use the default (full-length ad-free rickroll).
- **Interface by scenario** (Interdimensional Cable) — "network I joined" vs "Pager's
  own AP" instead of a raw interface list.
- **Single-file picker fix** — LIST_PICKER now always has >=2 options (Cancel) so a
  folder with one file no longer closes the payload.

## Confirmed on real hardware
- LG webOS TV via DLNA — plays the local file, no pairing.
- TCL Roku TV via YouTube — plays the full ad-free rickroll (Permissive mode).

## Not reachable (documented as protected / out)
Amazon Echo/Alexa (closed), phones/tablets (senders), Meta/VR (not receivers),
AirPlay 2 devices (pairing). Stock Windows is a DLNA *server*, not a renderer —
needs VLC/Kodi/foobar to be a target.

Authorized testing only.
