# 1. Requirements

Check that your WordPress site and server meet these requirements before installing GNN.

## Software Versions

| Component | Requirement | Notes |
|---|---|---|
| **WordPress** | **6.0** or newer (tested up to **7.1**) | Single-site WordPress is required for demo package import/export and **Reset WordPress**. |
| **PHP** | **7.4** or newer | PHP 7.4 is the minimum floor. Use a supported PHP 8.x release on live sites. |
| **Elementor** | **3.6** or newer (Elementor Free) | Required for ready-made sites, page templates, and GNN Elementor widgets. Elementor Pro is not required. |
| **WooCommerce** | Optional | Required only for online store features and the **GNN Products** widget. Use a current stable release compatible with your WordPress version. |

## PHP Extensions and Server Limits

Check your server values under **GNN → Theme settings → Maintenance → System status**.

![System status](screenshots/01-system-status.png)

**System status** checks four PHP extensions:

- `curl` — remote connection checks and optional update checks.
- `dom` — HTML/XML parsing.
- `zip` (`ZipArchive`) — required to export or load a demo package ZIP.
- `mbstring` — multibyte text and reading-time calculations.

### Recommended Server Limits

- **Memory limit**: `128M` or higher (`256M` when running Elementor and WooCommerce together).
- **Time limit**: `60` seconds or higher. Demo installation and site reset run in short resumable batches.
- **Upload limit**: At least `32M` for theme, plugin, and demo package uploads (demo packages allow up to `256 MiB` total, subject to your server limit).

## Companion and Optional Plugins

None of these plugins are bundled in the theme ZIP or installed without your action:

- **Elementor** — visual page editor required for ready-made sites. Install from **GNN → Theme settings → Plugins**.
- **WooCommerce** — adds store, cart, checkout, and account pages. Install from **GNN → Theme settings → Plugins**.
- **GNN Lightbox** — opens gallery images in a lightbox. Install from **GNN → Theme settings → Plugins**.
- **GNN Content** — companion plugin required for portfolio projects, catalogue products, gallery albums, slides, and reusable blocks.
- **Slider Revolution** — optional third-party slider plugin purchased separately.
- Supported form, multilingual, and SEO plugins also integrate when installed separately.
