<?php 
//header
$en = "Tiếng Anh";
$vn = "Tiếng Việt";
$home ="Trang chủ";
$intro = "Giới thiệu";
$news = "Tin tức";
$jobs = "Cơ hội việc làm";
$environment = "Môi trường";
$login = "Đăng nhập";
$apply_now_btn = "Ứng tuyển ngay";
//home
$hot_work = "VIỆC LÀM HOT";
$company = "CÔNG TY TNHH LẠC TỶ";
$apply = "ỨNG TUYỂN NGAY";
$job_list ="DANH SÁCH VIỆC LÀM MỚI NHẤT";
$describe = "Mô tả";
$see_more = "Xem thêm";
//intro
$lacty = "VỀ LẠC TỶ";
$intro_detail = "Công ty TNHH Lạc Tỷ được thành lập vào năm 1990, là kết quả hợp tác giữa Công ty giày An Lạc 
và Tập đoàn Laiyih đến từ Đài Loan. Hiện nay, trụ sở chính đặt tại số 3-5 Tên Lửa, Phường An Lạc, TP. Hồ Chí Minh.<br/><br/>
Chuyên sản xuất các loại giày thể thao và giày thời trang. Nhờ vào kinh nghiệm nhiều năm trong ngành, 
cùng với kỹ thuật sản xuất tiên tiến và sự đầu tư nghiêm túc về thiết kế, chất liệu từ cotton, 
jeans cho đến da và PU cao cấp – chúng tôi luôn nỗ lực mang đến những sản phẩm chất lượng, bền đẹp và hợp xu hướng. <br/><br/>
Với sự uy tín và năng lực đã được khẳng định, chúng tôi không ngừng phát triển để phục vụ tốt hơn cho thị trường trong nước lẫn quốc tế.";

$why="Tại sao";
$choose = "NÊN CHỌN LẠC TỶ?";
$intro_about ="● Môi trường làm việc năng động, chuyên nghiệp, luôn tôn trọng và lắng nghe người lao động <br/>
● Cơ hội phát triển bản thân, thăng tiến rõ ràng – tăng lương <br/>
● Chính sách phúc lợi minh bạch, đảm bảo quyền lợi cho tất cả nhân viên <br/>
● Khám sức khỏe định kỳ miễn phí mỗi năm <br/>
● Hỗ trợ đầy đủ chế độ BHXH, BHYT, BHTN theo quy định <br/>
● Công ty ổn định, nhiều năm kinh nghiệm trong ngành, là nơi đáng tin cậy để an tâm làm việc lâu dài <br/>";

