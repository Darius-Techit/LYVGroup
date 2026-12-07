<?php include('../layouts/header.php') ?>

<head>
    <!-- Anton: tiêu đề lớn, Playfair Display: dòng chữ nghiêng vàng, Montserrat nghiêng: đoạn văn -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:ital,wght@1,400..800&family=Playfair+Display:ital,wght@1,600;1,700&display=swap" rel="stylesheet">
    <!-- intro.css: phần Quy trình ứng tuyển (dùng chung với trang chủ) -->
    <link rel="stylesheet" href="../assets/css/intro.css?v=<?= @filemtime(__DIR__ . '/../assets/css/intro.css') ?>">
    <link rel="stylesheet" href="../assets/css/about.css?v=<?= @filemtime(__DIR__ . '/../assets/css/about.css') ?>">
</head>

<main>
    <!-- Khối giới thiệu dùng chung với trang chủ -->
    <?php include(__DIR__ . '/../layouts/about-block.php'); ?>

    <!-- ===== Quy trình ứng tuyển: khối riêng trên nền trắng như cũ ===== -->
    <div class="screen-padding">
        <div class="border border-1 rounded-4 p-4 application">
            <h2 class="text-center mb-4 fw-bold apply-title"><?= $application_process; ?></h2>
            <div class="d-flex align-items-start justify-content-center application-process">
                <div class="step">
                    <img src="../assets/images/apply1.png" alt="" class="apply-img">
                    <p class="fw-bold fs-5 m-2 step-title"><?= $submit_application; ?></p>
                    <div class="desc"><?= $application_process_detail; ?></div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <img src="../assets/images/apply2.png" alt="" class="apply-img">
                    <p class="fw-bold fs-5 m-2 step-title"><?= $interview; ?></p>
                    <div class="desc"><?= $interview_detail; ?></div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <img src="../assets/images/apply3.png" alt="" class="apply-img">
                    <p class="fw-bold fs-5 m-2 step-title"><?= $get_job; ?></p>
                    <div class="desc"><?= $get_job_detail; ?></div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <img src="../assets/images/apply4.png" alt="" class="apply-img">
                    <p class="fw-bold fs-5 m-2 step-title"><?= $training; ?></p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('../layouts/footer.php') ?>