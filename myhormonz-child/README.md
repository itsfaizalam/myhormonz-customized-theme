# MyHormonz Child Theme

- **Theme Name:** `myhormonz Child`
- **Template (Parent):** `myhormonz`
- **Theme URI:** https://myhormonz.com/
- **Author:** Faiz Alam
- **Author URI:** https://faizalam.in
- **Version:** 1.0.0

## Installation

1. Ensure the parent theme **`myhormonz`** is installed in `wp-content/themes/myhormonz/` (do not activate it if you want the child theme active; WordPress loads it automatically via `Template: myhormonz`).
2. Upload `myhormonz-child.zip` via **WordPress Admin → Appearance → Themes → Add New → Upload Theme**, or copy `myhormonz-child/` into `wp-content/themes/`.
3. Activate **myhormonz Child**.

## Customizing Safely

- **CSS overrides:** Edit `assets/css/custom.css` (enqueued after parent `assets/css/theme.css`).
- **JS additions:** Edit `assets/js/custom.js` (enqueued after parent `assets/js/theme.js`).
- **Template overrides:** Copy any template file from `myhormonz/` (such as `front-page.php`, `page-about.php`, `page-how-it-works.php`, `header.php`, `footer.php`, or `template-parts/waitlist-form.php`) into the same relative path inside `myhormonz-child/` and edit it there.
