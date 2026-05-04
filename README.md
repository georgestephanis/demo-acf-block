# Demo ACF Block

[![Try in WordPress Playground](https://img.shields.io/badge/Try%20in-WordPress%20Playground-3858e9?logo=wordpress&logoColor=white)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/georgestephanis/demo-acf-block/HEAD/.github/blueprint.json)

A small teaching plugin that demonstrates a very basic ACF Block API v3 block registered with `block.json`.

## What This Plugin Does

- Registers one block: `demo-acf-block/basic-acf-demo`
- Uses WordPress `register_block_type()` with metadata from `blocks/basic-acf-demo/block.json`
- Uses ACF Block API v3 settings via the `acf` key in `block.json`
- Renders server-side output from `blocks/basic-acf-demo/render.php`
- Includes a Playground setup script that creates a test page with the block and sets it as the site homepage

## Plugin Structure

- `demo-acf-block.php`: plugin bootstrap and block registration
- `blocks/basic-acf-demo/block.json`: block metadata and ACF block settings
- `blocks/basic-acf-demo/render.php`: simple server-side render template
- `.github/blueprint.json`: WordPress Playground blueprint
- `.github/setup.php`: creates/updates a demo page and configures it as front page

## Requirements

- WordPress 6.6+
- PHP 7.4+
- ACF plugin active (Secure Custom Fields / Advanced Custom Fields)

## How To Use

1. Activate this plugin.
2. Make sure ACF is active.
3. In the block editor, insert the block named "ACF Demo Block".
4. Create an ACF Field Group with fields named:
   - `heading`
   - `body`
5. Set Field Group location rules so it appears for this block.
6. Fill out the fields and view the page.

If no field group is configured yet, the block still shows fallback demo text so it is easier to teach from a fresh install.

## Playground Behavior

The included Playground blueprint does the following:

- Installs and activates Secure Custom Fields
- Installs and activates this plugin
- Runs `.github/setup.php` to seed a page containing `<!-- wp:demo-acf-block/basic-acf-demo /-->`
- Sets that page as the static front page (`show_on_front = page` + `page_on_front = <id>`)

This makes `/` the demo landing page when testing in Playground.

## ACF Documentation

Use these docs to configure and extend ACF blocks:

- ACF Blocks overview:
  - https://www.advancedcustomfields.com/resources/acf-blocks/
- Creating custom ACF blocks with block.json:
  - https://www.advancedcustomfields.com/resources/create-your-first-acf-block/
- Block configuration reference (`acf` settings in `block.json`):
  - https://www.advancedcustomfields.com/resources/acf-block-configuration-via-block-json/
- Field Groups and location rules:
  - https://www.advancedcustomfields.com/resources/creating-a-field-group/

## Teaching Notes

This plugin is intentionally minimal and heavily commented so it can be used in workshops and onboarding:

- It focuses on block registration + render flow, not styling.
- It demonstrates metadata-first registration.
- It keeps field names straightforward (`heading`, `body`) to reduce setup friction.
