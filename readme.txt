=== OneBlink Forms ===
Contributors: oneblink
Tags: forms, embed, gutenberg, widget, oneblink
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 5.6
Stable tag: 2.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A WordPress plugin that allows you to embed and style a OneBlink form on a WordPress site with clean controls.

== Description ==

OneBlink Forms gives editors a modern, no-code way to place a OneBlink form on a WordPress site.

Features:

* Create reusable saved OneBlink form entries in the WordPress admin.
* Place forms using a shortcode, a widget, or a Gutenberg block.
* Render the actual OneBlink form live inside the Gutenberg editor canvas.
* Configure styling controls including:
** Google Font family
** Heading 1, 2, 3, and 4 sizes
** Heading and label colours
** Heading and label font weights
** Label size
** Spacing, padding, and margins
** Container borders, radius, padding, and background
** Additional CSS classes and direct CSS
* Configure advanced OneBlink embed options with no code:
** Forms App ID
** submissionRedirectUrl
** cancelRedirectUrl
** paymentReceiptUrl
** paymentFormUrl
** calendarBookingFormUrl
** calendarBookingRescheduleFormUrl
** calendarBookingCancelFormUrl
** externalId
** preFillData JSON
** token
* Keep shortcode support for older WordPress editing workflows.

== Installation ==

1. Download the plugin zip file.
2. In WordPress admin, go to Plugins > Add New > Upload Plugin.
3. Upload `oneblink-forms.zip` and activate the plugin.
4. In the WordPress admin menu, open `OneBlink Forms`.
5. Create a new saved OneBlink form entry and add your Form ID plus any optional settings.
6. Publish the saved form entry.
7. Place the form using one of the following options:
   * Gutenberg block: add the `OneBlink Form` block and select your saved form.
   * Widget: go to Appearance > Widgets and add the `OneBlink Form` widget.
   * Shortcode: paste the generated shortcode into a page, post, or classic editor area.

== Usage ==

= Gutenberg block =

The Gutenberg block is the recommended no-code placement option.

* Add the `OneBlink Form` block.
* Select a saved OneBlink form.
* Adjust styling and advanced OneBlink settings in the block sidebar.
* The editor canvas will render the live form so authors can see placement directly while editing.

= Widget =

Use the widget for sidebars, footers, and other widget areas.

* Go to Appearance > Widgets.
* Add the `OneBlink Form` widget.
* Choose a saved form.
* Optionally override styling, redirect URLs, and advanced settings directly in the widget form.

= Shortcode =

Use the shortcode for classic editor or manual placement:

`[oneblink_form id="123"]`

Where `123` is the WordPress ID of the saved OneBlink form entry, not the external OneBlink Form ID.

== Notes ==

* The plugin loads Material Icons and the OneBlink Forms CDN script automatically.
* Google Fonts are loaded automatically for the selected typography option.
* Block and widget overrides inherit from the saved form entry when fields are left blank.

== Changelog ==

= 1.2.0 =
* Added true live OneBlink rendering inside the Gutenberg editor canvas.
* Added full advanced OneBlink settings to the Gutenberg block.
* Added full advanced OneBlink settings to the widget.
* Kept shortcode support for backwards compatibility.
