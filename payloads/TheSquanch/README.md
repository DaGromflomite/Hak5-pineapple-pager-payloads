# The Squanch

Sustained reauth/deauth **availability test** for the WiFi Pineapple Pager.

Takes the AP you selected in **Recon**, locks its channel, and loops deauth on every client for a chosen window so you can see whether the network stays up under a continuous deauth DoS — and whether your **PMF / 802.11w** hardening actually holds.

Built on the firmware's real `PINEAPPLE_DEAUTH_CLIENT_ALL` / `PINEAPPLE_DEAUTH_CLIENT_CSA` primitives (the same method as `hidden_network_reauth`), so it fires on this build — unlike the `mdk`-based community payloads that just exit.

## Run it
1. **Recon** → pick the target AP (the one whose clients you want to test).
2. Launch **The Squanch** from the AP detail screen.
3. Pick a mode (Combined / Deauth-all / CSA) and a duration (1–60 min).
4. Confirm. Press any button to stop early.

On exit it releases the channel lock and restores Recon hopping.

## Modes
| Mode | What it sends |
|------|----------------|
| Deauth all clients | broadcast deauth to every client on the AP |
| Channel-Switch (CSA) | spoofed channel-switch to push clients off |
| Combined | both, each cycle |

## Reading the result
- Clients **drop and stay offline** during the run → the AP is **vulnerable** (no PMF).
- Clients **ride through it** → **PMF / 802.11w is working** — the hardened result.

## Limits
- One AP / channel per run (re-run for other APs or bands).
- **WPA3 / PMF** clients ignore deauth — that's the pass condition, not a bug.
- Max window capped at 60 min; button stops it any time.

## Disclaimer
For resilience and hardening tests on networks you **own or are authorized to test**. Deauthing networks you don't control is illegal.
