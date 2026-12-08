# Anime Cloud Paymenter Theme

A futuristic, dark cloud-hosting theme for [Paymenter](https://paymenter.org), using the Anime Cloud accent color **#4FD2C0**.

## Features

- Premium dark hosting storefront with animated orbital glow, subtle grid, glass panels and responsive layouts.
- Configurable hero badge, title, description and CTA in Paymenter's theme settings.
- Editable brand palette, category image options and category descriptions.
- Homepage categories are loaded from Paymenter; product and checkout workflows remain Paymenter-native.
- Reuses Paymenter's default JavaScript entry so Livewire, Alpine, notifications, passkeys and core interactions are retained.
- Reduced-motion support and keyboard-visible focus states.
- Vite build configuration using Paymenter's official theme build directory.

## Compatibility

Built against the current Paymenter theme structure documented at https://paymenter.org/development/theme/ . Theme APIs and view contracts can change between Paymenter releases; test against your installed version before production use.

## Install

1. Copy the `themes/anime-cloud` directory into the root of your Paymenter installation under `themes/anime-cloud`.
2. From the Paymenter root, install dependencies if needed and build this theme:

   ```bash
   npm install
   npm run build anime-cloud
   ```

3. In the Paymenter admin panel, open the theme/appearance settings and select **Anime Cloud**.
4. Configure the hero text and colors in the theme settings.
5. Clear cached views/config if needed:

   ```bash
   php artisan optimize:clear
   ```

## Theme files

```text
themes/anime-cloud/
├── theme.php
├── vite.config.js
├── css/
│   └── app.css
├── js/
│   └── app.js
└── views/
    └── home.blade.php
```

## Branding

- Accent: `#4FD2C0`
- Base: deep navy / near-black
- Logo: uses the logo configured in Paymenter through its existing `x-logo` component in the shared navigation.
- Product categories, login, checkout, invoices and customer account routes continue to use Paymenter's existing route and component system.

## Notes

This repository contains theme source files, not a Paymenter installation or a prebuilt `public/anime-cloud` bundle. Build assets on the Paymenter server after installing the theme. No payment gateway, prices, service provisioning, or billing logic is changed by this theme.
