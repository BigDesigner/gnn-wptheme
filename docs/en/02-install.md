# 2. Installation

Install GNN from the WordPress admin dashboard using the theme ZIP file.

## Step 1: Upload and Activate the Theme

1. Log in to WordPress as an administrator.
2. Go to **Appearance → Themes → Add New → Upload Theme**.
3. Select `gnn.zip` (or `gnn-VERSION.zip`) and click **Install Now**.
4. Click **Activate**.

![Theme upload](screenshots/02-theme-upload.png)

> Upload the installable theme ZIP (`gnn.zip`), not an outer archive containing extra files.

## Step 2: Optional Child Theme (`gnn-child`)

Use the child theme if you plan to add custom PHP or override template files so updates to the parent theme do not overwrite your changes:

1. Keep the parent **GNN** theme installed.
2. Upload and activate `gnn-child.zip` under **Appearance → Themes → Add New → Upload Theme**.
3. On first activation, missing parent brand settings and menu assignments are copied automatically.

Skip this step if you do not need custom PHP or template overrides.

## Step 3: Install Plugins

GNN does not install plugins automatically. Install supported plugins from the theme panel:

1. Go to **GNN → Theme settings → Plugins**.
2. Install and activate what you need:
   - **Elementor** — *Build and edit pages visually. Required for ready-made sites.*
   - **WooCommerce** — *Add an online store and checkout. Optional; required for an online store.*
   - **GNN Lightbox** — *Open gallery images in a lightbox. Optional; required for lightbox viewing.*
3. Click **Install**, wait for it to finish, then click **Activate**.

![Plugins tab](screenshots/02-plugins-tab.png)

If you use portfolio projects, catalogue products, gallery albums, slides, or reusable blocks, install and activate the **GNN Content** plugin as well.

### First-Time Elementor Defaults

When Elementor is active, GNN sets these Elementor options only if they are not already set:

- **Container width**: `1280` px.
- **Disable Default Colors** and **Disable Default Fonts**: enabled so widgets use your theme colors and fonts.
- **CSS Print Method**: **Internal Embedding**, avoiding missing styles on servers that restrict writes to the uploads CSS folder.

Existing Elementor choices are left unchanged.
