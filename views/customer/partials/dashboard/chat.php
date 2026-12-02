<?php
$danhMucChat = array_filter($danh_sach_danh_muc, static fn($muc) => !str_contains($muc['id'], '_'));
usort($danhMucChat, static fn($a, $b) => strnatcmp($a['id'], $b['id']));
?>
<aside class="market-chat" id="market-chat" data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>" data-catalog="<?= htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <button class="market-chat-launch" type="button" aria-label="Trợ lý mua sắm" aria-expanded="false" aria-controls="market-chat-panel">
        <span aria-hidden="true">🤖</span>
    </button>
    <section class="market-chat-panel" id="market-chat-panel" aria-labelledby="market-chat-title" hidden>
        <header class="market-chat-header">
            <button type="button" class="market-chat-close" aria-label="Thu gọn chat">−</button>
        </header>
        <div class="market-chat-messages">
            <div class="market-chat-welcome">
                <strong id="market-chat-title"><span aria-hidden="true">🤖</span> VQC Market</strong>
                <p>Em rất sẵn lòng hỗ trợ Anh/Chị 😊</p>
            </div>
            <?php if ($danhMucChat): ?>
                <div class="market-chat-prompts" role="group" aria-label="Danh mục gợi ý">
                    <?php foreach ($danhMucChat as $muc): ?>
                        <button type="button" data-category="<?= htmlspecialchars($muc['id'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($muc['tendanhmuc'], ENT_QUOTES, 'UTF-8'); ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="market-chat-thread" role="log" aria-live="polite" aria-relevant="additions"></div>
        </div>
        <form class="market-chat-form">
            <input type="text" aria-label="Tin nhắn" maxlength="300" placeholder="Nhập câu hỏi của bạn…" required>
            <button type="submit">Gửi</button>
        </form>
    </section>
</aside>
