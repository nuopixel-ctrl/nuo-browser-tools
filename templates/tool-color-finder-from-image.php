<?php
/**
 * Template Name: Color Finder From Image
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
	.btn-black { background: #000; color: #fff; border: none; }
	.drop-zone {
		border: 2px dashed #6c757d;
		border-radius: 10px;
		padding: 34px;
		text-align:center;
		cursor:pointer;
		transition: background .15s, border-color .15s;
		background: #fff;
	}
	.drop-zone.dragover { background:#e9ecef; border-color:#000; }
	.swatches { display:flex; flex-wrap:wrap; gap:12px; margin-top:12px; }
	.swatch {
		width:180px;
		border-radius:8px;
		overflow:hidden;
		border:1px solid #dee2e6;
		background:#fff;
		box-shadow: 0 1px 0 rgba(0,0,0,0.02);
	}
	.swatch-color { height:80px; display:block; }
	.swatch-meta { padding:8px; font-size:13px; }
	.swatch-meta .name { font-weight:600; }
	.fs-11 { font-size:11px; }
	.copy-btn { font-size:12px; padding:7px 8px; min-height:32px; }
	.controls .form-label small { display:block; color:#56616b; }
	#main-content code { color:#9b245b; }
	pre { background:#fff; border:1px solid #dee2e6; padding:10px; border-radius:6px; overflow:auto; }
	.fs-10{
		font-size: 10px;
		line-height: 12px;
	}
	.converter-card {
		background: #fff;
		border-radius: 12px;
		box-shadow: 0 4px 24px rgba(0, 0, 0, .05);
		padding: 24px;
	}
</style>
<div class="container py-4 converter-card mt-5">
	<h1 class="mb-2">Color Name Finder from Image</h1>
 <p class="lead">Choose an image to extract a palette, see its nearest CSS color names, and copy HEX, RGB or HSL values.</p>
 <p class="text-muted mb-4">The selected image is processed in your browser. Names are approximate matches to our built-in list; the extracted value and the named-color value can differ.</p>
 <p id="toolStatus" class="small" role="status" aria-live="polite">Choose an image or try the sample to begin. No account is required.</p>

	<div id="alertPlaceholder"></div>

	<div class="row g-4">
		<!-- Left: uploader + swatches -->
		<div class="col-lg-8">
			<div id="dropZone" class="drop-zone mb-3">
				<strong>Drag & drop an image here</strong><br>or<br>
				<button type="button" id="chooseImage" class="btn btn-outline-dark mt-2">Choose image</button><button type="button" id="tryExample" class="btn btn-outline-dark mt-2 ms-2">Try a sample palette</button>
				<input id="fileInput" aria-label="Choose an image to find color names" accept="image/*" type="file" hidden>
                <img id="imagePreview" class="img-fluid rounded-2 mt-3" alt="Selected image preview" style="max-height:220px" hidden>
			</div>

			<div class="d-flex gap-2 align-items-start">
				<canvas id="hiddenCanvas" style="display:none;"></canvas>
				<div>
					<div class="swatches" id="swatches"></div>
					<div class="mt-3">
						<small class="text-muted">Tip: Use the buttons below each swatch to copy its value. Use manual HEX input to find nearest color name.</small>
					</div>
				</div>
			</div>
		</div>

		<!-- Right: controls -->
		<div class="col-lg-4">
			<div class="controls bg-light p-4 rounded-3">
				<label for="numColors" class="form-label">Extract colors
					<small>Number of dominant colors to find</small>
				</label>
				<input id="numColors" type="range" min="2" max="12" value="6" class="form-range">
				<div class="d-flex justify-content-between">
					<small class="text-muted">2</small>
					<small id="numColorsLabel" class="text-muted">6</small>
					<small class="text-muted">12</small>
				</div>

				<hr>

				<label for="manualHex" class="form-label mt-2">Manual HEX input</label>
				<div class="input-group mb-2">
					<input id="manualHex" class="form-control" placeholder="#RRGGBB or RRGGBB">
					<button id="findHexBtn" class="btn btn-dark">Find Name</button>
				</div>
				<div id="manualResult" class="mb-3 text-muted fs-11" role="status" aria-live="polite"></div>

				<div class="d-grid gap-2 mb-2">
					<button id="eyeDropBtn" class="btn btn-outline-dark" title="Use native eyedropper (Chrome) if supported">Use EyeDropper</button>
					<button id="exportJson" class="btn btn-black">Export JSON</button>
				</div>

				<hr>

				<p class="form-label mb-2">Export formats</p>
				<div class="mb-2">
					<button id="exportTailwind" class="btn btn-outline-dark btn-sm me-2">CSS variables</button>
					<button id="exportScss" class="btn btn-outline-dark btn-sm me-2">SCSS</button>
				</div>

				<hr>
				<div>
					<small class="text-muted">Powered by canvas sampling and CSS named color matching (client-side). No images are uploaded.</small>
				</div>
			</div>
		</div>
	</div>

	<hr class="my-4">

	<h2 class="h5">Palette export preview</h2>
	<pre id="exportPreview" class="mb-3" tabindex="0" aria-label="Palette export preview; scroll horizontally">No palette yet.</pre>
</div>
<div class="container py-5">
		<div class="row">
			<div class="col-lg-8 offset-lg-2">
				<?php include get_stylesheet_directory().'/small-codes/_color-finder.php';?>
			</div>
		</div>
	</div>
<!-- JSZip -->
<script>
	/*
  Color Name Finder
  - Extract colors from image (canvas sampling + simple bucketing quantization)
  - Find nearest CSS named color (RGB Euclidean)
  - Copy on click, export palette
*/

	/* -------------------- CSS named color list --------------------
   Standard CSS color names and hex values
   (subset includes common names — expand if needed)
*/
	const NAMED_COLORS = {
		"black":"#000000","silver":"#c0c0c0","gray":"#808080","white":"#ffffff","maroon":"#800000",
		"red":"#ff0000","purple":"#800080","fuchsia":"#ff00ff","green":"#008000","lime":"#00ff00",
		"olive":"#808000","yellow":"#ffff00","navy":"#000080","blue":"#0000ff","teal":"#008080",
		"aqua":"#00ffff","orange":"#ffa500","aliceblue":"#f0f8ff","antiquewhite":"#faebd7","aquamarine":"#7fffd4",
		"azure":"#f0ffff","beige":"#f5f5dc","bisque":"#ffe4c4","blanchedalmond":"#ffebcd","blueviolet":"#8a2be2",
		"brown":"#a52a2a","burlywood":"#deb887","cadetblue":"#5f9ea0","chartreuse":"#7fff00","chocolate":"#d2691e",
		"coral":"#ff7f50","cornflowerblue":"#6495ed","crimson":"#dc143c","cyan":"#00ffff","darkblue":"#00008b",
		"darkcyan":"#008b8b","darkgoldenrod":"#b8860b","darkgray":"#a9a9a9","darkgreen":"#006400","darkkhaki":"#bdb76b",
		"darkmagenta":"#8b008b","darkolivegreen":"#556b2f","darkorange":"#ff8c00","darkorchid":"#9932cc","darkred":"#8b0000",
		"darksalmon":"#e9967a","darkseagreen":"#8fbc8f","darkslateblue":"#483d8b","darkslategray":"#2f4f4f","darkturquoise":"#00ced1",
		"darkviolet":"#9400d3","deeppink":"#ff1493","deepskyblue":"#00bfff","dimgray":"#696969","dodgerblue":"#1e90ff",
		"firebrick":"#b22222","floralwhite":"#fffaf0","forestgreen":"#228b22","gainsboro":"#dcdcdc","gold":"#ffd700",
		"goldenrod":"#daa520","greenyellow":"#adff2f","honeydew":"#f0fff0","hotpink":"#ff69b4","indianred":"#cd5c5c",
		"indigo":"#4b0082","ivory":"#fffff0","khaki":"#f0e68c","lavender":"#e6e6fa","lavenderblush":"#fff0f5",
		"lawngreen":"#7cfc00","lemonchiffon":"#fffacd","lightblue":"#add8e6","lightcoral":"#f08080","lightcyan":"#e0ffff",
		"lightgoldenrodyellow":"#fafad2","lightgray":"#d3d3d3","lightgreen":"#90ee90","lightpink":"#ffb6c1","lightsalmon":"#ffa07a",
		"lightseagreen":"#20b2aa","lightskyblue":"#87cefa","lightslategray":"#778899","lightsteelblue":"#b0c4de","lightyellow":"#ffffe0",
		"limegreen":"#32cd32","linen":"#faf0e6","magenta":"#ff00ff","mediumaquamarine":"#66cdaa","mediumblue":"#0000cd",
		"mediumorchid":"#ba55d3","mediumpurple":"#9370db","mediumseagreen":"#3cb371","mediumslateblue":"#7b68ee","mediumspringgreen":"#00fa9a",
		"mediumturquoise":"#48d1cc","mediumvioletred":"#c71585","midnightblue":"#191970","mintcream":"#f5fffa","mistyrose":"#ffe4e1",
		"moccasin":"#ffe4b5","navajowhite":"#ffdead","oldlace":"#fdf5e6","olivedrab":"#6b8e23","orangered":"#ff4500",
		"orchid":"#da70d6","palegoldenrod":"#eee8aa","palegreen":"#98fb98","paleturquoise":"#afeeee","palevioletred":"#db7093",
		"papayawhip":"#ffefd5","peachpuff":"#ffdab9","peru":"#cd853f","pink":"#ffc0cb","plum":"#dda0dd",
		"powderblue":"#b0e0e6","rosybrown":"#bc8f8f","royalblue":"#4169e1","saddlebrown":"#8b4513","salmon":"#fa8072",
		"sandybrown":"#f4a460","seagreen":"#2e8b57","seashell":"#fff5ee","sienna":"#a0522d","skyblue":"#87ceeb",
		"slateblue":"#6a5acd","slategray":"#708090","snow":"#fffafa","springgreen":"#00ff7f","steelblue":"#4682b4",
		"tan":"#d2b48c","thistle":"#d8bfd8","tomato":"#ff6347","turquoise":"#40e0d0","violet":"#ee82ee",
		"wheat":"#f5deb3","whitesmoke":"#f5f5f5","yellowgreen":"#9acd32"
	};

	/* -------------------- Utility functions -------------------- */

	function hexToRgb(hex) {
		hex = hex.replace('#','').trim();
		if(hex.length === 3) hex = hex.split('').map(c=>c+c).join('');
		const int = parseInt(hex,16);
		return { r: (int>>16)&255, g: (int>>8)&255, b: int&255 };
	}
	function rgbToHex(r,g,b){
		return '#'+[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');
	}
	function rgbToHsl(r,g,b){
		r/=255; g/=255; b/=255;
		const max=Math.max(r,g,b), min=Math.min(r,g,b);
		let h=0, s=0, l=(max+min)/2;
		if(max!==min){
			const d=max-min;
			s=l>0.5?d/(2-max-min):d/(max+min);
			switch(max){
				case r: h=(g-b)/d + (g<b?6:0); break;
				case g: h=(b-r)/d + 2; break;
				case b: h=(r-g)/d + 4; break;
			}
			h/=6;
		}
		return { h: Math.round(h*360), s: Math.round(s*100), l: Math.round(l*100) };
	}
	function distanceRGB(a,b){ // simple Euclidean
		const dr=a.r-b.r, dg=a.g-b.g, db=a.b-b.b;
		return Math.sqrt(dr*dr + dg*dg + db*db);
	}

	/* Find nearest named color */
	const NAMED_LIST = Object.entries(NAMED_COLORS).map(([name,hex])=>{
		const c = hexToRgb(hex);
		return {name,hex, r:c.r, g:c.g, b:c.b};
	});
	function findNearestNamedColor(rgb){
		let best = null; let bestD = Infinity;
		for(const n of NAMED_LIST){
			const d = distanceRGB(rgb, n);
			if(d < bestD){ bestD = d; best = n; }
		}
		return best;
	}

	/* -------------------- Quantization (fast bucketing) --------------------
   Strategy:
   - Draw image to canvas (scaled if large)
   - Sample pixels every 'step' to reduce work
   - Bucket colors by reducing bits (>> shift) to create histogram
   - Pick top N buckets and compute average color for each bucket
*/
	function extractPaletteFromCanvas(canvas, count=6, sampleStep=5, bucketShift=3){
		const ctx = canvas.getContext('2d');
		const { width, height } = canvas;
		const data = ctx.getImageData(0,0,width,height).data;
		const hist = new Map();
		for(let y=0; y<height; y+=sampleStep){
			for(let x=0; x<width; x+=sampleStep){
				const i = (y*width + x) * 4;
				const r = data[i], g = data[i+1], b = data[i+2], a = data[i+3];
				if(a < 128) continue; // skip transparent-ish
				const br = r >> bucketShift, bg = g >> bucketShift, bb = b >> bucketShift;
				const key = (br<<16) | (bg<<8) | bb;
				if(!hist.has(key)) hist.set(key, {count:0, rSum:0, gSum:0, bSum:0});
				const rec = hist.get(key);
				rec.count++;
				rec.rSum += r; rec.gSum += g; rec.bSum += b;
			}
		}
		// Sort buckets by count
		const arr = Array.from(hist.entries()).map(([k,v])=>{
			const avgR = Math.round(v.rSum / v.count);
			const avgG = Math.round(v.gSum / v.count);
			const avgB = Math.round(v.bSum / v.count);
			return { key: k, count: v.count, r: avgR, g: avgG, b: avgB };
		});
		arr.sort((a,b)=> b.count - a.count);
		return arr.slice(0, count).map(x => ({ hex: rgbToHex(x.r,x.g,x.b), r:x.r, g:x.g, b:x.b }) );
	}

	/* -------------------- DOM & Event handling -------------------- */
	const dropZone = document.getElementById('dropZone');
	const fileInput = document.getElementById('fileInput');
	const swatchesEl = document.getElementById('swatches');
	const canvas = document.getElementById('hiddenCanvas');
	const numColorsInput = document.getElementById('numColors');
	const numColorsLabel = document.getElementById('numColorsLabel');
	const manualHex = document.getElementById('manualHex');
	const findHexBtn = document.getElementById('findHexBtn');
	const manualResult = document.getElementById('manualResult');
	const alertPlaceholder = document.getElementById('alertPlaceholder');
	const exportPreview = document.getElementById('exportPreview');
	const exportJsonBtn = document.getElementById('exportJson');
	const exportTailwindBtn = document.getElementById('exportTailwind');
	const exportScssBtn = document.getElementById('exportScss');
	const eyeDropBtn = document.getElementById('eyeDropBtn');

	document.getElementById('chooseImage').addEventListener('click',()=>fileInput.click());
 document.getElementById('tryExample').addEventListener('click',()=>{const sample=document.createElement('canvas');sample.width=360;sample.height=120;const context=sample.getContext('2d');['#ff0000','#008080','#4682b4'].forEach((color,i)=>{context.fillStyle=color;context.fillRect(i*120,0,120,120);});const image=new Image();image.onload=()=>processImage(image);image.src=sample.toDataURL('image/png');});
 let currentPalette = []; // array of {hex, r,g,b, name, namedHex}

	/* alerts */
	function showAlert(msg, type='warning'){
		alertPlaceholder.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">${msg}
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`;
	}

	/* handle drag and drop */
	dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
	dropZone.addEventListener('dragleave', e => { e.preventDefault(); dropZone.classList.remove('dragover'); });
	dropZone.addEventListener('drop', e => {
		e.preventDefault(); dropZone.classList.remove('dragover');
		if(e.dataTransfer.files && e.dataTransfer.files.length) handleFiles(e.dataTransfer.files);
	});
	fileInput.addEventListener('change', e => handleFiles(e.target.files));

	function handleFiles(files){
		const file = files[0];
		if(!file) return;
		if(!file.type.startsWith('image/')) { showAlert('Please upload an image file.'); return; }
		const reader = new FileReader();
		reader.onload = ev => {
			const img = new Image();
			img.onload = () => processImage(img);
			img.onerror = () => showAlert('Failed to load image.');
			img.src = ev.target.result;
		};
		reader.readAsDataURL(file);
	}

	/* process image onto canvas and extract palette */
	function processImage(img){
        const preview=document.getElementById('imagePreview');preview.src=img.src;preview.hidden=false;
		// scale down large images for speed
		const maxDim = 1200;
		let w = img.width, h = img.height;
		if(Math.max(w,h) > maxDim){
			const ratio = maxDim / Math.max(w,h);
			w = Math.round(w * ratio);
			h = Math.round(h * ratio);
		}
		canvas.width = w;
		canvas.height = h;
		const ctx = canvas.getContext('2d');
		ctx.clearRect(0,0,w,h);
		ctx.drawImage(img,0,0,w,h);

		const count = parseInt(numColorsInput.value) || 6;
		// sample step depends on image size
		const step = Math.max(1, Math.round(Math.min(w,h) / 150));
		// bucketShift controls quantization coarseness (3 -> 32-level per channel)
		const bucketShift = 3;
		const palette = extractPaletteFromCanvas(canvas, count, step, bucketShift);
		currentPalette = palette.map(c=>{
			const named = findNearestNamedColor({r:c.r, g:c.g, b:c.b});
			return {...c, name: named.name, namedHex: named.hex};
		});
		renderSwatches();
		updateExportPreview();
        document.getElementById('toolStatus').textContent=currentPalette.length ? currentPalette.length+' palette colors extracted. Names are the nearest matches in the built-in list.' : 'No visible colors were found. Try an image with opaque content.';
	}

	/* render swatches */
	function renderSwatches(){
		swatchesEl.innerHTML = '';
		currentPalette.forEach((c, i) => {
			const div = document.createElement('div');
			div.className = 'swatch';
			div.innerHTML = `
<div class="swatch-color" style="background:${c.hex}"></div>
<div class="swatch-meta">
<div class="name">${c.name}</div>
<div class="fs-11">${c.hex} • rgb(${c.r},${c.g},${c.b}) • ${rgbToHsl(c.r,c.g,c.b).h}°,${rgbToHsl(c.r,c.g,c.b).s}%,${rgbToHsl(c.r,c.g,c.b).l}%</div>
<div class="d-flex flex-wrap gap-2 mt-2">
<button class="btn copy-btn btn-outline-dark btn-sm" data-hex="${c.hex}">Copy HEX</button>
<button class="btn copy-btn btn-outline-dark btn-sm" data-rgb="rgb(${c.r},${c.g},${c.b})">Copy RGB</button>
<button class="btn copy-btn btn-outline-dark btn-sm" data-hsl="${(function(){const hsl=rgbToHsl(c.r,c.g,c.b);return `hsl(${hsl.h} ${hsl.s}% ${hsl.l}%)`})()}">Copy HSL</button>
	</div>
<div class="mt-2 fs-11 text-muted">Nearest name: <strong>${c.name}</strong> (${c.namedHex})</div>
	</div>`;
			// click handlers for copy
			div.querySelectorAll('.copy-btn').forEach(btn=>{
				btn.addEventListener('click', async (e)=>{
					const txt = btn.dataset.hex || btn.dataset.rgb || btn.dataset.hsl;
					try {
						await navigator.clipboard.writeText(txt);
						btn.textContent = 'Copied!';
						setTimeout(()=> btn.textContent = btn.dataset.hex ? 'Copy HEX' : btn.dataset.rgb ? 'Copy RGB' : 'Copy HSL', 1000);
					} catch(err) {
						showAlert('Clipboard write failed: ' + err, 'danger');
					}
				});
			});
			swatchesEl.appendChild(div);
		});
	}

	/* update export preview */
	function updateExportPreview(){
		if(!currentPalette.length){ exportPreview.textContent = 'No palette yet.'; return; }
		const arrHex = currentPalette.map(p => p.hex);
		const tailwind = arrHex.map((h,i)=>`--color-${i+1}: ${h};`).join('\n');
		const scss = arrHex.map((h,i)=>`$color-${i+1}: ${h};`).join('\n');
		const json = JSON.stringify({ palette: arrHex }, null, 2);
		exportPreview.textContent = `# JSON\n${json}\n\n# CSS custom properties\n${tailwind}\n\n# SCSS\n${scss}`;
	}

	/* manual input find name */
	findHexBtn.addEventListener('click', ()=>{
		const v = manualHex.value.trim().replace(/^#/, '');
		if(!/^[0-9a-fA-F]{6}$/.test(v) && !/^[0-9a-fA-F]{3}$/.test(v)){
			showAlert('Enter a valid HEX color like #ff00aa or ff00aa', 'warning');
			return;
		}
		const hex = v.length===3 ? v.split('').map(c=>c+c).join('') : v;
		const rgb = hexToRgb(hex);
		const nearest = findNearestNamedColor(rgb);
		const hsl = rgbToHsl(rgb.r,rgb.g,rgb.b);
		manualResult.innerHTML = `<strong>${'#'+hex.toUpperCase()}</strong> — nearest name: <strong>${nearest.name}</strong> (${nearest.hex})<br>
rgb(${rgb.r},${rgb.g},${rgb.b}) • hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;
	});

	/* eye dropper (if available) */
	eyeDropBtn.addEventListener('click', async ()=>{
		if(window.EyeDropper){
			try{
				const eye = new EyeDropper();
				const result = await eye.open();
				const hex = result.sRGBHex;
				manualHex.value = hex;
				findHexBtn.click();
			} catch(err){
				showAlert('EyeDropper failed or was cancelled: ' + err, 'danger');
			}
		} else {
			showAlert('EyeDropper API not supported in this browser.', 'warning');
		}
	});

	/* exports */
	exportJsonBtn.addEventListener('click', ()=>{
		if(!currentPalette.length){ showAlert('No palette to export.'); return; }
		const json = { palette: currentPalette.map(p=>p.hex) };
		const blob = new Blob([JSON.stringify(json, null, 2)], {type:'application/json'});
		const url = URL.createObjectURL(blob);
		const a = document.createElement('a');
		a.href = url; a.download = 'palette.json'; a.click();
		URL.revokeObjectURL(url);
	});
	exportTailwindBtn.addEventListener('click', ()=>{
		if(!currentPalette.length){ showAlert('No palette to export.'); return; }
		const cssVars = currentPalette.map((p,i)=>`--color-${i+1}: ${p.hex};`).join('\n');
		const blob = new Blob([`:root {\n${cssVars}\n}`], {type:'text/css'});
		const url = URL.createObjectURL(blob);
		const a = document.createElement('a');
		a.href = url; a.download = 'palette-tailwind.css'; a.click();
		URL.revokeObjectURL(url);
	});
	exportScssBtn.addEventListener('click', ()=>{
		if(!currentPalette.length){ showAlert('No palette to export.'); return; }
		const scss = currentPalette.map((p,i)=>`$color-${i+1}: ${p.hex};`).join('\n');
		const blob = new Blob([scss], {type:'text/plain'});
		const url = URL.createObjectURL(blob);
		const a = document.createElement('a');
		a.href = url; a.download = 'palette.scss'; a.click();
		URL.revokeObjectURL(url);
	});

	/* update number label */
	numColorsInput.addEventListener('input', ()=> {
		numColorsLabel.textContent = numColorsInput.value;
        if(currentPalette.length){const step=Math.max(1,Math.round(Math.min(canvas.width,canvas.height)/150));currentPalette=extractPaletteFromCanvas(canvas,Number(numColorsInput.value),step,3).map(c=>{const named=findNearestNamedColor(c);return {...c,name:named.name,namedHex:named.hex};});renderSwatches();updateExportPreview();document.getElementById('toolStatus').textContent=currentPalette.length+' palette colors extracted. Names are approximate matches.';}
	});

	/* initial */
	numColorsLabel.textContent = numColorsInput.value;
</script>
<?php get_footer();?>
