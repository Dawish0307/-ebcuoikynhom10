<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới Thiệu - Du Lịch Gia Lai</title>
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/about.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php">
        <div class="logo">GIA LAI <span>TOURISM</span> <span class ="b">NÈ</span></div>
    </a>
    <ul class="menu">
        <li><a href="index.php">TRANG CHỦ</a></li>
        <li><a href="map.php">BẢN ĐỒ</a></li>
        <li class="has-dropdown">
            <a href="about.php" class="active">GIỚI THIỆU</a>
            <ul class="dropdown-menu">
                <li><a href="about.php#tong-quan">Tổng Quan</a></li>
                <li><a href="about.php#lich-su">Lịch Sử Hình Thành & Phát Triển</a></li>
            </ul>
        </li>
        <li><a href="dt/destinations.php">ĐIỂM ĐẾN</a></li>
        <li><a href="tour/tours.php">ĐẶT TOUR</a></li>
        <li><a href="contact.php">LIÊN HỆ</a></li>
    </ul>
    
    <div class="nav-user">
        <?php if ($isLoggedIn): ?>
            <span class="user-name">Xin chào, <?= htmlspecialchars($userName) ?></span>
            <a href="index.php?action=logout" class="btn-logout">Đăng Xuất</a>
        <?php else: ?>
            <a href="login.php">Đăng Nhập</a>
            <a href="register.php" class="btn-register">Đăng Ký</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ẢNH BÌA -->
<div class="about-cover">
    <img src="image/p5.jpg" alt= "Gia Lai">
    <div class="about-cover-overlay"></div>
    <div class="about-cover-text">
        <h1>Gia Lai<br><span>Đại Ngàn Chạm Biển Xanh</span></h1>
    </div>
</div>

