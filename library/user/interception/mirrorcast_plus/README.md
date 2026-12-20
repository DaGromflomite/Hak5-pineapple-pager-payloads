# MIRRORCAST+

A cast and print discovery tool for the WiFi Pineapple Pager, with an added
**local-stream** mode. It is based on sinXne0's `mirrorcast`, with a new mode
that serves a media file straight from the Pager so devices on a local network
can play it **without any internet**.

Category: `user/interception`

## What it does

Four modes, reached from the on-screen menu:

- **Honeypot** — puts a fake cast/print device (Chromecast, AirPlay, DIAL, IPP
  printer) on the network under a believable name and logs every device that
  comes looking. Captures print jobs sent to the fake printer.
- **Scan** — lists the real Chromecast, AirPlay, DIAL, DLNA and printer devices
  already on the network.
- **Castjack** — points a discovered cast device at a media URL (a link you
  supply) and makes it play. Dry-run mode checks reachability without sending.
- **Stream local file** *(new in +)* — serves a file from the Pager itself and
  tells the cast device to play it, so the device streams the file over the LAN
  with no internet needed.

## The local-stream mode (what's new)

1. Put a media file in `/mmc/media/mirrorcast_plus` on the Pager (that folder is
   on internal storage that survives a firmware reset):

   ```
   scp clip.mp4 root@172.16.52.1:/mmc/media/mirrorcast_plus/
   ```

2. Run the payload, pick **Stream local file**, choose the file, pick a device
   (or **All**, up to 18), and confirm.

3. The Pager serves the file on its own LAN address and the device plays it. It
   holds on a "streaming… press A to stop" screen until you stop it.

Under the hood it adds a `serve` subcommand to the engine: a small HTTP file
server with **Range (206) support** — needed so Chromecast and DLNA receivers
can start and seek — bound to the Pager's interface address and limited to the
media folder. Works best on **Chromecast, AirPlay and DLNA**; DIAL devices open
a browser rather than a player, so they are unreliable.

For smooth playback, use an `.mp4` (H.264 video / AAC audio) at 720p–1080p so
the receiver plays it without having to convert it.

Override the folder or port with the env vars `MIRRORCAST_MEDIA` and
`MIRRORCAST_SERVE_PORT` (default port 8000).

## Install on the Pager

Copy the folder to `/root/payloads/user/interception/mirrorcast_plus/`
(payload.sh, mirrorcast.py, lure.html, _hak5_manifest.json), keeping Unix (LF)
line endings, then `chmod +x payload.sh mirrorcast.py`. The manifest makes it
show up in the payload browser as **MIRRORCAST+**.

Create the media folder once: `mkdir -p /mmc/media/mirrorcast_plus`.

## Needs

- `python3` (on the Pager). The Chromecast path also uses Python's TLS module,
  which is already installed.
- The Pager must be on the target network with an address.
- No system packages are changed by the stream mode.

## Authorisation

For networks you own or have written permission to test. The honeypot and the
cast/stream modes impersonate devices on the local network — use them only in
scope.

## Credits

Original `mirrorcast` by **sinXne0**. Local-stream mode and the `mirrorcast_plus`
packaging by DaGromflomite, with coding help from Claude (Anthropic).
