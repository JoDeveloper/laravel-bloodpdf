# Tailwind compiler notices

The browser compiler bundle is from `tailwindcss-in-browser` 0.7.0. It includes Tailwind CSS 4.3.3 and the Tailwind CSS 3.4.19 class-name extractor. The vendored bundle retains the Lightning CSS 1.33.0 transform exports, although this playground calls only Tailwind's compiler and does not load Lightning CSS's WebAssembly file.

- `LICENSE.tailwindcss-in-browser` contains the MIT license for `tailwindcss-in-browser`.
- `LICENSE.tailwindcss` contains the MIT license for Tailwind CSS. It also covers the Tailwind CSS class-name extractor.
- `LICENSE.lightningcss` contains the MPL-2.0 license for Lightning CSS.

Sources: [tailwindcss-in-browser 0.7.0](https://github.com/balintbrews/tailwindcss-in-browser/tree/v0.7.0), [Tailwind CSS 4.3.3](https://github.com/tailwindlabs/tailwindcss/tree/v4.3.3), [Tailwind CSS 3.4.19](https://github.com/tailwindlabs/tailwindcss/tree/v3.4.19), and [Lightning CSS 1.33.0](https://github.com/parcel-bundler/lightningcss/tree/v1.33.0).

The helper consumes literal HTML class attributes and user-defined `@theme` blocks. Preflight is disabled. JavaScript Tailwind plugins, external imports and dynamically assembled class names are not loaded by the playground. The emitted utilities still depend on the CSS features supported by the BloodPDF renderer.
