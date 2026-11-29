<?php
/**
 * Template Name: JPEG/PNG to WEBP Tool
 * Template Post Type: front_end_utilities
 * Description: This template is exclusively for the "Front-End Utilities" Custom Post Type (CPT).
 * CPT Slug: front_end_utilities
 *
 * Purpose: Display individual Front-End Only Utilities posts.
 * All tools are front-end/browser-based — no server storage, no database writes.
 * Designed for interactive web tools that run entirely in the client’s browser.
 *
 * Author: Nuo Pixel Solutions
 * Website: https://www.nuopixel.com
 */
?>
<?php get_header();?>
  <style>
	  .fs-10{
		  font-size: 10px;
		  line-height: 12px;
	  }
    .converter-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 24px rgba(0,0,0,.05);
      padding: 24px;
    }

    .drop-zone {
      border: 2px dashed #ced4da;
      border-radius: 10px;
      padding: 40px;
      text-align: center;
      color: #6c757d;
      transition: border-color .2s, background-color .2s;
    }

    .drop-zone.dragover {
      background-color: #f1f3f5;
      border-color: #000;
    }

    .thumbs {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
      gap: 16px;
      margin-top: 20px;
    }

    .thumb {
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 10px;
      text-align: center;
      background: #fff;
    }

    .thumb img {
      max-width: 100%;
      height: 100px;
      object-fit: cover;
      border-radius: 6px;
    }

    .progress {
      height: 6px;
      margin-top: 8px;
    }

    .btn-dark {
      border-radius: 6px;
    }

    .controls label {
      font-weight: 500;
      margin-top: 10px;
    }
	  .img-name{
		  white-space: nowrap;
		  overflow: hidden;
		  text-overflow: ellipsis;
	  }
	  .fs-24{
		  font-size: 24px;
	  }
  </style>

<div class="container mt-5">
  <div id="webpAlert" class="alert alert-warning d-none" role="alert">
    ⚠️ Your browser might not support WebP conversion. For best results, use Chrome, Edge, or Firefox (latest).
  </div>

  <div class="converter-card">
    <h1 class="mb-2">JPG/PNG → WebP Converter – Fast, Secure, Client-Side Image Conversion</h1>
    <p class="text-muted mb-4">Client-side conversion and compression — no uploads. Convert multiple images and download as WebP or a ZIP file.</p>

    <div class="row g-4">
      <!-- Left Column -->
      <div class="col-lg-8">
        <div id="drop" class="drop-zone mb-3">
          <strong>Drag & drop images here</strong><br>
          or<br>
          <label for="filePicker" class="btn btn-outline-dark btn-sm mt-2">Choose Files</label>
          <input id="filePicker" type="file" accept="image/jpeg,image/png,image/webp" multiple hidden>
        </div>

        <div id="thumbs" class="thumbs"></div>

        <div class="d-flex justify-content-between align-items-center mt-3">
          <small class="text-muted">Supported formats: JPG, PNG, WebP.</small>
          <div>
            <button id="convertAll" class="btn btn-dark btn-sm">Convert All → WebP</button>
            <button id="zipAll" class="btn btn-outline-dark btn-sm">Download ZIP</button>
            <button id="clearBtn" class="btn btn-outline-secondary btn-sm">Clear</button>
          </div>
        </div>
      </div>

      <!-- Controls Sidebar -->
      <div class="col-lg-4">
		  <h2 class="fs-24">
			  Advance Settings
		  </h2>
        <div class="controls mt-3 bg-light p-4 rounded-3">
          <label for="quality" class="form-label mt-0">Quality: <span id="qualityLabel">0.7</span></label>
          <input id="quality" type="range" min="0.1" max="1" step="0.05" value="0.7" class="form-range">

          <label for="maxWidth">Max width (px):</label>
          <input id="maxWidth" type="number" min="16" class="form-control" placeholder="leave empty = no resize">

          <label for="maxHeight">Max height (px):</label>
          <input id="maxHeight" type="number" min="16" class="form-control" placeholder="leave empty = no resize">

          <div class="form-check mt-2">
            <input id="preserve" class="form-check-input" type="checkbox" checked>
            <label class="form-check-label mt-0" for="preserve">Preserve aspect ratio</label>
          </div>

          <div class="form-check mt-2">
            <input id="lossless" class="form-check-input" type="checkbox">
            <label class="form-check-label mt-0" for="lossless">Use lossless WebP (if supported)</label>
          </div>

          <div class="mt-3">
            <small class="text-muted d-block">💡 Lower quality → smaller files. WebP supports transparency.</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
	<div class="container py-5">
		<div class="row">
			<div class="col-lg-8 offset-lg-2">
				<?php include_once "small-codes/_img-to-webp-text.php";?>
			</div>
		</div>
	</div>
<!-- JSZip -->
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>

