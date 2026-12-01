# 3. First Site and Ready-Made Sites

After activating GNN, open **GNN → Theme settings → Start** to follow the setup checklist, or go directly to **GNN → Theme settings → Ready-made sites**.

![Ready-made sites](screenshots/03-setup-wizard.png)

**Ready-made sites** offers two starting paths:

- **Ready-made site** — install one of the five built-in Elementor Free designs, or load a `.zip` demo package.
- **Start from scratch** — choose a header, footer, fonts, and accent color without adding sample content.

---

## Option A: Start from Scratch

Use **Start from scratch** if you already have content or want to build pages yourself:

1. Open **GNN → Theme settings → Ready-made sites** and select **Start from scratch**.
2. Choose:
   - **Header style** (*Existing layout*, *Classic*, *Centered*, *Stacked*, *Transparent*, *Minimal*, *Shop*, or *Floating*)
   - **Footer style** (*Existing layout*, *Compact*, *Balanced columns*, or *Centered*)
   - **Local body font** (*Manrope*, *Space Grotesk*, *System fonts*, or *Uploaded local font*)
   - **Local heading font** (*Space Grotesk*, *Manrope*, *System fonts*, or *Uploaded local font*)
   - **Accent color** (hex code, default `#34d399`)
3. Click **Apply**. No sample content is added, and existing pages, posts, and menus stay untouched.

---

## Option B: Install a Ready-Made Site

Select **Ready-made site** to install one of the five built-in Elementor Free designs. All five require **Elementor** (3.6 or newer).

![Ready-made designs](screenshots/03-ready-made-sites.png)

| Design | Best for | Included pages and sample content |
|---|---|---|
| **GNN Core** | Companies and studios | *Home*, *About*, *Services*, *Work*, *News*, *Contact*, 3 portfolio projects, 3 blog posts |
| **GNN Advisory** | Consulting firms, professional services, and growing companies | *Home*, *About*, *Services*, *Case studies*, *Careers*, *Insights*, *Contact*, 4 portfolio projects, 3 blog posts |
| **GNN Studio** | Creative studios, agencies, and freelancers | *Home*, *Work*, *Services*, *Studio*, *Journal*, *Contact*, 6 portfolio projects, 3 blog posts |
| **GNN Launch** | Products, launches, and personal brands | Single *Home* page with anchor-linked sections (*Overview*, *Features*, *Gallery*, *Story*, *Pricing*, *FAQ*, *Contact*) |
| **GNN Monograph** | Architecture practices, interior studios, and construction teams | *Home*, *Studio*, *Services*, *Projects*, *Gallery*, *Contact*, blog page, 3 projects with galleries, 1 album, 3 slides, 3 journal posts, shared footer |

Portfolio projects, gallery albums, slides, and reusable blocks included in ready-made sites require the **GNN Content** plugin to be active.

### Before You Click "Install demo site"

Make sure **Elementor** is installed and active. If it is not active, install and activate it from the plugin card at the top of **Ready-made sites** or under **Plugins**.

### What "Delete and apply" Permanently Deletes

Clicking **Install demo site** opens a single confirmation dialog:

> *"All pages, posts, projects, galleries, slides, menus, comments, orders and media files will be permanently deleted. Your active theme, plugins and user accounts will remain. The selected demo will be installed."*

![Delete and apply confirmation](screenshots/03-delete-and-apply.png)

- **Permanently deleted (cannot be undone)**:
  - All pages and posts
  - All portfolio projects, catalogue products, gallery albums, slides, and reusable blocks
  - All navigation menus and comments
  - All WooCommerce products and orders
  - All uploaded media files
- **Preserved**:
  - Active theme
  - Active plugins and their settings
  - All user accounts and passwords

> **Warning:** There is no undo after **Delete and apply**. Settings snapshots only back up theme settings, not pages, orders, or media. Take a full database and files backup before replacing an existing site.

### Resuming an Interrupted Installation

Deletion and installation run in short batches. If your browser closes or the connection drops:

1. Return to **GNN → Theme settings → Ready-made sites** with the same administrator account.
2. Click **Continue installation**. The job resumes where it stopped without running a second deletion.

---

## Exporting and Loading a Demo Package (`.zip`)

Transfer a site's design and supported content between single-site WordPress installations:

- **Export**: Go to **GNN → Theme settings → Maintenance → Export demo package** and click **Download demo package**. The ZIP includes supported pages, Elementor documents, reusable blocks, projects, albums, slides, posts, media, menus, and appearance settings. User accounts, comments, orders, and integration keys are excluded.
- **Load**: Go to **GNN → Theme settings → Ready-made sites → Ready-made site**, upload your `.zip` under **Load demo package** (up to 256 MiB, subject to your server upload limit), then click **Install demo site** and confirm **Delete and apply**.
