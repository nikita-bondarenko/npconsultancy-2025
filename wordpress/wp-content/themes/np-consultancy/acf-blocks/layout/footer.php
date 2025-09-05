<?php
// ACF fields for Footer block
$logo_url = get_field('footer_logo'); // image URL
// Fallback to theme asset if not set
if (!$logo_url) {
	$logo_url = get_template_directory_uri() . '/assets/images/logo-white.svg';
}
?>

<footer id="footer-section" class="site-footer">
	<div class="container">
		<div class="site-footer__wrapper">
			<div class="site-footer__body">
				<div class="site-footer__logo">
					<img width="74" height="48" src="<?= esc_url($logo_url); ?>" alt="<?= esc_attr__('Logo', 'np-consultancy'); ?>" title="<?= esc_attr__('Logo', 'np-consultancy'); ?>" />
				</div>
				<nav class="site-footer__navigation">
					<ul class="site-footer__menu menu-footer">
						<?php if (have_rows('footer_menu')): ?>
							<?php while (have_rows('footer_menu')): the_row();
								$label = get_sub_field('menu_label');
								$url = (string) get_sub_field('menu_url');
								$onclick = trim((string) get_sub_field('menu_onclick'));
								$data_anchor = (strpos($url, '#') === 0) ? ' data-anchor' : '';
							?>
								<li class="menu-footer__item">
									<a<?= $data_anchor; ?> href="<?= esc_url($url ?: '#'); ?>" class="menu-footer__link"<?= $onclick ? ' onclick="' . esc_attr($onclick) . '"' : ''; ?>>
										<?= esc_html($label ?: ''); ?>
									</a>
								</li>
							<?php endwhile; ?>
						<?php endif; ?>
					</ul>
					<ul class="site-footer__terms">
						<?php if (have_rows('footer_terms')): ?>
							<?php while (have_rows('footer_terms')): the_row();
								$t_label = get_sub_field('term_label');
								$t_url = get_sub_field('term_url');
							?>
								<li class="site-footer__terms-item">
									<a href="<?= esc_url($t_url ?: '#'); ?>" target="_blank" class="site-footer__term"><?= esc_html($t_label ?: ''); ?></a>
								</li>
							<?php endwhile; ?>
						<?php endif; ?>
					</ul>
				</nav>
			</div>
			<div class="site-footer__bottom">
				<?php
				// Ensure request path is available for language detection
				$request_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
				$path = parse_url($request_uri, PHP_URL_PATH);
				if (!$path) {
					$path = '/';
				}
				$path = '/' . ltrim($path, '/');
				$is_en = (strpos($path, '/en') === 0) && (strlen($path) === 3 || substr($path, 0, 4) === '/en/');

				$copyright_text = $is_en
					? 'All rights reserved'
					: __('Все права защищены', 'np-consultancy');
				?>
				<p class="site-footer__copyright">© <?= esc_html(date('Y')); ?> <?= esc_html($copyright_text); ?></p>
				<?php
				$creator_prefix = trim((string) get_field('footer_creator_prefix'));
				$creator_prefix = $creator_prefix !== '' ? $creator_prefix : ($is_en ? 'Design & development — ' : 'Дизайн и разработка — ');
				$creator_link_label = trim((string) get_field('footer_creator_link_label'));
				$creator_link_label = $creator_link_label !== '' ? $creator_link_label : 'B.ART';
				$creator_link_url = get_field('footer_creator_link_url');
				$creator_link_url = $creator_link_url ? $creator_link_url : 'https://bart-group.com/';
				?>
				<p class="site-footer__creator">
					<?= esc_html($creator_prefix); ?>&nbsp;<a target="_blank" href="<?= esc_url($creator_link_url); ?>"><strong><?= esc_html($creator_link_label); ?></strong></a>
				</p>
			</div>
		</div>
	</div>
</footer>