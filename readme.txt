=== Featured Image Creator AI ===
Contributors: gunjanjaswal
Tags: AI, featured image, openai, stable diffusion, gemini
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://ko-fi.com/gunjanjaswal

Auto-generate AI featured images with OpenAI, Gemini or Stability AI: styles, text/logo overlays, variations, auto alt text and social sizes.

== Description ==

Featured Image Creator AI is the ultimate tool to automatically generate professional-quality featured images for your WordPress posts using cutting-edge AI technology. Whether you need a single image or want to process your entire library, this plugin handles it all with support for top-tier AI providers like **OpenAI (GPT Image 2.6)**, **Google Gemini (Nano Banana 2.1)**, and **Stability AI (Stable Diffusion 3, SeeDream)**.

= Features =

* **Style Presets**: **NEW!** One-click looks — Photographic, Flat Illustration, 3D Render, Watercolor, Minimal, Isometric, Cyberpunk, Paper-cut and more. No prompt-writing needed.
* **Text & Logo Overlay**: **NEW!** Burn the post title and/or your logo straight onto the image — auto-wrapped headline, font weight, color, position, readability scrim, and corner watermark. Bundled Poppins font; uses Imagick or GD.
* **Colour Theme & Per-category Colours**: **NEW!** Set a brand colour that new images are built around, and optionally give individual categories their own colour so different sections of your site stay on-brand in their own shade.
* **Image Variations**: **NEW!** Generate several options at once and pick your favorite from a grid. The unchosen images are cleaned up automatically.
* **Auto Alt Text**: **NEW!** Writes accessible, SEO-friendly alt text by actually describing the generated image with the provider's vision model (OpenAI / Gemini), with a title-based fallback.
* **Social & Open Graph Images**: **NEW!** Create Facebook/Open Graph (1200×630), Twitter, square and Pinterest sizes from the same generated image — cropped locally with no extra API cost. Optionally sets the Open Graph share image for Yoast SEO / Rank Math, or outputs og:image tags itself.
* **Bring Your Own API Key**: Use your own OpenAI or Google Gemini API key for complete control and transparency
* **Single Post Generation**: Generate featured images one at a time from the post editor
* **Bulk Generation**: Automatically generate featured images for all posts that don't have one
* **Bulk Regeneration**: Regenerate all featured images with a single click to refresh your site's look
* **Image Quality Control**: Choose between Standard, HD, or Low quality generation (OpenAI models only)
* **Small, Fast Images**: Saves WEBP by default, so a 1200×675 featured image is usually around 50–150 KB. JPG and PNG are also available (All Providers)
* **Customizable Prompts**: Customize the prompt template to match your brand and style
* **Secure Storage**: API keys are encrypted before storage in your database
* **WordPress Standards**: Built following WordPress.org coding and security standards
* **Flexible Dimensions**: Configure image dimensions (default: 1200x675px)
* **Scheduled Post Support**: Automatically generate featured images when scheduled posts are published

= Supported AI Providers & Options =

* **OpenAI**
    * Models: GPT Image 2.6 Flare, GPT Image 2.6 Sunburst
    * Quality: Standard, HD, Low (varies by model)
    * Format: WEBP (default), JPG, PNG (Autoconverted)
* **Stability AI**
    * Models: Stable Diffusion 3, SeeDream 4.5
    * Format: WEBP (default), JPG, PNG (Native)
* **Google Gemini**
    * Models: Nano Banana 2.1 (needs a paid Gemini API key, there is no free tier)
    * Format: WEBP (default), JPG, PNG (Autoconverted)

= How It Works =

1. Install and activate the plugin
2. Go to Featured Image Creator AI in the admin menu
3. Enter your OpenAI or Google Gemini API key in Settings
4. Customize the prompt template (optional)
5. Generate images from the post editor or use bulk generation

= Using the Creative Features =

**Styles** — Under *Settings > AI Enhancements*, pick a default look (Photographic, Flat Illustration, Watercolor, Cyberpunk, and more). In the post editor, the Style dropdown lets you override it for a single image. No prompt writing required.

