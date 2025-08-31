# GlamUp Makeup Store

A very simple PHP + HTML/CSS/JS project for beginners.

## Files
- `index.html` – the storefront page
- `styles.css` – styling
- `script.js` – cart logic (localStorage)
- `contact.php` – handles contact form, saves messages to `data/messages.csv` and tries to send email
- `images/` – product images (placeholders included)
- `data/messages.csv` – created automatically after first contact form submission

## Quick Run (with XAMPP)
1. Install XAMPP.
2. Copy the entire `glamup` folder into:
   - Windows: `C:\xampp\htdocs\glamup`
   - macOS: `/Applications/XAMPP/htdocs/glamup`
3. Open **XAMPP Control Panel** and start **Apache**.
4. Visit: <http://localhost/glamup/>

> Note: The `mail()` function usually won't work on localhost. That's why messages are also saved to `data/messages.csv`.

## GitHub
- Initialize and push this folder to a new GitHub repo (instructions in the ChatGPT message).
- GitHub Pages can host the front-end, but **PHP won't run** on GitHub Pages.

---

Generated on 2025-08-31 09:06:14
