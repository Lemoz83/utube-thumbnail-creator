<div class="upload-box" data-input-id="<?= esc($id) ?>">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div>
      <label class="form-label fw-semibold mb-0"><?= esc($title) ?></label>
      <div class="small muted"><?= esc($subtitle ?? '') ?></div>
    </div>
    <i class="bi bi-plus-circle"></i>
  </div>
  <input type="file" name="<?= esc($id) ?>" id="<?= esc($id) ?>" accept=".jpg,.jpeg,.png,.webp" class="form-control modern-input upload-input" required>
  <div class="preview-wrap mt-3"><img id="<?= esc($id) ?>Preview" class="img-fluid rounded d-none" /></div>
</div>
