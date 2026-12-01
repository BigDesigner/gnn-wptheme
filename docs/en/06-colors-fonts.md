# 6. Colors and Fonts

GNN shares color tokens, button styles, and typography across the front end, the WordPress block editor, and Elementor Free.

## Colors and Buttons

Open **GNN → Theme settings → Colors and buttons**.

![Colors and buttons](screenshots/06-styles-colors.png)

### Dark and Light Mode Palettes

Each color is configured as a **Dark / Light** pair:

- **Accent**:
  - **Accent color** (**Dark** and **Light**): primary brand color. If **Light** is cleared, it matches **Dark**.
  - **Text on accent** (**Dark** and **Light**): text and icon color on accent backgrounds. When empty, the theme picks dark or light text for readable contrast.
- **Surfaces**:
  - **Page background**
  - **Card / panel background**
  - **Alternate surface background**
- **Text & Borders**:
  - **Primary text**
  - **Muted text**
  - **Borders / dividers**

Click **Clear** next to any color picker to return that slot to the theme default. Header and top bar colors are configured under **GNN → Theme settings → Header**.

### Button Styles (`.gnn-btn-style-1` to `.gnn-btn-style-6`)

Define up to 6 reusable button variants (**Style 1** through **Style 6**):

1. Enter a name (for example, `Primary` or `Outline`) to activate the slot and see a preview.
2. Set **Background**, **Text**, and **Border** colors.
3. Apply the generated class (e.g. `gnn-btn-style-1`) in Elementor's *CSS Classes* field or the block editor's *Additional CSS class(es)* field.

### Shapes and Spacing, Form Fields and Global Colors

- **Shapes and spacing**:
  - **Card and image corner radius** (`0`–`40` px)
  - **Button corner radius** (`0`–`999` px; `999` makes pill buttons)
  - **Button vertical padding** (`8`–`28` px)
  - **Section spacing** (`24`–`120` px)
  - **Surface shadow** (*None*, *Soft*, *Strong*)
- **Form fields** (expandable): **Corner radius**, **Padding**, **Border width**, **Font size**, and **Focus width** (`2`–`6` px).
- **Global colors** (expandable): up to 6 named colors (**Color 1**–**Color 6**), exposed as `--gnn-global-1` through `--gnn-global-6` and utility classes `.gnn-color-1` through `.gnn-color-6`.

---

## Fonts

Open **GNN → Theme settings → Fonts**.

![Fonts settings](screenshots/06-typography.png)

### Bundled Local Fonts (Default)

By default, GNN serves self-hosted variable WOFF2 fonts from your server with no external requests:

- **Local body font**: `Manrope` (default), `Space Grotesk`, **System fonts**, or **Uploaded local font**.
- **Local heading font**: `Space Grotesk` (default), `Manrope`, **System fonts**, or **Uploaded local font**.
- **Local WOFF2 font**: upload or select a `.woff2` file from the Media Library, then select **Uploaded local font**.

### Font Files, Sizes and Per-Element Typography

- **Font files and sizes**: local font selectors and WOFF2 upload.
- **Typography** (expandable): expand `H1`–`H6` or `P` to set **Desktop size**, **Tablet size**, **Mobile size**, **Line height (%)**, **Weight** (`300`–`900` or *Inherit*), **Letter spacing (1/100 em)**, and **Text case** (*Inherit*, *Normal*, *Uppercase*, *Lowercase*). Leaving a size at `0` inherits the default scale.

### Optional External Fonts and Icons

- **Font loading → Use Google Fonts instead**:
  - Turn on to load selected fonts under **Fonts by element** (`H1`–`H6` and **Paragraph (body text)**) with a chosen **Font weight** (`100`–`1000`).
  - Empty fields keep your local font. Selected fonts are combined into a single request.
- **Icons → Load Google Material Symbols**:
  - Turn on to load icon fonts site-wide and choose **Icon style** (*Outlined*, *Rounded*, *Sharp*, or *Filled*).

> **Privacy note:** While **Use Google Fonts instead** and **Load Google Material Symbols** are off (default), no external font requests are made. Turning either on causes visitor browsers to download font files from external font servers, disclosing the visitor's IP address and request headers. Update your privacy notice if required.