**Text & Logo Overlay** — Enable it under *Settings > Text & Logo Overlay*. The post title is drawn on the image by default (use the {title} placeholder), and you can set the font weight, size, color, position, background scrim, and add a logo/watermark in any corner. Rendering happens on your server with Imagick or GD, so it costs nothing extra.

**Variations** — In the post editor, click *Generate Options* to create several images at once, then click your favorite to set it. The other options are deleted automatically. The number of options is set under *Settings > AI Enhancements* (2–8). Each option uses one API credit.

**Auto Alt Text** — Turn it on under *Settings > AI Enhancements*. After an image is set, OpenAI or Gemini describes it and saves the text as the image's alt attribute for SEO and accessibility. Stability AI falls back to the post title.

**Social & Open Graph Images** — Enable it under *Settings > Social & Open Graph Images* and tick the sizes you want (Open Graph 1200×630, Twitter, square, Pinterest). Each generated image is cropped locally into those sizes and saved to the media library — no extra API credits. With *Open Graph Image* enabled, the share image is set for Yoast SEO / Rank Math, or output as og:image / twitter:image tags when no SEO plugin is active.

= Use Cases =

* Bloggers who need featured images for every post
* Content marketers managing multiple websites
* Publishers with large content libraries
* Anyone who wants to save time on image creation

= Privacy & Data =

This plugin uses external AI services to generate images. When you generate an image:
* Your post title (built into the prompt) is sent to the AI provider
* The AI provider generates an image based on your prompt
* The image is downloaded and stored in your WordPress media library
* If **Auto Alt Text** is enabled, the generated image is additionally sent to the provider's vision model (OpenAI / Gemini) to produce a description. This is off by default.
* The text and logo overlay is rendered locally on your server — no image data leaves your site for that step
* Social / Open Graph sizes are cropped locally from the generated image — no image data leaves your site for that step
* No other data is sent to external services

Your API key is encrypted and stored securely in your WordPress database.

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Go to Plugins > Add New
3. Search for "AI Featured Image Generator"
4. Click "Install Now" and then "Activate"

= Manual Installation =

1. Download the plugin ZIP file
2. Log in to your WordPress admin panel
3. Go to Plugins > Add New > Upload Plugin
4. Choose the ZIP file and click "Install Now"
5. Activate the plugin

= Configuration =

