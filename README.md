# Plandalf for Elgg

Administrators can place a Buy button, inline Checkout or Deadline timer on selected pages and choose a shared element for administrator profile widgets.

Setup guide with screenshots: https://plandalf.com/docs/websites/elgg

Sellers need a [Plandalf account](https://plandalf.com). Free for your first $2k in sales.

The browser loads `https://<host>/js/plandalf-sdk.js` asynchronously once on pages with an element, or everywhere when Load on every page is on. The SDK can request Checkout and timer data. No API key or server calls to Plandalf are needed. Remove any separate SDK tag.

Use your shop's own host for Deadline timers. The default is admin.plandalf.dev. Use only subdomains of plandalf.dev. Load on every page defaults to off. See https://plandalf.com/docs/help/troubleshooting#csp for content security policy settings.

## Install and use

Extract [version 1.0.0](https://github.com/plandalf/elgg-plandalf/releases/download/v1.0.0/elgg-plandalf-1.0.0.zip) into mod so the file is mod/plandalf/elgg-plugin.php. On an existing installation activate Plandalf in Administration > Plugins. Open its settings.

Choose the profile widget element or leave it off. Enter a Checkout link for buttons and inline Checkouts. Enter a Timer slug for a Deadline timer. A configured timer also applies to Buy buttons. Each kind has its own list of exact paths relative to the site root, one per line. For example, enter /activity under Buy button pages. Query strings are ignored. Leave a list empty to omit the element. Save and check the public page in a signed-out window. Use pages that render Elgg's default layout content and footer.

For a widget, use the Profile plugin on an administrator's profile. Add Checkout or Deadline timer, set visibility and reload the profile. The widget uses the same settings. Elgg provides the widget title and controls. Remove widgets before deactivating and removing the plugin.

- Checkout link accepts a slug or a pasted URL. The last path segment identifies the Checkout.
- Timer slug identifies the Deadline timer.
- Button text defaults to Buy now.
- Opens as supports modal (Centred box), slideout (Panel from the side), bottom (Sheet from the bottom), fullscreen (Full screen).
- Shows as supports inline (In the page), bar (Floating bar), banner (Strip at the top of the page).
- Checkout size supports standard, compact, wide, fullscreen.
- Alignment supports left, center, right. CSS class styles the button.
- Mode accepts live or test. Leave it out for the site default (initially live). For Test, add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.

Targets Elgg 7.2.0. Ran standalone PHP 8.4.19 tests (php84 test.php), PHP syntax checks, Composer validation and Elgg coding standards on runtime files. Tested on an Elgg 7.2.0 site with MariaDB 11.4: activating, saving settings, elements on pages, the profile widget and deactivating, with public pages in Chrome at 1280 and 390 pixels. No test payment was made. GPL v2 only.
