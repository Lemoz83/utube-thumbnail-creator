<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Thumbnail Face Swap</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="noise"></div>
<main class="page-wrap container py-4 py-lg-5">
  <section class="hero-shell">
    <header class="topbar d-flex align-items-center justify-content-between">
      <div class="brand"><span class="brand-dot"></span>FaceSwap</div>
      <nav class="topnav d-none d-lg-flex">
        <a href="#">Home</a><a href="#">Features</a><a href="#">Quality</a><a href="#">Pricing</a><a href="#">FAQ</a>
      </nav>
      <button class="btn btn-chip"><i class="bi bi-shield-check"></i> Secure</button>
    </header>

    <div class="hero-content text-center">
      <span class="kicker">Gemini 3 Pro Image Preview</span>
      <h1>One-click <span>Thumbnail Face Swap</span></h1>
      <p>Swap faces with realistic lighting, clean composition retention, and creator-ready sharpness.</p>
    </div>

    <form id="faceSwapForm" class="row g-4 align-items-stretch" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="col-12 col-xl-7">
        <div class="panel p-4 h-100">
          <div class="row g-3 mb-4">
            <div class="col-md-6"><?= view('faceswap/partials/upload_card', ['id'=>'thumbnail','title'=>'Thumbnail','subtitle'=>'Target image']) ?></div>
            <div class="col-md-6"><?= view('faceswap/partials/upload_card', ['id'=>'portrait','title'=>'Portrait','subtitle'=>'Source face']) ?></div>
          </div>
          <label class="form-label muted" for="instructions">Additional Instructions (Optional)</label>
          <textarea class="form-control modern-input" rows="5" id="instructions" name="instructions" placeholder="Keep hairstyle intact, maintain thumbnail lighting, and add realistic skin texture."></textarea>
          <div class="d-flex gap-3 mt-4 flex-wrap">
            <button class="btn btn-primary-modern" id="generateBtn" type="submit">
              <span class="btn-label">Generate Face Swap</span>
              <span class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
            </button>
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('faceSwapForm').reset()">Reset</button>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-5">
        <div class="panel p-4 h-100">
          <h5 class="mb-3">Pipeline</h5>
          <ul class="flow-list">
            <li>Upload thumbnail (10MB max)</li>
            <li>Upload clear single-face portrait</li>
            <li>Generate with prompt-enhanced AI</li>
            <li>Preview and download result</li>
          </ul>
          <div class="meta-line">Protected upload • CSRF enabled • Rate limited</div>
        </div>
      </div>
    </form>

    <section id="resultSection" class="panel p-4 mt-4 d-none">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Preview</h4>
        <a id="downloadBtn" class="btn btn-ghost" href="#" download><i class="bi bi-download me-2"></i>Download Result</a>
      </div>
      <div class="row g-3">
        <div class="col-md-4"><div class="image-tile"><small>Thumbnail</small><img id="originalPreview" class="img-fluid rounded"></div></div>
        <div class="col-md-4"><div class="image-tile"><small>Portrait</small><img id="portraitPreviewResult" class="img-fluid rounded"></div></div>
        <div class="col-md-4"><div class="image-tile"><small>Generated</small><img id="resultPreview" class="img-fluid rounded"></div></div>
      </div>
    </section>
  </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
