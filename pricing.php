<?php
$landing_page = "pricing";
include __DIR__ . "/includes/landing-head.php";
?>
<style>
	.pricing-page {
		background: #eff4ff;
	}

	.pricing-page .pricing-heading {
		max-width: 760px;
		margin: 0 auto 44px;
		padding: 0 24px;
		text-align: center;
	}

	.pricing-page .pricing-heading h2 {
		color: #121c2a;
		font-size: clamp(28px, 4vw, 42px);
		line-height: 1.2;
		font-weight: 800;
	}

	.pricing-page .pricing-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 24px;
		max-width: 1180px;
		margin: 0 auto;
		padding: 0 40px;
		align-items: stretch;
	}

	.pricing-page .pricing-card {
		position: relative;
		display: flex;
		flex-direction: column;
		min-height: 460px;
		padding: 32px;
		background: #ffffff;
		border: 1px solid #d9e3f6;
		border-radius: 8px;
		box-shadow: 0 18px 44px rgba(18, 28, 42, 0.08);
		text-align: left;
	}

	.pricing-page .pricing-card-featured {
		background: #2563eb;
		border-color: #2563eb;
		color: #ffffff;
		box-shadow: 0 24px 60px rgba(37, 99, 235, 0.26);
	}

	.pricing-page .popular-badge {
		display: inline-flex;
		width: fit-content;
		margin: -8px 0 14px;
		padding: 7px 12px;
		color: #0f2447;
		background: #facc15;
		border-radius: 999px;
		font-size: 13px;
		line-height: 1;
		font-weight: 800;
	}

	.pricing-page .pricing-card h4,
	.pricing-page .pricing-card .text-display-lg,
	.pricing-page .pricing-card p {
		text-align: center;
	}

	.pricing-page .pricing-card h4 {
		margin-bottom: 14px;
		color: inherit;
		font-size: 21px;
		font-weight: 800;
	}

	.pricing-page .pricing-card .text-display-lg {
		display: flex;
		align-items: baseline;
		justify-content: center;
		gap: 4px;
		margin-bottom: 18px;
		font-size: clamp(40px, 5vw, 52px);
		line-height: 1;
		font-weight: 800;
		color: inherit;
	}

	.pricing-page .pricing-card .text-display-lg span {
		font-size: 15px;
		font-weight: 700;
		opacity: 0.82;
	}

	.pricing-page .pricing-card p {
		min-height: 44px;
		margin-bottom: 28px;
		color: #434655;
	}

	.pricing-page .pricing-card-featured p {
		color: rgba(255, 255, 255, 0.9);
	}

	.pricing-page .pricing-card ul {
		display: flex;
		flex-direction: column;
		gap: 14px;
		margin: 0 0 28px;
		padding: 0;
		list-style: none;
	}

	.pricing-page .pricing-card li {
		display: flex;
		align-items: flex-start;
		gap: 10px;
		color: #121c2a;
		font-weight: 600;
		line-height: 1.45;
	}

	.pricing-page .pricing-card-featured li {
		color: #ffffff;
	}

	.pricing-page .pricing-card .material-symbols-outlined {
		flex: 0 0 auto;
		color: #004ac6;
		font-size: 20px;
		line-height: 1.2;
	}

	.pricing-page .pricing-card-featured .material-symbols-outlined {
		color: #facc15;
	}

	.pricing-page .pricing-card a {
		display: inline-flex !important;
		align-items: center;
		justify-content: center;
		width: 100%;
		min-height: 48px;
		margin-top: auto;
		padding: 12px 18px;
		border-radius: 8px;
		border: 1px solid #004ac6;
		color: #004ac6;
		background: #ffffff;
		text-align: center;
		font-weight: 800;
		text-decoration: none;
		transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
	}

	.pricing-page .pricing-card-featured a {
		border-color: #facc15;
		color: #0b1726;
		background: #facc15;
		box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
	}

	.pricing-page .pricing-card a:hover {
		transform: translateY(-2px);
		box-shadow: 0 14px 32px rgba(18, 28, 42, 0.12);
	}

	@media (max-width: 980px) {
		.pricing-page .pricing-grid {
			grid-template-columns: repeat(2, minmax(0, 1fr));
			padding: 0 24px;
		}

		.pricing-page .pricing-card:last-child {
			grid-column: 1 / -1;
			max-width: 520px;
			justify-self: center;
			width: 100%;
		}
	}

	@media (max-width: 640px) {
		.pricing-page .pricing-grid {
			grid-template-columns: 1fr;
			padding: 0 16px;
		}

		.pricing-page .pricing-card,
		.pricing-page .pricing-card:last-child {
			grid-column: auto;
			max-width: none;
			min-height: auto;
			padding: 24px;
		}
	}
