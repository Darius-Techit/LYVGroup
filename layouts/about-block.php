<?php
/*
 * Khối "Giới thiệu Lạc Tỷ" dùng chung cho trang Giới thiệu (pages/intro.php) và trang chủ (pages/home.php).
 * Trang gọi phải tự nạp: assets/css/about.css + font Anton / Playfair Display / Montserrat nghiêng.
 * Nội dung lấy từ languages/*.php: $company, $ab_tagline, $ab_lead, $ab_pillars, $ab_why, $ab_reasons.
 * $ab_modifier (tuỳ chọn): class thêm cho khối, vd 'ab--home'.
 */
?>
<div class="ab<?= !empty($ab_modifier) ? ' ' . $ab_modifier : ''; ?>">
    <!-- ===== Mở đầu: ảnh nhà máy mờ dần + tên công ty ===== -->
    <section class="ab-hero">
        <div class="ab-wrap">
            <h1 class="ab-hero__title"><?= $company; ?></h1>
            <p class="ab-hero__tagline">
                <span><?= $ab_tagline[0]; ?></span>
                <span><?= $ab_tagline[1]; ?></span>
            </p>
            <p class="ab-hero__lead"><?= $ab_lead; ?></p>
        </div>
    </section>

    <!-- ===== 3 thế mạnh ===== -->
    <section class="ab-wrap ab-pillars">
        <?php foreach ($ab_pillars as $i => $pillar) { ?>
            <article class="ab-pillar">
                <span class="ab-pillar__num" aria-hidden="true"><?= sprintf('%02d', $i + 1); ?></span>
                <h2 class="ab-pillar__title">
                    <?= implode('<br>', $pillar['title']); ?>
                </h2>
                <div class="ab-pillar__text">
                    <?php foreach ($pillar['text'] as $para) { ?>
                        <p><?= $para; ?></p>
                    <?php } ?>
                </div>
            </article>
        <?php } ?>
    </section>

    <!-- ===== Tại sao nên chọn Lạc Tỷ ===== -->
    <section class="ab-wrap ab-why">
        <h2 class="ab-why__title">
            <span class="ab-why__big"><?= $ab_why[0]; ?></span>
            <span class="ab-why__script"><?= $ab_why[1]; ?></span>
        </h2>
        <ul class="ab-why__list">
            <?php foreach ($ab_reasons as $reason) { ?>
                <li class="ab-why__item">
                    <span class="ab-why__check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                    <p><?= $reason[0]; ?><?= $reason[1] !== '' ? ': ' . $reason[1] : ''; ?></p>
                </li>
            <?php } ?>
        </ul>
    </section>
</div>