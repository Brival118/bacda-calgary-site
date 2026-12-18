BACDA Calgary website - hosting notes
=====================================

What this is
- A static website: plain HTML, CSS and JavaScript. No database, no server-side code,
  no build step, no plugins. It runs on any static web host (cPanel/Apache, Nginx,
  Netlify, Cloudflare Pages, GitHub Pages, S3, etc.).

Files
- index.php                      the whole site (plain HTML; the one PHP line at the top
                                 stops SiteGround caching an old copy of the page)
- logo.jpg                       logo, also used as the browser-tab icon
- photos/albums/<album-id>/       one folder per event album (01.jpg, 02.jpg, ...)
- photos/albums/2018-09-fundraiser/video.mp4   fundraiser video (H.264/AAC, ~5 MB)

How to deploy
1. Upload everything in this folder, keeping the folder structure, to the web root
   (e.g. public_html/ or the site's root directory).
2. index.php must be the default document for the domain root.
3. Make sure .mp4 is served as video/mp4 (default on almost every host).
4. Enable HTTPS (e.g. a free Let's Encrypt certificate).

Notes
- Pages are switched with links like /#about and /#events, so no server rewrite
  rules are needed.
- Fonts load from Google Fonts (fonts.googleapis.com / fonts.gstatic.com). No other
  external services, cookies, tracking or forms.
- There is no contact form; visitors see the email address bacdacalgary@gmail.com.

Domain
- The domain (e.g. bacdacalgary.ca / .org) should point to this hosting via DNS
  (A/AAAA records or a CNAME, as the host specifies).

Adding a photo album
- Create photos/albums/<year>-<month>-<short-name>/ (e.g. 2026-07-summer-bbq-sylvan-lake)
- Add photos named 01.jpg, 02.jpg, ... resized to about 1400 px on the long side
- In index.php, find "const ALBUMS" and add or update the album's entry
  (title, date, category, location, description, photos)
- Albums with no photos show "Photos coming soon"; newest albums appear first
