const form = document.getElementById('faceSwapForm');
const generateBtn = document.getElementById('generateBtn');
const spinner = generateBtn.querySelector('.spinner-border');
const label = generateBtn.querySelector('.btn-label');

document.querySelectorAll('.upload-input').forEach(input => {
  input.addEventListener('change', () => preview(input));
});

document.querySelectorAll('.upload-box').forEach(box => {
  box.addEventListener('dragover', e => { e.preventDefault(); box.classList.add('dragover'); });
  box.addEventListener('dragleave', () => box.classList.remove('dragover'));
  box.addEventListener('drop', e => {
    e.preventDefault(); box.classList.remove('dragover');
    const input = document.getElementById(box.dataset.inputId);
    input.files = e.dataTransfer.files;
    preview(input);
  });
});

function preview(input) {
  const file = input.files[0]; if (!file) return;
  const img = document.getElementById(input.id + 'Preview');
  img.src = URL.createObjectURL(file); img.classList.remove('d-none');
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = new FormData(form);
  generateBtn.disabled = true; spinner.classList.remove('d-none'); label.textContent = 'Generating...';

  try {
    const res = await fetch('/generate', { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const raw = await res.text();
    let json = {};
    try { json = JSON.parse(raw); } catch (e) { throw new Error('Unexpected server response. Please refresh and try again.'); }
    if (!res.ok || !json.status) throw new Error(json.message || Object.values(json.errors || {}).join('\n') || 'Generation failed');

    document.getElementById('resultSection').classList.remove('d-none');
    document.getElementById('originalPreview').src = json.thumbnail_url;
    document.getElementById('portraitPreviewResult').src = json.portrait_url;
    document.getElementById('resultPreview').src = json.image_url;
    document.getElementById('downloadBtn').href = json.download_url;
    Swal.fire('Success', 'Face swap generated successfully.', 'success');
  } catch (err) {
    Swal.fire('Error', err.message, 'error');
  } finally {
    generateBtn.disabled = false; spinner.classList.add('d-none'); label.textContent = 'Generate Face Swap';
  }
});
