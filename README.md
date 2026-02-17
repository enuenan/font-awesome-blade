# Font Awesome Blade Icons for Laravel

A clean and developer-friendly Laravel package that allows you to use Font Awesome icons as Blade components like this:

```blade
<x-fa icon="user" />
<x-fa icon="github" style="brands" />
<x-fa icon="spinner" spin size="2x" />
```

✅ No manual CDN injection  
✅ No `<x-fa-styles />` required  
✅ Supports styles, modifiers, and automatic asset loading  
✅ Built with OOP + DRY principles  
✅ Structured for future Premium support

---

## ✨ Features

- Use Font Awesome icons directly as Blade components
- Simple syntax: `<x-fa icon="user" />`
- Supports icon styles (`solid`, `regular`, `brands`, etc.)
- Supports modifiers (`spin`, `pulse`, `fw`, `size`, `rotate`, `flip`, etc.)
- Automatically injects required Font Awesome CDN stylesheets
- Loads only the styles you allow in config
- Lightweight and framework-native

---

## 📦 Installation

Install via Composer:

```bash
composer require enuenan/font-awesome-blade
```

---

## ⚙️ Configuration

Publish the user config:

```bash
php artisan vendor:publish --tag="font-awesome-blade-config"
```

This creates:

```
config/font-awesome-blade-user.php
```

---

## 🛠 Configuration Options

Example config file:

```php
<?php

return [

    'default_style' => 'solid',
    'default_family' => 'classic',

    // Control which styles are allowed in your project
    'allowed_styles' => [
        'solid',
        'regular',
        // 'brands'
    ],

    'allowed_families' => [
        'classic',
        'sharp'
    ],

    // Automatically inject required CSS
    'auto_inject' => true,

    // Reserved for Premium features
    'premium' => [
        'enabled' => false,
        'license_key' => env('FA_BLADE_LICENSE_KEY'),
        'allow_pro_styles' => false,
    ],
];
```

### Supported Styles

- `solid`
- `regular`
- `brands`
- `light` _(premium)_
- `thin` _(premium)_
- `duotone` _(premium)_

If a style is not allowed, the icon falls back to the default style.

---

## 🚀 Usage

### Basic Icon

```blade
<x-fa icon="user" />
```

Renders:

```html
<i class="fa-solid fa-user"></i>
```

---

### Regular Style Icon

```blade
<x-fa icon="user" style="regular" />
```

---

### Brand Icons

```blade
<x-fa icon="github" style="brands" />
<x-fa icon="facebook" style="brands" />
```

---

## 🎛 Modifiers

### Spin

```blade
<x-fa icon="spinner" spin />
```

### Pulse

```blade
<x-fa icon="spinner" pulse />
```

### Fixed Width

```blade
<x-fa icon="user" fw />
```

### Sizes

```blade
<x-fa icon="user" size="lg" />
<x-fa icon="user" size="2x" />
<x-fa icon="user" size="5x" />
```

### Rotate

```blade
<x-fa icon="arrow-up" rotate="90" />
<x-fa icon="arrow-up" rotate="180" />
```

### Flip

```blade
<x-fa icon="arrow-right" flip="horizontal" />
<x-fa icon="arrow-right" flip="vertical" />
<x-fa icon="arrow-right" flip="both" />
```

### Extra Animations

```blade
<x-fa icon="heart" beat />
<x-fa icon="circle" fade />
<x-fa icon="bell" shake />
<x-fa icon="basketball" bounce />
```

---

## 🎨 Custom Classes

You can pass additional Tailwind or CSS classes:

```blade
<x-fa icon="user" class="text-xl text-blue-600" />
```

---

## ⚡ Automatic CSS Injection

This package automatically injects required Font Awesome stylesheets into your `<head>`.

You do NOT need to manually include any CDN or component.

Only the styles defined in your `allowed_styles` config will be loaded.

Example:

```php
'allowed_styles' => ['solid', 'regular']
```

This will load:

- fontawesome.css
- solid.css
- regular.css

It will NOT load brands.css.

---

## 🔒 Premium (Coming Soon)

Premium support will include:

- `light`
- `thin`
- `duotone`
- `sharp`
- Advanced smart loader
- License validation

The package is structured to support gated features cleanly.

---

## 🧪 Testing

Run tests:

```bash
composer test
```

or

```bash
vendor/bin/pest
```

---

## 📄 License

MIT License © Enuenan
