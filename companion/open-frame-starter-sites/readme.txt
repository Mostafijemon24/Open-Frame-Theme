=== Open Frame Starter Sites – Starter Templates for Elementor ===
Contributors: mostafijemon
Tags: starter sites, starter templates, elementor, demo import, website templates
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Import a complete Elementor starter website for the free Open Frame theme in one click, and undo the import if you change your mind.

== Description ==

Pick a complete website design, import it with one click and replace the sample text with your own. Open Frame Starter Sites holds ten starter templates made with Elementor for the free Open Frame theme. Each one is a full site, not a single page: think of it as a website template kit with its pages, menu, header, footer, colors and fonts.

**This plugin needs the [Open Frame theme](https://github.com/Mostafijemon24/Open-Frame-Theme/releases).** You can browse the designs with any theme, and import one while Open Frame or a child theme of it is active.

= Ten starter websites =

* **With free Elementor:** Business website template, Portfolio, Restaurant starter site, Education and Medical starter site.
* **With Elementor Pro:** Creative Agency, SaaS, Real Estate, Magazine and Shop. Shop also needs WooCommerce.

= A demo importer with rollback =

* **Undo** - "Roll back this import" removes what was added and restores the settings that were changed.
* **No surprises** - each design shows its pages and what your site still needs before you start.
* **Nothing is deleted** - pages, images and menus are added to what you have.
* **Safe to interrupt** - if the browser is closed, the screen offers to continue or roll back.
* **Checked downloads** - the list of designs is signed, every download is checked against it, and packages that contain script are refused.
* **Free photographs** - the pictures are public domain or CC0 and may stay on your site, also a commercial one.

Elementor and WooCommerce can be installed from the same screen. Elementor Pro is sold by Elementor. The plugin tells you when a design needs it and never installs it.

== Documentation ==

[Installation guide](https://github.com/Mostafijemon24/Open-Frame-Theme/blob/main/docs/STARTER-SITES.md)

[Support and update policy](https://github.com/Mostafijemon24/Open-Frame-Theme/blob/main/docs/SUPPORT.md)

== External services ==

This plugin connects to the Open Frame starter site library to download the list of available designs, their preview images and the design you choose to import. The library is a service run by the author of this plugin, Mostafij Emon, on Cloudflare's network.

* **What it is used for:** showing the designs on the Starter Sites screen and downloading the design you choose to import. Without it there is nothing to show or import.

* **When requests are made:** when an administrator opens the Starter Sites screen and the saved list is older than 12 hours, when they click "Check for new designs", and when they import a design. Preview images are loaded by the administrator's browser while the screen is open. Nothing is requested on the public side of your site, and nothing is requested in the background.

* **What is sent:** the request itself, which like any web request includes the IP address of your server (for the list and the files of a design) or of your browser (for the preview images), and the name and version of this plugin. No information about your site, its address, its content or its users is sent, and the preview images are requested without a referrer.

* **Where it goes:** `api.buildbetters.com` (the list of designs and the file list of each design) and `cdn.buildbetters.com` (preview images and, when you import a design, its package, images and font files).

* **Terms of use and privacy policy of the library:** [https://github.com/Mostafijemon24/Open-Frame-Theme/blob/main/docs/SUPPORT.md#the-library-service](https://github.com/Mostafijemon24/Open-Frame-Theme/blob/main/docs/SUPPORT.md#the-library-service)

* The library is delivered by Cloudflare, which processes the requests on the author's behalf. Cloudflare's privacy policy: [https://www.cloudflare.com/privacypolicy/](https://www.cloudflare.com/privacypolicy/) and terms: [https://www.cloudflare.com/website-terms/](https://www.cloudflare.com/website-terms/)

When you choose to install a required plugin, WordPress downloads it from WordPress.org with its own installer, exactly as it does under Plugins > Add New. WordPress.org's privacy policy: [https://wordpress.org/about/privacy/](https://wordpress.org/about/privacy/)

== Installation ==

1. Install and activate the Open Frame theme. Its installable ZIP file is on the theme's release page: [https://github.com/Mostafijemon24/Open-Frame-Theme/releases](https://github.com/Mostafijemon24/Open-Frame-Theme/releases)

2. In your WordPress dashboard go to Plugins > Add Plugin, search for "Open Frame Starter Sites", click Install Now and then Activate. (Or download the plugin's ZIP file and use Upload Plugin on the same screen.)

3. Go to Appearance > Starter Sites.

4. Open a design with "View details". Install what it needs with the buttons in the list, then click "Import this design".

The designs are made with Elementor. The plugin does not install it by itself: each design lists what it needs, and installs Elementor from WordPress.org when you click the button next to it.

There is no account to create and no key to enter.

== Frequently Asked Questions ==

= Where do I get the Open Frame theme? =

From its release page, [https://github.com/Mostafijemon24/Open-Frame-Theme/releases](https://github.com/Mostafijemon24/Open-Frame-Theme/releases), as an installable ZIP file. The designs are made for this theme: the Starter Sites screen works with any theme, but a design can only be imported while Open Frame or a child theme of it is active.

= Is this a one-click demo importer? =

Yes, for its own designs. It imports the ten starter sites of this library, with images, menu and settings. It does not import template kits or demo files made by others.

= Do I need Elementor? =

Yes, the free version: every design is built with it. You do not have to install it beforehand. Open a design, and under "What it needs" install or activate Elementor with one button. Nothing is installed before you click.

= Do I need Elementor Pro? =

Only for the designs marked "Needs Elementor Pro". The others work with the free version of Elementor. You can show only one kind with the "Elementor version" filter.

= Why can't I import a design? =

A design can be imported when everything under "What it needs" has a green tick. The screen shows what is missing, and installs Elementor and WooCommerce for you. Elementor Pro has to be bought from Elementor and installed by you.

= Can I use the texts and pictures of a design on my site? =

Yes. The texts are samples for you to replace: the companies, people and prices in them are invented. The photographs are in the public domain or under the CC0 licence, so you may keep them, also on a commercial site.

= I imported a design and changed its pages. What happens if I import it again? =

The pages of that design are put back the way they came from the library, so your changes to them are overwritten. Pages you created yourself are not touched. Import a design again only when you want a fresh copy.

= Can I remove the plugin after importing? =

For the designs made with free Elementor, keep it active: the plugin shows their header, footer and "page not found" page, and serves their fonts. For the designs made with Elementor Pro only the fonts depend on it.

= What does an import change, and can I undo it? =

It adds pages, images and a menu, sets the home page, and changes Elementor's Site Settings (colors and fonts), some theme settings and the header. It deletes nothing. "Roll back this import" removes what the import added and restores the earlier home page and settings. Only the most recent import can be rolled back, and changes you made to the imported pages are lost when you do. For a site with visitors, make a backup first.

= Are the header and footer editable? =

Yes. A design's header, footer and "page not found" page are stored as Site Parts (Appearance > Site Parts) and edited with Elementor, also with its free version. If you use Elementor Pro's Theme Builder, its templates take priority.

= The list does not load. =

Your server has to be able to make outgoing HTTPS requests. If the library cannot be reached, the list saved earlier is shown. Click "Check for new designs" to try again.

= Does the plugin change my site? =

Only when you click a button that says it will: "Install and activate", "Activate" or "Update" next to a required plugin, or "Start the import" after confirming what will change. Browsing changes nothing.

= What does the plugin store? =

A copy of the list of designs, the record of the last import, a short import history and the list of fonts a design brought (options starting with `ofss_`), plus those font files in `wp-content/uploads/open-frame-fonts`. All of this is removed when you delete the plugin. Imported pages and images are your content and stay.

== Screenshots ==

1. The library of ten starter websites, with a filter for free Elementor and Elementor Pro.
2. Design details: preview, pages and what your site still needs.
3. The import runs with a progress bar and can be continued later.
4. After the import: view the site, edit with Elementor, or roll back.
5. The imported Business website, made with free Elementor.

== Changelog ==

= 1.0.2 =

* New: when the Open Frame theme is not installed, the Starter Sites screen says where to download it and links to the screen where you upload it. Before, it only pointed to the Themes screen.
* Fixed: the note about an outdated theme pointed to Dashboard > Updates, where the theme does not appear.
* Clearer plugin name, description and screenshots in the plugin directory.
* Tested with WordPress 7.2.
* Older entries moved to changelog.txt.

= 1.0.1 =

* New: when Elementor is not active, the Starter Sites screen says so above the designs and explains where to install it.

* Security: the check that refuses script in a design also recognizes it when it is written with character references, without a space before an event handler, inside a dynamic tag or as a form or inline SVG, and it is repeated on each page just before the page is stored.

* Security: updating a plugin a design needs, which ends with that plugin active, now also asks for the right to activate plugins.

* Privacy: preview pictures are requested without a referrer, so the library does not learn the address of your site from your browser either.

* Changed: the post type of the Site Parts is now named `ofss_site_part`. Site parts made by version 1.0.0 are renamed once, automatically, and stay out of the XML sitemap.

* Fixed: rolling back an import after switching to a child theme restored the theme settings to the wrong theme.

* Fixed: on PHP 7.4.0 to 7.4.2 a design's package could not be opened.

* The description of the library service now names its terms of use and privacy policy.
