# 9. Slider Revolution

**Slider Revolution** is an optional third-party plugin purchased and installed separately. It is not bundled with GNN. GNN displays a Slider Revolution slider through its shortcode or its Elementor widget.

## Option 1: Static Front-Page Hero

On a static front page using the default front-page template, you can replace the built-in **GNN Slider** hero with a Slider Revolution slider:

1. Install and activate **Slider Revolution**, and note your slider's **alias** (`A-Z`, `a-z`, `0-9`, `_`, `-`).
2. Go to **GNN → Theme settings → General → Hero slider**.
3. Make sure **Hero layout** is not set to **No theme slider**.
4. Set **Slider source** to **Slider Revolution**.
5. Enter the slider alias in **Slider Revolution alias** (for example, `home-hero`).
6. Click **Save Settings**.

![Slider source settings](screenshots/09-slider-revolution.png)

### Fallback Behavior

- When **Slider source** is **Slider Revolution**, the plugin is active, and a valid alias is set, the static front page renders `[rev_slider alias="your-alias"]`.
- If the plugin is deactivated or the alias is empty, the front page falls back to **GNN Slider**.
- If **Hero layout** is **No theme slider**, neither slider renders in the theme hero slot.
- Ready-made Elementor pages (and **Architecture Showcase** / **Design Profile Showcase** templates) build their hero inside page content instead of the theme hero slot. Use Option 2 for Elementor pages.

---

## Option 2: Inside Elementor Pages

To place a Slider Revolution slider inside any Elementor page:

1. Drag Slider Revolution's own **Slider Revolution** widget into a container and select your slider, or
2. Drag Elementor's **Shortcode** widget into a container and enter:
   ```text
   [rev_slider alias="your-alias"]
   ```
