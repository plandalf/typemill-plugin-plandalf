# Plandalf for Typemill

Add a Buy button, an inline Checkout or a Deadline timer to a page. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/typemill

## Install

Tested with Typemill 2.29.1, Cyanine and PHP 8.4.19. Download the [1.0.0 ZIP](https://github.com/plandalf/typemill-plugin-plandalf/releases/download/v1.0.0/plandalf-1.0.0.zip). Extract into plugins so the file is plugins/plandalf/plandalf.php. In the system area open Plugins, activate Plandalf and save. Enter your shop's Plandalf host without a scheme or path. The default is admin.plandalf.dev. Deadline timers need your shop's own host.

## Use

In the visual editor add a Shortcode block and choose Buy button, Checkout or Deadline timer. In raw Markdown put each shortcode on its own line between blank lines. Replace the examples with your own values.

~~~text
[:plandalfbuy link="course" label="Join" frame="modal" size="standard" align="left" css="button" :]

[:plandalfcheckout link="https://shop.plandalf.dev/c/course/" :]

[:plandalftimer timer="spring" frame="inline" :]
~~~

- Checkout link (link) accepts a slug or a pasted HTTP or HTTPS link. Only the last path segment is used. Timer slug (timer) is required on a Deadline timer and optional on a button. Use letters, digits, underscores or hyphens.
- Button text (label) defaults to Buy now. Opens as (frame) accepts modal (Centred box), slideout (Panel from the side), bottom (Sheet from the bottom), fullscreen (Full screen).
- Shows as (timer frame) accepts inline (In the page), bar (Floating bar), banner (Strip at the top of the page).
- Checkout size (size) accepts standard (Standard), compact (Compact), wide (Wide), fullscreen (Full screen). Alignment (align) accepts left (Left), center (Centre), right (Right). CSS class (css) defaults to button.
- Mode (mode) on buttons and Checkouts accepts live (Live) or test (Test). Omit for Site default, initially Live. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.

## Loading and removal

The browser loads https://<host>/js/plandalf-sdk.js asynchronously once on pages with elements, or on all public pages with Load on every page selected. The SDK can request blocks.js and Checkout or timer data. The plugin makes no server requests to Plandalf and needs no API key. Typemill uses a shared default-src policy. The plugin adds the [required sources](https://plandalf.com/docs/help/troubleshooting#csp) across public pages.

Remove shortcodes and check page descriptions before deactivating to avoid Typemill's missing shortcode notices. Back up settings/settings.yaml before deleting the folder. Typemill can discard settings after removal. Replace the folder in place for updates.

MIT licence. From the source repository run php84 test.php.