</style>
<!-- Pricing Section -->
<section id="pricing" class="pricing-page py-stack-xl bg-surface-container-low">
	<div class="pricing-heading">
		<h2 class="font-headline-xl text-headline-xl">Các kế hoạch linh hoạt cho mọi tổ chức</h2>
	</div>
	<div class="pricing-grid">
		<!-- Basic -->
		<div class="pricing-card bg-surface-container-lowest text-center">
			<h4 class="font-headline-md text-headline-md mb-stack-sm">Gói Bình thường</h4>
			<div class="text-display-lg text-on-surface mb-stack-md">199K<span class="text-body-md text-on-surface-variant">/tháng</span></div>
			<p class="text-body-sm text-on-surface-variant mb-stack-lg">Giải pháp cơ bản phù hợp cho trường học nhỏ và lớp học thử nghiệm.</p>
			<ul class="text-left space-y-3 mb-stack-xl">
				<li class="flex gap-2"><span class="material-symbols-outlined text-primary text-sm">done</span> Khảo sát hàng tháng</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-primary text-sm">done</span> Bảng điều khiển khí hậu</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-primary text-sm">done</span> Cảnh báo qua email</li>
			</ul>
			<a class="block w-full py-3 rounded-lg border border-primary text-primary font-label-md" href="https://zalo.me/0377487457">Mua ngay</a>
		</div>
		<!-- Plus -->
		<div class="pricing-card pricing-card-featured bg-primary-container text-white text-center">
			<div class="popular-badge">Phổ biến nhất</div>
			<h4 class="font-headline-md text-headline-md mb-stack-sm">Gói Plus</h4>
			<div class="text-display-lg mb-stack-md">499K<span class="text-body-md opacity-80">/tháng</span></div>
			<p class="text-body-sm opacity-90 mb-stack-lg">Gói đầy đủ cho phân tích AI, heatmap và hỗ trợ nâng cao.</p>
			<ul class="text-left space-y-3 mb-stack-xl">
				<li class="flex gap-2"><span class="material-symbols-outlined text-sm">done</span> AI Check-in hàng ngày</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-sm">done</span> Bản đồ nhiệt khuôn viên</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-sm">done</span> Hệ thống Cảnh báo Cố vấn</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-sm">done</span> Chatbot Hỗ trợ</li>
			</ul>
			<a class="block w-full py-3 rounded-lg bg-yellow-400 text-slate-950 font-label-md shadow-lg hover:bg-yellow-300 transition-colors" href="https://zalo.me/0377487457">Mua ngay</a>
		</div>
		<!-- Enterprise -->
		<div class="pricing-card bg-surface-container-lowest text-center">
			<h4 class="font-headline-md text-headline-md mb-stack-sm">Doanh nghiệp</h4>
			<div class="text-display-lg text-on-surface mb-stack-md">Tùy chỉnh</div>
			<p class="text-body-sm text-on-surface-variant mb-stack-lg">Hỗ trợ đa khuôn viên và tích hợp API sâu.</p>
			<ul class="text-left space-y-3 mb-stack-xl">
				<li class="flex gap-2"><span class="material-symbols-outlined text-primary text-sm">done</span> Không giới hạn khuôn viên</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-primary text-sm">done</span> Mô hình AI tùy chỉnh</li>
				<li class="flex gap-2"><span class="material-symbols-outlined text-primary text-sm">done</span> Hỗ trợ tận tâm 24/7</li>
			</ul>
			<a class="block w-full py-3 rounded-lg border border-primary text-primary font-label-md" href="https://zalo.me/0377487457">Liên hệ</a>
		</div>
	</div>
</section>

<?php include __DIR__ . "/includes/landing-footer.php"; ?>
