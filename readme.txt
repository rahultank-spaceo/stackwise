=== Stackwise ===
Contributors: rahultank
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A clean, modern developer portfolio theme for programmers and tech professionals.

== Description ==

Stackwise is a developer-focused WordPress theme designed for programmers,
engineers, and tech professionals who want to showcase their work online.

Key features:

* Dark mode by default with a smooth light mode toggle
* Hero section with animated typing effect and CTA buttons
* Tech stack display with icon grid — fully customizable via the Customizer
* Project showcase pulling from a chosen blog category
* Experience timeline section — no plugin required
* Blog/articles preview section
* Contact section with social link support (GitHub, LinkedIn, Twitter,
  Instagram, YouTube, Dev.to, CodePen, Dribbble)
* Full Customizer support — every section can be reordered, hidden, or edited
* Keyboard accessible navigation with skip-to-content link
* Compatible with the WordPress block editor (Gutenberg)
* Seven built-in block patterns: Hero, Project Card, Skills Grid, Timeline
  Item, Call to Action, Code Showcase, and Testimonial
* Translation ready — all strings are wrapped in gettext functions
* Right-to-left language support via rtl.css

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New.
2. Click Upload Theme and choose the stackwise.zip file.
3. Click Install Now, then Activate.
4. Navigate to Appearance > Customize to configure your site identity,
   hero content, tech stack, projects, experience, and social links.

For best results, set a static front page:
1. Go to Settings > Reading.
2. Under "Your homepage displays", select "A static page".
3. Choose your front page and posts page.

== Frequently Asked Questions ==

= How do I change the accent colour? =

Go to Appearance > Customize > Theme Options > Theme Colors.
Choose any hex colour for the accent. The change previews live.

= How do I add my projects? =

Create a post category (e.g. "portfolio") and publish posts in it.
In the Customizer under Projects Section, enter that category slug and set
the number of projects to display.

= How do I enable/disable individual homepage sections? =

Each section (Hero, Tech Stack, Projects, Experience, Blog, Contact) has its
own Show/Hide toggle in Appearance > Customize > Theme Options.

= How do I add social media links? =

In Appearance > Customize > Theme Options > Social Links, paste the full URL
for each platform you want to display. Leave blank to hide.

= How do I set up the tech stack icons? =

In Appearance > Customize > Theme Options > Tech Stack Section, enter one
technology name per line. Supported technologies with icons: JavaScript,
TypeScript, React, Vue, Angular, Node.js, PHP, Python, Java, Go, Rust, HTML,
CSS, Sass, Tailwind, Bootstrap, MySQL, PostgreSQL, MongoDB, Redis, Docker,
Kubernetes, AWS, Git, Linux, WordPress, Laravel, Django, Next.js, GraphQL.
Unknown technologies display a text badge fallback.

= How do I set up the experience timeline? =

In Appearance > Customize > Theme Options > Experience Section, enter one
experience item per line using this format:
  Date | Job Title | Company Name | Brief description

Example:
  2023 - Present | Senior Developer | Tech Corp | Led development of ...

= Does the theme support child themes? =

Yes. Create a standard WordPress child theme using Stackwise as the Template.

== Changelog ==

= 1.0.0 =
* Initial release

== Copyright ==

Stackwise WordPress Theme, Copyright 2024 Rahul Tank
Stackwise is distributed under the terms of the GNU General Public License
v2 or later. See LICENSE for the full license text.

This theme bundles the following third-party resources:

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

Technology SVG icons used in the tech stack grid are custom inline SVGs
created for this theme using only basic SVG primitives and text elements.
These icons are original works released under GPL v2 or later.

All images bundled with this theme (screenshot.png) are original works
created for this theme and are released under GPL v2 or later.
