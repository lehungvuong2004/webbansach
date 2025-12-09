# Copilot Instructions for This Codebase

## Overview
This project is a static website for a bookstore, consisting of HTML and CSS files. There is no backend or JavaScript logic present. The site includes pages for:
- Home (`index.html`)
- Book details (`chitietsach.html`)
- Shopping cart (`giohang.html`)
- Login (`dangnhap.html`)
- Book listing (`sach.html`)
- Shared styles (`style.css`)
- Images (`img/` directory)

## Key Patterns and Conventions
- **Navigation:** Each HTML file represents a standalone page. Navigation is handled via `<a>` tags linking between these files.
- **Styling:** All styles are centralized in `style.css`. When adding new elements, extend or reuse existing CSS classes for consistency.
- **Images:** All images are stored in the `img/` directory. Reference them with relative paths (e.g., `img/filename.jpg`).
- **No JavaScript:** There is currently no JavaScript. If adding interactivity, create a new `.js` file and link it in the relevant HTML files.

## Developer Workflow
- **Preview:** Open HTML files directly in a browser to preview changes. No build step is required.
- **Add Pages:** To add a new page, create a new `.html` file and update navigation links in all relevant files.
- **Update Styles:** Edit `style.css` to change the look and feel site-wide.

## Examples
- To add a new book, update `sach.html` and, if needed, add a new image to `img/`.
- To change the cart UI, edit `giohang.html` and update styles in `style.css`.

## Project Structure
- `index.html` — Home page
- `sach.html` — Book listing
- `chitietsach.html` — Book details
- `giohang.html` — Shopping cart
- `dangnhap.html` — Login page
- `style.css` — Global styles
- `img/` — Images used across the site

## Additional Notes
- Keep HTML semantic and accessible.
- Maintain consistent navigation across all pages.
- If introducing new technologies (JS, frameworks), document the setup and usage here.
