=== Writing Style Post Generator ===
Contributors: developer-developer-developer
Tags: ai, content generation, writing style, artificial intelligence, post generator
Requires at least: 7.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate AI-powered blog posts that match your personal writing style by analyzing your existing content.

== Description ==

Writing Style Post Generator is a demo plugin that showcases integration with the WordPress AI Client library. It provides AI-powered tools for generating blog posts and analyzing your writing style to produce consistent, on-brand content.

**Post Generation**

Enter a title and prompt, and the plugin generates a complete draft post with Block Editor markup and an AI-generated featured image.

**Writing Style Analysis**

Select published posts for AI to analyze. The plugin extracts patterns in your tone, voice, sentence structure, and vocabulary, then saves these as reusable writing style instructions.

**Style-Aware Generation**

Once a writing style is saved, future post generation automatically incorporates your style instructions. The AI model retrieves the saved style during content generation to produce writing that matches your voice.

= How It Works =

The plugin registers three WordPress Abilities:

* **generate-post** - Creates a draft post with AI-generated content and featured image based on a title and prompt.
* **generate-writing-style** - Analyzes selected posts and saves a set of writing style instructions.
* **get-writing-style** - Retrieves saved writing style instructions, used both by the UI and by the AI model during content generation.

== Installation ==

1. Upload the `writing-style-post-generator` folder to the `/wp-content/plugins/` directory.
2. Run `composer install` in the plugin directory to install PHP dependencies.
3. Run `npm install && npm run build` to install JavaScript dependencies and build the admin interface.
4. Activate the plugin through the 'Plugins' menu in WordPress.

== Frequently Asked Questions ==

= Where do I find the plugin after activation? =

Navigate to **Tools > Writing Style Post Generator** in the WordPress admin dashboard.

= What AI service does this plugin use? =

The plugin uses the WordPress AI Client library, which connects to the AI service configured in your WordPress installation.

= Are generated posts published immediately? =

No. All generated posts are created as drafts, giving you the opportunity to review and edit before publishing.

= Can I update my writing style? =

Yes. Select different posts and click "Generate Writing Style" at any time. The new analysis will replace the previously saved style instructions.

= Does the plugin support image generation? =

Yes. When generating a post, the plugin also creates an AI-generated featured image based on the post title. If image generation is not supported by the configured AI service, the post is created without a featured image.

== Screenshots ==

1. Generate Post tab - Enter a title and prompt to create a new draft post.
2. Writing Style tab - Select posts to analyze and generate writing style instructions.

== Changelog ==

= 2.0.0 =
* Added writing style analysis from existing posts.
* Added automatic writing style application during post generation.
* Added WordPress Abilities API integration.
* React-based admin interface with tabbed UI.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 2.0.0 =
Major update with writing style analysis, Abilities API integration, and a new React-based admin interface.