1. Go to Featured Image Creator AI > Settings in the admin menu
2. Get your API key from [OpenAI Platform](https://platform.openai.com/api-keys)
3. Enter your API key and save settings
4. (Optional) Customize the prompt template
5. Start generating images!

== Frequently Asked Questions ==

= Do I need an API account? =

Yes, you need an API account from your chosen provider:
* OpenAI: Sign up at [platform.openai.com](https://platform.openai.com/)
* Google Gemini: Get API key at [aistudio.google.com](https://aistudio.google.com/app/apikey)
* Stability AI: Sign up at [platform.stability.ai](https://platform.stability.ai/)

= How much does it cost? =

The plugin itself is free. API costs vary by provider:
* OpenAI GPT Image 2.6: billed by OpenAI per token, see openai.com/api/pricing
* Google Gemini (Nano Banana 2.1): about $0.034 per image on a paid key, no free tier
* Stability AI: ~$0.04 per image (varies by model)

= Can I use my own images instead of AI-generated ones? =

Yes! This plugin is optional. You can still upload and set featured images manually as usual.

= Will this work with custom post types? =

Yes. Go to Settings > Post Types and tick the types you want. Any public post type that supports featured images is listed, including Pages and custom types from other plugins. Posts is the only one ticked by default. Per-category colours only read post categories, so other types use your brand colour.

= What happens if image generation fails? =

The plugin will display an error message explaining what went wrong. Common issues include invalid API keys, network errors, or API rate limits.

= Can I customize the image dimensions? =

Yes! Go to Featured Image Creator AI > Settings and adjust the width and height settings.

= How do I put the post title text on the image? =

Enable **Text & Logo Overlay** in Settings. The post title is drawn on the image by default (you can change the text, font weight, color, position and background scrim, and add a logo/watermark). Rendering uses the Imagick or GD PHP extension and a bundled Poppins font — no extra service required.

= What are "Variations"? =

In the post editor, click **Generate Options** to create several images at once, then pick your favorite from a grid. The images you don't choose are removed automatically to keep your media library clean. Each option uses one API credit, so 4 options cost 4 generations.

= Does Auto Alt Text cost extra? =

It makes one additional API call per image to the provider's vision model (OpenAI or Gemini) to describe the picture. It is disabled by default. Providers without vision (e.g. Stability AI) fall back to using the post title as the alt text at no extra cost.

= How do I get a Facebook / Twitter / Pinterest sized image? =

Enable **Social & Open Graph Images** in Settings and tick the sizes you want. Each time an image is generated, the plugin crops it locally into those sizes and saves them to your media library. This uses no extra API credits because it reuses the image you already generated.

= Does this set my Open Graph (social share) image automatically? =

If you enable the **Open Graph Image** option, the plugin sets the share image for Yoast SEO and Rank Math automatically. If neither plugin is active, it outputs `og:image` and `twitter:image` tags itself. This requires the "Open Graph" size to be enabled.

= Is my API key secure? =

Yes, your API key is encrypted using WordPress security keys before being stored in the database.

= Can I generate images for existing posts? =

Yes! Use the bulk generation feature under Featured Image Creator AI > Bulk Generate to generate images for all posts without featured images.

= Does this plugin work with Gutenberg? =

Yes, the plugin works with both the Classic Editor and Gutenberg (Block Editor).

== Screenshots ==

1. Settings page - Configure your API key and preferences
2. Post editor meta box - Generate featured images with one click
3. Bulk generation page - Process multiple posts at once
4. Generated featured image example

== Changelog ==

= 1.3.3 =
* Fixed the contents links in the GitHub README. No plugin changes.

= 1.3.2 =
* Moved the "Tested up to" value out of the main plugin file. It now lives only in readme.txt, as WordPress.org requires. No feature changes.

= 1.3.1 =
* Security: bulk generation, bulk recolouring and the Generate Featured Images bulk action now check that the user can edit each post.
* Security: picking an image from the generated options now checks the user's permissions before setting it or deleting the other options.

= 1.3.0 =
* New: custom post type support. A new Post Types setting lets you pick which public post types get the editor meta box, the "Generate Featured Images" bulk action, Bulk Generate and auto-generate on publish. Pages and custom types that support featured images are listed.
* Posts stays the only enabled type until you change it, so existing sites work as before.
* Per-category colours still only read post categories. Other post types use the brand colour.

= 1.2.8 =
* Much smaller images. WEBP is now the default output format, so a 1200×675 featured image is usually around 50–150 KB instead of about 1 MB as PNG.
* Sites still set to PNG (the old default) switch to WEBP once on update. You can switch back under Settings > Output Format. If your server can't create WEBP files, JPG is used instead.
* Images are now cropped to your image size before they're added to the Media Library, so WordPress creates its thumbnail sizes once. Before, it also left an extra set of thumbnail files made from the larger original.
* The text and logo overlay, exact colour and social images now save at the same compression quality as everything else (82, WordPress's own default) instead of 90. Developers can change it with the `aifig_image_compression_quality` filter.
* Stability AI: JPG output now asks Stability for "jpeg", the format name its API expects.
* The Output Format setting now shows for every provider, Google Gemini included. Every provider's image is converted on your site, so the setting always applied.

= 1.2.7 =
* Fix: the Google Gemini option works again. Google shut down Imagen (the model it used for images) and gemini-2.0-flash (used for Auto Alt Text), so Gemini image generation failed and alt text fell back to the post title.
* Gemini images now use Nano Banana 2.1, Google's replacement for Imagen. It needs a paid Gemini API key, as Google offers no free tier for it.
* Gemini Auto Alt Text now uses Gemini 3.5 Flash-Lite.
* Your Gemini API key is now sent in a request header instead of the URL.

= 1.2.6 =
* Auto Alt Text with OpenAI now uses gpt-6-luna instead of gpt-4o-mini, which OpenAI shuts down on 14 January 2027. Without this, alt text would quietly fall back to the post title after that date.
* gpt-6-luna costs less per token than gpt-4o-mini. Reasoning is switched off for this call, so a short description stays quick and cheap.
* If you picked a different model with the `aifig_openai_vision_model` filter, that still works.

= 1.2.5 =
* Fix: OpenAI image generation failed with "The model 'gpt-image-1.5' does not exist" (HTTP 400). OpenAI has shut down DALL-E 3, GPT Image 1, GPT Image 1 Mini and GPT Image 1.5, so every OpenAI option in the plugin stopped working.
* OpenAI now uses GPT Image 2.6. Pick Flare (fast, the default) or Sunburst (more detail) in Settings.
* Sites set to any of the old OpenAI models switch to GPT Image 2.6 Flare automatically. You don't need to re-save your settings.

= 1.2.4 =
* Tested and confirmed compatible with WordPress 7.1.4.

= 1.2.3 =
* Fixed the "Regenerate All Images" button (and the Generate/Recolour buttons) blending into the purple banner behind it. The button is now solid white with purple text, so it clearly reads as a button.
* Fixed the "GPT Image Latest" model option failing to generate. OpenAI has no model called "latest", so picking it returned an error. It now maps to the current GPT Image model, and sites already set to it are fixed automatically on update.

= 1.2.2 =
* Every site now defaults to a 1200x675 (16:9) image size. New installs already started there; on update, existing sites that were still on the old 1024x675 size (or any other saved size) are moved to 1200x675 once. You can still change the size afterward under Settings, and your choice sticks.

= 1.2.1 =
* **New: Per-category colours.** On top of the global Colour Theme, you can now assign a brand colour to individual categories. Posts in a category with its own colour are built around that colour instead of the site-wide one, so a "News" section can run blue while "Recipes" runs green. Posts in a category without a rule keep using the global colour, and a per-post override still beats everything.

= 1.2.0 =
* **New: Colour Theme.** Pick a brand colour under Settings and new images are built around it. The colour is woven into the generation prompt so every provider leans on it, with an optional "Exact Colour" toggle that recolours the finished image locally (Imagick or GD) toward your exact hue at an adjustable strength. No extra API cost.
* **New: Recolour existing images.** A "Recolour Existing" tab on the Bulk Generate screen shifts the colours of featured images you already have toward your brand colour. The image stays exactly the same, only the colours change, and it runs on your server with no API calls.
* **New: Test API Key button.** On the settings screen, check your saved key against the provider without generating an image. It reports success or the exact error, so a wrong key is caught before you run a batch.
* Auto-generate on publish now also covers posts published directly from new (for example via the REST API or quick publish), not only drafts and scheduled posts. A post published without a featured image still gets one.

= 1.1.3 =
* Fixed the "Generate All Images" button on the Bulk Generate screen showing up invisible against the purple banner. It was falling back to WordPress's default button styling instead of the plugin's own, so the label and border washed out and you could barely see it.
* The progress and results panels on the Bulk Generate screen now run the full width of the page and sit centered, instead of being squeezed into a narrow card.
* Default image size is now 1200x675 (a clean 16:9) instead of 1024x675. Sites that already have a size saved keep it; this only changes the default for new installs.

= 1.1.2 =
* The featured image now appears straight away in the block editor after you generate or pick one. It was only ever refreshing the classic editor's featured image box, which the block editor does not have, so the sidebar sat there looking empty until you reloaded the page even though the image had saved fine.
* Tidied up a nonce check that a code scanner was reading as missing. The check was always there, the annotation around it just did not cover every line.

= 1.1.1 =
* Fixed an OpenAI "HTTP 400: Invalid value: 'standard'" error when generating with the GPT Image models. The quality setting is now mapped to each model's accepted values — DALL-E 3 uses Standard/HD, while GPT Image models use Low/Medium/High/Auto (Standard maps to Medium, HD to High).

= 1.1.0 =
* **New: Style Presets.** Pick a ready-made look (Photographic, Flat Illustration, Digital Art, 3D Render, Watercolor, Minimal, Isometric, Cyberpunk, Paper-cut, Corporate, Retro) as a site default or per post — no prompt engineering required. Extendable via the `aifig_style_presets` filter.
* **New: Text & Logo Overlay.** Burn an auto-wrapped headline (the post title by default) and/or a logo/watermark directly onto generated images. Configurable font weight, size, color, vertical position, readability scrim (gradient/dark/light) and logo corner + size. Renders locally with Imagick or GD using a bundled Poppins (SIL OFL) font.
* **New: Image Variations.** Generate multiple options at once from the editor and choose your favorite from a grid; unchosen images are deleted automatically. Count is configurable (2–8).
* **New: Auto Alt Text.** Optionally describe each generated image with the provider's vision model (OpenAI `gpt-4o-mini` / Gemini) and save it as the attachment alt text for SEO and accessibility. Falls back to the post title for providers without vision. Models are filterable (`aifig_openai_vision_model`, `aifig_gemini_vision_model`).
* **New: Social & Open Graph Images.** Generate Facebook/Open Graph (1200×630), Twitter/X, square (1080×1080) and Pinterest (1000×1500) sizes from each generated image. Cropping is done locally — no extra API credits. Optionally sets the Open Graph share image for Yoast SEO and Rank Math, with an `og:image` / `twitter:image` fallback when no SEO plugin is active. Sizes are extendable via the `aifig_social_variants` filter.
* **New: "How to use" guide** added to the settings screen and the documentation, covering styles, overlays, variations, alt text and social images.
* **New: "What's New" panel** shown once after updating the plugin, summarizing the latest features. It is dismissible per user and never appears on a fresh install.
* Refactored the generator into reusable attachment/variation/alt-text steps; all generation paths (single, bulk, scheduled auto-publish) share the new style, overlay and social handling. Social variants are cleaned up and regenerated whenever the featured image changes.

= 1.0.6 =
* WordPress 7.0 integration:
  * Iframed editor: documented the meta-box-only integration. The meta box renders in the parent admin chrome (not the editor iframe), so no asset changes were required.
  * AI Client API: added `aifig_is_wp_ai_client_available()` (uses core `wp_supports_ai()` + `wp_ai_client_prompt()`) and `aifig_wp_ai_client_prompt()` helpers. Routing through the core client is opt-in via the `aifig_use_wp_ai_client` filter; bundled OpenAI / Gemini / Stability providers remain the default image-generation path.
  * Connectors API: registers an `ai_provider` connector on the `wp_connectors_init` action so the encrypted `aifig_api_key` option surfaces on the central Connections screen alongside core's auto-discovered providers. Falls back silently on WP 6.x.

= 1.0.5 =
* Updated "Tested up to" to WordPress 7.0.
* Replaced Buy Me a Coffee donation link with Ko-fi (https://ko-fi.com/gunjanjaswal).
* Added "Contact Developer" link to plugin row meta on the Plugins screen.
* Replaced raw error_log() calls on scheduled-publish auto-generate with a new `aifig_auto_generate_result` action hook so site owners can log results themselves.
* Corrected GitHub repository slug in Documentation row-meta link.

= 1.0.4 =
* Fixed fatal error by requiring file.php before calling wp_tempnam() in OpenAI provider

= 1.0.3 =
* Enable Output Format selection (PNG/JPG/WEBP) for OpenAI models (images are automatically converted)
* Updated documentation with full list of supported models and options
* Improved compatibility with GPT Image 1 (Mini)

= 1.0.2 =
* Added new image generation models: GPT Image 1, GPT Image 1 (Mini), GPT Image 1.5, GPT Image Latest
* Added SeaDream 4.5 support for Stability AI
* Added image quality settings (Standard/HD/Low) and output format selection (PNG/JPG/WEBP)
* Added Bulk Regeneration feature to regenerate images for all posts
* Fixed image dimension error for custom models
* Improved code quality and security (nonces, escaping)

= 1.0.1 =
* Added automatic featured image generation for scheduled posts
* Fixed author name spelling
* When a scheduled post is published without a featured image, one is automatically generated

= 1.0.0 =
* Initial release
* OpenAI DALL-E 3 integration
* Google Gemini (Imagen) integration
* Stability AI (Stable Diffusion 3) integration
* Single post image generation
* Bulk generation for posts without featured images
* Customizable prompt templates
* Encrypted API key storage
* WordPress.org standards compliance

== Upgrade Notice ==

= 1.3.3 =
Docs-only release with no plugin changes.

= 1.3.2 =
Housekeeping release with no feature changes.

= 1.3.1 =
Security fix release. Please update.

= 1.3.0 =
Adds custom post type support. Pick the types you want under Settings > Post Types. Posts stays the default.

= 1.2.8 =
Featured images are now saved as WEBP and come out around 50–150 KB instead of about 1 MB. Sites set to PNG switch to WEBP once; you can switch back in Settings.

= 1.2.7 =
Fixes the Google Gemini option after Google shut down Imagen. Gemini images now use Nano Banana 2.1, which needs a paid Gemini API key.

= 1.2.6 =
Keeps Auto Alt Text working with OpenAI after gpt-4o-mini shuts down on 14 January 2027 by switching to gpt-6-luna.

= 1.2.5 =
Fixes OpenAI image generation. OpenAI shut down the old image models, so the plugin now uses GPT Image 2.6 and moves existing sites over automatically.

= 1.2.3 =
Makes the Bulk Generate buttons clearly visible against the purple banner, and fixes the "GPT Image Latest" model option, which previously returned an error when generating.

= 1.2.2 =
Standardises the image size at 1200x675 for every site. Existing installs still on the old 1024x675 (or another saved size) are moved to 1200x675 once on update; you can change it afterward in Settings.

= 1.2.1 =
Adds per-category colours: assign a brand colour to individual categories so different sections of your site get different-coloured images, on top of the global Colour Theme.

= 1.2.0 =
Adds a brand Colour Theme for new images, a bulk "Recolour Existing" tool that shifts your current featured images toward that colour, and a Test API Key button on the settings screen. Auto-generate on publish now also catches posts published directly.

= 1.1.3 =
Fixes the invisible "Generate All Images" button on the Bulk Generate screen, widens the progress and results panels, and sets the default image size to 1200x675 for new installs.

= 1.1.2 =
The featured image now shows up immediately in the block editor after generating or picking one, instead of only after a page reload.

= 1.1.1 =
Fixes an HTTP 400 error when generating images with the GPT Image models (quality is now mapped to each model's accepted values).

= 1.1.0 =
Big creative update: style presets, text/logo overlays, multi-image variations, auto alt text, and social/Open Graph image sizes (generated locally from one image, no extra API cost). All new features are opt-in and default off, so existing behavior is unchanged.

= 1.0.6 =
WordPress 7.0 readiness: forward-compat shims for the AI Client and Connectors APIs (graceful fallback on older WP). No breaking changes.

= 1.0.5 =
Compatibility with WordPress 7.0; donation link moved to Ko-fi; Contact Developer row meta added; debug error_log calls replaced with a do_action hook.

= 1.0.0 =
Initial release of Featured Image Creator AI.

== Third-Party Services ==

This plugin relies on the following third-party services:

= OpenAI API =
* Service: OpenAI GPT Image generation
* Website: https://openai.com/
* API Documentation: https://platform.openai.com/docs/api-reference/images
* Terms of Service: https://openai.com/terms/
* Privacy Policy: https://openai.com/privacy/

= Google Gemini API =
* Service: Google Gemini image generation (Nano Banana 2.1) and image description
* Website: https://ai.google.dev/
* API Documentation: https://ai.google.dev/docs
* Terms of Service: https://policies.google.com/terms
* Privacy Policy: https://policies.google.com/privacy

= Stability AI API =
* Service: Stability AI (Stable Diffusion) Image Generation
* Website: https://stability.ai/
* API Documentation: https://platform.stability.ai/docs
* Terms of Service: https://stability.ai/terms-of-service
* Privacy Policy: https://stability.ai/privacy-policy

When you use this plugin to generate images, your post titles are sent to your chosen AI provider's servers to generate images. Please review the provider's terms and privacy policy before using this plugin.

== Support ==

For support, please visit the [plugin support forum](https://wordpress.org/support/plugin/featured-image-creator-ai/).

If you find this plugin helpful, consider [supporting on Ko-fi](https://ko-fi.com/gunjanjaswal) to back the development.

== Contributing ==

Development happens on [GitHub](https://github.com/gunjanjaswal/Featured-Image-Creator-AI). Pull requests are welcome!
