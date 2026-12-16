# Hidden Network Reauth

A **`recon / access_point`** payload for the Hak5 WiFi Pineapple Pager.

## Purpose
Demonstrates that **hiding an SSID provides no protection**: by reauthenticating the clients on a hidden AP and capturing the reconnect, an operator recovers both the WPA2 handshake and the hidden network's name — making it crackable offline.

## What it does
Run it from **Recon** against a selected **hidden** access point. It:
1. Confirms the AP is hidden (exits otherwise); warns if the encryption looks like WPA3 or if the AP shows 0 clients.
2. Prompts for the reauth type — **Combined (deauth + CSA)** (default), **Deauth all clients**, or **Channel-Switch (CSA)**.
3. Locks recon to the AP's channel (`PINEAPPLE_EXAMINE_BSSID`).
4. Starts a **full-frame** capture (`tcpdump` on `wlan1mon`). Full frames are required so the client's **association request** — which carries the hidden SSID in cleartext — is recorded, not just the EAPOL.
5. Floods the chosen reauth at **all** clients on that BSSID across three bursts.
6. Stops the capture, releases the lock (`PINEAPPLE_EXAMINE_RESET`), and converts with `hcxpcapngtool`.
7. Reports **honestly**: it only claims success if the **target BSSID's** SSID-bearing handshake is actually in the output. Any co-channel handshakes captured incidentally are kept too (labeled by their own BSSID/ESSID).

## Launch
**Recon → select the hidden AP → Targeted → Hidden Network Reauth.**

## Output (loot)
- Full capture: `/root/loot/pcap/hidden_reauth-<timestamp>.pcap`
- Hashcat hash: `/root/loot/handshakes/hidden_reauth-<timestamp>.hc22000`

Both land in the standard loot folders and flow through the normal loot export / cracking pipeline. In the loot the network appears under its **real, recovered name** — never "hidden".

## Requirements & limits
- Target must be **WPA2-PSK with PMF (802.11w) not enforced**. WPA3 / PMF reject the deauth, and the Pager cannot capture handshakes on WPA3 or 6 GHz.
- At least one **connected client** is required (there must be something to reauth).
- Uses only official Pager DuckyScript commands (`PINEAPPLE_EXAMINE_*`, `WIFI_PCAP_*` via `tcpdump`, `PINEAPPLE_DEAUTH_CLIENT[_CSA]`, `LIST_PICKER`, `CONFIRMATION_DIALOG`, `ALERT`, `hcxpcapngtool`); structured after Hak5's own `channel-capture` payload.

## Credit / disclosure
Authored and field-tested by **DaGromflomite** for authorized engagements. Build/testing assistance by an AI assistant (Anthropic Claude).

## Legal
Authorized security testing only.
