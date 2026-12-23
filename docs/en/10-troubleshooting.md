# 10. Troubleshooting

Common issues, built-in diagnostics, and recovery steps in GNN.

## 1. Run Connection and Editor Checks

Open **GNN → Theme settings → Maintenance**:

![Connection and editor checks](screenshots/10-troubleshooting-checks.png)

1. Check **System status** to confirm `curl`, `dom`, `zip`, and `mbstring` are **Available**, and review **Memory limit**, **Time limit**, and **Upload limit**.
2. Under **Connection and editor checks**, click **Run checks** to test:
   - **Site response** — checks that the front page returns an OK HTTP response.
   - **REST API** — checks that the WordPress REST API responds (required by the block editor and Elementor).
   - **Media write test** — verifies write permission in the uploads directory.
   - **Shared block preview** — verifies that Elementor is active and reusable block previews can load.
3. Click **Download support summary** to save a masked diagnostic JSON file (`gnn-support.json`) without passwords, emails, or custom code.

---

## 2. Demo Installation or Reset Stopped Mid-Way

Demo installation and site reset run in short batches:

- **Interrupted demo installation**: return to **GNN → Theme settings → Ready-made sites** with the same administrator account and click **Continue installation**. It resumes without running a second deletion.
- **Installation that cannot continue**: click **Cancel installation** on the same screen. Any administrator can do this. The site opens again, deleted content is not restored, and items already added stay. If the message says the demo package is no longer on the server, cancel and upload it again. If **GNN Content** or **Elementor** is inactive, activate it from the card above.
- **Interrupted WordPress reset (Wipe)**: while a reset is incomplete, visitors see a `503` maintenance response. Return to **GNN → Theme settings → Maintenance** with the same administrator account and click **Continue reset**.

---

## 3. "Install demo site" Button Is Disabled

Under **GNN → Theme settings → Ready-made sites → Ready-made site**, the **Install demo site** button is disabled when **Elementor** (`3.6` or newer) is not active. Install and activate Elementor from the plugin card at the top of the screen or under **Plugins**.

---

## 4. Settings Do Not Save or Show a Conflict Error

- **Settings changed in another tab**: reload the panel page and apply your change again.
- **Another settings operation is in progress**: wait for the other operation to finish (the lock expires automatically after 5 minutes) and reload.
- **Custom script fields not saved**: fields under **Custom code** and demo package exports/uploads require the `unfiltered_html` capability.
- **Invalid color or number**: check the highlighted field for a valid `#RRGGBB` / `#RGB` hex color or a value within the allowed range.

---

## 5. Dark / Light Mode Toggle Missing or Site Stuck in One Mode

- Go to **GNN → Theme settings → Header → Elements** and check **Theme switch**.
- When **Theme switch** is off, the toggle is hidden and every visitor sees **Default mode** (configured under **GNN → Theme settings → General**), ignoring any previously saved browser preference.
- Turn **Theme switch** on (and optionally enable **Remember each visitor's choice** under **General**) to let visitors switch modes.

---

## 6. Front-Page GNN Slider Does Not Appear

1. Under **Settings → Reading**, verify that *Your homepage displays* is set to **A static page**.
2. Check the front page's template: Elementor pages and **Monograph Showcase** / **Design Profile Showcase** templates control their hero inside page content. Inside Elementor, use the **GNN Slider** widget instead.
3. Under **GNN → Theme settings → General → Hero slider**, confirm **Hero layout** is not **No theme slider** and **Slider group** matches your slides (or *All slides*).
4. Under **GNN → Slider** (requires the **GNN Content** plugin), make sure each slide is **Published** and has a non-empty **Title**.

---

## 7. Demo Package Upload or Export Fails

- **ZIP extension unavailable**: ask your host to enable the PHP `zip` extension.
- **Upload failed**: the `.zip` exceeds your server's upload limit or package limits (`256 MiB` total, `32 MiB` per media file, `8 MiB` manifest, `2,000` records, `1,000` terms).
- **Disallowed files**: executable files and SVGs are rejected in demo packages.

---

## 8. "Reset WordPress" (Wipe) Is Unavailable

**Maintenance → Reset WordPress** is blocked when:

- WordPress is running in **Multisite** mode or uses custom user tables.
- Another installation shares the same database prefix.
- A persistent cache drop-in is active (disable persistent caching before resetting).
- The uploads folder is outside `wp-content`, overlaps theme/plugin folders, or contains symlinks.
