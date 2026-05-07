Setting Google OAuth environment variables for XAMPP (Windows)

Recommended approaches (pick one):

1) Apache config (preferred for XAMPP)
- Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf` (or your vhost file).
- Inside the `<VirtualHost *:80>` for your site, add:

    SetEnv GOOGLE_CLIENT_ID "your-google-client-id.apps.googleusercontent.com"
    SetEnv GOOGLE_CLIENT_SECRET "your-google-client-secret"
    SetEnv GOOGLE_REDIRECT_URI "http://localhost/oauth_google_callback.php"

- Save and restart Apache (important).

2) .htaccess (if `AllowOverride` allows `SetEnv`)
- Create or edit the site's `.htaccess` in your project root and add the same `SetEnv` lines.
- Restart Apache after changes.

3) Windows user/system environment variables (global)
- Open PowerShell as Administrator and run:

    setx GOOGLE_CLIENT_ID "your-google-client-id.apps.googleusercontent.com"
    setx GOOGLE_CLIENT_SECRET "your-google-client-secret"
    setx GOOGLE_REDIRECT_URI "http://localhost/oauth_google_callback.php"

- Then restart Apache and your terminal/IDE so PHP sees the updated environment.

Notes
- Never commit real secrets to version control. Keep `.env.example` in the repo for reference only.
- After setting env vars, restart Apache to make them available to PHP via `getenv()`.
- Verify in PHP by creating a small test file:

    <?php
    var_dump(getenv('GOOGLE_CLIENT_ID'));

- When moving to production, use HTTPS and set `GOOGLE_REDIRECT_URI` accordingly.
