# WiFi Pineapple Pager Payloads

This is where I keep the payloads I write for the Hak5 WiFi Pineapple Pager.

Everything here is meant for work I'm authorized to do, and if you pulled this repo the same goes for you — only point it at networks and devices you own or have signed permission to test.

## What's in here

### Hidden Network Reauth
`library/recon/access_point/hidden_network_reauth/`

Pulls the real name out of a hidden network and grabs its handshake. You pick the hidden AP in Recon, and the payload locks onto its channel, kicks the connected devices off so they reconnect, and captures the reconnect. Hiding an SSID only strips the name out of the beacon — it's back out in the open the moment a device reconnects, so this catches it along with a crackable handshake. It only calls it a win when it actually got that network's handshake with the name attached, and empty runs clean up after themselves so the loot folder doesn't fill with dead captures. Full write-up is in its own folder.

### Evil WPA Setup
`library/user/1personal/EvilWPA_Setup/`

Stands up a fake WPA access point from one menu. Clone a nearby network's name or pick one from a list, set the WPA type, passphrase and BSSID, and it runs an AP that stays up and saves any handshakes it collects to loot. Uses the Pager's own MAC unless you turn on spoofing.

### VENUS — Flytrap Rogue AP
`library/user/1personal/venus/`

An evil-twin flytrap with a live display. Scan the APs around you, clone one with a keypress, and watch the devices that get caught land on an animated spiderweb. It serves a captive portal and can pull devices in with targeted deauth.

### VENOM — WPA-Enterprise Credential Harvester
`library/user/1personal/venom/`

Stands up a rogue WPA-Enterprise access point to capture the EAP identities and credentials that devices hand over when they try to connect.

### Responder (Windows Credential Capture)
`library/user/1personal/respod-windows-cred/`

Runs Responder on the Pager with logging and a kill switch, to catch Windows credentials off LLMNR/NBT-NS name lookups.

### Interdimensional Cable
`library/user/1personal/interdimensional_cable/`

A one-shot cast blast. It pretends to be AirPlay, Chromecast, DIAL and network printers at the same time, logs every device that comes looking, catches print jobs, and can push media out to the cast devices nearby. Also has a Scan mode that just looks, without casting.

### MIRRORCAST+ — Cast & Print Honeypot
`library/user/1personal/mirrorcast_plus/`

The honeypot side of the same idea: poses as AirPlay, Chromecast, DIAL and printer services, logs the devices that probe for them, and captures print jobs sent its way.

### SSID Chaos Engine+
`library/user/1personal/ssid_chaos_plus/`

Broadcasts a pile of themed network names at once. It's a name-level thing — no attack on the networks, just a wall of SSIDs built to mess with whoever's scanning.

### PHONEPHREAK — Phone Number OSINT
`library/user/1personal/phonephreak/`

Phone-number recon. Give it a number and it parses and validates it, works out the country and line type, lists the format variants, builds a pack of investigation links, and can do an optional web-footprint check.

### Sherlock
`library/user/1personal/Sherlock/`

Hunts down accounts tied to a username across 80+ sites.

## Installing one on the Pager

Each payload is a folder. You copy the whole folder onto the Pager under the matching area — the `user/1personal` ones go in `/root/payloads/`, the Recon one goes in `/root/payloads/recon/access_point/`. The quick way, with the Pager plugged in by USB or on its management WiFi:

```
scp -r library/user/1personal/venus \
    root@172.16.52.1:/root/payloads/
```

Give it your device password when it asks. If you'd rather not use scp, drop the folder in the same spot any other way — SFTP, the Virtual Pager file tools, whatever you've got.

One thing that'll catch you out: a payload you just copied over won't show up right away. The Pager builds its payload list at boot, so reboot it after copying a folder in. When it comes back up the payload is where it belongs.

## How these got built

The attacks and the flow are mine, worked out and tested on my own gear before anything landed here. I had an AI assistant help with the boilerplate and with checking command syntax against the Pager's own tooling, but the design, the scope, and the on-hardware testing are mine.

## Support

If something here saved you time on a job, you can throw a few bucks my way: https://buymeacoffee.com/dagromflomite

## Legal

Several of these transmit deauthentication frames, stand up rogue access points, or capture credentials and handshakes. Run them only against networks and devices you own or have written authorization to test. What you do with them is on you.
