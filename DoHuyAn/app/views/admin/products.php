<?php include 'layout_header.php'; ?>

<style>
.page-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.btn-add-product {
    background: linear-gradient(135deg, #ee4d2d, #ff6533);
    color: #fff; border: none; padding: 10px 22px; border-radius: 6px;
    font-weight: 600; font-size: 0.9rem; cursor: pointer;
    display: flex; align-items: center; gap: 8px;
    text-decoration: none; transition: opacity 0.2s, transform 0.2s;
    box-shadow: 0 2px 8px rgba(238,77,45,.35);
}
.btn-add-product:hover { opacity: .88; transform: translateY(-1px); }

/* SEARCH BAR */
.search-bar { display: flex; gap: 10px; align-items: center; }
.search-bar input {
    padding: 9px 14px; border: 1px solid #ced4da; border-radius: 6px;
    font-size: 0.9rem; width: 260px; outline: none; transition: border-color 0.2s;
}
.search-bar input:focus { border-color: #ee4d2d; }
.search-bar select { padding: 9px 10px; border: 1px solid #ced4da; border-radius: 6px; font-size: 0.9rem; }

/* TABLE */
.product-table { width: 100%; border-collapse: collapse; }
.product-table th {
    background: #f8f9fa; color: #495057; font-weight: 600;
    padding: 12px 15px; text-align: left; border-bottom: 2px solid #dee2e6;
    white-space: nowrap;
}
.product-table td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
.product-table tr:hover td { background: #fafafa; }
.product-img-thumb {
    width: 58px; height: 58px; object-fit: cover; border-radius: 6px;
    border: 1px solid #eee; background: #f9f9f9;
}
.no-img-icon { width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; background: #f0f0f0; border-radius: 6px; color: #ccc; font-size: 1.5rem; }
.product-name-cell { font-weight: 600; color: #333; max-width: 220px; }
.product-name-cell small { display: block; font-weight: 400; color: #888; font-size: 0.78rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px; }
.badge-cat { background: #e3f2fd; color: #1565c0; border-radius: 12px; padding: 2px 10px; font-size: 0.75rem; font-weight: 500; }
.badge-discount { background: #fff3e0; color: #e65100; border-radius: 12px; padding: 2px 10px; font-size: 0.75rem; font-weight: 600; }
.price-cell { color: #ee4d2d; font-weight: 700; white-space: nowrap; }
.actions-cell { display: flex; gap: 6px; flex-wrap: nowrap; }
.btn-sm { padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 4px; text-decoration: none; transition: all 0.2s; white-space: nowrap; }
.btn-edit-sm { background: #fff3ef; color: #ee4d2d; border: 1px solid #ee4d2d; }
.btn-edit-sm:hover { background: #ee4d2d; color: #fff; }
.btn-del-sm { background: #fff0f0; color: #dc3545; border: 1px solid #dc3545; }
.btn-del-sm:hover { background: #dc3545; color: #fff; }

/* PAGINATION */
.pagination { display: flex; gap: 6px; justify-content: center; margin-top: 20px; }
.page-btn { padding: 7px 13px; border: 1px solid #dee2e6; border-radius: 4px; cursor: pointer; font-size: 0.85rem; background: #fff; color: #333; text-decoration: none; }
.page-btn.active { background: #ee4d2d; color: #fff; border-color: #ee4d2d; }
.page-btn:hover:not(.active) { background: #f8f9fa; }

/* MODAL */
.modal-overlay {
    display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55);
    z-index: 1000; align-items: center; justify-content: center;
}
.modal-overlay.show { display: flex; animation: fadeIn 0.2s ease; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.modal-box {
    background: #fff; border-radius: 12px; padding: 30px 35px;
    width: 620px; max-width: 95vw; max-height: 90vh;
    overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    animation: slideUp 0.25s ease;
}
@keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.modal-title { font-size: 1.2rem; font-weight: 700; color: #333; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #ee4d2d; padding-bottom: 12px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
.form-group { margin-bottom: 15px; }
.form-label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.9rem; color: #444; }
.form-input {
    width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px;
    font-size: 0.9rem; font-family: 'Inter', sans-serif; box-sizing: border-box;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-input:focus { border-color: #ee4d2d; box-shadow: 0 0 0 3px rgba(238,77,45,0.12); outline: none; }
.form-textarea { resize: vertical; min-height: 80px; }
.modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
.btn-cancel { background: #fff; border: 1px solid #ced4da; color: #555; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 0.9rem; font-weight: 500; }
.btn-cancel:hover { background: #f8f9fa; }
.btn-submit { background: linear-gradient(135deg, #ee4d2d, #ff6533); color: #fff; border: none; padding: 10px 24px; border-radius: 6px; cursor: pointer; font-size: 0.9rem; font-weight: 600; }
.btn-submit:hover { opacity: 0.88; }
.img-preview { width: 100%; height: 140px; object-fit: contain; border: 1px dashed #ddd; border-radius: 6px; margin-top: 8px; background: #f9f9f9; display: none; }
.img-preview.show { display: block; }

/* ALERT */
.alert { padding: 12px 18px; border-radius: 6px; margin-bottom: 18px; font-size: 0.9rem; display: flex; align-items: center; gap: 10px; }
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-danger  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

/* STAT CARDS */
.stat-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
.stat-card { background: #fff; border-radius: 8px; padding: 18px 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); display: flex; align-items: center; gap: 16px; }
.stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: #fff; flex-shrink: 0; }
.stat-icon.orange { background: linear-gradient(135deg,#ee4d2d,#ff9a72); }
.stat-icon.blue   { background: linear-gradient(135deg,#007bff,#66b2ff); }
.stat-icon.green  { background: linear-gradient(135deg,#28a745,#6fcf97); }
.stat-info p { margin: 0; font-size: 0.8rem; color: #888; }
.stat-info h3 { margin: 4px 0 0; font-size: 1.5rem; font-weight: 700; color: #333; }

/* TABLE EMPTY */
.table-empty { text-align: center; padding: 50px 20px; color: #aaa; }
.table-empty i { font-size: 3rem; margin-bottom: 12px; display: block; }

/* CONFIRM MODAL */
.confirm-overlay {
    display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55);
    z-index: 1100; align-items: center; justify-content: center;
}
.confirm-overlay.show { display: flex; }
.confirm-box { background: #fff; border-radius: 12px; padding: 28px 32px; width: 380px; max-width: 95vw; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.25); animation: slideUp 0.25s ease; }
.confirm-icon { font-size: 3rem; color: #dc3545; margin-bottom: 14px; }
.confirm-title { font-size: 1.1rem; font-weight: 700; color: #333; margin-bottom: 8px; }
.confirm-text { color: #666; font-size: 0.9rem; margin-bottom: 22px; }
.confirm-actions { display: flex; gap: 10px; justify-content: center; }
.btn-confirm-del { background: #dc3545; color: #fff; border: none; padding: 10px 24px; border-radius: 6px; cursor: pointer; font-weight: 600; }
.btn-confirm-del:hover { background: #c82333; }
</style>

<?php
// Flash messages
$flashMsg = '';
if (isset($_SESSION['admin_msg'])) {
    $type = isset($_SESSION['admin_msg_type']) ? $_SESSION['admin_msg_type'] : 'success';
    $flashMsg = "<div class=\"alert alert-{$type}\"><i class=\"fa-solid " . ($type === 'success' ? 'fa-circle-check' : 'fa-circle-xmark') . "\"></i>" . htmlspecialchars($_SESSION['admin_msg']) . "</div>";
    unset($_SESSION['admin_msg'], $_SESSION['admin_msg_type']);
}
?>

<!-- STAT CARDS -->
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa-solid fa-box-open"></i></div>
        <div class="stat-info">
            <p>Tổng sản phẩm</p>
            <h3><?php echo count($products); ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-layer-group"></i></div>
        <div class="stat-info">
            <p>Danh mục</p>
            <h3><?php echo count($categories); ?></h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-tag"></i></div>
        <div class="stat-info">
            <p>Đang giảm giá</p>
            <h3><?php echo count(array_filter((array)$products, fn($p) => (int)$p->discount_percent > 0)); ?></h3>
        </div>
    </div>
</div>

<div class="card">
    <?php echo $flashMsg; ?>

    <div class="page-actions">
        <div style="font-size: 1.1rem; font-weight: 700; color: #333; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-box-open" style="color:#ee4d2d;"></i> Quản Lý Sản Phẩm
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="🔍 Tìm kiếm sản phẩm..." oninput="filterProducts()">
                <select id="filterCat" onchange="filterProducts()">
                    <option value="">-- Tất cả danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn-add-product" onclick="openAddModal()">
                <i class="fa-solid fa-plus"></i> Thêm Sản Phẩm
            </button>
        </div>
    </div>

    <table class="product-table">
        <thead>
            <tr>
                <th style="width: 40px;">#</th>
                <th style="width: 70px;">Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Giảm giá</th>
                <th style="width: 140px;">Thao tác</th>
            </tr>
        </thead>
        <tbody id="productTableBody">
            <?php if (!empty($products)): ?>
                <?php $stt = 1; foreach ($products as $p): ?>
                <tr class="product-row"
                    data-name="<?php echo strtolower(htmlspecialchars($p->name)); ?>"
                    data-cat-id="<?php echo $p->category_id; ?>">
                    <td><?php echo $stt++; ?></td>
                    <td>
                        <?php if (!empty($p->image)): ?>
                            <img src="<?php echo htmlspecialchars($p->image); ?>" class="product-img-thumb" alt="<?php echo htmlspecialchars($p->name); ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="no-img-icon" style="display:none;"><i class="fa-solid fa-image"></i></div>
                        <?php else: ?>
                            <div class="no-img-icon"><i class="fa-solid fa-image"></i></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="product-name-cell">
                            <?php echo htmlspecialchars($p->name); ?>
                            <small><?php echo htmlspecialchars(substr($p->description ?? '', 0, 60)) . (strlen($p->description ?? '') > 60 ? '...' : ''); ?></small>
                        </div>
                    </td>
                    <td>
                        <?php if (!empty($p->category_name)): ?>
                            <span class="badge-cat"><?php echo htmlspecialchars($p->category_name); ?></span>
                        <?php else: ?>
                            <span style="color:#ccc; font-size:0.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="price-cell">₫<?php echo number_format($p->price, 0, ',', '.'); ?></td>
                    <td>
                        <?php if ($p->discount_percent > 0): ?>
                            <span class="badge-discount">-<?php echo $p->discount_percent; ?>%</span>
                        <?php else: ?>
                            <span style="color:#ccc; font-size:0.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <button class="btn-sm btn-edit-sm"
                                onclick="openEditModal(
                                    <?php echo $p->id; ?>,
                                    '<?php echo addslashes(htmlspecialchars($p->name)); ?>',
                                    '<?php echo addslashes(htmlspecialchars($p->description ?? '')); ?>',
                                    <?php echo $p->price; ?>,
                                    <?php echo $p->discount_percent ?? 0; ?>,
                                    '<?php echo $p->category_id ?? ''; ?>',
                                    '<?php echo addslashes($p->image ?? ''); ?>'
                                )">
                                <i class="fa-solid fa-pen"></i> Sửa
                            </button>
                            <button class="btn-sm btn-del-sm" onclick="confirmDelete(<?php echo $p->id; ?>, '<?php echo addslashes(htmlspecialchars($p->name)); ?>')">
                                <i class="fa-solid fa-trash"></i> Xóa
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7"><div class="table-empty"><i class="fa-solid fa-box-open"></i><p>Chưa có sản phẩm nào. Hãy thêm ngay!</p></div></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ============ MODAL THÊM / SỬA SẢN PHẨM ============ -->
<div class="modal-overlay" id="productModal">
    <div class="modal-box">
        <div class="modal-title">
            <i class="fa-solid fa-box-open" style="color:#ee4d2d;"></i>
            <span id="modalTitle">Thêm Sản Phẩm Mới</span>
        </div>
        <form method="POST" id="productForm" action="/DoHuyAn/Admin/saveProduct">
            <input type="hidden" name="id" id="modalProductId">

            <div class="form-row">
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label"><i class="fa-solid fa-tag" style="color:#ee4d2d;"></i> Tên sản phẩm <span style="color:red">*</span></label>
                    <input type="text" name="name" id="modalName" class="form-input" placeholder="Nhập tên sản phẩm..." required>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fa-solid fa-dollar-sign" style="color:#ee4d2d;"></i> Giá (₫) <span style="color:red">*</span></label>
                    <input type="number" name="price" id="modalPrice" class="form-input" placeholder="Ví dụ: 150000" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fa-solid fa-percent" style="color:#ee4d2d;"></i> Giảm giá (%)</label>
                    <input type="number" name="discount_percent" id="modalDiscount" class="form-input" placeholder="0" min="0" max="100" value="0">
                </div>
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label"><i class="fa-solid fa-layer-group" style="color:#ee4d2d;"></i> Danh mục</label>
                    <select name="category_id" id="modalCategory" class="form-input">
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label"><i class="fa-solid fa-image" style="color:#ee4d2d;"></i> Đường dẫn ảnh (URL)</label>
                    <input type="text" name="image" id="modalImage" class="form-input" placeholder="https://... hoặc /uploads/..." oninput="previewImage(this.value)">
                    <img id="imagePreview" class="img-preview" src="" alt="Preview">
                </div>
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label"><i class="fa-solid fa-file-alt" style="color:#ee4d2d;"></i> Mô tả sản phẩm <span style="color:red">*</span></label>
                    <textarea name="description" id="modalDescription" class="form-input form-textarea" placeholder="Nhập mô tả chi tiết..." required></textarea>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()"><i class="fa-solid fa-times"></i> Hủy</button>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-save"></i> Lưu Sản Phẩm</button>
            </div>
        </form>
    </div>
</div>

<!-- ============ CONFIRM DELETE MODAL ============ -->
<div class="confirm-overlay" id="confirmModal">
    <div class="confirm-box">
        <div class="confirm-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div class="confirm-title">Xác nhận xóa sản phẩm?</div>
        <p class="confirm-text">Bạn có chắc muốn xóa <strong id="confirmProductName"></strong>? Hành động này <u>không thể hoàn tác</u>.</p>
        <div class="confirm-actions">
            <button class="btn-cancel" onclick="closeConfirm()"><i class="fa-solid fa-times"></i> Hủy</button>
            <a id="confirmDeleteBtn" href="#" class="btn-confirm-del"><i class="fa-solid fa-trash"></i> Xóa ngay</a>
        </div>
    </div>
</div>

<script>
// =============== SEARCH & FILTER ===============
function filterProducts() {
    const keyword = document.getElementById('searchInput').value.toLowerCase();
    const catId   = document.getElementById('filterCat').value;
    const rows    = document.querySelectorAll('.product-row');
    rows.forEach(row => {
        const name  = row.dataset.name || '';
        const cat   = row.dataset.catId || '';
        const matchK = !keyword || name.includes(keyword);
        const matchC = !catId   || cat === catId;
        row.style.display = (matchK && matchC) ? '' : 'none';
    });
}

// =============== MODAL THÊM ===============
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Thêm Sản Phẩm Mới';
    document.getElementById('productForm').action = '/DoHuyAn/Admin/saveProduct';
    document.getElementById('modalProductId').value = '';
    document.getElementById('modalName').value = '';
    document.getElementById('modalPrice').value = '';
    document.getElementById('modalDiscount').value = '0';
    document.getElementById('modalCategory').value = '';
    document.getElementById('modalImage').value = '';
    document.getElementById('modalDescription').value = '';
    document.getElementById('imagePreview').classList.remove('show');
    document.getElementById('productModal').classList.add('show');
}

// =============== MODAL SỬA ===============
function openEditModal(id, name, desc, price, discount, catId, image) {
    document.getElementById('modalTitle').textContent = 'Chỉnh Sửa Sản Phẩm';
    document.getElementById('productForm').action = '/DoHuyAn/Admin/updateProduct';
    document.getElementById('modalProductId').value = id;
    document.getElementById('modalName').value = name;
    document.getElementById('modalPrice').value = price;
    document.getElementById('modalDiscount').value = discount;
    document.getElementById('modalCategory').value = catId;
    document.getElementById('modalImage').value = image;
    document.getElementById('modalDescription').value = desc;
    previewImage(image);
    document.getElementById('productModal').classList.add('show');
}

function closeModal() {
    document.getElementById('productModal').classList.remove('show');
}

// Click outside modal to close
document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// =============== IMAGE PREVIEW ===============
function previewImage(url) {
    const preview = document.getElementById('imagePreview');
    if (url) {
        preview.src = url;
        preview.classList.add('show');
        preview.onerror = () => { preview.classList.remove('show'); };
    } else {
        preview.classList.remove('show');
    }
}

// =============== CONFIRM DELETE ===============
function confirmDelete(id, name) {
    document.getElementById('confirmProductName').textContent = name;
    document.getElementById('confirmDeleteBtn').href = '/DoHuyAn/Admin/deleteProduct/' + id;
    document.getElementById('confirmModal').classList.add('show');
}

function closeConfirm() {
    document.getElementById('confirmModal').classList.remove('show');
}

document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) closeConfirm();
});

// Auto-dismiss flash message after 4s
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.querySelector('.alert');
    if (alert) setTimeout(() => { alert.style.opacity = '0'; alert.style.transition = '0.5s'; setTimeout(() => alert.remove(), 500); }, 4000);
});
</script>

<?php include 'layout_footer.php'; ?>
