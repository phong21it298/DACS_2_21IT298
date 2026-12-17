</div> <!-- Đóng .admin-content-body -->
        </div> <!-- Đóng .admin-main -->
    </div> <!-- Đóng .admin-wrapper -->

    <!-- MODAL XÁC NHẬN DÙNG CHUNG CHO TOÀN BỘ ADMIN -->
    <div id="adminConfirmModal" class="admin-modal" onclick="if(event.target === this) closeAdminConfirm()">
        <div class="admin-modal-box confirm-modal-box">
            <div class="confirm-modal-header">IVORY Bookstore</div>
            <div class="confirm-modal-body" id="adminConfirmMsg">Bạn có chắc chắn muốn thực hiện thao tác này?</div>
            <div class="confirm-modal-footer">
                <a id="adminConfirmOkBtn" href="#" class="btn-confirm-ok">OK</a>
                <button type="button" class="btn-confirm-cancel" onclick="closeAdminConfirm()">Hủy</button>
            </div>
        </div>
    </div>

    <script>
    function confirmAdminAction(e, message) {
        e.preventDefault(); //Chặn chuyển trang ngay lập tức.
        const targetUrl = e.currentTarget.getAttribute('href');
        document.getElementById('adminConfirmMsg').textContent = message;
        document.getElementById('adminConfirmOkBtn').setAttribute('href', targetUrl);
        document.getElementById('adminConfirmModal').classList.add('show');
        return false;
    }

    function closeAdminConfirm() {
        document.getElementById('adminConfirmModal').classList.remove('show');
    }
    </script>
</body>
</html>