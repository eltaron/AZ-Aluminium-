# External Integrations Setup

This guide covers configuring the external reviews and social media feed sections on the
homepage. All values are saved from **Admin Panel → Settings** and stored in the
`settings` DB table.

> Homepage sections (Reviews / Social) only render when the corresponding section is
> enabled in **Admin Panel → Homepage Editor** **and** the integration below is configured.

---

## 1. Google Reviews

Homepage shows your Google Place rating plus up to 6 latest review snippets.

### Steps

1. Go to <https://www.google.com/maps> and search for your business.
2. Copy your **Place ID**:
   - Use the Place ID finder: <https://developers.google.com/maps/documentation/places/web-service/place-id>
   - Or right-click the map pin → "What's here?" → click the address → the side panel shows the Place ID.
3. Create a **Places API key**:
   - Go to <https://console.cloud.google.com> → create/select a project.
   - Enable the **Places API**.
   - Create an API key under *APIs & Services → Credentials*.
   - Recommended: restrict the key by HTTP referrer / IP.
4. In **Admin Panel → Settings → General tab**, fill:
   - `Google Place ID` → your Place ID
   - `Google Reviews API Key` → the Places API key (falls back to `Google API Key` if left blank)

### Behavior

- Only the last 5 **text** reviews are returned per Google's own policy; we map and show up to 6.
- API responses are cached for **6 hours** (`cache:clear` forces a refresh).
- If `place_id` or key is missing/empty the section is skipped.

---

## 2. Trustpilot

Embeds the official Trustpilot widget on the homepage.

### Steps

1. Make sure your company profile exists on Trustpilot.
2. Find the **Business Unit ID**:
   - Open your public profile page, e.g. `https://www.trustpilot.com/review/yourdomain.com`.
   - View the page source and search for `businessunit-id` (a `data-businessunit-id` attribute) — a long alphanumeric string.
3. **Template ID** (default is already set to the "Collect Star Ratings" widget):
   - `53aa8912dec7e10d38f59f36` — star ratings widget (recommended default)
   - Alternative templates can be picked from the Trustpilot widget builder at
     <https://widget.trustpilot.com> — copy the `data-template-id` value.
4. In **Admin Panel → Settings → General tab**, fill:
   - `Trustpilot Business Unit ID`
   - `Trustpilot Template ID` (optional, has default)
   - `Trustpilot Locale` (e.g. `en-GB`, `nl-NL`, `de-DE` — leave blank for default `en-GB`)
   - `Trustpilot Profile URL` (optional, the fallback link if the widget JS is blocked)

> Trustpilot's widget JS must be reachable from the visitor's browser. The widget renders
> client-side and requires the Trustpilot embed script tag (added on the homepage).

---

## 3. Facebook Page Posts

Shows recent Facebook page posts (image + message) on the homepage.

### Steps

1. Go to <https://developers.facebook.com/apps> → create a new **Business app**.
2. Add the **Facebook Login for Business** product.
3. Generate a **Page Access Token**:
   - Use the **Graph API Explorer** at <https://developers.facebook.com/tools/explorer/>.
   - Select your app and page, add permissions `pages_read_engagement`,
     `pages_show_list` and `pages_manage_posts`, then generate a long-lived token
     (or a page-scoped token via the token debugger for production).
4. Find your **Page ID**:
   - From your page's *About* tab, or request `https://graph.facebook.com/v19.0/me?fields=id,name&access_token=TOKEN`
   - Or use `https://graph.facebook.com/v19.0/TOKEN?fields=id,name,accounts`.
5. In **Admin Panel → Settings → General tab**, fill:
   - `Facebook Page ID`
   - `Facebook Access Token`

### Behavior

- Pulls up to 6 posts (`full_picture` + `message`).
- Cached for **3 hours**.
- Missing config → section skipped silently.

---

## 4. Instagram Business Posts

Shows a grid of recent Instagram images. Requires a **Meta Business** connected
Instagram account — a personal Instagram profile will not work.

### Steps

1. Connect your Instagram business account to your Meta Business Manager and Facebook page.
2. Get the **Instagram Business Account ID**:
   - Call
     `GET https://graph.facebook.com/v19.0/{page_id}?fields=instagram_business_account&access_token=TOKEN`
   - The returned `id` is the Instagram Business ID.
   - Or use the **Meta Business Suite** → Settings → Instagram → copy the account ID.
3. Use the same **Page Access Token** from section 3 (must have `instagram_basic`,
   `instagram_content_publish` / `pages_read_engagement` scopes).
4. In **Admin Panel → Settings → General tab**, fill:
   - `Instagram Business ID`
   - (uses `Facebook Access Token`)

### Behavior

- Pulls up to 6 recent media items (`media_url` / `thumbnail_url`).
- Cached for **3 hours**.
- Missing config → section skipped silently.

---

## Toggling Sections On The Homepage

| Section      | Toggle in Homepage Editor | Renders when            |
| ------------ | ------------------------- | ----------------------- |
| Reviews      | `Show Reviews`            | toggle on + Google/Trustpilot configured |
| Social feed  | `Show Social`             | toggle on + Facebook/Instagram configured |

---

## Quick Troubleshooting

- **Section not showing after setup** → clear the cache:
  `php artisan cache:clear` (review/social responses are cached 3–6h).
- **Google/Trustpilot/Facebook not appearing** → double-check the toggle is ON in
  **Homepage Editor**, then verify each value in **Settings → General**.
- **Facebook/Instagram empty on localhost** → those Graph API calls require either a
  production HTTPS domain or a valid long-lived page token; the service swallows errors
  and returns `[]` so nothing breaks on the site.
