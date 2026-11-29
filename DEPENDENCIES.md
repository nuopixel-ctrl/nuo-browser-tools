# Dependency and deployment notes

Dependency binaries are intentionally not included. The versions named in this table describe the supplied integration paths, not a blanket recommendation to deploy an old dependency without reviewing its current security and compatibility status.

| Feature | Expected dependency / path |
| --- | --- |
| Shared layout and component styles | Bootstrap 5.3-compatible CSS in the host theme. |
| UI Kit component behavior and downloadable bundles | `assets/vendor/bootstrap-5.3.3/bootstrap.min.css` and the JavaScript bundle referenced by the template; retain the Bootstrap MIT notice. |
| ZIP downloads | JSZip at `assets/vendor/nuo-tools/jszip.min.js`; retain the project's license. Older converters reference a pinned CDN build. |
| PDF operations | PDF-Lib at `assets/vendor/nuo-tools/pdf-lib.min.js`, plus JSZip for archive output. |
| QR generation | QR Code Styling at `assets/vendor/nuo-tools/qr-code-styling.js`. |
| Background removal | ONNX Runtime Web at the referenced first-party path, its compatible WebAssembly assets, and a separately provisioned supported model. Inspect the model path and tensor preprocessing in the template before choosing weights. |
| Older SVG conversion | The pinned Bootstrap, FileSaver and JSZip dependencies referenced in that template. |

Included files under `notices/` preserve notices from the source project's local vendor inventory. Their inclusion does not imply that all related binaries or models are bundled. Review the actual distribution you deploy and include every required notice; a notice file alone does not establish rights to unrelated model weights.

Serve through HTTPS or a suitable localhost development origin. Background inference can require platform capabilities and compatible runtime hosting headers. Test browser support, memory use, fallback messages and downloads on the devices you intend to support.

No secret configuration, server-side scan service, production access details or automatic deployment workflow is included.
