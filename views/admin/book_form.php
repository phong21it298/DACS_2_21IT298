<div style="margin-bottom: 18px;">
    <a href="index.php?controller=admin&action=books" class="btn-back-list">
        <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách sách
    </a>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="admin-alert-success"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION['admin_flash']; unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<!-- PHẦN 1: THÔNG TIN CHUNG ĐẦU SÁCH -->
<div class="admin-card" style="margin-bottom: 25px;">
    <div class="admin-card-header">
        <h3><?= $book ? 'Thông tin đầu sách' : 'Thêm sách mới vào cửa hàng' ?></h3>
    </div>

    <form action="index.php?controller=admin&action=bookForm<?= $book ? '&id=' . $book['id'] : '' ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="save_book" value="1">

        <div class="admin-form-grid">
            <div class="af-col-left">
                <div class="af-group">
                    <label>Tên sách <span style="color:#dc2626;">*</span></label>
                    <input type="text" name="title" required value="<?= htmlspecialchars($book['title'] ?? '') ?>" placeholder="VD: Thiên Quan Tứ Phúc - 1">
                </div>

                <div class="af-row-2">
                    <div class="af-group">
                        <label>Tác giả <span style="color:#dc2626;">*</span></label>
                        <input type="text" name="author_name" list="authorsSuggest" required 
                               value="<?= htmlspecialchars($book['author_name'] ?? '') ?>" 
                               placeholder="Nhập tên tác giả mới hoặc chọn gợi ý...">
                        <datalist id="authorsSuggest">
                            <?php foreach ($authors as $au): ?>
                                <option value="<?= htmlspecialchars($au['name']) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="af-group">
                        <label>Nhà xuất bản <span style="color:#dc2626;">*</span></label>
                        <input type="text" name="publisher_name" list="publishersSuggest" required 
                               value="<?= htmlspecialchars($book['publisher_name'] ?? '') ?>" 
                               placeholder="Nhập tên NXB mới hoặc chọn gợi ý...">
                        <datalist id="publishersSuggest">
                            <?php foreach ($publishers as $pu): ?>
                                <option value="<?= htmlspecialchars($pu['name']) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                </div>

                <div class="af-row-3">
                    <div class="af-group">
                        <label>Năm xuất bản</label>
                        <input type="number" name="publication_year" value="<?= htmlspecialchars($book['publication_year'] ?? date('Y')) ?>">
                    </div>
                    <div class="af-group">
                        <label>Kích thước</label>
                        <input type="text" name="dimensions" value="<?= htmlspecialchars($book['dimensions'] ?? '13 x 18 cm') ?>">
                    </div>
                    <div class="af-group">
                        <label>Hình thức</label>
                        <input type="text" name="cover_type" value="<?= htmlspecialchars($book['cover_type'] ?? 'Bìa mềm') ?>">
                    </div>
                </div>

                <div class="af-group">
                    <label>Nội dung giới thiệu sách</label>
                    <textarea name="description" rows="5" placeholder="Tóm tắt nội dung sách..."><?= htmlspecialchars($book['description'] ?? '') ?></textarea>
                </div>

                <!-- Tick chọn nhiều Thể loại -->
                <div class="af-group">
                    <label>Thể loại (Có thể chọn nhiều)</label>
                    <div class="checkbox-pill-grid">
                        <?php $selCats = $book['category_ids'] ?? []; ?>
                        <?php foreach ($categories as $c): ?>
                            <label class="chk-pill">
                                <input type="checkbox" name="category_ids[]" value="<?= $c['id'] ?>" <?= in_array($c['id'], $selCats) ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($c['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tick chọn nhiều Tags -->
                <div class="af-group">
                    <label>Tags (Thẻ gắn kèm)</label>
                    <div class="checkbox-pill-grid">
                        <?php $selTags = $book['tag_ids'] ?? []; ?>
                        <?php foreach ($tags as $t): ?>
                            <label class="chk-pill">
                                <input type="checkbox" name="tag_ids[]" value="<?= $t['id'] ?>" <?= in_array($t['id'], $selTags) ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($t['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Cột phải: Upload ảnh bìa & Trạng thái hiển thị -->
            <div class="af-col-right">
                <div class="af-group">
                    <label>Ảnh bìa chính (Lưu vào assets/images/books/)</label>
                    <div class="cover-preview-box">
                        <img id="coverPreview" src="<?= !empty($book['cover_image']) ? htmlspecialchars($book['cover_image']) : 'https://placehold.co/180x250?text=Chưa+có+ảnh' ?>" alt="Preview">
                    </div>
                    <input type="file" name="cover_image" accept="image/*" onchange="previewImg(this, 'coverPreview')" style="margin-top: 10px;">
                </div>

                <div class="af-group" style="background: #f8fafc; padding: 15px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <label style="margin-bottom: 10px;">Hiển thị Trang chủ</label>
                    <label class="toggle-chk-row">
                        <input type="checkbox" name="is_new" value="1" <?= (!isset($book) || $book['is_new'] == 1) ? 'checked' : '' ?>>
                        <span>Đánh dấu <strong>Sách Mới</strong></span>
                    </label>
                    <label class="toggle-chk-row">
                        <input type="checkbox" name="is_featured" value="1" <?= (isset($book) && $book['is_featured'] == 1) ? 'checked' : '' ?>>
                        <span>Đánh dấu <strong>Sách Nổi Bật</strong></span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Nếu là THÊM MỚI SÁCH -> Nhập luôn thông tin Phiên bản đầu tiên -->
        <?php if (!$book): ?>
            <div class="first-edition-box">
                <h4 style="color:#008744; margin-bottom:12px;"><i class="fa-solid fa-layer-group"></i> Thông tin phiên bản đầu tiên (Để bán ngay)</h4>
                <div class="af-row-3">
                    <div class="af-group">
                        <label>Tên phiên bản</label>
                        <input type="text" name="first_edition_name" value="Bản Thường" required>
                    </div>
                    <div class="af-group">
                        <label>Mã SKU</label>
                        <input type="text" name="first_sku" placeholder="VD: 89352507...">
                    </div>
                    <div class="af-group">
                        <label>Trạng thái</label>
                        <select name="first_status">
                            <option value="in_stock">Còn hàng</option>
                            <option value="pre_order">Đặt trước (Pre-order)</option>
                            <option value="out_of_stock">Hết hàng</option>
                        </select>
                    </div>
                </div>
                <div class="af-row-3">
                    <div class="af-group">
                        <label>Giá bìa (VNĐ)</label>
                        <input type="number" name="first_original_price" value="65000" required>
                    </div>
                    <div class="af-group">
                        <label>Giá bán (VNĐ)</label>
                        <input type="number" name="first_sale_price" value="58500" required>
                    </div>
                    <div class="af-group">
                        <label>Số lượng tồn kho</label>
                        <input type="number" name="first_stock_quantity" value="50" required>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn-update-order"><i class="fa-solid fa-floppy-disk"></i> <?= $book ? 'Lưu thay đổi sách' : 'Thêm sách mới' ?></button>
        </div>
    </form>
</div>

<!-- PHẦN 2: QUẢN LÝ CÁC PHIÊN BẢN SÁCH (HIỆN KHI ĐANG SỬA SÁCH) -->
<?php if ($book): ?>
    <div class="admin-card" id="editionsSection">
        <div class="admin-card-header">
            <h3><i class="fa-solid fa-layer-group" style="color:#008744;"></i> Quản lý Phiên bản sách (Bản Thường, Đặc Biệt, Giới Hạn)</h3>
        </div>

        <table class="admin-table" style="margin-bottom: 25px;">
            <thead>
                <tr>
                    <th>Ảnh riêng</th>
                    <th>Tên phiên bản</th>
                    <th>Mã SKU</th>
                    <th>Giá bìa</th>
                    <th>Giá bán</th>
                    <th>Kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($book['editions'] as $ed): ?>
                    <tr>
                        <td>
                            <?php if (!empty($ed['image_url'])): ?>
                                <img src="<?= htmlspecialchars($ed['image_url']) ?>" style="width:40px; height:55px; object-fit:contain; border:1px solid #e2e8f0;">
                            <?php else: ?>
                                <small style="color:#94a3b8;">Dùng ảnh chính</small>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($ed['edition_name']) ?></strong></td>
                        <td><?= htmlspecialchars($ed['sku'] ?? '---') ?></td>
                        <td><?= number_format($ed['original_price'], 0, ',', '.') ?>đ</td>
                        <td style="color:#008744; font-weight:700;"><?= number_format($ed['sale_price'], 0, ',', '.') ?>đ</td>
                        <td><strong><?= $ed['stock_quantity'] ?></strong></td>
                        <td><?= $ed['status'] ?></td>
                        <td>
                            <button type="button" class="btn-table-action" onclick='fillEditionForm(<?= json_encode($ed) ?>)'>Sửa</button>
                            <?php if (count($book['editions']) > 1): ?>
                                <a href="index.php?controller=admin&action=deleteEdition&ed_id=<?= $ed['id'] ?>&book_id=<?= $book['id'] ?>" class="btn-table-danger" onclick="return confirmAdminAction(event, 'Bạn có chắc muốn xóa phiên bản này không?')">Xóa</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Form Thêm / Sửa Phiên bản -->
        <div class="edition-subform-box">
            <h4 id="edFormHeading" style="margin-bottom: 15px; color: #008744;">+ Thêm phiên bản mới cho sách này</h4>
            <form action="index.php?controller=admin&action=bookForm&id=<?= $book['id'] ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="save_edition" value="1">
                <input type="hidden" name="edition_id" id="edIdInput" value="0">

                <div class="af-row-3">
                    <div class="af-group">
                        <label>Tên phiên bản *</label>
                        <input type="text" name="edition_name" id="edNameInput" placeholder="VD: Bản Đặc Biệt" required>
                    </div>
                    <div class="af-group">
                        <label>Mã SKU</label>
                        <input type="text" name="sku" id="edSkuInput" placeholder="Mã vạch riêng">
                    </div>
                    <div class="af-group">
                        <label>Trạng thái</label>
                        <select name="status" id="edStatusInput">
                            <option value="in_stock">Còn hàng</option>
                            <option value="out_of_stock">Hết hàng</option>
                            <option value="pre_order">Đặt trước (Pre-order)</option>
                        </select>
                    </div>
                </div>
                <div class="af-row-3">
                    <div class="af-group">
                        <label>Giá bìa (VNĐ) *</label>
                        <input type="number" name="original_price" id="edOrigInput" required>
                    </div>
                    <div class="af-group">
                        <label>Giá bán (VNĐ) *</label>
                        <input type="number" name="sale_price" id="edSaleInput" required>
                    </div>
                    <div class="af-group">
                        <label>Số lượng tồn kho *</label>
                        <input type="number" name="stock_quantity" id="edStockInput" required>
                    </div>
                </div>
                <div class="af-group">
                    <label>Ảnh chụp riêng cho phiên bản này (Không bắt buộc)</label>
                    <input type="file" name="edition_image" accept="image/*">
                </div>

                <div style="display:flex; gap:10px; margin-top:10px;">
                    <button type="submit" class="btn-update-order" id="edSubmitBtn">Thêm phiên bản</button>
                    <button type="button" class="btn-table-action" id="edResetBtn" style="display:none;" onclick="resetEditionForm()">Hủy sửa (Thêm mới)</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<script>
function previewImg(input, imgId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById(imgId).src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

function fillEditionForm(ed) {
    document.getElementById('edFormHeading').textContent = 'Đang chỉnh sửa: ' + ed.edition_name;
    document.getElementById('edIdInput').value     = ed.id;
    document.getElementById('edNameInput').value   = ed.edition_name;
    document.getElementById('edSkuInput').value    = ed.sku || '';
    document.getElementById('edStatusInput').value = ed.status;
    document.getElementById('edOrigInput').value   = ed.original_price;
    document.getElementById('edSaleInput').value   = ed.sale_price;
    document.getElementById('edStockInput').value  = ed.stock_quantity;
    document.getElementById('edSubmitBtn').textContent = 'Cập nhật phiên bản';
    document.getElementById('edResetBtn').style.display = 'inline-block';
    document.getElementById('edNameInput').focus();
}

function resetEditionForm() {
    document.getElementById('edFormHeading').textContent = '+ Thêm phiên bản mới cho sách này';
    document.getElementById('edIdInput').value = 0;
    document.getElementById('edNameInput').value = '';
    document.getElementById('edSkuInput').value = '';
    document.getElementById('edOrigInput').value = '';
    document.getElementById('edSaleInput').value = '';
    document.getElementById('edStockInput').value = '';
    document.getElementById('edSubmitBtn').textContent = 'Thêm phiên bản';
    document.getElementById('edResetBtn').style.display = 'none';
}
</script>