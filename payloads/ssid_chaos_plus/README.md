# SSID Chaos Engine+

### v1.1

**Author:** RocketGod - https://betaskynet.com
**Crew:** The Pirates’ Plunder - https://discord.gg/thepirates

*v1.1 adds user-defined SSID lists (enter / save / load / delete). Original themes unchanged.*

---

## Custom lists (v1.1)

Three options were added to the menu alongside the eight built-in themes:

* **9. Enter Your Own** — type SSIDs one at a time (up to 40). A blank entry or the Back button finishes the list. You're then asked for a name; give one to save it, or leave it blank to broadcast without saving. Either way it broadcasts immediately.
* **10. Load Saved List** — pick a previously saved list and broadcast it.
* **11. Delete Saved List** — pick a saved list and confirm to remove it. Only ever deletes your own saved lists; the built-in themes can't be touched.

Saved lists are stored **next to the payload** at
`/root/payloads/user/1personal/ssid_chaos_plus/custom_lists/<name>.txt`
(one SSID per line) — deliberately **not** under `/root/loot/`, so clearing the loot folder never wipes them. Names are sanitised to letters, numbers, `. _ -`. SSIDs over 32 characters are truncated, same as the themes.

Stop Broadcast and Clear Pool moved to **12** and **13**.

---

## What This Is

SSID Chaos Engine is a themed SSID broadcast generator designed to weaponize curiosity, paranoia, humor, and confusion—purely at the name level.

Every theme is a curated swarm of SSIDs, rotated and blasted out as a cohesive “scene.” Neighbors scan. Phones light up. People squint. Reality bends slightly.

Basically, WiFi Spam.

---

## Themes

Each mode is a self-contained identity broadcast, not a random list.

* **Passive Aggressive Neighbor**
  Domestic surveillance energy. HOA-grade menace.

* **Confused Technology**
  Eternal loading bars and systems that almost work.

* **Maximum Dad Jokes**
  Groan-powered RF emissions.

* **1337 H4X0R Mode**
  Federal agencies, honeypots, and 90s terminal energy.

* **Maximum Paranoia**
  Sleeper agents, countdowns, and implied inevitability.

* **Spooky / Horror**
  The router was never empty.

* **Gamer Mode**
  Respawn points, lag accusations, and boss-level Wi-Fi.

* **Cinematic Universe**
  One network to rule them all.

Each theme is logged, repeatable, and capped cleanly within SSID length limits.

---

☠️
**RocketGod**
*The Pirates’ Plunder*
