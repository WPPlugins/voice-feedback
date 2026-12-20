=== Voice Feedback – Collect Anonymous Voice Messages & Real User Insights Instantly ===
Contributors: bplugins, abuhayat, taninrahman, farazi1, freemius
Tags: block, user voice feedback, feedback form, user feedback, audio feedback
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 2.2.6
Requires PHP: 7.1
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Let users record and send voice feedback on your WordPress site. A simple voice recorder plugin with playback, re-record, and admin voice library.

== Description ==

**Voice Feedback – Voice Recorder Plugin for Collecting Audio Feedback in WordPress**

[Voice Feedback](https://bplugins.com/products/voice-feedback/) makes it easy for visitors to leave audio feedback on your WordPress site. They simply record their voice. No login is needed, and asking for a name and email is optional. (Screen recording is available in the Pro version.)

The plugin adds a voice recording field to your site using a floating drawer or notification/banner style or sticky button, block, or shortcode. All voice messages are saved in the admin panel, where you can listen to them, mark as resolve, manage, or delete as needed.

Perfect for blogs, portfolios, education sites, product pages, or any website where collecting user feedback matters.

[Voice Feedback](https://bplugins.com/products/voice-feedback/) | [Pricing](https://bplugins.com/products/voice-feedback/pricing/) | [Support](https://bplugins.com/support/)

https://youtu.be/Z7yfMWb4jAI

=== Key Features ===

- **Voice Recording Field for Users** – Visitors can record their voice directly from your site without needing an account.

- **Review Before Submit** – Users can play back their message before sending and re-record if needed.

- **User Feedback (Admin Panel)** – All submitted voice messages are stored in an organized dashboard.

- **Playback and Management** – Admins can listen to each voice recording, mark as resolve and delete them if necessary.

- **Full Customization** – Colors, typography, spacing, icons and responsive sizes for every Voice Feedback instance.

- **Multiple Display Options** – Show a voice feedback drawer, slide-in, modal, notification bar or sticky button site-wide, or add specific instances via block or shortcode.

- **Display Triggers** – Show the global feedback always, after scrolling, after X seconds, when the visitor reaches the bottom of the page, or when a chosen section is in view. Optionally hide it on scroll up.

- **Admin Email Notifications** – Get an email when a visitor submits voice feedback. Customize the subject and message, and optionally attach the audio file.

- **Email Gate (optional)** – Ask visitors for their name and email before they submit.

- **Smooth Animations** – Animated feedback forms create a polished, professional user experience.

- **Spam Protection & CAPTCHA** – Honeypot, rate limiting and optional Cloudflare Turnstile CAPTCHA.


== Pro Version ==

The free plugin is fully functional on its own. The Pro version adds:

- **Screen Recording** – Visitors can record their screen together with their voice to give clear, actionable feedback.

See [Pricing](https://bplugins.com/products/voice-feedback/pricing/) for details.


=== Embed Options ===

- **Global Feedback** – Appears on all pages by default. Choose a template or turn it off in **Voice Feedback → Global Feedback Templates**.

- **Gutenberg Block** – Add a “Voice Feedback Button” block to any post or page.

- **Shortcode Support** – Create shortcodes for custom placement in **Voice Feedback → Add New Feedback**.

=== Settings & Controls ===

- Global feedback on/off toggle

- Drawer button customization (text, padding, typography)

- Responsive design for mobile and desktop

- Easy-to-use admin interface

=== Ideal Use Cases ===

- Collect **user voice feedback** and suggestions

- Add **audio comment** or  **voice comments** capability to blog posts

- Enable clients to send **quick voice updates**

- Get spoken UX feedback or testimonials

- Use as a **Voice Feedback Generator** tool

- Receive spoken suggestions or bug reports


=== Upcoming Features ===

- Contact form integration with voice field
- Integration with project/task management tools

=== Check out our other WordPress Plugins ===
- [HTML5 Audio Player](https://bplugins.com/products/html5-audio-player/) – Best audio player plugin for WordPress.

- [PDF Poster](https://bplugins.com/products/pdf-poster/) – A fully-featured PDF Viewer Plugin for WordPress.

- [StreamCast](https://bplugins.com/products/streamcast-radio-player/) – A fully-featured Radio Player Plugin for WordPress.

- [3D Viewer](https://bplugins.com/products/3d-viewer/) – Display interactive 3D models on the webs.

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory, or install from the Plugins directory.

2. Activate the plugin.

3. A voice feedback drawer will appear automatically on your site.

4. Visit **Voice Feedback → Global Feedback Templates** to customize or disable it.

5. Use the **Gutenberg block**, or create a **shortcode** in **Voice Feedback → Add New Feedback**, to place it on specific pages.

6. Visit **Voice Feedback → Settings** for email notifications, spam protection and privacy options.

== Frequently Asked Questions ==

= Does this plugin collect personal data? =
Each submission stores the voice recording and the page it was sent from. For guests it also stores the visitor's IP address and browser user agent. For logged-in users it stores their username, email, user ID and display name. If you enable the optional Email Gate, the visitor's name and email are stored too. All of this stays in your own WordPress database and uploads folder. For rate limiting, a one-way hash of the IP address is kept temporarily. Please mention this in your site's privacy policy.

= Where can I access submitted recordings? =
All voice recordings are stored in **Voice Feedback → All Feedback**, where you can play, resolve or delete them.

= Can I turn off the floating voice drawer? =
Yes. Go to **Voice Feedback → Global Feedback Templates** and turn it off with a single toggle.

= How do I add the voice feedback to a specific post or page? =
Use the **Voice Feedback Button** block in Gutenberg, or copy a shortcode from **Voice Feedback → Add New Feedback**.

= Is it compatible with all WordPress themes? =  
Yes. It works with all modern, well-coded themes.

= Where do I report security bugs found in this plugin? =

Please report security bugs found in the source code of the Voice Feedback plugin through the [Patchstack Vulnerability Disclosure Program](https://patchstack.com/database/vdp/9e5fb645-ef15-4628-91b6-de61c8ef0e78). The Patchstack team will assist you with verification, CVE assignment, and notify the developers of this plugin.


== Screenshots ==

1. Collected Users Feedbacks - All Feedback
2. Preview Voice Feedback
3. Voice Feedback ShortCodes 
4. Add New Voice Feedback ShortCode
5. Global Settings Page  
6. Voice Feedback Gutenberg Block 
7. Block Settings  

== Changelog ==

= 2.2.6 - 5 December 2026 =
* **Fix:** Plugin no longer fails to start if files are missing; a clear admin notice is shown instead.
* **Fix:** "Requires at least" header corrected and added to the plugin header.
* **Security:** REST and AJAX endpoints now only read, update or delete the plugin's own items, and block settings are sanitized.
* **Security:** Visitor-supplied values are escaped in notification emails; uploads are limited to audio files.
* **Update:** Registered the plugin's private post types.
* **Update:** Removed the promotional admin banner and the Pro-only screen recording code from the free version.
* **Security:** SVG icons and style values from block settings are sanitized before they are shown, so they can't inject scripts or CSS.
* **Fix:** Google Fonts are requested only when a specific font is chosen (default font no longer contacts Google); the admin dashboard no longer loads Google Fonts.
* **Fix:** The Help & Demos page no longer hides other plugins' and WordPress notices.
* **Fix:** Plugin admin CSS now loads only on the plugin's own screens; menu moved to position 58 so it no longer shares Comments' position.
* **Fix:** The shortcode only shows published feedback forms.
* **Update:** Updated bundled libraries (wavesurfer.js, React Hot Toast, React Router, Lodash) and removed unused packages and bundled code.
* **Update:** Readme now documents all free features, collected data, external services and libraries.

= 2.2.4 - 25 June 2026 =
* **New:** Added completely free Rate Limit and Spam Protection CAPTCHA feature using Cloudflare Turnstile to prevent spam submissions.

= 2.2.3 - 10 June 2026 =
* **Update:** Removed restricted "Locked Fields" to improve user flexibility
* **New:** Added Email Gate option to require users to enter their name and email before submitting voice feedback.
* **Fix:** Corrected translation string extractor parser crashes in `npm run i18n`.
* **Fix:** Standardized vertical layout of titles and subtitles in settings cards.

= 2.2.2 - 5 March 2026 =
* **Update:** Redesigned the dashboard with a modern and improved user interface, replacing the previous outdated layout.

= 2.2.1 - 4 Feb 2026 =
* **update:** Improved user admin experience and settings layout for better usability.

= 2.2.0 - 28 January 2026 =
* Added admin email notifications — when a user submits voice feedback, the admin now receives an email with a custom subject and body, with the option to attach the audio file.
* Replaced AJAX with the REST API to deliver a faster and smoother admin experience.
* Optimized plugin files and improved performance and overall code readability.

= 2.1.0 = 
* Added new templates and improvement.

= 2.0.0 = 
* Added new features and improvements

= 1.0.3 = 
* Fixed Vulnerability Issues

= 1.0.2 = 
* Fixed Issue

= 1.0.1 = 
* Updated with new features

= 1.0.0 =  
* Initial release with core features: drawer, block, shortcode, admin library, and basic customization.

== Upgrade Notice ==

= 2.2.6 =
Security hardening and stability fixes. Recommended for all users.

= 2.2.4 =
Added completely free Rate Limit and Spam Protection CAPTCHA feature using Cloudflare Turnstile to prevent spam submissions.

= 2.2.3 =
Added Email Gate feature and fixed translation command crashes.

= 2.2.1 =
Improved user admin experience and settings layout for better usability.

= 2.2.0 =
New features - Email notification & Optimized plugin files, performance improvement.

= 1.0.1 =  
Updated with new features

= 1.0.0 =  
First release. Enables site visitors to record and submit voice feedback.


== Source Code ==

The JavaScript and CSS in the `build/` folder are compiled. The uncompressed source is included in the plugin's `src/` folder, and is also on GitHub, where you can report bugs and contribute:
[**Voice Feedback on GitHub**](https://github.com/bPlugins/voice-feedback-wp)

Shared admin components come from [bpl-tools](https://github.com/bPlugins/bpl-tools).

To build: run `npm install` and then `npm run build` (uses `@wordpress/scripts`).

== External Services ==

This plugin connects to the external services listed below. Apart from Cloudflare Turnstile (only when you enable it), connections happen only on the plugin's own admin pages, never for your site's visitors.

= Cloudflare Turnstile (optional CAPTCHA) =

* **Service:** Cloudflare Turnstile – `https://challenges.cloudflare.com`
* **What it does:** Verifies that a feedback submission comes from a human.
* **When:** Only if you enable CAPTCHA in **Voice Feedback → Settings → Spam Protection** and enter your own Turnstile keys. It is off by default.
* **What data is sent:** The visitor's browser loads the Turnstile script from Cloudflare (`https://challenges.cloudflare.com/turnstile/v0/api.js`) when the feedback form is shown. When feedback is submitted, your server sends the Turnstile token, your secret key and the visitor's IP address to `https://challenges.cloudflare.com/turnstile/v0/siteverify`.
* **Terms of Service:** [https://www.cloudflare.com/website-terms/](https://www.cloudflare.com/website-terms/)
* **Privacy Policy:** [https://www.cloudflare.com/privacypolicy/](https://www.cloudflare.com/privacypolicy/) and [Turnstile privacy addendum](https://www.cloudflare.com/turnstile-privacy-policy/)

= Google Fonts (optional) =

* **Service:** Google Fonts – `https://fonts.googleapis.com` / `https://fonts.gstatic.com`
* **What it does:** Loads a font family for the feedback form's text.
* **When:** Only if you pick a specific font family in a typography setting. With the default font (the plugin's default), Google is never contacted.
* **What data is sent:** The visitor's browser downloads the chosen font from Google, so Google receives the usual request data (IP address, user agent, referring page).
* **Terms of Service:** [https://developers.google.com/terms](https://developers.google.com/terms)
* **Privacy Policy:** [https://policies.google.com/privacy](https://policies.google.com/privacy)

= Freemius =

* **Service:** Freemius – `https://freemius.com`
* **What it does:** Handles licensing, upgrades and checkout, plus optional usage tracking.
* **When / what data is sent:** Usage data (site URL, WordPress and PHP versions, plugin events, admin name and email) is sent only if the administrator explicitly opts in. Opening the in-dashboard pricing/checkout page loads `https://checkout.freemius.com`.
* **Terms of Service:** [https://freemius.com/terms/](https://freemius.com/terms/)
* **Privacy Policy:** [https://freemius.com/privacy/](https://freemius.com/privacy/)

= bPlugins and WordPress.org media on the "Help & Demos" page =

* **What it does:** The **Voice Feedback → Help & Demos** admin page shows images from `bplugins.com`, `templates.bplugins.com` and `ps.w.org`, and may embed tutorial videos from YouTube (`youtube.com`).
* **What data is sent:** Your browser requests these files, so the hosts receive the usual request data (IP address, user agent). Nothing else is sent.
* **When:** Only while an administrator views that page.
* **YouTube Terms / Privacy:** [https://www.youtube.com/t/terms](https://www.youtube.com/t/terms), [https://policies.google.com/privacy](https://policies.google.com/privacy)

= bPlugins API =

* **Service:** bPlugins product API – `https://api.bplugins.com`
* **What it does:** When you open the plugin's dashboard, the plugin requests product information (such as the plugin's own details and other plugins by bPlugins) so it can display product cards, version information, and upgrade options.
* **What data is sent:** A request is made to the bPlugins API endpoint with the product identifier (e.g. `https://api.bplugins.com/wp-json/bpl/v1/products/{id}`). No personal data or site content is sent as part of this request.
* **When:** Only while an administrator is viewing the plugin's dashboard in wp-admin.
* **Terms of Service:** [https://bplugins.com/terms-of-service/](https://bplugins.com/terms-of-service/)
* **Privacy Policy:** [https://bplugins.com/privacy-policy/](https://bplugins.com/privacy-policy/)

= WordPress.org Plugins API =

* **Service:** WordPress.org Plugins Info API – `https://api.wordpress.org`
* **What it does:** The dashboard queries the public WordPress.org Plugins API to list other plugins published by the author (titles, icons, ratings, active installs, etc.).
* **What data is sent:** A public, read-only query request (e.g. `https://api.wordpress.org/plugins/info/1.2/?action=query_plugins&request[author]=bplugins`). No personal data is sent.
* **When:** Only while an administrator is viewing the plugin's dashboard in wp-admin.
* **Terms of Service:** [https://wordpress.org/about/privacy/](https://wordpress.org/about/privacy/)
* **Privacy Policy:** [https://wordpress.org/about/privacy/](https://wordpress.org/about/privacy/)

== Third-Party Libraries ==

This plugin bundles the following third-party JavaScript/PHP libraries.

= Freemius SDK =

* **Source:** [https://freemius.com/](https://freemius.com/)
* **GitHub:** [https://github.com/Freemius/wordpress-sdk](https://github.com/Freemius/wordpress-sdk)
* **License:** GPLv3 – [https://github.com/Freemius/wordpress-sdk/blob/master/LICENSE.txt](https://github.com/Freemius/wordpress-sdk/blob/master/LICENSE.txt)
* **Purpose:** Provides opt-in usage tracking and analytics to help improve the plugin.

= wavesurfer.js 7.12.12 =
* Source: https://github.com/katspaugh/wavesurfer.js
* License: BSD-3-Clause
* Purpose: Audio waveform display and microphone recording.

= React Hot Toast 2.6.1 =
* Source: https://github.com/timolins/react-hot-toast
* License: MIT
* Purpose: Success and error messages.

= React Router 7.18.7 =
* Source: https://github.com/remix-run/react-router
* License: MIT
* Purpose: Navigation inside the plugin's admin pages.

= Lodash 4.18.1 =
* Source: https://github.com/lodash/lodash
* License: MIT
* Purpose: Reading and updating nested settings.

= bpl-tools =
* Source / GitHub: https://github.com/bPlugins/bpl-tools
* License: GPL-2.0-or-later – https://www.gnu.org/licenses/gpl-2.0.html
* Purpose: Shared utility library providing admin dashboard components and common Gutenberg editor controls.
* External Services: The library may connect to bPlugins, WordPress.org, and Freemius services for product data and checkout functionality. See full details: https://github.com/bPlugins/bpl-tools#external-requests--why-they-are-made