<!-- TỔNG QUAN -->
<div class="about-overview container" id="tong-quan">
    <div class="overview-header">
        <h2>TỔNG QUAN</h2>
    </div>
    
    <div class="overview-body">

        <!-- MỤC LỤC BÁM LỀ -->
        <aside class="overview-toc">
            <div class="toc-box">
                <span class="toc-title">Trong bài viết</span>
                <ul>
                    <li><a href="#vung-dat-bien">🌊 Vùng Đất Biển Gọi</a></li>
                    <li><a href="#dai-ngan-hung-vi">⛰️ Đến Đại Ngàn Hùng Vĩ</a></li>
                    <li><a href="#mot-hanh-trinh">🧭 Một Hành Trình - Hai Trải Nghiệm</a></li>
                    <li><a href="#da-dang-san-pham">🎒 Đa Dạng Sản Phẩm</a></li>
                    <li><a href="#ben-vung-khac-biet">🌱 Bền Vững Và Khác Biệt</a></li>
                </ul>
            </div>
        </aside>

        <!-- BÀI VIẾT CHÍNH -->
        <div class="main-content">
            <h1 class="article-title">GIA LAI: TỪ BIỂN XANH.....ĐẾN ĐẠI NGÀN HÙNG VĨ</h1>

            <div class="stat-strip">
                <div class="stat-item">
                    <span class="stat-number">21.550</span>
                    <span class="stat-unit">km²</span>
                    <span class="stat-label">Diện tích tự nhiên</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">134</span>
                    <span class="stat-unit">km</span>
                    <span class="stat-label">Đường bờ biển</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">3</span>
                    <span class="stat-unit">giờ</span>
                    <span class="stat-label">Từ biển lên đại ngàn</span>
                </div>
            </div>

            <p class="intro-text drop-cap">Vùng đất Gia Lai mang vẻ đẹp thiên nhiên, chiều sâu văn hóa và sức sống kinh tế du lịch đang từng ngày chuyển mình mạnh mẽ. Gia Lai hiện có diện tích tự nhiên hơn 21.550km², lớn thứ hai cả nước. Sau sáp nhập, Gia Lai không chỉ mở rộng về địa lý mà còn mang trong mình tiềm năng không phải địa phương nào cũng có được.</p>

            <h3 class="section-heading heading-sea" id="vung-dat-bien">🌊 VÙNG ĐẤT BIỂN GỌI</h3>
            <p>Phía Đông Gia Lai nổi bật với 134km đường bờ biển và những điểm đến như Kỳ Co, Eo Gió, Hòn Khô - nơi biển xanh, cát trắng và nắng vàng hòa quyện thành bản tình ca thiên nhiên tuyệt đẹp.</p>
            <p>Bên cạnh biển đảo, đông Gia Lai còn quyến rũ bởi hệ thống đầm phá như Thị Nại, Cồn Chim, nơi hệ sinh thái đa dạng vẫn được gìn giữ nguyên vẹn.</p>
            <p>Không chỉ có thiên nhiên, Đông Gia Lai này còn tự hào với kho tàng văn hóa lịch sử, gồm cụm tháp Chăm, những di tích triều Tây Sơn, những bài võ cổ truyền lưu danh sử sách, nghệ thuật tuồng, bài chòi đã được UNESCO công nhận là di sản văn hóa phi vật thể của nhân loại.</p>
            <p>Vùng phía đông Gia Lai còn nổi bật với những ứng nét đẹp văn hóa truyền thống của các làng chài ven biển, trong đó có lễ hội cầu ngư.</p>

            <h3 class="section-heading heading-mountain" id="dai-ngan-hung-vi">⛰️ ĐẾN ĐẠI NGÀN HÙNG VĨ</h3>
            <p>Ngược lên cao nguyên Tây Gia Lai: vùng đất đỏ bazan trù phú, nơi khí hậu mát lành, cảnh quan hùng vĩ và đời sống văn hóa các dân tộc thiểu số phong phú.</p>
            <p>Du khách được đắm mình trong huyền thoại Biển Hồ, chinh phục đỉnh núi Chư Đăng Ya, chiêm ngưỡng thác K 50, hay thả hồn trong rừng thông mênh mông tại cao nguyên Kon Ka Kinh.</p>
            <p>Gia Lai cũng là xứ sở cà phê, nơi những đồi cà phê trải dài bất tận, là niềm tự hào của người dân Tây Nguyên. Du khách có thể dừng chân ở những buôn làng Bahnar, Jrai để thưởng thức điệu cồng chiêng ngân vang, trải nghiệm ẩm thực núi rừng với cơm lam, gà nướng, rượu cần – những hương vị đậm chất đại ngàn.</p>
            <p>Những địa điểm như Công viên Diên Hồng, chùa Minh Thành, quảng trường Đại Đoàn Kết hay nhà lưu niệm Anh hùng Núp vừa là điểm check-in, vừa là nơi kể chuyện về một Gia Lai giàu truyền thống, đậm chất Tây Nguyên.</p>
            
            <h3 class="section-heading" id="mot-hanh-trinh">🧭 MỘT HÀNH TRÌNH - HAI TRẢI NGHIỆM</h3>
            <p>Gia Lai đang hướng tới "bản giao hưởng du lịch liên hoàn".</p>
            <p>Trục Đông Tây được xác lập, trong đó Phương Mai - Quy Nhơn trở thành trung tâm nghỉ dưỡng biển và MICE, còn Chư Đăng Ya - Biển Hồ định hình là điểm đến sinh thái - văn hóa - khám phá đại ngàn.</p>
            <p>Ngoài ra, sự phát triển của hạ tầng giao thông với tuyến quốc lộ 19 nối liền cảng biển Quy Nhơn đến Pleiku giúp hành trình từ biển đến núi rút ngắn chỉ còn khoảng 3 giờ xe chạy. Gia Lai mới định vị mình là điểm đến của "một hành trình – hai trải nghiệm" – mô hình du lịch mà nhiều địa phương mơ ước. Du khách có thể sáng lặn ngắm san hô, chiều trekking núi lửa Chư Đăng Ya, tối đắm mình trong lễ hội cồng chiêng.</p>

            <blockquote class="pull-quote">
                "Một hành trình – hai trải nghiệm" <span>Sáng lặn biển, chiều trekking núi lửa, tối đắm mình trong cồng chiêng đại ngàn.</span>
            </blockquote>

            <p>Các tour "biển gọi – rừng chờ", "một hành trình – hai mùa lễ hội", "một điểm đến – hai trải nghiệm" đang được lên ý tưởng, kỳ vọng trải nghiệm đặc biệt du khách khi đến với vùng đất này.</p>

            <h3 class="section-heading" id="da-dang-san-pham">🎒 ĐA DẠNG SẢN PHẨM – PHONG PHÚ TRẢI NGHIỆM</h3>
            <p>Gia Lai cũng đang xây dựng một chuỗi sản phẩm du lịch độc đáo:</p>
            <ul style="list-style-type: none; padding-left: 30px; color: #555; line-height: 1.7; margin-bottom: 15px;">
                <li>- Du lịch cộng đồng tại các làng Bahnar, Jrai</li>
                <li>- Du lịch nông nghiệp, làng nghề, ẩm thực bản địa</li>
                <li>- Tour mạo hiểm: trekking, zipline, thác nước</li>
                <li>- Tour tâm linh: chùa Minh Thành, di tích Tây Sơn</li>
                <li>- Tour thể thao – điện ảnh – khoa học</li>
            </ul>
            <p>Tất cả tạo nên một hệ sinh thái du lịch linh hoạt, hấp dẫn quanh năm, đáp ứng nhiều phân khúc du khách.</p>

            <h3 class="section-heading" id="ben-vung-khac-biet">🌱 BỀN VỮNG VÀ KHÁC BIỆT</h3>
            <p>Gia Lai cũng lựa chọn con đường phát triển du lịch bền vững, dựa trên ba trụ cột: bảo tồn thiên nhiên, gìn giữ văn hóa và gắn kết cộng đồng.</p>
            <p>Những mô hình du lịch homestay do người dân địa phương vận hành, những lễ hội được phục dựng, những khu bảo tồn thiên nhiên được duy trì... là minh chứng rõ nét cho chiến lược phát triển xanh, khác biệt và lâu dài.</p>
            <p>Gia Lai đang đẩy mạnh ứng dụng công nghệ vào quản lý, vận hành và quảng bá du lịch: Từ bản đồ số, app di động, vé QR, đến hệ thống dữ liệu du lịch, tất cả đang được số hóa để phục vụ du khách thông minh hơn, hiệu quả hơn. Gia Lai: Nơi giao hòa giữa biển biếc và đại ngàn, giữa di sản và hiện đại, không chỉ là một điểm đến, mà còn là một hành trình cảm xúc.</p>
            <p>Một nơi để tìm về sự nguyên bản, trải nghiệm chân thực, lưu giữ ký ức khó quên.</p>
            <p>Một hành trình – hai vùng di sản – vô vàn trải nghiệm.</p>
            <p>Đó là "bản giao hưởng du lịch liên hoàn" mà Gia Lai đang theo đuổi.</p>
            <p>Hãy đến... và cảm nhận.</p>

        </div>
    </div>
