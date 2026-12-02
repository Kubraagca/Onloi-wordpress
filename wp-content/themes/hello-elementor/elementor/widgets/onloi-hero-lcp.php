<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Onloi_Hero_LCP_Widget extends \Elementor\Widget_Base {

	public function get_name() { return 'onloi_hero_lcp'; }
	public function get_title() { return 'Onloi Hero (LCP Optimized)'; }
	public function get_icon() { return 'eicon-banner'; }
	public function get_categories() { return ['general']; }

	/**
	 * CSS'i HEAD'e alıyoruz (Elementor bu handle'ı head'de basar).
	 * Dinamik değerler (renk/pos/zoom) wrapper'da CSS variable olarak gelir.
	 */
	public function get_style_depends() {
		$handle = 'onloi-hero-lcp';
		if ( ! wp_style_is( $handle, 'registered' ) ) {
			wp_register_style( $handle, false, [], null );

			$css = '
.onloi-hero{position:relative;isolation:isolate}
.onloi-hero__stage{position:relative;min-height:640px;overflow:hidden;border-radius:0}
.onloi-hero__bg{
  position:absolute;inset:0;width:100%;height:100%;
  object-fit:cover;
  object-position: var(--onloi-posx,52%) var(--onloi-posy,45%);
  transform: scale(var(--onloi-zoom,.92)) translateZ(0);
}
.onloi-hero__shade{
  position:absolute;inset:0;
  background:linear-gradient(90deg,
    rgba(0,0,0,var(--onloi-ovl,.62)) 0%,
    rgba(0,0,0,var(--onloi-ovl2,.44)) 42%,
    rgba(0,0,0,.12) 70%,
    rgba(0,0,0,.04) 100%);
  pointer-events:none
}
.onloi-hero__wrap{position:relative;max-width:1240px;margin:0 auto;padding:86px 20px 0}
.onloi-hero__grid{display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:26px}
.onloi-hero__kicker{font-size:12px;letter-spacing:.22em;text-transform:uppercase;color:rgba(255,255,255,.75)}
.onloi-hero__title{margin:14px 0 14px;font-weight:900;line-height:1.03;color:#fff;font-size:clamp(36px,4.6vw,66px)}
.onloi-hero__accent{color:var(--onloi-accent,#79BE20)}
.onloi-hero__desc{max-width:560px;color:rgba(255,255,255,.86);font-size:16px;line-height:1.7;margin:0 0 18px}
.onloi-hero__btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:12px 18px;border-radius:999px;background:var(--onloi-btn,#2b1b73);color:#fff;font-weight:800;text-decoration:none;box-shadow:0 10px 24px rgba(0,0,0,.22)}
.onloi-hero__btn:hover{filter:brightness(1.06)}

.onloi-hero__mockwrap{position:relative}
.onloi-hero__mock{
  position:absolute;
  right:-14px;
  bottom:-220px;
  width:min(520px,46vw);
  height:auto;
  filter:drop-shadow(0 18px 38px rgba(0,0,0,.28));
  transform:rotate(-2deg);
}

.onloi-hero__featwrap{position:absolute;left:0;right:0;bottom:15px;z-index:3}
.onloi-hero__featbar{
  max-width:1040px;margin:0 auto;padding:16px;border-radius:20px;
  background:rgba(0,0,0,.20);
  backdrop-filter:blur(14px);
  -webkit-backdrop-filter:blur(14px);
  box-shadow:0 18px 44px rgba(0,0,0,.24);
  border:1px solid rgba(255,255,255,.14);
  display:grid;grid-template-columns:repeat(3,1fr);gap:12px;
}
.onloi-hero__feat{
  display:grid;grid-template-columns:56px 1fr;gap:12px;align-items:center;color:#fff;
  padding:14px;border-radius:16px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);
}
.onloi-hero__ico{
  width:52px;height:52px;border-radius:999px;background:rgba(0,0,0,.22);
  display:grid;place-items:center;border:1px solid rgba(255,255,255,.14);
  box-shadow:0 10px 22px rgba(0,0,0,.18);
}
.onloi-hero__ico i{font-size:24px;line-height:1}
.onloi-hero__ico svg{width:26px;height:26px}
.onloi-hero__ft{font-weight:900;margin:0 0 4px;font-size:14px}
.onloi-hero__fd{margin:0;color:rgba(255,255,255,.82);font-size:12.8px;line-height:1.5}

@media(max-width:1100px){
  .onloi-hero__stage{min-height:620px}
  .onloi-hero__mock{bottom:-240px;right:-26px;width:min(480px,54vw)}
  .onloi-hero__left{text-align:center}
  .onloi-hero__desc{margin-left:auto;margin-right:auto}
  .onloi-hero__btn{margin-left:auto;margin-right:auto}
}
@media(max-width:960px){
  .onloi-hero__wrap{padding:64px 18px 0}
  .onloi-hero__grid{grid-template-columns:1fr}
  .onloi-hero__mockwrap{min-height:240px}
  .onloi-hero__mock{position:relative;right:auto;bottom:auto;margin-top:18px;width:min(520px,92vw);transform:rotate(0deg)}
  .onloi-hero__featwrap{position:relative;bottom:auto;margin-top:22px;padding:0 16px 18px}
  .onloi-hero__featbar{grid-template-columns:1fr;gap:12px;padding:14px;max-width:480px;background:rgba(0,0,0,.28)}
  .onloi-hero__feat{grid-template-columns:64px 1fr}
  .onloi-hero__ico{width:56px;height:56px}
  .onloi-hero__ico i{font-size:26px}
  .onloi-hero__ico svg{width:28px;height:28px}
  .onloi-hero__ft{font-size:15px;margin:0 0 6px}
  .onloi-hero__fd{font-size:13px;line-height:1.55}
}
			';
			wp_add_inline_style( $handle, $css );
		}
		return [ $handle ];
	}

	protected function register_controls() {
		$this->start_controls_section('content_section', [
			'label' => 'İçerik',
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		]);

		$this->add_control('bg_image', [
			'label'   => 'Hero Arkaplan Görseli (LCP)',
			'type'    => \Elementor\Controls_Manager::MEDIA,
			'default' => ['url' => ''],
		]);

		$this->add_control('bg_image_mobile', [
			'label'       => 'Hero Arkaplan Görseli (Mobil)',
			'type'        => \Elementor\Controls_Manager::MEDIA,
			'default'     => ['url' => ''],
			'description' => 'Mobilde farklı kadraj kullanmak için.',
		]);

		$this->add_control('bg_pos_x', [
			'label'      => 'Arkaplan X (0-100)',
			'type'       => \Elementor\Controls_Manager::SLIDER,
			'size_units' => ['%'],
			'range'      => ['%' => ['min' => 0, 'max' => 100]],
			'default'    => ['unit' => '%', 'size' => 52],
		]);

		$this->add_control('bg_pos_y', [
			'label'      => 'Arkaplan Y (0-100)',
			'type'       => \Elementor\Controls_Manager::SLIDER,
			'size_units' => ['%'],
			'range'      => ['%' => ['min' => 0, 'max' => 100]],
			'default'    => ['unit' => '%', 'size' => 45],
		]);

		$this->add_control('bg_zoom', [
			'label'       => 'Zoom (0.85 - 1.20)',
			'type'        => \Elementor\Controls_Manager::SLIDER,
			'range'       => ['px' => ['min' => 0.85, 'max' => 1.2, 'step' => 0.01]],
			'default'     => ['size' => 0.92],
		]);

		$this->add_control('mock_image', [
			'label'   => 'Telefon/Mockup Görseli',
			'type'    => \Elementor\Controls_Manager::MEDIA,
			'default' => ['url' => ''],
		]);

		$this->add_control('kicker', [
			'label'   => 'Üst Küçük Yazı',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'HER ZAMAN KONTROL ALTINDA',
		]);

		$this->add_control('title_white', [
			'label'   => 'Başlık (Beyaz 1)',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Onloi ile',
		]);

		$this->add_control('title_accent', [
			'label'   => 'Başlık (Yeşil)',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Akıllı Yaşamın',
		]);

		$this->add_control('title_white_2', [
			'label'   => 'Başlık (Beyaz 2)',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Kilitini Açın',
		]);

		$this->add_control('desc', [
			'label'   => 'Açıklama',
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Onloi ürettiği Akıllı Kilit ve Erişim Teknolojileriyle sizi daha iyi, daha kolay ve daha hızlı bir dünyaya davet ediyor.',
			'rows'    => 3,
		]);

		$this->add_control('btn_text', [
			'label'   => 'Buton Metni',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Daha Fazla Keşfet',
		]);

		$this->add_control('btn_url', [
			'label'   => 'Buton Linki',
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => ['url' => '#', 'is_external' => false, 'nofollow' => false],
		]);

		$this->add_control('accent_color', [
			'label'   => 'Vurgu Rengi',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#79BE20',
		]);

		$this->add_control('btn_color', [
			'label'   => 'Buton Rengi',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#2b1b73',
		]);

		$this->add_control('overlay_strength', [
			'label'   => 'Sol Gradient Koyuluk (0-1)',
			'type'    => \Elementor\Controls_Manager::NUMBER,
			'min'     => 0,
			'max'     => 1,
			'step'    => 0.05,
			'default' => 0.62,
		]);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control('f_icon', [
			'label'   => 'İkon',
			'type'    => \Elementor\Controls_Manager::ICONS,
			'default' => [
				'value'   => 'fas fa-lock',
				'library' => 'fa-solid',
			],
		]);

		$repeater->add_control('f_title', [
			'label'   => 'Başlık',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '24/7 Mobil Kontrol',
		]);

		$repeater->add_control('f_desc', [
			'label'   => 'Açıklama',
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => 'Dünyanın her yerinden anlık erişim ve yönetim imkânı sunar.',
		]);

		$this->add_control('features', [
			'label'       => 'Alt Özellikler (3 Kart)',
			'type'        => \Elementor\Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'default'     => [
				[
					'f_title' => 'Montaj Gerektirmeyen Donanım',
					'f_desc'  => 'Kolay kurulum sayesinde kapı, dolap ve geçiş sistemlerine hızlıca entegre olur.',
				],
				[
					'f_title' => '24/7 Mobil Kontrol',
					'f_desc'  => 'Dünyanın her yerinden anlık erişim ve yönetim imkânı sunar.',
				],
				[
					'f_title' => 'Yüksek Güvenlikli Akıllı Kilitler',
					'f_desc'  => 'Şifre, kart, parmak izi ve mobil uygulama ile çok katmanlı güvenlik sağlar.',
				],
			],
			'title_field' => '{{{ f_title }}}',
		]);

		$this->end_controls_section();
	}

	private function picture_tag_lcp($desktop_id, $desktop_url, $mobile_id, $mobile_url, $alt='') {

		$desktop_src    = $desktop_id ? wp_get_attachment_image_url($desktop_id, 'full') : $desktop_url;
		$desktop_srcset = $desktop_id ? wp_get_attachment_image_srcset($desktop_id, 'full') : '';
		$desktop_sizes  = '100vw';

		$mobile_src     = $mobile_id ? wp_get_attachment_image_url($mobile_id, 'large') : $mobile_url;
		$mobile_srcset  = $mobile_id ? wp_get_attachment_image_srcset($mobile_id, 'large') : '';

		if (!$desktop_src && !$mobile_src) return '';

		// width/height: attachment varsa metadata’dan al (daha doğru), yoksa fallback
		$w = 1920; $h = 900;
		if ($desktop_id) {
			$meta = wp_get_attachment_metadata($desktop_id);
			if (!empty($meta['width']) && !empty($meta['height'])) { $w = (int)$meta['width']; $h = (int)$meta['height']; }
		} elseif ($mobile_id) {
			$meta = wp_get_attachment_metadata($mobile_id);
			if (!empty($meta['width']) && !empty($meta['height'])) { $w = (int)$meta['width']; $h = (int)$meta['height']; }
		}

		$alt_t = $desktop_id ? get_post_meta($desktop_id, '_wp_attachment_image_alt', true) : '';
		$alt_u = $alt_t ? $alt_t : $alt;

		$fallback = $desktop_src ?: $mobile_src;

		$html  = '<picture>';

		if ($mobile_src) {
			$html .= '<source media="(max-width: 960px)" srcset="' . esc_attr($mobile_srcset ?: $mobile_src) . '" sizes="100vw">';
		}
		if ($desktop_srcset) {
			$html .= '<source media="(min-width: 961px)" srcset="' . esc_attr($desktop_srcset) . '" sizes="' . esc_attr($desktop_sizes) . '">';
		}

		// LCP img: eager + fetchpriority high
		$html .= '<img class="onloi-hero__bg" src="' . esc_url($fallback) . '"'
			. ' width="' . (int)$w . '" height="' . (int)$h . '"'
			. ' alt="' . esc_attr($alt_u) . '"'
			. ' decoding="async" fetchpriority="high" loading="eager" />';

		$html .= '</picture>';

		return $html;
	}

	private function img_tag_mock($id, $url, $alt='') {
		if ($id) {
			$src    = wp_get_attachment_image_url($id, 'large');
			$srcset = wp_get_attachment_image_srcset($id, 'full');
			$sizes  = '(max-width: 960px) 70vw, 520px';
			$alt_t  = get_post_meta($id, '_wp_attachment_image_alt', true);
			$alt_u  = $alt_t ? $alt_t : $alt;

			return sprintf(
				'<img class="onloi-hero__mock" src="%1$s" srcset="%2$s" sizes="%3$s" width="560" height="760" alt="%4$s" loading="lazy" decoding="async" />',
				esc_url($src),
				esc_attr($srcset),
				esc_attr($sizes),
				esc_attr($alt_u)
			);
		}

		if ($url) {
			return sprintf(
				'<img class="onloi-hero__mock" src="%1$s" width="560" height="760" alt="%2$s" loading="lazy" decoding="async" />',
				esc_url($url),
				esc_attr($alt)
			);
		}
		return '';
	}

	protected function render() {

		$s = $this->get_settings_for_display();

		$bg_id   = !empty($s['bg_image']['id']) ? (int)$s['bg_image']['id'] : 0;
		$bg_url  = !empty($s['bg_image']['url']) ? $s['bg_image']['url'] : '';

		$bgm_id  = !empty($s['bg_image_mobile']['id']) ? (int)$s['bg_image_mobile']['id'] : 0;
		$bgm_url = !empty($s['bg_image_mobile']['url']) ? $s['bg_image_mobile']['url'] : '';

		$mk_id   = !empty($s['mock_image']['id']) ? (int)$s['mock_image']['id'] : 0;
		$mk_url  = !empty($s['mock_image']['url']) ? $s['mock_image']['url'] : '';

		$accent  = !empty($s['accent_color']) ? $s['accent_color'] : '#79BE20';
		$btnc    = !empty($s['btn_color']) ? $s['btn_color'] : '#2b1b73';
		$ovl     = isset($s['overlay_strength']) ? (float)$s['overlay_strength'] : 0.62;

		$posx    = !empty($s['bg_pos_x']['size']) ? (float)$s['bg_pos_x']['size'] : 52;
		$posy    = !empty($s['bg_pos_y']['size']) ? (float)$s['bg_pos_y']['size'] : 45;
		$zoom    = !empty($s['bg_zoom']['size']) ? (float)$s['bg_zoom']['size'] : 0.92;

		// 2. gradient rengi (ovl - 0.18) clamp
		$ovl2 = max(0, min(1, $ovl - 0.18));

		$btn_url = !empty($s['btn_url']['url']) ? $s['btn_url']['url'] : '#';

		$rel_parts = [];
		if (!empty($s['btn_url']['nofollow'])) $rel_parts[] = 'nofollow';
		if (!empty($s['btn_url']['is_external'])) $rel_parts[] = 'noopener';
		$rel_attr = $rel_parts ? ' rel="' . esc_attr(implode(' ', array_unique($rel_parts))) . '"' : '';
		$tgt_attr = !empty($s['btn_url']['is_external']) ? ' target="_blank"' : '';

		$features = (!empty($s['features']) && is_array($s['features'])) ? $s['features'] : [];

		// CSS variables ile dinamik stil (küçük, hızlı)
		$vars = sprintf(
			'--onloi-accent:%1$s;--onloi-btn:%2$s;--onloi-ovl:%3$s;--onloi-ovl2:%4$s;--onloi-posx:%5$s%%;--onloi-posy:%6$s%%;--onloi-zoom:%7$s;',
			esc_attr($accent),
			esc_attr($btnc),
			esc_attr($ovl),
			esc_attr($ovl2),
			esc_attr($posx),
			esc_attr($posy),
			esc_attr($zoom)
		);

		echo '<section class="onloi-hero" style="' . esc_attr($vars) . '">';
		echo '  <div class="onloi-hero__stage">';

		// LCP image: eager, fetchpriority high
		echo $this->picture_tag_lcp($bg_id, $bg_url, $bgm_id, $bgm_url, 'Hero background');

		echo '    <div class="onloi-hero__shade" aria-hidden="true"></div>';

		echo '    <div class="onloi-hero__wrap">';
		echo '      <div class="onloi-hero__grid">';

		echo '        <div class="onloi-hero__left">';
		if (!empty($s['kicker'])) {
			echo '          <div class="onloi-hero__kicker">' . esc_html($s['kicker']) . '</div>';
		}

		echo '          <h1 class="onloi-hero__title">';
		echo '            <span>' . esc_html($s['title_white']) . ' </span>';
		echo '            <span class="onloi-hero__accent">' . esc_html($s['title_accent']) . '</span><br />';
		echo '            <span>' . esc_html($s['title_white_2']) . '</span>';
		echo '          </h1>';

		if (!empty($s['desc'])) {
			echo '          <p class="onloi-hero__desc">' . esc_html($s['desc']) . '</p>';
		}

		if (!empty($s['btn_text'])) {
			echo '          <a class="onloi-hero__btn" href="' . esc_url($btn_url) . '"' . $tgt_attr . $rel_attr . '>';
			echo esc_html($s['btn_text']);
			echo '          </a>';
		}
		echo '        </div>';

		echo '        <div class="onloi-hero__mockwrap">';
		if ($mk_id || $mk_url) echo $this->img_tag_mock($mk_id, $mk_url, 'App preview');
		echo '        </div>';

		echo '      </div>';
		echo '    </div>';

		if (!empty($features)) {
			echo '    <div class="onloi-hero__featwrap">';
			echo '      <div class="onloi-hero__featbar">';
			$i = 0;
			foreach ($features as $f) {
				if ($i >= 3) break;

				echo '        <div class="onloi-hero__feat">';
				echo '          <div class="onloi-hero__ico" aria-hidden="true">';
				if (!empty($f['f_icon']['value'])) {
					\Elementor\Icons_Manager::render_icon( $f['f_icon'], [ 'aria-hidden' => 'true' ] );
				}
				echo '          </div>';
				echo '          <div>';
				echo '            <div class="onloi-hero__ft">' . esc_html($f['f_title']) . '</div>';
				echo '            <p class="onloi-hero__fd">' . esc_html($f['f_desc']) . '</p>';
				echo '          </div>';
				echo '        </div>';

				$i++;
			}
			echo '      </div>';
			echo '    </div>';
		}

		echo '  </div>';
		echo '</section>';
	}
}