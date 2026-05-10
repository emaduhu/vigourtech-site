# VigourTech Website

Lightweight PHP company website for `https://vigourtech.net`, designed for shared hosting and cPanel deployment.

## Pages

- `/`
- `/about`
- `/services`
- `/solutions`
- `/projects`
- `/faq`
- `/contact`
- `/privacy`
- `/terms`

## Deploy on cPanel

1. Upload the contents of this folder to `public_html` for `vigourtech.net`.
2. Ensure Apache `mod_rewrite` is enabled so extensionless routes work.
3. If you want the contact form to send email, update the recipient in `includes/site.php`.
4. If your hosting account does not support PHP `mail()`, connect the form to SMTP or a third-party service.