</div>

<!-- QUÁ TRÌNH HÌNH THÀNH -->
<div class="about-history container" id="lich-su">
    <div class="overview-header">
        <h2>LỊCH SỬ HÌNH THÀNH & PHÁT TRIỂN</h2>
    </div>
    
    <div class="overview-body">

        <!-- MỤC LỤC BÁM LỀ -->
        <aside class="overview-toc">
            <div class="toc-box">
                <span class="toc-title">Trong bài viết</span>
                <ul>
                    <li><a href="#ve-binh-dinh">🏛️ Về Bình Định</a></li>
                    <li><a href="#ve-gia-lai">🏔️ Về Gia Lai</a></li>
                    <li><a href="#ly-do-hop-nhat">🤝 Lý Do Hợp Nhất</a></li>
                </ul>
            </div>
        </aside>

        <!-- BÀI VIẾT CHÍNH -->
        <div class="main-content">

            <p class="intro-text drop-cap">Ngày 12/6/2025, Quốc hội thông qua nghị quyết hợp nhất hai tỉnh Bình Định và Gia Lai thành một tỉnh Gia Lai mới — nơi hội tụ cả di sản biển và đại ngàn. Hành trình ấy bắt đầu từ hai vùng đất với hai câu chuyện lịch sử riêng.</p>

            <div class="merge-compare">
                <div class="merge-card card-binh-dinh">
                    <span class="merge-icon">🏛️</span>
                    <h3 class="section-heading" id="ve-binh-dinh">VỀ BÌNH ĐỊNH</h3>
                    <p>Bình Định là tỉnh nằm phía Nam của vùng Bắc Trung bộ và duyên hải Trung bộ, là mảnh đất có bề dày lịch sử gắn với nền văn hóa Sa Huỳnh, từng là cố đô của vương quốc Champa mà di sản còn lưu giữ là thành Đồ Bàn và các tháp Chàm với nghệ thuật kiến trúc độc đáo, là nơi xuất phát phong trào Tây Sơn vào thế kỷ 18 với tên tuổi của anh hùng áo vải Quang Trung - Nguyễn Huệ.</p>
                    <p>Thời kỳ Pháp thuộc, năm 1885, Bình Định là một tỉnh lớn ở Trung Kỳ, nhiều vùng đất của Gia Lai - Kon Tum còn thuộc về Bình Định; sau nhiều lần thay đổi, sáp nhập, chia tách, tỉnh Bình Định là một tỉnh độc lập kéo dài cho đến năm 1975. Sau ngày miền Nam hoàn toàn giải phóng, thực hiện Nghị quyết số 245-NQ/TW ngày 28/10/1975 của Bộ Chính trị, Quyết định số 147/QĐ của Ủy ban nhân dân cách mạng khu Trung Trung bộ, tỉnh Bình Định hợp nhất với tỉnh Quảng Ngãi lấy tên là tỉnh Nghĩa Bình.</p>
                    <p>Ngày 30/6/1989, tỉnh Bình Định được tái thành lập trên cơ sở tách ra từ tỉnh Nghĩa Bình cũ (theo Nghị quyết ngày 30/6/1989 của Quốc hội nước Cộng hoà xã hội chủ nghĩa Việt Nam về việc phân vạch địa giới hành chính của các tỉnh Nghĩa Bình, Phú Khánh và Bình Trị Thiên), với 11 đơn vị hành chính cấp huyện và phát triển cho đến nay. Đến tháng 3/2025, tỉnh Bình Định có 11 đơn vị hành chính cấp huyện (08 huyện, 02 thị xã và thành phố Quy Nhơn); 155 đơn vị hành chính cấp xã (28 phường, 11 thị trấn và 116 xã).</p>
                </div>

                <div class="merge-symbol">+</div>

                <div class="merge-card card-gia-lai">
                    <span class="merge-icon">🏔️</span>
                    <h3 class="section-heading" id="ve-gia-lai">VỀ GIA LAI</h3>
                    <p>Trong khi đó, Gia Lai là một tỉnh miền núi nằm ở khu vực phía bắc của Tây Nguyên phía bắc giáp tỉnh Kon Tum, phía nam giáp tỉnh Đăk Lăk, phía tây giáp nước Campuchia, phía đông giáp các tỉnh (Quảng Ngãi, Bình Định và Phú Yên). Gia Lai ngày nay là địa bàn cư trú lâu đời của các dân tộc Jrai, Bahnar có tập quán sống thành từng làng. Thời kỳ Pháp thuộc, năm 1932, tỉnh Pleiku (nay là tỉnh Gia Lai) được thành lập, gồm đại lý Pleiku và đại lý Cheo Reo.</p>
                    <p>Sau khi Cách mạng Tháng Tám thành công, tên tỉnh được chính quyền cách mạng gọi là Gia Lai và được giữ nguyên cho đến năm 1975, nhưng địa giới hành chính của tỉnh có nhiều thay đổi qua các giai đoạn khác nhau của lịch sử.</p>
                    <p>Ngày 20/9/1975, theo Nghị quyết của Bộ Chính trị, hai tỉnh Gia Lai và Kon Tum được hợp nhất thành một tỉnh có tên gọi là Gia Lai - Kon Tum.</p>
                    <p>Ngày 12/8/1991, theo Nghị quyết kỳ họp thứ 9 của Quốc hội khoá VIII, tỉnh Gia Lai được tách ra từ tỉnh Gia Lai - Kon Tum, với 10 đơn vị hành chính cấp huyện và phát triển cho đến nay. Đến tháng 3/2025, tỉnh Gia Lai có 17 đơn vị hành chính cấp huyện (14 huyện, 02 thị xã và thành phố Pleiku); 218 đơn vị hành chính cấp xã (180 xã, 24 phường, 14 thị trấn).</p>
                </div>
            </div>

            <div class="merge-result">
                <div class="merge-symbol merge-equal">=</div>
                <div class="merge-result-label">TỈNH GIA LAI MỚI</div>
                <div class="stat-strip">
                    <div class="stat-item">
                        <span class="stat-number">21.576,53</span>
                        <span class="stat-unit">km²</span>
                        <span class="stat-label">Diện tích tự nhiên</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">3.583.693</span>
                        <span class="stat-unit">người</span>
                        <span class="stat-label">Quy mô dân số</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">12/6</span>
                        <span class="stat-unit">2025</span>
                        <span class="stat-label">Ngày thông qua nghị quyết</span>
                    </div>
                </div>
            </div>

            <h3 class="section-heading" id="ly-do-hop-nhat">🤝 LÝ DO HỢP NHẤT</h3>
            <p>Tại Kỳ họp thứ 9 vào ngày 12/6/2025, Quốc hội nước Cộng hoà xã hội chủ nghĩa Việt Nam khoá XV đã thông qua Nghị quyết số 202/2025/QH15 về việc sắp xếp đơn vị hành chính cấp tỉnh. Theo đó, sắp xếp toàn bộ diện tích tự nhiên, quy mô dân số của tỉnh Bình Định và tỉnh Gia Lai thành tỉnh mới có tên gọi là tỉnh Gia Lai. Sau khi sắp xếp, tỉnh Gia Lai có diện tích tự nhiên là 21.576,53 km2, quy mô dân số là 3.583.693 người.</p>

            <blockquote class="pull-quote">
                Hai vùng đất - một tên gọi <span>Từ cố đô Champa đến đại ngàn Tây Nguyên, Gia Lai mới mang trong mình hai mạch nguồn lịch sử hoà làm một.</span>
            </blockquote>
        </div>
    </div>   
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="brand-name">⛰ GIA LAI TOURISM</div>
            <p>Năm Du Lịch Quốc Gia 2026<br>"Đại Ngàn Chạm Biển Xanh"</p>
        </div>
        <div>
            <h4>Điểm Đến</h4>
            <ul>
                <li><a href="#">Eo Gió - Kỳ Co</a></li>
                <li><a href="#">Ghềnh Ráng Tiên Sa</a></li>
                <li><a href="#">Hòn Khô</a></li>
                <li><a href="#">Cù Lao Xanh</a></li>
            </ul>
        </div>
        <div>
            <h4>Hỗ Trợ</h4>
            <ul>
                <li><a href="#">Đặt Tour</a></li>
                <li><a href="#">Đặt Phòng</a></li>
                <li><a href="#">Thuê Xe</a></li>
                <li><a href="contact.php">Liên Hệ</a></li>
            </ul>
        </div>
        <div>
            <h4>Tài Khoản</h4>
            <ul>
                <li><a href="login.php">Đăng Nhập</a></li>
                <li><a href="register.php">Đăng Ký</a></li>
                <li><a href="profile.php">Hồ Sơ</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>2026 Gia Lai Tourism — Sở Du Lịch tỉnh Gia Lai</p>
    </div>
</footer>

</body>
</html>