// trang Giới thiệu (pages/intro.php)
$ab_tagline = ["Hơn 35 năm kinh nghiệm", "trong ngành sản xuất giày thể thao"];
$ab_lead = "Thành lập năm 1990, Công ty TNHH Lạc Tỷ là doanh nghiệp liên doanh giữa Công ty Giày An Lạc (Việt Nam)
và Tập đoàn Lai Yih Footwear (Đài Loan). Qua hơn 35 năm hình thành và phát triển, Lạc Tỷ không ngừng khẳng định
vị thế trong lĩnh vực sản xuất và gia công giày thể thao.";
$ab_pillars = [
    [
        'title' => ["NĂNG LỰC", "SẢN XUẤT"],
        'text'  => [
            "Nhà máy chính của công ty đặt tại số 3–5 đường Tên Lửa, phường An Lạc (quận Bình Tân cũ), TP. Hồ Chí Minh.",
            "Nhờ kinh nghiệm lâu năm, cùng với đội ngũ kỹ thuật chuyên môn và hệ thống máy móc, dây chuyền sản xuất hiện đại,
            Lạc Tỷ đáp ứng linh hoạt nhiều yêu cầu về thiết kế và chất liệu: từ các loại vải phổ thông như cotton, denim
            đến vật liệu cao cấp như da PU nhập khẩu và da thuộc.",
        ],
    ],
    [
        'title' => ["CON NGƯỜI &", "CHẤT LƯỢNG"],
        'text'  => [
            "Hiện nay, Lạc Tỷ có gần 3.000 cán bộ và công nhân viên.",
            "Với năng lực sản xuất ổn định, quy trình quản lý chất lượng chặt chẽ và sự phối hợp nhịp nhàng giữa các bộ phận,
            công ty luôn đáp ứng những tiêu chuẩn của đối tác, đồng thời duy trì và nâng cao chất lượng sản phẩm.",
        ],
    ],
    [
        'title' => ["PHÁT TRIỂN", "BỀN VỮNG"],
        'text'  => [
            "Bên cạnh mục tiêu phát triển sản xuất và kinh doanh, Lạc Tỷ luôn chú trọng định hướng phát triển bền vững:
            không ngừng cải tiến chất lượng sản phẩm, nâng cao điều kiện làm việc, bảo đảm an toàn và sức khỏe cho người lao động,
            đồng thời tăng cường các hoạt động bảo vệ môi trường.",
        ],
    ],
];
$ab_why = ["TẠI SAO", "Nên chọn Lạc Tỷ?"];
// [phần in đậm, phần còn lại] – không có phần sau thì để ""
$ab_reasons = [
    ["Môi trường chuyên nghiệp, năng động", "Luôn tôn trọng và lắng nghe người lao động"],
    ["Cơ hội phát triển rõ ràng", "Cơ hội thăng tiến và tăng lương"],
    ["Phúc lợi minh bạch", "Bảo đảm quyền lợi cho tất cả nhân viên"],
    ["Khám sức khỏe định kỳ miễn phí mỗi năm", ""],
    ["Đầy đủ chế độ BHXH, BHYT, BHTN theo quy định", ""],
    ["Công ty ổn định, nhiều năm kinh nghiệm trong ngành", "Nơi đáng tin cậy để an tâm làm việc lâu dài"],
];

//news
$general_news = "TIN TỨC CHUNG";
$see_all = "Xem tất cả";
$application_process ="QUY TRÌNH ỨNG TUYỂN";
$submit_application ="NỘP HỒ SƠ";
$interview = "PHỎNG VẤN";
$get_job = "NHẬN VIỆC";
$training = "ĐÀO TẠO";
$application_process_detail ="Nhận hồ sơ phỏng vấn vào 2 khung giờ cố định thứ 2 đến thứ 7 hàng tuần <br/>
Sáng 08:00 - Chiều: 13:00";
$interview_detail = "Ngay sau khi nộp hồ sơ";
$get_job_detail = "Sau khi chuẩn bị đầy đủ hồ sơ";
$no_news = "Không có tin tức nào";
//job
$job_opption = "CƠ HỘI VIỆC LÀM";
$category = "Danh mục";
$search_job = "Ứng truyển vị trí";
$search = "Tìm kiếm";
$labor ="Lao động phổ thông";
$office = "Nhân viên văn phòng";
$manager = "Quản lý";
$hot_search ="Từ khóa phổ biến";
$worker ="Công nhân";
$sewing = "Thợ may";
$product_development_staff = "Nhân viên phát triển sản phẩm";
$shoe_warehouse_staff = "Nhân viên kho giày";
$keyword ="Gợi ý từ khóa";
$no_suggestion = "không có từ khóa gợi ý";
$location ="Vị trí: ";
$all = "Tất cả";


//job detail
$general_request = "YÊU CẦU CHUNG";
$qualification = "Bằng cấp";
$genders = "Giới tính";
$ages = "Tuổi";
$salarys = "Mức lương";
$apply_number = "Số lượng cần tuyển";
$experience = "Kinh nghiệm";
$working_time = "Thời gian làm việc";
$attach_cv_here = "Đính kèm CV tại đây!";
$register_apply = "ĐĂNG KÝ ỨNG TUYỂN";
$submit_apply = "GỬI ĐƠN ỨNG TUYỂN";
$job_delete = "Công việc đã bị xóa. Xin cảm ơn!";
$delete = "Dữ liệu không tồn tại.";
$deadline = "Hạn nộp hồ sơ: ";
$remain = "Còn ";
$day = "ngày";

