# Clym CMP for Craft CMS

Inject the [Clym](https://clym.io) Widget into your Craft CMS site's `<head>` automatically.

## Requirements

- Craft CMS 4.x or 5.x
- PHP 8.0+

## Installation

```bash
composer require clymio/craft-clym-cmp
```

Then go to **Settings → Plugins → Clym CMP** and click **Install**.

## Configuration

1. In the Craft control panel, go to **Settings → Plugins → Clym CMP → Settings**
2. Enter your **Widget ID** — log in at [auth.clym.io](https://auth.clym.io) to find it in your dashboard. No account yet? Register at [register.clym.io](https://register.clym.io)
3. Save

The two Clym scripts will be injected immediately after the opening `<head>` tag on all front-end pages.

## How it works

The plugin hooks into Craft's HTTP response before it is sent to the browser and injects the following scripts right after `<head>`:

```html
<script src='https://config.clym-widget.net/v2/YOUR-WIDGET-ID.js'></script>
<script src='https://widget-next.clym-sdk.net/v2/stub.js' data-property='YOUR-WIDGET-ID'></script>
```

Scripts are synchronous (no `defer` or `async`) and load before any other content.

## Documentation

https://knowledge.clym.io/en/article/clym-plugins-jeagzs/

## Support

https://knowledge.clym.io/en/
