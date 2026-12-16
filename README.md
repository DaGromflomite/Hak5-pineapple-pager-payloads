# WiFi Pineapple Pager Payloads

This is where I keep the payloads I write for the Hak5 WiFi Pineapple Pager. There's one in here for now, with more going in as I build them.

Everything here is meant for work I'm authorized to do, and if you pulled this repo the same goes for you — only point it at networks you own or have signed permission to test.

## What's in here

### Hidden Network Reauth
`library/recon/access_point/hidden_network_reauth/`

This one came out of a real engagement. A site had hidden one of its SSIDs figuring that would keep a sensitive box off the radar. It doesn't. Hiding the name only strips it out of the beacon — the second a client reconnects, the name is right back out on the air inside the association request, in the open for anyone listening.

So that's what this payload goes after. You pick the hidden AP in Recon, run the payload against it, and it:

- Checks that the AP is actually hidden before it touches anything. If it's not hidden, it backs out.
- Warns you if the network looks like WPA3 or if nothing is connected to it, since neither of those is going to hand you a handshake.
- Lets you choose how hard to hit it — a straight deauth of everything on the AP, a channel-switch (CSA) kick, or both at once. Both-at-once is the default, and it's the one that shakes loose the clients that ignore a plain deauth.
- Locks the Pager onto the AP's channel so it stops hopping around and sits there listening.
- Runs a full packet capture the whole time. Not the trimmed-down capture — you need the full frames so the association request, the one carrying the hidden name, actually gets written down.
- Throws the reauth frames at every device on that AP in a few bursts, so whatever is connected gets knocked off and comes back.
- Stops the capture, puts the radio back to normal hopping, and runs everything through hcxpcapngtool.
- Tells you straight whether it worked. It only calls it a win when it actually grabbed that network's handshake with the name attached. It won't flash "got it" when all it really saw was a beacon.

When it hits, you walk away with a crackable hash and the real network name, both saved to loot. Heads up: the Recon screen may keep saying "hidden" the entire time — don't judge it by that. The loot is where the answer is, and in the loot the network shows up under its real name.

## Where to find it on the Pager

Once it's installed it will not be in the main Payloads menu. Recon payloads live with the target instead of in that list. The path is:

1. Open **Recon** and let it scan.
2. Go to the network list and select your hidden AP.
3. On that AP's menu, open **Targeted**.
4. **Hidden Network Reauth** is in there, alongside the other targeted tools like EXAMINE and Channel Capture.

From there it walks you through the prompts — pick the reauth type, confirm, and let it run.

## The loot it drops

Two files land in the normal loot folders, each stamped with the time so they never step on your other captures:

- The full capture — `/root/loot/pcap/hidden_reauth-<timestamp>.pcap`
- The hashcat file — `/root/loot/handshakes/hidden_reauth-<timestamp>.hc22000`

Both go out with your usual loot export and feed right into whatever cracking setup you already run.

## Installing it

You're copying the payload's folder onto the Pager into the `recon/access_point` area. The quick way is over the management connection, with the Pager plugged in by USB or sitting on its management WiFi:

```
scp -r library/recon/access_point/hidden_network_reauth \
    root@172.16.52.1:/root/payloads/recon/access_point/
```

Give it your device password when it asks. If you'd rather not use scp, drop the whole `hidden_network_reauth` folder — `payload.sh` and the rest — into `/root/payloads/recon/access_point/` on the Pager any way you like (SFTP, the Virtual Pager file tools, whatever you've got).

Here's the part that'll catch you out: a payload you just copied over won't show up in Recon right away. The Pager builds its payload list at boot and holds it in memory, so reboot the Pager after you copy the folder in. When it comes back up, the payload is sitting under Targeted where it belongs.

Want to confirm it landed before you reboot:

```
ssh root@172.16.52.1 "ls -la /root/payloads/recon/access_point/hidden_network_reauth/ && \
  bash -n /root/payloads/recon/access_point/hidden_network_reauth/payload.sh && echo ok"
```

## What it needs to actually work

- The target has to be **WPA2 with protected management frames (802.11w) turned off**. WPA3 and PMF both throw out the deauth, and the Pager can't pull handshakes off WPA3 or 6 GHz regardless.
- Something has to be connected to the AP. No client means nothing to knock off, which means no handshake.
- It leans only on the Pager's own built-in payload commands, so there is nothing extra to install on the device.

## How this got built

I worked out the attack and the whole flow on a real engagement and tested every part of it on my own gear before it went anywhere near this repo. I had an AI assistant help with the boilerplate and with checking command syntax against the Pager's own tooling, but the design, the scope, and the on-hardware testing are mine.

## Support

If something here saved you time on a job, you can throw a few bucks my way: https://buymeacoffee.com/dagromflomite

## Legal

This transmits deauthentication and disassociation frames and captures WPA handshakes. Run it only against networks you own or have written authorization to test. What you do with it is on you.
