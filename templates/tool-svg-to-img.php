<?php
/**
 * Template Name: SVG to Image Tool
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
.btn-black { background: #000; color: #fff; }
.drop-zone {
  border: 2px dashed #6c757d;
  border-radius: 10px;
  padding: 40px;
  text-align: center;
  cursor: pointer;
  transition: background 0.2s, border-color 0.2s;
}
.drop-zone.dragover { background: #e9ecef; border-color: #000; }
.thumbs { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px; }
.thumb { width: 150px; border: 1px solid #dee2e6; padding: 10px; border-radius: 5px; position: relative; background: #fff; }
.thumb img { max-width: 100%; max-height: 100px; display:block; margin:auto; }
.thumb .img-name { font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.fs-10 { font-size: 10px !important; }
	  .img-name{
		  white-space: nowrap;
		  overflow: hidden;
		  text-overflow: ellipsis;
	  }
	  .converter-card{
		  background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(0, 0, 0, .05);
    padding: 24px;
	  }
  </style>
<div class="container mt-5">
  <div id="alertPlaceholder"></div>

  <div class="converter-card" id="converter-ui">
    <h1 class="mb-2">SVG → PNG/JPG Converter</h1>
    <p class="text-muted mb-4">Convert SVG files to high-quality JPG or PNG images instantly — client-side, private, and fast. Batch conversion + ZIP downloads.</p>

    <div class="row g-4">
      <!-- Left Column -->
      <div class="col-lg-8">
        <div id="drop" class="drop-zone mb-3">
          <strong>Drag & drop SVG files here</strong><br>
          or<br>
          <label for="filePicker" class="btn btn-outline-dark btn-sm mt-2">Choose Files</label>
          <input id="filePicker" type="file" accept=".svg" multiple hidden>
        </div>

        <div id="thumbs" class="thumbs"></div>

        <div class="d-flex justify-content-between align-items-center mt-3">
          <small class="text-muted">Supported format: SVG</small>
          <div>
            <button id="convertAll" class="btn btn-dark btn-sm">Convert All</button>
            <button id="downloadZip" class="btn btn-outline-dark btn-sm">Download ZIP</button>
            <button id="clearBtn" class="btn btn-outline-secondary btn-sm">Clear</button>
          </div>
        </div>
      </div>

      <!-- Right Sidebar -->
      <div class="col-lg-4">
        <h2 class="fs-24">Advanced Settings</h2>
        <div class="controls mt-3 bg-light p-4 rounded-3">
          <label for="resWidth" class="form-label mt-0">Width (px)</label>
          <input id="resWidth" type="number" min="1" class="form-control" placeholder="leave empty = original">

          <label for="resHeight" class="form-label mt-2">Height (px)</label>
          <input id="resHeight" type="number" min="1" class="form-control" placeholder="leave empty = original">

          <label for="outputFormat" class="form-label mt-2">Output Format</label>
          <select id="outputFormat" class="form-select">
            <option value="png">PNG</option>
            <option value="jpg">JPG</option>
          </select>

          <label for="svgColor" class="form-label mt-2">Optional Color Override</label>
          <input type="color" id="svgColor" class="form-control form-control-color" value="#000000" title="Choose color">

          <div class="mt-3">
            <small class="text-muted d-block">💡 Leave width/height empty to keep original size. Color override replaces <code>fill</code> attributes.</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container py-5">
	<div class="row">
		<div class="col-lg-8 offset-lg-2">
			<?php include_once "small-codes/_svg-to-img.php";?>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const dropZone = document.getElementById('drop');
const filePicker = document.getElementById('filePicker');
const thumbs = document.getElementById('thumbs');
const convertAllBtn = document.getElementById('convertAll');
const downloadZipBtn = document.getElementById('downloadZip');
const clearBtn = document.getElementById('clearBtn');
const alertPlaceholder = document.getElementById('alertPlaceholder');

let filesList = [];

function showAlert(message, type='warning') {
  alertPlaceholder.innerHTML = `
    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>`;
}

function formatBytes(bytes) {
  if (bytes === 0) return '0 Bytes';
  const k = 1024, sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes)/Math.log(k));
  return parseFloat((bytes / Math.pow(k,i)).toFixed(2)) + ' ' + sizes[i];
}

// Drag & Drop
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
dropZone.addEventListener('dragleave', e => { e.preventDefault(); dropZone.classList.remove('dragover'); });
dropZone.addEventListener('drop', e => { e.preventDefault(); dropZone.classList.remove('dragover'); handleFiles(e.dataTransfer.files); });
filePicker.addEventListener('change', e => handleFiles(e.target.files));

function handleFiles(files) {
  Array.from(files).forEach(file => {
    if(file.type === 'image/svg+xml') filesList.push(file);
    else showAlert('Only SVG files are supported.');
  });
  updateThumbs();
}

function updateThumbs() {
  thumbs.innerHTML = '';
  filesList.forEach((file, idx) => {
    const reader = new FileReader();
    reader.onload = e => {
      const url = e.target.result;
      const div = document.createElement('div');
      div.classList.add('thumb');
      div.innerHTML = `
        <img src="${url}" alt="preview">
        <div class="small text-muted mt-1">
          <div class="img-name">${file.name}</div>
          <small>${formatBytes(file.size)}</small>
        </div>
        <div class="progress mt-1">
          <div class="progress-bar bg-dark" role="progressbar" style="width:0%"></div>
        </div>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-dark btn-sm convertBtn fs-10">Convert</button>
          <a class="btn btn-outline-dark btn-sm downloadLink d-none fs-10" download>Download</a>
        </div>
      `;
      // Convert button per file
      const convertBtn = div.querySelector('.convertBtn');
      const downloadLink = div.querySelector('.downloadLink');
      const progressBar = div.querySelector('.progress-bar');

      convertBtn.addEventListener('click', async () => {
        progressBar.style.width = '30%';
        try {
          const {blob, name} = await convertSVG(file);
          progressBar.style.width = '100%';
          const url = URL.createObjectURL(blob);
          downloadLink.href = url;
          downloadLink.download = name.replace(/\.svg$/i, '.'+document.getElementById('outputFormat').value);
          downloadLink.classList.remove('d-none');
        } catch(err) { showAlert(err); progressBar.style.width = '0%'; }
      });

      thumbs.appendChild(div);
    };
    reader.readAsDataURL(file);
  });
}

// Convert SVG to PNG/JPG
async function convertSVG(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = e => {
      let svgText = e.target.result;
      const color = document.getElementById('svgColor').value;
      if(color) svgText = svgText.replace(/fill=".*?"/g, `fill="${color}"`);
      const img = new Image();
      const blob = new Blob([svgText], {type:'image/svg+xml'});
      const url = URL.createObjectURL(blob);
      img.onload = () => {
        const width = parseInt(document.getElementById('resWidth').value) || img.width;
        const height = parseInt(document.getElementById('resHeight').value) || img.height;
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img,0,0,width,height);
        canvas.toBlob(b => resolve({blob:b, name:file.name}), 'image/'+document.getElementById('outputFormat').value);
        URL.revokeObjectURL(url);
      };
      img.onerror = () => reject('Failed to load SVG');
      img.src = url;
    };
    reader.onerror = () => reject('Failed to read file');
    reader.readAsText(file);
  });
}

// Convert all
convertAllBtn.addEventListener('click', async () => {
  if (!filesList.length) return showAlert('Please add SVG files first.');
  const outputFormat = document.getElementById('outputFormat').value;

  for (let i = 0; i < filesList.length; i++) {
    const thumbDiv = thumbs.children[i];
    const progressBar = thumbDiv.querySelector('.progress-bar');
    const downloadLink = thumbDiv.querySelector('.downloadLink');

    try {
      progressBar.style.width = '30%';
      const { blob, name } = await convertSVG(filesList[i]);
      progressBar.style.width = '100%';
      const url = URL.createObjectURL(blob);
      downloadLink.href = url;
      downloadLink.download = name.replace(/\.svg$/i, '.' + outputFormat);
      downloadLink.classList.remove('d-none');
    } catch (err) {
      showAlert(err);
      progressBar.style.width = '0%';
    }
  }
});

// Download ZIP
downloadZipBtn.addEventListener('click', async () => {
  if (!filesList.length) return showAlert('Please add SVG files first.');
  const zip = new JSZip();
  const outputFormat = document.getElementById('outputFormat').value;

  const promises = filesList.map(file => convertSVG(file));

  try {
    const results = await Promise.all(promises);
    results.forEach(({ blob, name }) => {
      zip.file(name.replace(/\.svg$/i, '.' + outputFormat), blob);
    });
    const content = await zip.generateAsync({ type: 'blob' });
    saveAs(content, 'converted_images.zip');
  } catch (err) {
    showAlert('Error generating ZIP: ' + err);
  }
});

// Clear all
clearBtn.addEventListener('click', () => { filesList = []; thumbs.innerHTML = ''; });
</script>
<?php get_footer();?>
