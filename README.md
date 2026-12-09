# Tradie site template

One-page PHP site for a tradie: services, why-us, recent work, about, and a
quote form that saves to the site's own database.

## Start a new site (about 5 minutes)

1. On GitHub, open this repo and click **Use this template > Create a new repository**.
   Name it in lowercase with dashes (e.g. `smith-plumbing`), set it to **Private**.
2. Change the business details in `content.php` (name, phone, email, area, services,
   about text). Everything on the page comes from that one file.
3. In cPanel Terminal run:  `site add smith-plumbing MrMajic82/smith-plumbing`
   (If it prints a key, paste it into GitHub > the new repo > Settings > Deploy keys,
   leave write access unticked, then run the same command again.)
4. The site is live at `https://smith-plumbing.majicsites.online/`.

## Notes

- A yellow "Under construction" banner shows at the top while `under_construction` is `true` in
  `content.php`. Set it to `false` when the client goes live.
- `site-config.sample.php` makes `site add` create the database and a real config file
  one level above the web folder. Never commit the real config.
- Test copies are set to "noindex" so Google ignores them. Switch `noindex` to `false`
  in the server config file when the client goes live.
- Quote requests are saved in the `quote_requests` table. To also get them by email,
  put an address in `owner_email` in `content.php`.
- `.htaccess` includes the lines cPanel adds on the server. Keep them, or deploys will
  say "files were edited on the server".
