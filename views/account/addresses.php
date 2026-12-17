<main class="container account-page">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <a href="index.php?controller=account&action=index" class="breadcrumb-cat-link">Trang tài khoản</a> <span>/</span>
        <span class="breadcrumb-current">Sổ địa chỉ</span>
    </div>

    <div class="account-layout">
        <?php include __DIR__ . '/_sidebar.php'; ?>

        <section class="account-content">
            <h2 class="account-section-title">THÔNG TIN NHẬN HÀNG</h2>
            <button type="button" class="btn-add-address" onclick="openAddModal()">Thêm địa chỉ</button>

            <div class="address-list-wrap">
                <?php if (!empty($addresses)): ?>
                    <?php foreach ($addresses as $addr): ?>
                        <div class="address-card-item">
                            <div class="address-card-info">
                                <p>
                                    <strong>Họ Tên:</strong> <?= htmlspecialchars($addr['receiver_name']) ?>
                                    <?php if ($addr['is_default'] == 1): ?>
                                        <span class="default-addr-badge">Địa chỉ mặc định</span>
                                    <?php endif; ?>
                                </p>
                                <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($addr['address_detail'] . ', ' . $addr['ward'] . ', ' . $addr['province']) ?></p>
                                <p><strong>Điện thoại:</strong> <?= htmlspecialchars($addr['receiver_phone']) ?></p>
                            </div>
                            <div class="address-card-actions">
                                <button type="button" class="btn-edit-addr" 
                                        onclick='openEditModal(<?= json_encode($addr) ?>)'>Chỉnh sửa địa chỉ</button>
                                
                                <!-- Quy tắc: Chỉ hiện nút Xóa nếu KHÔNG phải địa chỉ mặc định -->
                                <?php if ($addr['is_default'] == 0): ?>
                                    <button type="button" class="btn-delete-addr" onclick="openDeleteModal(<?= $addr['id'] ?>)">Xóa</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #64748b; margin-top: 20px; font-style: italic;">Bạn chưa thiết lập địa chỉ nhận hàng nào.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<!-- MODAL THÊM / CHỈNH SỬA ĐỊA CHỈ NHÃN NỔI -->
<div id="addressFormModal" class="custom-modal">
    <div class="custom-modal-box address-modal-box">
        <div class="modal-top-header">
            <h3 id="modalAddressTitle">THÊM ĐỊA CHỈ MỚI</h3>
            <button type="button" class="modal-close-x" onclick="closeAddressModal()">&times;</button>
        </div>

        <form action="index.php?controller=account&action=saveAddress" method="POST" id="addressForm" onsubmit="return validateAddressForm()">
            <input type="hidden" name="address_id" id="modalAddrId" value="0">

            <div class="floating-input-box">
                <label>HỌ TÊN</label>
                <input type="text" name="receiver_name" id="modalReceiverName" placeholder="Nhập họ tên người nhận">
            </div>

            <div class="floating-input-box">
                <label>SỐ ĐIỆN THOẠI</label>
                <input type="text" name="receiver_phone" id="modalReceiverPhone" maxlength="10" placeholder="Nhập số điện thoại (10 số)">
            </div>

            <div class="floating-input-box">
                <label>ĐỊA CHỈ</label>
                <input type="text" name="address_detail" id="modalAddrDetail" placeholder="Số nhà, tên đường...">
            </div>

            <div class="floating-input-box readonly-box">
                <label>QUỐC GIA</label>
                <select disabled>
                    <option selected>Vietnam</option>
                </select>
            </div>

            <div class="floating-row-2col">
                <div class="floating-input-box select-box">
                    <label>TỈNH THÀNH</label>
                    <select name="province" id="modalProvince" onchange="loadWards(this.value)">
                        <option value="" disabled selected hidden style="display:none;">---</option>
                    </select>
                </div>

                <div class="floating-input-box select-box">
                    <label>PHƯỜNG XÃ</label>
                    <select name="ward" id="modalWard">
                        <option value="" disabled selected hidden style="display:none;">---</option>
                    </select>
                </div>
            </div>

            <div id="addrFormError" class="auth-alert-error" style="display: none; margin-top: 10px;"></div>

            <div class="modal-bottom-footer">
                <label class="modal-default-chk" id="defaultChkWrap">
                    <input type="checkbox" name="is_default" id="modalIsDefault" value="1">
                    <span>ĐẶT LÀ ĐỊA CHỈ MẶC ĐỊNH?</span>
                </label>
                <div class="modal-footer-btns">
                    <button type="button" class="btn-modal-cancel" onclick="closeAddressModal()">Hủy</button>
                    <button type="submit" id="modalSubmitBtn" class="btn-modal-submit">Thêm địa chỉ</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL XÁC NHẬN XÓA ĐỊA CHỈ -->
<div id="deleteConfirmModal" class="custom-modal">
    <div class="custom-modal-box confirm-modal-box">
        <div class="confirm-modal-header">IVORY Bookstore</div>
        <div class="confirm-modal-body">Bạn có chắc muốn xóa sổ địa chỉ này không?</div>
        <div class="confirm-modal-footer">
            <a id="confirmDeleteLink" href="#" class="btn-confirm-ok">OK</a>
            <button type="button" class="btn-confirm-cancel" onclick="closeDeleteModal()">Hủy</button>
        </div>
    </div>
