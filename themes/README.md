# WiFi Pineapple Pager — Rick and Morty Theme

A full **Rick and Morty** theme for the Hak5 WiFi Pineapple Pager — portal-green palette, an animated **matrix-rain boot**, a **spinning portal** loader, character-art menu buttons, and a custom wallpaper on every screen.

## Screenshots

| Dashboard | Boot (matrix rain) | Lock screen |
|---|---|---|
| ![Dashboard](screenshots/01_dashboard.png) | ![Boot](screenshots/02_boot_matrix.png) | ![Lock](screenshots/03_lock.png) |

| Pager Portal | Payloads | Alerts |
|---|---|---|
| ![Pager Portal](screenshots/08_pager_portal.png) | ![Payloads](screenshots/06_payloads.png) | ![Alerts](screenshots/07_alerts.png) |

| Recon | Settings | PineAP |
|---|---|---|
| ![Recon](screenshots/09_recon.png) | ![Settings](screenshots/04_settings.png) | ![PineAP](screenshots/05_pineap.png) |

| Loading spinner |
|---|
| ![Spinner](screenshots/10_spinner.png) |

## Features

- **Matrix-rain boot animation** — green digital rain falling top-to-bottom (24-frame seamless loop)
- **Portal-green palette** across the entire UI
- Green "Rick and Morty" dashboard wallpaper with **six character menu diamonds** — Gromflomite, Evil Morty, Squanchy, Rick, Mr. Poopybutthole, and a Rick-&-Morty portal
- **Spinning green portal** loading spinner
- Custom per-screen wallpapers: Pager Portal, Payloads, Alerts, Recon, Settings, PineAP, and Lock
- **White, shadowed menu text** for clean readability over every background
- Greened dialogs/popups (error/warning/battery keep their meaningful colors)

> D-pad button LEDs can also be themed (up=green, down=cyan, left=yellow, right=magenta) via `/sys/class/leds/` on the device — these are set live and reset on reboot.

## Install

1. Copy the `rick_and_morty` folder into `/root/themes/` on your Pager (via SSH/SCP or its storage).
2. On the device: **Settings → General → Themes** and select **rick_and_morty**.

## Credits

Theme by **DaGromflomite**. Non-commercial fan theme — *Rick and Morty* and all related characters/artwork are trademarks of their respective owners.
