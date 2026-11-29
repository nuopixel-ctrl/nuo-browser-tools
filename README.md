# Nuo Pixel Browser Tools

Original browser-tool implementations by [Nuo Pixel Solutions](https://www.nuopixel.com/): practical image processing, design inspection, PDF operations, QR generation and frontend learning tools.

This collection contains our WordPress presentation templates and their original client-side application logic. Processing takes place in the browser; PHP supplies the surrounding page, local dependencies and editorial content. These files are **not standalone HTML pages** and are not a complete export of our website.

## Tools

| Tool | Source template | Main purpose |
| --- | --- | --- |
| Color Finder from Image | `templates/tool-color-finder-from-image.php` | Inspect image colors and their names. |
| Target-size Image Compressor | `templates/tool-image-compressor.php` | Adjust browser encoding to work toward a target file size. |
| Batch Image Resizer | `templates/tool-batch-image-resizer.php` | Resize and convert a batch, with archive downloads. |
| JPEG/PNG to WebP | `templates/tool-img-to-webp.php` | Convert supported raster images to WebP. |
| SVG to Image | `templates/tool-svg-to-img.php` | Render supported SVG inputs into raster outputs. |
| PDF Toolkit | `templates/tool-pdf-toolkit.php` | Merge, split, extract and rotate supported PDFs. |
| QR Code Generator | `templates/tool-qr-code-generator.php` | Generate QR codes for supported text payloads. |
| Background Remover | `templates/tool-background-remover.php` | Browser inference through a separately provisioned model and runtime. |
| Logo Geometry Lab | `templates/tool-logo-geometry-lab.php` | Compare visible bounds, construction guides and small-size previews. |
| Website Performance Playground | `templates/tool-website-performance-playground.php` | Explore transfer estimates, layout movement and local image encoding. |
| Accessible UI Patterns / UI Kit | `templates/tool-accessible-ui-pattern-library.php` | Interactive native patterns and an expanded component catalog. |

Explore the hosted tools and their practical guides in our [browser utilities collection](https://www.nuopixel.com/front-end-only-utilities/). The website audit is intentionally excluded because it uses server-side processing.

## Integration requirements

Use an isolated development WordPress installation and child theme. Register the `front_end_utilities` post type if it does not exist, and assign the relevant template to an entry. Template headers declare the intended post type. The three files under `small-codes/` supply editorial material included by the older converter templates; keep that directory beside the template files when integrating them into a theme.

The source expects normal WordPress template APIs, your theme's header/footer, and Bootstrap 5.3-compatible CSS. UI Kit catalog interactions also need the Bootstrap JavaScript bundle. The lab templates expect the small internal URL helper `nuo_content_url()` used by our theme; provide an equivalent helper mapping your own content or replace those calls with your actual internal links. This collection does not include our site-wide theme, database, navigation, service content or deployment configuration.

Some templates embed first-party-hosted vendor scripts using `get_stylesheet_directory()/assets/vendor/...`. Provision those dependencies explicitly; do not assume that copying a PHP template installs them. See [DEPENDENCIES.md](DEPENDENCIES.md) and retain applicable notices. The older SVG and WebP templates reference pinned public CDN assets and should be reviewed or migrated to self-hosted dependencies for your deployment.

## What is original, and what is external

The application interfaces, workflow code and integration templates are our work. WordPress, Bootstrap, PDF libraries, ZIP utilities, QR libraries and inference runtimes are separate third-party projects. Their authorship and licenses do not transfer to us. Vendor JavaScript, WebAssembly binaries, model weights, sample client files and commercial artwork are not bundled in this source collection.

Our standalone [Logo Bounds Inspector](https://github.com/nuopixel-ctrl/logo-bounds-inspector) is a smaller example that runs without WordPress or external libraries.

## Important limits

- Target-size compression attempts to reach a budget at acceptable dimensions and quality; it cannot guarantee every requested byte size.
- SVG import, large images and untrusted documents need explicit resource limits and security review appropriate to the deployment.
- PDF handling is not a promise of support for every encrypted, signed, damaged or interactive PDF. Verify outputs before relying on them.
- A QR code's content and destination remain the publisher's responsibility.
- Background removal needs a compatible model and runtime, with redistribution and commercial-use rights verified separately.
- Performance Playground calculations and displacement demonstrations are educational. They are not Lighthouse results, real-user Core Web Vitals or a scan of an external website.
- UI examples support learning and implementation; they are not a WCAG certification.
- No universal visual-quality score, trademark clearance or manufacturing claim is implied by the geometry guides.

## Working with us

We connect design, application development and production maintenance. For integration or a custom tool, describe your workflow through [Nuo Pixel Solutions](https://www.nuopixel.com/contact/).
