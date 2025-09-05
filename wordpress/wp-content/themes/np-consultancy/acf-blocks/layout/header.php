
<?php
// Language switch logic: generate RU/EN URLs based on /en prefix and ACF toggle
$translation_ready = get_field('translation_ready');
// Treat unset as enabled by default
if ($translation_ready === null) {
	$translation_ready = true;
}
$request_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($request_uri, PHP_URL_PATH);
$query = parse_url($request_uri, PHP_URL_QUERY);
if (!$path) { $path = '/'; }
$path = '/' . ltrim($path, '/');
$is_en = (strpos($path, '/en') === 0) && (strlen($path) === 3 || substr($path, 0, 4) === '/en/');
if ($is_en) {
	$ru_path = substr($path, 3);
	if ($ru_path === false || $ru_path === '') { $ru_path = '/'; }
	$en_path = $path;
} else {
	$en_path = '/en' . ($path === '/' ? '' : $path);
	$ru_path = $path;
}
$home = site_url();
$en_url = $home . $en_path . ($query ? ('?' . $query) : '');
$ru_url = $home . $ru_path . ($query ? ('?' . $query) : '');
$current_lang_label = $is_en ? 'Eng' : 'Rus';
$other_lang_label = $is_en ? 'Rus' : 'Eng';
$other_lang_url = $is_en ? $ru_url : $en_url;

// ACF-driven header assets and controls
$header_logo = get_field('header_logo'); // url
if (!$header_logo) {
	$header_logo = get_template_directory_uri() . '/assets/images/logo.svg?v=123';
}


$btn_label = trim((string) get_field('header_button_label'));
if ($btn_label === '') { $btn_label = 'Бесплатная консультация'; }
$btn_url = get_field('header_button_url');
if (!$btn_url) { $btn_url = 'https://t.me/npconsultancy'; }
$btn_onclick = trim((string) get_field('header_button_onclick'));
// Keep existing analytics onclick if empty
if ($btn_onclick === '') { $btn_onclick = "ym(102231592,'reachGoal','telegram_click')"; }
?>

<header class="site-header">
			<div class="container">
				<div class="site-header__body">
					<div class="site-header__logo">
						<img width="74" height="48" src="<?= esc_url($header_logo); ?>" alt="<?= esc_attr__('Logo', 'np-consultancy'); ?>" title="<?= esc_attr__('Logo', 'np-consultancy'); ?>" />
					</div>
					<div class="site-header__overlay"></div>
					<div class="site-header__panel">
						<div class="site-header__panel-top">
							<div class="site-header__logo">
								<img width="74" height="48" src="<?= esc_url($header_logo); ?>" alt="<?= esc_attr__('Logo', 'np-consultancy'); ?>" title="<?= esc_attr__('Logo', 'np-consultancy'); ?>" />
							</div>
							<button type="button" class="site-header__panel-close"></button>
						</div>
						<nav class="site-header__menu menu">
							<ul class="menu__list">
								<?php if (have_rows('header_menu')): ?>
									<?php while (have_rows('header_menu')): the_row();
										$label = get_sub_field('menu_label');
		$url = (string) get_sub_field('menu_url');
		$onclick = trim((string) get_sub_field('menu_onclick'));
		$data_anchor = (strpos($url, '#') === 0) ? ' data-anchor' : '';
									?>
										<li class="menu__item">
											<a<?= $data_anchor; ?> href="<?= esc_url($url ?: '#'); ?>" class="menu__link"<?= $onclick ? ' onclick="' . esc_attr($onclick) . '"' : ''; ?>><?= esc_html($label ?: ''); ?></a>
										</li>
									<?php endwhile; ?>
								<?php else: ?>
									<li class="menu__item">
										<a data-anchor href="#services" onclick="ym(102231592,'reachGoal','show_services_section')" class="menu__link">Услуги</a>
									</li>
									<li class="menu__item">
										<a data-anchor href="#for-whom" class="menu__link">Для кого</a>
									</li>
									<li class="menu__item">
										<a data-anchor href="#advantages" class="menu__link">Преимущества</a>
									</li>
									<li class="menu__item">
										<a data-anchor href="#why-uae" class="menu__link">Почему ОАЭ</a>
									</li>
									<li class="menu__item">
										<a data-anchor href="#faqs" class="menu__link">Вопросы и ответы</a>
									</li>
									<li class="menu__item">
										<a data-anchor href="#contacts" onclick="ym(102231592,'reachGoal','show_contacts_section')" class="menu__link">Контакты</a>
									</li>
								<?php endif; ?>
							</ul>
							<?php if ($translation_ready): ?>
							<div data-fold class="site-header__languages languages">
								<button data-fold-btn class="languages__button">
									<span class="languages__button-text"><?= esc_html($current_lang_label); ?></span>
									<span class="languages__button-arrow">
										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path
												d="M12 18C10.9325 18 10.2717 17.3546 9.57681 16.6749L0.502691 7.84655C-0.167564 7.19541 -0.167564 6.13946 0.502691 5.48835C1.17178 4.83722 2.25683 4.83722 2.92588 5.48835L12 14.3156L21.0741 5.48835C21.7432 4.83722 22.8283 4.83722 23.4973 5.48835C24.1676 6.13949 24.1676 7.19544 23.4973 7.84655L14.4232 16.6749C13.7283 17.3546 13.0675 18 12 18Z"
												fill="currentColor" />
										</svg>
									</span>
								</button>
								<div data-fold-content class="languages__wrapper">
									<ul class="languages__list">
										<?php if ($is_en): ?>
											<li class="languages__item">
												<a href="<?= esc_url($ru_url); ?>" class="languages__link">Rus</a>
											</li>
											<li class="languages__item">
												<span class="languages__link is-current">Eng</span>
											</li>
										<?php else: ?>
											<li class="languages__item">
												<span class="languages__link is-current">Rus</span>
											</li>
											<li class="languages__item">
												<a href="<?= esc_url($en_url); ?>" class="languages__link">Eng</a>
											</li>
										<?php endif; ?>
									</ul>
								</div>
							</div>
							<?php endif; ?>
						</nav>
						<button  class="site-header__button np-button np-button--secondary open-modal-button" data-open-modal-with-id="modal-form" onclick="<?= esc_attr($btn_onclick); ?>"><?= esc_html($btn_label); ?></button>
					</div>
					<button type="button" class="site-header__burger burger">
						<span class="burger__line"></span>
					</button>
				</div>
			</div>
		</header>