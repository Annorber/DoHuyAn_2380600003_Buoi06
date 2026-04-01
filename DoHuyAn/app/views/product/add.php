<?php include 'app/views/shares/header.php'; ?>

<style>
.form-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,.08);
    overflow: hidden;
    max-width: 680px;
    margin: 0 auto;
}
.form-card-header {
    background: linear-gradient(135deg, #ee4d2d, #ff6533);
    color: #fff;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.1rem;
    font-weight: 700;
}
.form-card-body { padding: 28px 24px; }
.form-group { margin-bottom: 20px; }
.form-label {
    display: block;
    font-size: .85rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
}
.form-label span { color: #ee4d2d; }
.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid #e0e0e0;
    border-radius: 4px;
    font-size: .9rem;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    background: #fafafa;
}
.form-control:focus {
    border-color: #ee4d2d;
    box-shadow: 0 0 0 3px rgba(238,77,45,.12);
    background: #fff;
}
.form-control.is-invalid { border-color: #e00; }
.invalid-msg { color: #e00; font-size: .78rem; margin-top: 4px; }

.image-url-preview {
    margin-top: 10px;
    border: 1px dashed #ddd;
    border-radius: 6px;
    padding: 8px;
    background: #f9f9f9;
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 80px;
}
.image-url-preview img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 4px;
    background: #eee;
}
.preview-hint { color: #bbb; font-size: .8rem; }

.error-alert {
    background: #fff0ef;
    border: 1px solid #ffd0ca;
    border-radius: 6px;
    padding: 14px 16px;
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
}
.error-alert i { color: #ee4d2d; margin-top: 1px; }
.error-alert ul { margin: 0; padding-left: 18px; color: #c0392b; font-size: .85rem; }

.form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #f0f0f0; }
.btn-submit {
    background: linear-gradient(135deg, #ee4d2d, #ff6533);
    color: #fff;
    border: none;
    padding: 11px 28px;
    border-radius: 4px;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 7px;
    transition: opacity .2s;
    font-family: 'Inter', sans-serif;
}
.btn-submit:hover { opacity: .88; }
.btn-back {
    background: #fff;
    color: #666;
    border: 1.5px solid #ddd;
    padding: 11px 22px;
    border-radius: 4px;
    font-weight: 600;
    font-size: .9rem;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 7px;
    transition: border-color .2s, color .2s;
    font-family: 'Inter', sans-serif;
}
.btn-back:hover { border-color: #ee4d2d; color: #ee4d2d; }
</style>

<script>
function previewImage(inputId, previewId) {
    const url = document.getElementById(inputId).value.trim();
    const img = document.getElementById(previewId);
    const hint = img.parentElement.querySelector('.preview-hint');
    if (url) {
        img.src = url;
        img.style.display = 'block';
        if (hint) hint.style.display = 'none';
        img.onerror = () => { img.src = ''; img.style.display = 'none'; if(hint) hint.style.display='block'; }
    } else {
        img.style.display = 'none';
        if (hint) hint.style.display = 'block';
    }
}
</script>

<div class="form-card">
    <div class="form-card-header">
        <i class="fa-solid fa-circle-plus"></i> Thêm sản phẩm mới
    </div>
    <div class="form-card-body">
        <?php if (!empty($errors)): ?>
            <div class="error-alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/DoHuyAn/Product/save">
            <div class="form-group">
                <label class="form-label">Tên sản phẩm <span>*</span></label>
                <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                       placeholder="Nhập tên sản phẩm..."
                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                <?php if(isset($errors['name'])): ?>
                    <div class="invalid-msg"><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($errors['name']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Mô tả <span>*</span></label>
                <textarea name="description" class="form-control" rows="4"
                          placeholder="Nhập mô tả sản phẩm..." required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Giá (VNĐ) <span>*</span></label>
                <input type="number" name="price" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                       placeholder="Ví dụ: 150000" min="0"
                       value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
                <?php if(isset($errors['price'])): ?>
                    <div class="invalid-msg"><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($errors['price']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Giảm giá (%)</label>
                <input type="number" name="discount_percent" class="form-control <?php echo isset($errors['discount_percent']) ? 'is-invalid' : ''; ?>"
                       placeholder="Ví dụ: 10" min="0" max="100"
                       value="<?php echo htmlspecialchars($_POST['discount_percent'] ?? '0'); ?>">
                <?php if(isset($errors['discount_percent'])): ?>
                    <div class="invalid-msg"><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($errors['discount_percent']); ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Danh mục <span>*</span></label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category->id; ?>"
                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category->id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">URL Hình ảnh</label>
                <input type="url" name="image" id="imageUrlAdd" class="form-control"
                       placeholder="https://example.com/image.jpg"
                       value="<?php echo htmlspecialchars($_POST['image'] ?? ''); ?>"
                       oninput="previewImage('imageUrlAdd','imgPreviewAdd')">
                <div class="image-url-preview">
                    <?php if (!empty($_POST['image'])): ?>
                        <img id="imgPreviewAdd" src="<?php echo htmlspecialchars($_POST['image']); ?>" alt="preview">
                    <?php else: ?>
                        <img id="imgPreviewAdd" style="display:none" alt="preview">
                        <span class="preview-hint"><i class="fa-regular fa-image" style="margin-right:6px"></i>Dán URL hình ảnh để xem trước</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Lưu sản phẩm</button>
                <a href="/DoHuyAn/Product" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