//modal
$descriptions = "MÔ TẢ CÔNG VIỆC";
$candidate_requirements = "YÊU CẦU ỨNG VIÊN";
$compensation_and_benefits = "CHẾ ĐỘ VÀ PHÚC LỢI";
//modal apply
$apply_for_position = "Ứng tuyển vị trí";
$select_cv_to_apply = "Chọn CV để ứng tuyển";
$please_fill_in_all ="Vui lòng nhập đầy đủ thông tin:";
$full_name ="Họ và tên";
$enter_full_name = "Nhập họ tên";
$birth = "Ngày sinh ";
$phone_number = "Số điện thoại";
$enter_phone = "Nhập số điện thoại";
$enter_email = "Nhập email";
$save = "Lưu";
$close = "Đóng";
$full_name_empty = "Họ và tên không được để trống";
$birth_empty = "Ngày sinh không được để trống";
$phone_empty = "Số điện thoại không được để trống";
$successfully ="Gửi CV thành công";
$not_job = "Không có công việc nào";
$choose_cv ="Chọn CV";
$no_file ="Chưa có tệp nào";
$applied = "Bạn đã ứng tuyển rồi";
$applied_success = "Gửi CV thành công";
$upload_failed = "Không lưu được CV, vui lòng thử lại sau";

//modal contact
$contact_phone = "Liên hệ";
$with_24h = "Lạc Tỷ sẽ xử lý các vấn đề của bạn trong vòng 24h.";
$contact_number = "Tổng đài";

//footer
$linked = "MẠNG XÃ HỘI LIÊN KẾT";
$linked_detail ="Theo dõi các trang mạng xã hội liên kết của chúng tôi để không bỏ lỡ những thông tin tuyển dụng mới nhất.
 Việc theo dõi các nền tảng này sẽ giúp quý vị chủ động nắm bắt thông tin, đồng thời tiếp cận nhanh chóng với các chính sách tuyển dụng và hoạt động của doanh nghiệp.";
$contact_us = "Liên hệ với chúng tôi";
$contact = "LIÊN HỆ";
$address = "Địa chỉ";
$company_address ="Số 3-5 Tên Lửa, Phường An Lạc, Thành phố Hồ Chí Minh";
$phone ="Số điện thoại liên hệ";
$hotline ="Đường dây nóng";
$connect ="KẾT NỐI";

//environment
$env_title = "MÔI TRƯỜNG";
$env_issue_date = "Ngày cấp";
$env_download = "Tải xuống";
$env_open_new_tab = "Mở trong tab mới";
$env_pdf_fallback = "Trình duyệt không hiển thị được PDF. Vui lòng bấm \"Mở trong tab mới\" hoặc \"Tải xuống\" để xem.";
$env_pdf_loading = "Đang tải tài liệu...";
$env_gpmt_196 = "Giấy phép môi trường số 196/GPMT-STNMT-CCBVMT";
$env_issuer_stnmt = "Sở Tài nguyên và Môi trường Thành phố Hồ Chí Minh";

//SEO (tiêu đề và mô tả hiển thị trên Google)
$seo['environment'] = [
    'title' => "Giấy phép môi trường số 196/GPMT-STNMT-CCBVMT - Công ty TNHH Lạc Tỷ",
    'description' => "Giấy phép môi trường số 196/GPMT-STNMT-CCBVMT của Công ty TNHH Lạc Tỷ, do Sở Tài nguyên và Môi trường TP.HCM cấp ngày 28/02/2025. Xem và tải bản PDF.",
];
