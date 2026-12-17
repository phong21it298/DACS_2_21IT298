<main class="container static-info-page">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> <span>/</span>
        <span class="breadcrumb-current"><?= htmlspecialchars($pageTitle) ?></span>
    </div>

    <div class="about-wrapper">
        <h1 class="about-main-title"><?= htmlspecialchars($pageTitle) ?></h1>

        <?php if ($page === 'privacy'): ?>
            <!-- 1. CHÍNH SÁCH BẢO MẬT -->
            <section class="about-section-block" style="border-bottom: none;">
                <h3 class="about-sub-heading">1. Mục đích và phạm vi thu thập thông tin</h3>
                <p class="about-paragraph">
                    Bảo mật thông tin khách hàng là một trong những ưu tiên hàng đầu nhằm tạo điều kiện mua sắm tốt nhất cho quý khách tại <strong>IVORY Bookstore</strong>. Chúng tôi cam kết việc thu thập và sử dụng thông tin cá nhân của quý khách chỉ nhằm nâng cao chất lượng dịch vụ và hỗ trợ xử lý đơn hàng với các mục đích sau:
                </p>
                <ul class="about-bullet-list">
                    <li>Số điện thoại và địa chỉ Email được sử dụng để xác nhận đơn hàng, hỗ trợ tra cứu vận đơn và giải đáp thắc mắc khách hàng.</li>
                    <li>Địa chỉ nhận hàng (từ Sổ địa chỉ) được sử dụng để IVORY Bookstore thực hiện giao các đơn hàng quý khách đã đặt trên website.</li>
                    <li>Phục vụ công tác chăm sóc khách hàng, đánh giá chất lượng dịch vụ và giải quyết các vấn đề phát sinh khi có tranh chấp.</li>
                </ul>

                <h3 class="about-sub-heading">2. Phạm vi sử dụng thông tin</h3>
                <p class="about-paragraph">
                    Các thông tin về tên người nhận, số điện thoại và địa chỉ nhận hàng sẽ được cung cấp cho đối tác vận chuyển (SPX Express) nhằm thực hiện giao nhận sách tận nơi. Mọi thông tin tài khoản khác chỉ được lưu trữ và sử dụng nội bộ tại hệ thống IVORY Bookstore.
                </p>

                <h3 class="about-sub-heading">3. Thời gian lưu trữ thông tin</h3>
                <p class="about-paragraph">
                    Thông tin tài khoản của khách hàng sẽ được lưu trữ an toàn (mật khẩu được mã hóa một chiều) cho đến khi có yêu cầu khóa hoặc hủy bỏ tài khoản từ phía khách hàng.
                </p>

                <h3 class="about-sub-heading">4. Đơn vị thu thập và quản lý thông tin cá nhân</h3>
                <p class="about-paragraph">
                    <strong>NHÀ SÁCH TRỰC TUYẾN IVORY BOOKSTORE</strong><br>
                    Địa chỉ: Số xxx đường xxx, phường xxx, thành phố Đà Nẵng
                </p>

                <h3 class="about-sub-heading">5. Phương tiện để người dùng tiếp cận và chỉnh sửa dữ liệu</h3>
                <p class="about-paragraph">
                    Bất cứ thời điểm nào, quý khách đều có thể đăng nhập vào mục <strong>Trang tài khoản</strong> (Sổ địa chỉ, Đổi mật khẩu, Danh sách yêu thích) để tự xem, cập nhật hoặc xóa bỏ các dữ liệu cá nhân của mình.
                </p>

                <h3 class="about-sub-heading">6. Cam kết bảo vệ thông tin khách hàng</h3>
                <p class="about-paragraph">
                    IVORY Bookstore cam kết không bán, trao đổi hoặc chia sẻ thông tin cá nhân của quý khách cho bất kỳ bên thứ ba nào vì mục đích thương mại. Chúng tôi không lưu lại mật khẩu gốc hay thông tin tài khoản ngân hàng, thẻ tín dụng của quý khách.
                </p>

                <h3 class="about-sub-heading">7. Trách nhiệm của khách hàng</h3>
                <p class="about-paragraph">
                    Quý khách vui lòng bảo mật thông tin đăng nhập, không chia sẻ mật khẩu cho người khác. Khi sử dụng máy tính công cộng, vui lòng bấm <strong>Đăng xuất</strong> sau khi kết thúc phiên mua sắm.
                </p>
                <p class="about-paragraph">
                    Mọi thắc mắc về Chính sách bảo mật, vui lòng liên hệ:<br>
                    • Fanpage: <a href="#" style="color:#008744; font-weight:600;">Facebook IVORY Bookstore (xxx)</a><br>
                    • Email: <strong>ivory@gmail.com.vn</strong><br>
                    • Hotline: <strong>03 xxxx xxxx</strong>
                </p>
            </section>

        <?php elseif ($page === 'payment'): ?>
            <!-- 2. CHÍNH SÁCH THANH TOÁN -->
            <section class="about-section-block" style="border-bottom: none;">
                <h3 class="about-sub-heading">1. Thanh toán bằng tiền mặt khi nhận hàng (COD)</h3>
                <p class="about-paragraph">
                    Sau khi đặt hàng thành công bằng hình thức Thu hộ (COD), quý khách có thể theo dõi mã đơn hàng (VD: <code>#SPxxxxxx</code>) trực tiếp trong mục <strong>Đơn hàng của bạn</strong> hoặc trang <strong>Kiểm tra đơn hàng</strong>.
                </p>
                <p class="about-paragraph">
                    Quý khách vui lòng cung cấp chính xác họ tên người nhận, địa chỉ chi tiết và số điện thoại liên hệ. Đối với một số đơn hàng giá trị lớn hoặc địa chỉ giao hàng đặc biệt, nhân viên IVORY Bookstore có thể liên hệ xác nhận lại với quý khách trước khi bàn giao cho đơn vị vận chuyển.
                </p>

                <h3 class="about-sub-heading">2. Thanh toán trực tuyến qua mã VietQR</h3>
                <p class="about-paragraph">
                    Quý khách có thể lựa chọn thanh toán chuyển khoản nhanh chóng thông qua mã <strong>VietQR</strong> hiển thị ngay sau khi bấm Đặt hàng:
                </p>
                <p class="about-paragraph" style="color: #b91c1c; font-weight: 600;">
                    Lưu ý: Hệ thống VietQR có thời gian chờ giao dịch trong vòng 08 phút. Nếu quá thời gian trên hoặc quý khách bấm hủy giao dịch, đơn hàng sẽ chuyển sang trạng thái chưa thanh toán; quý khách hoàn toàn có thể bấm nút "Thanh toán lại đơn hàng" để chọn lại VietQR hoặc đổi sang phương thức COD.
                </p>

                <h3 class="about-sub-heading">Thông tin tài khoản nhận chuyển khoản:</h3>
                <div class="policy-bank-box">
                    <p><strong>NHÀ SÁCH TRỰC TUYẾN IVORY BOOKSTORE</strong></p>
                    <p>Số tài khoản: <strong>xxxxxxxxxx</strong></p>
                    <p>Ngân hàng: <strong>Ngân hàng xxxx (Chi nhánh Đà Nẵng)</strong></p>
                    <p>Nội dung chuyển khoản: <code>Thanh toan don hang #Mã_Đơn_Hàng</code></p>
                </div>
                <p class="about-paragraph" style="margin-top: 16px;">
                    Nếu cần hỗ trợ về thanh toán, vui lòng liên hệ qua email <strong>ivory@gmail.com.vn</strong> hoặc nhắn tin qua Fanpage <strong>Facebook IVORY Bookstore (xxx)</strong> để được tư vấn nhanh nhất.
                </p>
            </section>

        <?php elseif ($page === 'shipping'): ?>
            <!-- 3. CHÍNH SÁCH VẬN CHUYỂN -->
            <section class="about-section-block" style="border-bottom: none;">
                <p class="about-paragraph">
                    Chào mừng Quý khách đến với website <strong>IVORY Bookstore</strong>. Toàn bộ đơn hàng của chúng tôi được đóng gói cẩn thận (bọc chống sốc bảo vệ góc sách) từ kho hàng tại <strong>TP. Đà Nẵng</strong> và giao qua đối tác vận chuyển <strong>SPX Express (SPX - Chuẩn)</strong>.
                </p>

                <h3 class="about-sub-heading">1. Thời gian giao hàng dự kiến</h3>
                <ul class="about-bullet-list">
                    <li><strong>Đối với sách có sẵn:</strong> Thời gian giao hàng từ <strong>2 đến 5 ngày</strong> (nội thành Đà Nẵng từ 1–2 ngày; các tỉnh thành khác từ 3–5 ngày) tùy theo khu vực nhận hàng.</li>
                    <li><strong>Đối với sách đặt trước (Pre-order):</strong> Thời gian giao hàng sẽ được tính từ ngày sách chính thức phát hành tại Nhà xuất bản.</li>
                </ul>

                <h3 class="about-sub-heading">2. Biểu phí vận chuyển SPX Express (Từ kho Đà Nẵng)</h3>
                <p class="about-paragraph">
                    Phí vận chuyển được hệ thống tính tự động ngay tại bước Thanh toán dựa trên Tỉnh/Thành nhận hàng của quý khách:
                </p>
                <ul class="about-bullet-list">
                    <li><strong>Khu vực nội thành TP. Đà Nẵng:</strong> <strong>13.000đ</strong> / đơn hàng.</li>
                    <li><strong>Khu vực Miền Trung lân cận</strong> (TP. Huế, Quảng Trị, Quảng Ngãi, Gia Lai, Khánh Hòa): <strong>22.000đ</strong> / đơn hàng.</li>
                    <li><strong>Khu vực Hà Nội, TP. Hồ Chí Minh và các tỉnh thành khác:</strong> <strong>32.000đ</strong> / đơn hàng.</li>
                </ul>
                <p class="about-paragraph" style="margin-top: 12px;">
                    <em>Mẹo nhỏ:</em> Quý khách có thể sử dụng mã giảm giá <code>FREESHIP</code> (áp dụng cho đơn hàng từ 200.000đ trở lên) tại bước Thanh toán để được miễn phí vận chuyển 100%!
                </p>

                <h3 class="about-sub-heading">3. Theo dõi hành trình đơn hàng</h3>
                <p class="about-paragraph">
                    Quý khách có thể theo dõi trạng thái xử lý và <strong>Mã vận đơn (SPXVN...)</strong> bất cứ lúc nào tại mục <strong>Kiểm tra đơn hàng</strong> trên thanh menu hoặc trong phần <strong>Đơn hàng của bạn</strong>. Cần hỗ trợ gấp vui lòng gọi Hotline: <strong>03 xxxx xxxx</strong>.
                </p>
            </section>

        <?php elseif ($page === 'return'): ?>
            <!-- 4. CHÍNH SÁCH ĐỔI TRẢ -->
            <section class="about-section-block" style="border-bottom: none;">
                <p class="about-paragraph">
                    Để việc mua sắm tại <strong>IVORY Bookstore</strong> luôn an tâm, quý khách vui lòng kiểm tra gói hàng khi nhận sản phẩm bao gồm: Số lượng sách, đúng tên/phiên bản sách (Thường/Đặc biệt/Giới hạn) và tình trạng nguyên vẹn bên ngoài.
                </p>

                <h3 class="about-sub-heading">1. Các trường hợp được đổi sản phẩm</h3>
                <ul class="about-bullet-list">
                    <li><strong>Giao nhầm sản phẩm / thiếu quà tặng kèm:</strong> Đổi bổ sung miễn phí trong vòng <strong>7 ngày</strong> kể từ khi nhận hàng thành công.</li>
                    <li><strong>Sản phẩm lỗi kỹ thuật từ Nhà xuất bản:</strong> Sách bị thiếu trang, rách trang, mờ chữ, in ngược hoặc bung gáy: Đổi mới 100% trong vòng <strong>7 ngày</strong>.</li>
                    <li><strong>Hư hỏng do quá trình vận chuyển:</strong> Sách bị ướt, rách nát hoặc móp méo nặng ảnh hưởng đến chất lượng (>30%). Quý khách có thể từ chối nhận ngay với shipper hoặc quay video mở gói hàng (unboxing) để được IVORY hỗ trợ đổi mới.</li>
                </ul>

                <h3 class="about-sub-heading">2. Các trường hợp được trả sản phẩm & Hoàn tiền</h3>
                <p class="about-paragraph">
                    Quý khách được hoàn lại 100% giá trị tiền đã thanh toán (trạng thái đơn chuyển thành <em>Đã hoàn tiền</em>) trong các trường hợp:
                </p>
                <ul class="about-bullet-list">
                    <li>Đơn hàng đã thanh toán qua VietQR nhưng bị hủy trước khi bàn giao cho đơn vị vận chuyển.</li>
                    <li>Sản phẩm bị lỗi từ phía Nhà xuất bản/vận chuyển nhưng kho của IVORY đã hết bản thay thế.</li>
                </ul>
                <p class="about-paragraph">
                    Thời gian hoàn tiền qua chuyển khoản ngân hàng là từ <strong>3 – 7 ngày làm việc</strong> kể từ khi xác nhận yêu cầu hợp lệ.
                </p>

                <h3 class="about-sub-heading">3. Quy trình gửi yêu cầu đổi trả</h3>
                <p class="about-paragraph">
                    Quý khách vui lòng gửi yêu cầu qua trang <strong>Liên hệ</strong> hoặc email <strong>ivory@gmail.com.vn</strong> với tiêu đề: <code>Đổi trả đơn hàng #Mã_Đơn_Hàng</code> kèm hình ảnh/video quay rõ lỗi sản phẩm (không cắt ghép). Bộ phận CSKH của IVORY tại <strong>Số xxx đường xxx, phường xxx, thành phố Đà Nẵng</strong> sẽ liên hệ hướng dẫn chi tiết cho quý khách.
                </p>
            </section>

        <?php elseif ($page === 'cancel'): ?>
            <!-- 5. HƯỚNG DẪN HỦY ĐƠN -->
            <section class="about-section-block" style="border-bottom: none;">
                <h3 class="about-sub-heading">1. Đối với đơn hàng VietQR chưa thanh toán</h3>
                <p class="about-paragraph">
                    Khi đang ở màn hình quét mã QR thanh toán, nếu muốn dừng giao dịch, quý khách có thể bấm trực tiếp vào nút <strong>"X Hủy giao dịch"</strong> (hoặc đợi hết thời gian đếm ngược 08 phút). Hệ thống sẽ hủy giao dịch ngay lập tức; sau đó nếu đổi ý quý khách vẫn có thể bấm <em>"Thanh toán lại đơn hàng"</em>.
                </p>

                <h3 class="about-sub-heading">2. Đối với đơn hàng đã đặt (COD hoặc đã thanh toán VietQR)</h3>
                <p class="about-paragraph">
                    Để hủy đơn hàng đã ghi nhận trên Website, quý khách vui lòng gửi yêu cầu qua trang <strong>Liên hệ</strong>, inbox Fanpage <strong>Facebook IVORY Bookstore (xxx)</strong>, gọi Hotline <strong>03 xxxx xxxx</strong> hoặc gửi về email <strong>ivory@gmail.com.vn</strong> và cung cấp đầy đủ 2 thông tin sau:
                </p>
                <ul class="about-bullet-list">
                    <li><strong>Mã đơn hàng</strong> (VD: <code>SP261210177</code>)</li>
                    <li><strong>Số điện thoại đặt hàng</strong></li>
                </ul>
                <p class="about-paragraph" style="margin-top: 15px;">
                    <strong>Lưu ý quan trọng:</strong> Đơn hàng chỉ có thể hủy khi đang ở trạng thái <strong>"Chờ xác nhận"</strong> hoặc <strong>"Đang chuẩn bị hàng"</strong> (chưa được bàn giao cho đơn vị vận chuyển SPX Express). Sau khi Admin xác nhận hủy đơn, nếu đơn hàng đã thanh toán trước qua VietQR, IVORY Bookstore sẽ tiến hành hoàn trả 100% số tiền và cập nhật trạng thái đơn thành <strong>"Đã hoàn tiền"</strong>.
                </p>
            </section>

        <?php elseif ($page === 'terms'): ?>
            <!-- 6. ĐIỀU KHOẢN DỊCH VỤ -->
            <section class="about-section-block" style="border-bottom: none;">
                <p class="about-paragraph">
                    <em>Chào mừng Quý khách đến mua sắm tại website IVORY Bookstore.</em><br>
                    Khi truy cập và đặt mua hàng tại IVORY Bookstore, Quý khách mặc nhiên đồng ý tuân thủ các quy định dưới đây. Chúng tôi có quyền điều chỉnh, cập nhật nội dung Điều khoản này bất cứ lúc nào để phù hợp với quy định pháp luật và thực tiễn vận hành.
                </p>

                <h3 class="about-sub-heading">1. Tài khoản của khách hàng</h3>
                <ul class="about-bullet-list">
                    <li>Để tiến hành thanh toán và theo dõi lịch sử đơn hàng, quý khách cần đăng ký tài khoản với thông tin chính xác (Họ tên, Số điện thoại, Email) và tự chịu trách nhiệm bảo mật mật khẩu đăng nhập của mình.</li>
                    <li>IVORY Bookstore có quyền từ chối xử lý đối với các đơn hàng có thông tin người nhận, số điện thoại hoặc địa chỉ không rõ ràng, có dấu hiệu giả mạo.</li>
                </ul>

                <h3 class="about-sub-heading">2. Quyền lợi bảo mật thông tin</h3>
                <p class="about-paragraph">
                    Mọi thông tin cá nhân và lịch sử giao dịch của quý khách đều được bảo vệ nghiêm ngặt và chỉ phục vụ mục đích giao nhận hàng hóa, chăm sóc khách hàng tại IVORY Bookstore.
                </p>

                <h3 class="about-sub-heading">3. Trách nhiệm của khách hàng & Quy định khóa tài khoản</h3>
                <p class="about-paragraph">
                    Quý khách tuyệt đối không sử dụng bất kỳ công cụ, mã độc nào để can thiệp, phá hoại dữ liệu hệ thống website. Không đăng tải nội dung vi phạm pháp luật hoặc quấy rối qua form Liên hệ.
                </p>
                <p class="about-paragraph">
                    <strong>Chính sách xử lý vi phạm:</strong> Trong quá trình sử dụng, nếu khách hàng có hành vi cố tình <strong>"bom hàng"</strong> (từ chối nhận hàng không có lý do chính đáng từ <strong>3 lần trở lên</strong>) hoặc spam đặt đơn ảo gây ảnh hưởng đến tồn kho, <strong>IVORY Bookstore có quyền khóa (vô hiệu hóa) vĩnh viễn tài khoản</strong> vi phạm mà không cần báo trước.
                </p>

                <h3 class="about-sub-heading">4. Trách nhiệm và quyền lợi của IVORY Bookstore</h3>
                <p class="about-paragraph">
                    IVORY cam kết cung cấp 100% sách chính hãng từ các Nhà xuất bản. Trong trường hợp bất khả kháng (thiên tai, dịch bệnh, sự cố từ phía nhà xuất bản ngừng phát hành sách đặt trước), chúng tôi sẽ chủ động liên hệ thông báo và hoàn tiền 100% cho quý khách.
                </p>
            </section>

        <?php elseif ($page === 'faq'): ?>
            <!-- 7. CÂU HỎI THƯỜNG GẶP (FAQ DẠNG ACCORDION ĐÓNG/MỞ) -->
            <section class="about-section-block" style="border-bottom: none;">
                <p class="about-paragraph">Dưới đây là giải đáp cho những thắc mắc phổ biến nhất của bạn đọc khi mua sách tại <strong>IVORY Bookstore</strong> (bấm vào từng câu hỏi để xem câu trả lời):</p>

                <div class="faq-list">
                    <div class="faq-item active">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>1. Tôi có cần đăng ký tài khoản trước khi xem và thêm sách vào giỏ hàng không?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            Không cần ạ! Bạn có thể thoải mái tìm kiếm sách, lưu sách vào <strong>Danh sách yêu thích</strong> và thêm sách vào <strong>Giỏ hàng</strong> ngay cả khi chưa đăng nhập. Chỉ đến bước bấm <strong>THANH TOÁN</strong>, hệ thống mới yêu cầu bạn đăng nhập (hoặc tạo tài khoản) để lưu lại đơn hàng và địa chỉ giao hàng an toàn. Toàn bộ sách trong giỏ của bạn sẽ được tự động giữ nguyên sau khi đăng nhập!
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>2. Sách bán tại IVORY Bookstore có phải là sách chính hãng không?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            Cam kết <strong>100% sách thật, có bản quyền chính hãng</strong> được nhập trực tiếp từ các Nhà xuất bản và đơn vị phát hành uy tín như NXB Kim Đồng, NXB Trẻ, NXB Hà Nội, Hội Nhà Văn, Dân Trí, Amak... Chúng tôi tuyệt đối nói không với sách giả, sách lậu.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>3. Sự khác nhau giữa "Bản Thường", "Bản Đặc Biệt" và "Bản Giới Hạn" là gì?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            • <strong>Bản Thường:</strong> Bao gồm cuốn sách tiêu chuẩn từ Nhà xuất bản.<br>
                            • <strong>Bản Đặc Biệt / Bản Giới Hạn:</strong> Là các ấn bản số lượng có hạn, thường có bìa áo khác biệt hoặc đi kèm quà tặng sưu tầm chính hãng (như Bookmark, Postcard, Poster, Standee, Thẻ nhân vật...). Bạn có thể chọn đổi qua lại giữa các phiên bản ngay trong ô <em>"Phiên Bản"</em> ở trang chi tiết sách để xem ảnh quà tặng và giá tương ứng!
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>4. Phí vận chuyển được tính như thế nào? Có mã giảm giá không?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            IVORY giao hàng qua SPX Express từ kho Đà Nẵng với mức phí cố định: <strong>13.000đ</strong> (nội thành Đà Nẵng), <strong>22.000đ</strong> (các tỉnh miền Trung lân cận) và <strong>32.000đ</strong> (Hà Nội, TP.HCM và các tỉnh khác).<br>
                            Bạn có thể nhập mã <code>IVORY10</code> (giảm 10% đơn từ 100k), <code>GIAM20K</code> (giảm 20k đơn từ 150k) hoặc <code>FREESHIP</code> (miễn phí ship đơn từ 200k) ở trang Thanh toán!
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>5. Tôi chọn thanh toán VietQR nhưng lỡ hết 8 phút hoặc tắt nhầm trình duyệt thì sao?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            Đừng lo lắng! Đơn hàng của bạn vẫn được lưu an toàn trong mục <strong>Tài khoản &rarr; Đơn hàng của bạn</strong> với trạng thái <em>Chưa thanh toán</em>. Bạn chỉ cần bấm vào mã đơn hàng đó rồi bấm nút <strong>"Thanh toán ngay"</strong> để mở lại mã VietQR hoặc chuyển sang hình thức Thu hộ (COD) nhé!
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>6. Làm sao để tôi kiểm tra đơn hàng đang giao tới đâu?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            Bạn chỉ cần bấm vào mục <strong>KIỂM TRA ĐƠN HÀNG</strong> trên thanh menu, sau đó nhập <strong>Mã đơn hàng</strong> (VD: <code>SP261210...</code>) và <strong>Số điện thoại đặt hàng</strong> để xem chi tiết trạng thái xử lý cũng như Mã vận đơn SPX Express ngay lập tức.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFaq(this)">
                            <span>7. Cuốn sách tôi muốn mua đang báo "HẾT HÀNG", tôi phải làm sao?</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer">
                            Bạn hãy bấm vào nút <strong>Trái tim (Yêu thích)</strong> để lưu sách lại, đồng thời gửi tin nhắn cho chúng tôi qua mục <strong>LIÊN HỆ</strong> ghi rõ tên sách bạn cần. Bộ phận kho của IVORY sẽ kiểm tra nhập thêm hàng từ Nhà xuất bản và phản hồi lại cho bạn qua Email sớm nhất!
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<script>
function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    item.classList.toggle('active');
}
</script>