</div>

<!-- Nạp danh sách 34 Tỉnh/Thành mới nhất Offline -->
<script src="assets/js/vietnam_addresses.js?v=2"></script>
<script>
const userDefaultName  = "<?= htmlspecialchars($user['last_name'] . ' ' . $user['first_name']) ?>";
const userDefaultPhone = "<?= htmlspecialchars($user['phone']) ?>";
const totalAddresses   = <?= $addressCount ?>;

//Khởi tạo danh sách 34 Tỉnh/Thành.
const provinceSelect = document.getElementById('modalProvince');
const wardSelect     = document.getElementById('modalWard');

Object.keys(vietnamAddresses).forEach(prov => {
    const opt = document.createElement('option');
    opt.value = prov;
    opt.textContent = prov;
    provinceSelect.appendChild(opt);
});

function loadWards(provinceName, selectedWard = '') {
    wardSelect.innerHTML = '<option value="" disabled selected hidden style="display:none;">---</option>';
    if (provinceName && vietnamAddresses[provinceName]) {
        vietnamAddresses[provinceName].forEach(w => {
            const opt = document.createElement('option');
            opt.value = w;
            opt.textContent = w;
            if (w === selectedWard) opt.selected = true;
            wardSelect.appendChild(opt);
        });
    }
}

//Chặn nhập chữ vào SĐT.
document.getElementById('modalReceiverPhone').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});

//Mở Modal Thêm mới.
function openAddModal() {
    document.getElementById('modalAddressTitle').textContent = 'THÊM ĐỊA CHỈ MỚI';
    document.getElementById('modalSubmitBtn').textContent = 'Thêm địa chỉ';
    document.getElementById('modalAddrId').value = 0;

    //Gợi ý sẵn tên & SĐT nếu chưa có địa chỉ nào.
    document.getElementById('modalReceiverName').value  = (totalAddresses === 0) ? userDefaultName : '';
    document.getElementById('modalReceiverPhone').value = (totalAddresses === 0) ? userDefaultPhone : '';
    document.getElementById('modalAddrDetail').value    = '';
    provinceSelect.selectedIndex = 0; //Đưa về "---" lúc mới mở mà không hiện trong list.
    loadWards('');

    const chk = document.getElementById('modalIsDefault');
    chk.checked = (totalAddresses === 0);
    chk.disabled = (totalAddresses === 0);
    document.getElementById('addrFormError').style.display = 'none';

    document.getElementById('addressFormModal').classList.add('show');
}

//Mở Modal Chỉnh sửa.
function openEditModal(addr) {
    document.getElementById('modalAddressTitle').textContent = 'CHỈNH SỬA ĐỊA CHỈ';
    document.getElementById('modalSubmitBtn').textContent = 'Cập nhật';
    document.getElementById('modalAddrId').value = addr.id;

    document.getElementById('modalReceiverName').value  = addr.receiver_name;
    document.getElementById('modalReceiverPhone').value = addr.receiver_phone;
    document.getElementById('modalAddrDetail').value    = addr.address_detail;
    
    provinceSelect.value = addr.province;
    loadWards(addr.province, addr.ward);

    const chk = document.getElementById('modalIsDefault');
    chk.checked = (addr.is_default == 1);
    chk.disabled = (addr.is_default == 1); //Nếu đang mặc định thì không cho bỏ chọn.
    document.getElementById('addrFormError').style.display = 'none';

    document.getElementById('addressFormModal').classList.add('show');
}

function closeAddressModal() {
    document.getElementById('addressFormModal').classList.remove('show');
}

function validateAddressForm() {
    const name = document.getElementById('modalReceiverName').value.trim();
    const phone = document.getElementById('modalReceiverPhone').value.trim();
    const detail = document.getElementById('modalAddrDetail').value.trim();
    const prov = provinceSelect.value;
    const ward = wardSelect.value;
    const errBox = document.getElementById('addrFormError');

    if (!name || !/^0[0-9]{9}$/.test(phone) || !detail || !prov || !ward) {
        errBox.textContent = 'Vui lòng điền đầy đủ Họ tên, SĐT (10 số), Địa chỉ, Tỉnh thành và Phường xã.';
        errBox.style.display = 'block';
        return false;
    }
    //Bật lại checkbox trước khi submit nếu bị disabled.
    document.getElementById('modalIsDefault').disabled = false;
    return true;
}

//Mở Modal Xác nhận Xóa.
function openDeleteModal(addrId) {
    document.getElementById('confirmDeleteLink').href = 'index.php?controller=account&action=deleteAddress&id=' + addrId;
    document.getElementById('deleteConfirmModal').classList.add('show');
}
function closeDeleteModal() {
    document.getElementById('deleteConfirmModal').classList.remove('show');
}

//Tự mở form thêm mới nếu bấm từ link "Thiết lập ngay".
if (window.location.search.includes('open_add=1')) {
    openAddModal();
}
</script>