<script>
  const drop = document.getElementById('drop');
  const filePicker = document.getElementById('filePicker');
  const thumbs = document.getElementById('thumbs');
  const quality = document.getElementById('quality');
  const qualityLabel = document.getElementById('qualityLabel');
  const maxWidth = document.getElementById('maxWidth');
  const maxHeight = document.getElementById('maxHeight');
  const preserve = document.getElementById('preserve');
  const lossless = document.getElementById('lossless');
  const convertAll = document.getElementById('convertAll');
  const zipAll = document.getElementById('zipAll');
  const clearBtn = document.getElementById('clearBtn');
  const webpAlert = document.getElementById('webpAlert');

  let files = [];

  quality.addEventListener('input', () => qualityLabel.textContent = quality.value);

  // Drag and drop events
  ['dragenter','dragover'].forEach(e =>
    drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.add('dragover'); })
  );
  ['dragleave','drop'].forEach(e =>
    drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.remove('dragover'); })
  );

  drop.addEventListener('drop', ev => {
    handleFiles(ev.dataTransfer.files);
  });

  filePicker.addEventListener('change', e => handleFiles(e.target.files));
  clearBtn.addEventListener('click', () => { files = []; thumbs.innerHTML = ''; });

  function handleFiles(list) {
    const arr = Array.from(list).filter(f => f.type.startsWith('image/'));
    arr.forEach(f => {
      const id = crypto.randomUUID();
      const record = { id, file: f, convertedBlob: null };
      files.push(record);
      renderThumb(record);
    });
  }

  function renderThumb(rec) {
    const url = URL.createObjectURL(rec.file);
    const div = document.createElement('div');
    div.className = 'thumb';
    div.dataset.id = rec.id;
    div.innerHTML = `
      <img src="${url}" alt="preview">
      <div class="small text-muted mt-1"><div class="img-name">${rec.file.name}</div><small>${formatBytes(rec.file.size)}<small></div>
      <div class="progress"><div class="progress-bar bg-dark" role="progressbar" style="width:0%"></div></div>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-dark btn-sm convertBtn fs-10">Convert</button>
        <a class="btn btn-outline-dark btn-sm downloadLink d-none fs-10" download>Download</a>
      </div>`;
    thumbs.appendChild(div);
    div.querySelector('.convertBtn').addEventListener('click', () => convertSingle(rec, div));
  }

  async function convertSingle(rec, container) {
    const bar = container.querySelector('.progress-bar');
    try {
      updateProgress(bar, 10);
      const blob = await fileToWebP(rec.file);
      rec.convertedBlob = blob;
      updateProgress(bar, 100);

      const dl = container.querySelector('.downloadLink');
      const newName = rec.file.name.replace(/\.[^.]+$/, '') + '.webp';
      dl.href = URL.createObjectURL(blob);
      dl.download = newName;
      dl.classList.remove('d-none');
    } catch (err) {
      alert('Error converting file: ' + err.message);
    } finally {
//       setTimeout(() => updateProgress(bar, 0), 1200);
    }
  }

  convertAll.addEventListener('click', async () => {
    if (!files.length) return alert('No files loaded');
    for (let rec of files) {
      const container = thumbs.querySelector(`[data-id="${rec.id}"]`);
      await convertSingle(rec, container);
    }
  });

  zipAll.addEventListener('click', async () => {
    const zip = new JSZip();
    let any = false;
    for (let rec of files) {
      if (!rec.convertedBlob) {
        try { rec.convertedBlob = await fileToWebP(rec.file); } catch { continue; }
      }
      any = true;
      zip.file(rec.file.name.replace(/\.[^.]+$/, '') + '.webp', rec.convertedBlob);
    }
    if (!any) return alert('No converted files to zip.');
    const blob = await zip.generateAsync({ type: 'blob' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'webp-converted.zip';
    document.body.appendChild(a);
    a.click();
    a.remove();
  });

  async function fileToWebP(file) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => {
        try {
          let w = img.naturalWidth, h = img.naturalHeight;
          const mw = parseInt(maxWidth.value) || null;
          const mh = parseInt(maxHeight.value) || null;
          if (mw || mh) {
            if (preserve.checked) {
              const scale = Math.min(mw ? mw / w : Infinity, mh ? mh / h : Infinity, 1);
              if (scale > 0 && scale < 1) { w = Math.floor(w * scale); h = Math.floor(h * scale); }
            } else { if (mw) w = mw; if (mh) h = mh; }
          }
          const canvas = document.createElement('canvas');
          canvas.width = w; canvas.height = h;
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0, w, h);
          canvas.toBlob(blob => {
            if (!blob) reject(new Error('Conversion failed'));
            else resolve(blob);
          }, 'image/webp', parseFloat(quality.value));
        } catch (e) { reject(e); }
      };
      img.onerror = () => reject(new Error('Failed to load image'));
      img.src = URL.createObjectURL(file);
    });
  }

  function updateProgress(el, val) {
    el.style.width = val + '%';
  }

  function formatBytes(bytes, decimals = 1) {
    if (bytes === 0) return '0 B';
    const k = 1024, dm = decimals < 0 ? 0 : decimals, sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
  }

  // Browser WebP support test
  (function() {
    const img = new Image();
    img.onload = function() {
      if (!(img.width > 0 && img.height > 0)) webpAlert.classList.remove('d-none');
    };
    img.onerror = function() { webpAlert.classList.remove('d-none'); };
    img.src = 'data:image/webp;base64,UklGRiIAAABXRUJQVlA4TAYAAAAvAAAAAAfQ//73v/+BiOh/AAA=';
  })();
</script>
<?php get_footer();?>
