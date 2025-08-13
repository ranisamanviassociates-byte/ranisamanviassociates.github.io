Rani Samamvi Associates - Website (Form-only PHP)

Files included:
- index.html
- about.html
- services.html
- join.html
- contact.html
- contact.php (PHP mail handler)  <-- IMPORTANT: update recipient email
- assets/css/style.css
- assets/img/hero.jpg (placeholder)

**Before uploading to GoDaddy (or other PHP host):**
1. Open contact.php and change the $recipient variable to your real email address:
   $recipient = 'yourname@yourdomain.com';

2. Replace assets/img/hero.jpg with your chosen hero image (same filename) or update image paths in index.html.

3. Optional: Edit text, phone, and Instagram links directly in the HTML files.

**Notes about forms:**
- This is a form-only solution. Submissions are emailed to $recipient.
- There is a simple honeypot (hidden field named 'hp') to reduce bots.
- The server must allow PHP mail() for emails to be delivered. Many hosts (including GoDaddy) support this. If email not delivered, you may need to configure SMTP via your host or use a transactional email service.

**How to upload to GoDaddy (Quick steps):**
- Log in to GoDaddy > My Products > Web Hosting (or Managed WordPress won't work) > Manage > cPanel File Manager or use FTP.
- Upload the ZIP contents to the public_html folder (or the folder of your chosen domain).
- Ensure contact.php is uploaded and permissions are standard (644).
- Test forms by visiting contact.html and submitting.

**SEO & Settings:**
- Title, meta description, and keywords are pre-inserted. You can further set site-level SEO in GoDaddy's dashboard.

**Replace placeholders:**
- Email: youremail@example.com
- Instagram: https://instagram.com/yourhandle
- WhatsApp: https://wa.me/919985824232

If you want, I can:
- Replace placeholders with your real email & Instagram (if you provide them).
- Add SMTP-based email sending (more reliable). For that I will need SMTP host, username, and password.

