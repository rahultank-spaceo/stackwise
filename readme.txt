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
* Hero section with an optional typing effect and two call-to-action buttons
* Latest posts preview on the static front page
* Social links in the footer (GitHub, LinkedIn, Twitter, Instagram, YouTube,
  Dev.to, CodePen, Dribbble)
* Footer widget area
* Customizer options for colors, the hero, the blog preview and social links
* Keyboard accessible navigation with a skip-to-content link
* Works with the block editor
* Seven block patterns: Hero, Project Card, Skills Grid, Experience Timeline
  Item, Call to Action, Code Showcase, and Testimonial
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

= How do I show or hide the homepage sections? =

The Hero and Blog sections each have a Show/Hide toggle in
Appearance > Customize > Theme Options.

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
