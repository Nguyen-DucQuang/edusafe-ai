<?php
$landing_page = "about";
include __DIR__ . "/includes/landing-head.php";
require_once __DIR__ . "/includes/technology-stack.php";
?>
<!-- Benefits Grid -->
<section id="benefits" class="py-stack-xl bg-white">
<div class="max-w-container-max mx-auto px-margin-desktop">
<div class="grid md:grid-cols-3 gap-gutter">
<!-- For Schools -->
<div class="space-y-stack-md">
<h3 class="font-headline-xl text-headline-xl text-primary mb-stack-lg">Cho Nhà trường</h3>
<ul class="space-y-4">
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Giảm thiểu trách nhiệm và rủi ro</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Ra quyết định dựa trên dữ liệu</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Cải thiện tỷ lệ duy trì học sinh</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Giám sát khuôn viên thời gian thực</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Nâng cao uy tín trường học</li>
</ul>
</div>
<!-- For Teachers -->
<div class="space-y-stack-md">
<h3 class="font-headline-xl text-headline-xl text-primary mb-stack-lg">Cho Giáo viên</h3>
<ul class="space-y-4">
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Cảnh báo can thiệp sớm</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Khí hậu lớp học tốt hơn</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Giảm thời gian báo cáo hành chính</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Bằng chứng rõ ràng cho các cuộc họp</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Tài nguyên hỗ trợ tập trung</li>
</ul>
</div>
<!-- For Students -->
<div class="space-y-stack-md">
<h3 class="font-headline-xl text-headline-xl text-primary mb-stack-lg">Cho Học sinh</h3>
<ul class="space-y-4">
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Không gian an toàn để bày tỏ tiếng nói</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Hỗ trợ dựa trên AI 24/7</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Mối quan hệ bạn bè lành mạnh hơn</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Mẹo sức khỏe tinh thần cá nhân hóa</li>
<li class="flex items-start gap-stack-sm"><span class="material-symbols-outlined text-tertiary">check_circle</span> Cảm thấy được lắng nghe và trân trọng</li>
</ul>
</div>
</div>
</div>
</section>

<?php
edusafe_render_tech_stack("school_climate", "landing");
edusafe_render_tech_stack("safety_map", "landing");
edusafe_render_tech_stack("peer_support", "landing");
edusafe_render_tech_stack("chatbot", "landing");
edusafe_render_tech_stack("dashboard", "landing");
?>


<?php include __DIR__ . "/includes/landing-footer.php"; ?>
