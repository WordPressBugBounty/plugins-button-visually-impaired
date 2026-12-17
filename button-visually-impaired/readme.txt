=== Button visually impaired ===
Contributors: veks
Donate link: https://bvi.isvek.ru/donate/
Tags: accessibility, visually impaired, text to speech, high contrast, font size
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 2.5.0
Requires PHP: 8.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add an accessibility toolbar for people with low vision. Visitors can resize text, change contrast and use text-to-speech to hear selected passages.

== Description ==

**Button visually impaired (BVI)** gives visitors a way to adjust how they read your WordPress site. Someone with low vision can enlarge the text and switch to a high contrast color scheme. A visitor who prefers audio can listen to passages you mark for reading aloud.

[Try the accessibility toolbar](https://bvi.isvek.ru/demo)

= Reading options =

* Change font size, switch between serif and sans serif fonts, and adjust letter and line spacing.
* Choose a color scheme, show images in grayscale or hide them and display their alt text. Visitors can also hide embedded videos and maps.
* Navigate the toolbar with the keyboard. On small screens, the menu starts collapsed unless you choose to open it by default.
* Use the Speech text block or add `bvi-speech` to a container. In reading mode, visitors can play, pause, resume or stop the narration.

= Panel languages =

The toolbar supports English (US), Spanish, French, German, Italian, Brazilian Portuguese, Polish, Turkish, Russian, Simplified Chinese and Japanese. Available voices depend on the browser and operating system.

= Adding the accessibility button =

Use the Gutenberg block, widget or shortcode `[bvi]`. For a custom label and colors, try `[bvi text="Accessibility" background="#1a237e" color="#ffffff" icon="true"]`.

To open the panel from an existing button, add the class `bvi-open`. You can place several buttons on one page.

In reading mode, `bvi-hide` hides an element, `bvi-show` displays it and `bvi-no-styles` keeps the original styles inside a container.

= Source code =

The [plugin source and build instructions](https://github.com/veks/button-visually-impaired/tree/d88db27f3dbe13e9c5407e5c06fd63d0a5382b1e) cover the editor blocks, settings page and admin styles. Run `npm ci` and `npm run compile:all` to build them.

The toolbar uses the [BVI JavaScript library](https://github.com/veks/button-visually-impaired-javascript) version 2.1.0.

== Installation ==

1. Install Button visually impaired from the WordPress plugin directory and activate it.
2. Open BVI in the dashboard, turn on “Plugin is active” and save your changes.
3. Add the Button for the visually impaired block, widget or `[bvi]` to your site. Open a public page and test the button.

== Frequently Asked Questions ==

= Why is the button missing? =

Check that BVI is enabled and that the page includes the block, widget or shortcode. Clear your site cache after making changes.

= How do I change the button text and colors? =

Use the block settings in the editor, the widget settings or the shortcode attributes `text`, `icon`, `color`, `background`.

= Why is there no sound? =

Enable speech in BVI, choose a voice in the toolbar and check that your device has a voice for the selected language. Only marked passages have playback controls.

= How do I return to the original page layout? =

Use the toolbar button that restores the regular version of the site.

= Does BVI remember my preferences? =

Yes. The site owner sets the defaults. BVI stores your choices in browser cookies for up to 30 days. Returning to the regular site clears them.

= What happens when I reset the settings? =

Reset settings restores the panel defaults. It keeps the activation status and the settings of individual blocks and widgets.

= Does installing BVI make my site WCAG compliant? =

No. A toolbar alone cannot ensure WCAG compliance. Check keyboard navigation, headings, alternative text and forms throughout your site.

== Screenshots ==

1. Accessibility toolbar with text size and color controls.
2. Reading mode on a page.
3. BVI settings in the WordPress dashboard.

== Changelog ==

= 2.5.0 =
* Updated the toolbar to BVI 2.1.0 and added an option to open the menu on small screens by default.
* Fixed the settings link, image captions, heading sizes, speech highlighting and toolbar colors.
* Rebuilt the settings page with React and the REST API. The Save button stays visible while you scroll.

[Full changelog](https://github.com/veks/button-visually-impaired/blob/main/CHANGELOG.txt)

== Upgrade Notice ==

= 2.5.0 =
Settings from 2.4 are preserved. If upgrading from an earlier version, review your panel settings and widget styles.
