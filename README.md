# Student Portfolio and Registration Assignment

A small multi-page portfolio and PHP registration demo built with HTML, CSS, JavaScript, jQuery, and PHP.

## Pages
- `index.html` — introduction and bio
- `resume.html` — résumé with education, skills, project, and experience sections
- `register.php` — registration form; validates required fields and displays a formatted submission
- `style.css` — responsive styling
- `app.js` — current year and jQuery form feedback

## Open without a server
Double-click `index.html` and select Register for the offline JavaScript preview. The preview displays submissions locally. `register.php` requires a PHP server.

## Run locally
PHP is required for the form. From this folder, run:

```sh
php -S localhost:8000
```

Then open `http://localhost:8000/` in a browser. Opening the PHP file directly from disk will not execute it.

The form currently displays submissions and does not save them. Replace the sample Alex Morgan content and contact details with your own before publishing. The jQuery library loads from the jQuery CDN, so the client needs internet access for that enhancement; HTML/PHP validation continues to work without it.

## Hosting
Upload this folder to a PHP-capable web host and use its assigned URL. Static-only hosting will not execute `register.php`.

