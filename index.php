<?php
$landing_page = "home";
include __DIR__ . "/includes/landing-head.php";
?>
<!-- Hero Section -->
<section id="home" class="pt-32 pb-stack-xl hero-gradient overflow-hidden">
<div class="max-w-container-max mx-auto px-margin-desktop grid md:grid-cols-2 items-center gap-gutter">
<div class="z-10">
<h1 class="font-display-lg text-display-lg text-on-surface mb-stack-md leading-tight">
                    Xây dựng Trường học An toàn và Khỏe mạnh hơn với <span class="text-primary">AI</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-stack-xl max-w-lg">
                    EduSafe AI giúp các trường học phát hiện sớm các rủi ro về sức khỏe tinh thần của học sinh, theo dõi môi trường học đường trong thời gian thực và tạo ra môi trường học tập an toàn hơn thông qua trí tuệ nhân tạo.
                </p>
<div class="flex flex-wrap gap-stack-md">
<a class="cta-primary bg-yellow-400 text-slate-950 font-label-md text-label-md rounded-lg shadow-md hover:bg-yellow-300 transition-all" href="auth/login.php">B&#7855;t &#273;&#7847;u</a>
<a class="cta-secondary flex items-center gap-stack-sm text-primary font-label-md text-label-md border border-outline rounded-lg hover:bg-surface-container-low transition-all" href="solution.php">
<span class="material-symbols-outlined">play_circle</span>
                        Xem luồng giải pháp
                    </a>
</div>
</div>
<div class="relative">
<div class="absolute -top-20 -right-20 w-80 h-80 bg-secondary-container opacity-20 blur-[100px] rounded-full"></div>
<div class="relative floating">
<?php
    $remote_hero = 'https://lh3.googleusercontent.com/aida/AP1WRLsx6bgk3dFcugn4BexIeyfW3pcB5BpHxpS5IDkJ4Q2M_Pi3JZjSSnrjoZ8xnhTwhRccGxmRCN9Hk3Y3dkUIWcG6zQksWJ-OrOIuCuwAVzb8c0z2CocCVNUEiuon0CUTt26Rhc2gv_stmk-yJQX3vB20UrWJQ9APvmAWnMfjEdLaxR6YMgAFG-mxFYOAkPpXpCFHP43nvuxw_QacmZUUh8KvS661-kYDJXx50HCVuRCkDDGvzQwSZ3V5Tg';
    $local_mock = __DIR__ . '/img/mockup.png';
    $local_custom = __DIR__ . '/img/hero-custom.png';
    if (file_exists($local_mock)) {
        $hero_src = app_url('img/mockup.png');
    } elseif (file_exists($local_custom)) {
        $hero_src = app_url('img/hero-custom.png');
    } else {
        $hero_src = $remote_hero;
    }
?>
<img alt="EduSafe AI Dashboard Mockup" class="rounded-xl shadow-2xl border border-white/20 w-full object-cover hero-mockup" src="<?php echo h($hero_src); ?>" onerror="this.onerror=null;this.src='<?php echo h(app_url('img/hero-placeholder.svg')); ?>';">
</div>
</div>
</div>
</section>

<?php include __DIR__ . "/includes/landing-footer.php"; ?>
