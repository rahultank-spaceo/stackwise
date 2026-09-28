=== Stackwise ===
Contributors: rahultank
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A clean, modern portfolio and blog theme for developers and tech professionals.

== Description ==

Stackwise is a developer-focused WordPress theme for programmers, engineers,
and tech professionals who want a fast personal site with a blog.

Key features:

* Dark mode by default with a light mode toggle
* Hero section with an optional typing effect, two call-to-action buttons and
  your header image (or a decorative code window when no image is set)
* Front page sections: About, Services, Projects, Latest Articles and Contact.
  Each section shows a page or a category you choose, so your content stays
  yours when you change themes
* Social links in the footer (GitHub, LinkedIn, Twitter, Instagram, YouTube,
  Dev.to, CodePen, Dribbble)
* Contact page template with a contact details card
* Footer widget area, footer menu, site title and tagline
* Customizer options for colors, the hero, the front page sections, the blog
  preview, contact details and social links
* Starter content for new sites
* Keyboard accessible navigation with a skip-to-content link
* Works with the block editor
* Seven block patterns: Intro, Skills Columns, Project Card, Experience
  Timeline Item, Call to Action, Code Showcase and Testimonial
* Four block styles: Outline button, Terminal paragraph, Card group and
  Accent Border quote
* Responsive layouts for phones, tablets, laptops and desktops, in dark and
  light mode
* Translation ready

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New.
2. Search for "Stackwise", or click Upload Theme and choose the stackwise.zip file.
3. Click Install, then Activate.
4. Go to Appearance > Customize > Theme Options to set up the hero, the blog
   preview and your social links.

To show the hero on your homepage, set a static front page:
1. Go to Settings > Reading.
2. Under "Your homepage displays", select "A static page".
3. Choose your front page and posts page.

When "Your latest posts" is selected, the homepage shows your blog posts.

== Frequently Asked Questions ==

= How do I change the accent color? =

Go to Appearance > Customize > Theme Options > Theme Colors and choose a
color for the accent. The change previews live.

= What happens when I activate the theme on a new site? =

On a new site, open Appearance > Customize. Stackwise previews starter
content: Home, About Me, What I Do, Blog and Contact pages, the front page
sections, a primary and a footer menu, and footer widgets. Nothing is created
until you click Publish. The Projects section needs a category, so choose one
in Theme Options > Front Page Sections after publishing.

= How do I set up the front page sections? =

1. Set a static front page in Settings > Reading.
2. Go to Appearance > Customize > Theme Options > Front Page Sections.
3. Choose a page for the About, Services and Contact sections, and a
   category for the Projects section. You can also create a new page there.
4. Add a featured image to the About page to show it next to the text.

A section is hidden until you choose a page or category for it. The Hero
and Latest Articles sections have Show/Hide toggles.

= How do I make a contact page? =

Create a page and choose the "Contact" template in the page settings. Add a
contact form block from any form plugin to the page content. The theme styles
the form but does not include one. The email address, location and social
links set in Appearance > Customize > Theme Options are shown in a card next
to the content.

= How do I add social media links? =

In Appearance > Customize > Theme Options > Social Links, paste the full URL
for each platform you want to display. Leave a field blank to hide it.

= Can I add more sections to the homepage? =

Yes. Use the block patterns in the content of your front page, or hook into
the stackwise_homepage_* actions from a child theme or plugin.

= Does the theme support child themes? =

Yes. Create a standard WordPress child theme using Stackwise as the Template.

== Changelog ==

= 1.2.0 =
* Fixed: the mobile menu toggle now works when no menu is assigned.
* Fixed: the front page now respects Settings > Reading, including "Your latest posts".
* Fixed: the static front page now shows the page's own content.
* Added: front page sections for About, Services, Projects and Contact, filled from a page or category you choose.
* Added: a Contact page template and a Skills Columns block pattern.
* Added: starter content with pages, front page sections, menus and footer widgets.
* Changed: all block pattern text is translatable, patterns no longer use an h1, and the four block styles (Outline, Terminal, Card, Accent Border) now have styles on the front end and in the editor.
* Changed: the footer always shows the site title and tagline.
* Added: redesigned blog listings, single posts, pages, comments, footer, search and 404 page, for mobile, tablet, laptop and desktop screens.
* Added: related posts, author box, and previous and next post cards.
* Changed: the Tech Stack, Projects, Experience and Contact sections and their Customizer options were removed from the theme.
* Changed: the footer widget area is now displayed. The unused sidebar was removed.
* Changed: the footer credit link now points to the Author URI.
* Changed: removed the accessibility-ready tag and updated Tested up to.

= 1.1.0 =
* Links inside content are now underlined.
* The fixed header no longer overlaps the admin bar.
* Homepage portfolio sections now load through action hooks.
* Updated the navigation menu script.

= 1.0.0 =
* Initial release

== Copyright ==

Stackwise WordPress Theme, Copyright 2026 Rahul Tank
Stackwise is distributed under the terms of the GNU General Public License
v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

This theme uses the following third-party resources:

Inter Typeface, Copyright 2020 The Inter Project Authors
License: SIL Open Font License, version 1.1
Source: https://rsms.me/inter/

JetBrains Mono, Copyright 2020 JetBrains s.r.o.
License: SIL Open Font License, version 1.1
Source: https://www.jetbrains.com/legalnotice/

Both fonts are loaded from Google Fonts (https://fonts.google.com) over HTTPS.
No font files are bundled locally in the theme package.

SVG icons used in the social links section are from Feather Icons.
License: MIT License
Source: https://feathericons.com/

All images bundled with this theme (screenshot.png) are original works
created for this theme and are released under GPL v2 or later.
