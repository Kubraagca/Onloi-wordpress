<?php
if ( ! defined('ABSPATH') ) exit;

class Onloi_Career_Page_Widget extends \Elementor\Widget_Base {

  public function get_name() { return 'onloi_career_page'; }
  public function get_title() { return 'Onloi - Career Page'; }
  public function get_icon() { return 'eicon-site-title'; }
  public function get_categories() { return ['general']; }

  public function get_style_depends() { return ['onloi-career-page']; }
  public function get_script_depends() { return ['onloi-career-page']; }

  protected function register_controls() {

    /* HERO */
    $this->start_controls_section('hero', [
      'label' => 'Hero',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $this->add_control('badge', [
      'label' => 'Badge',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Onloi Kariyer',
      'label_block' => true,
    ]);

    $this->add_control('title', [
      'label' => 'Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Geleceği Birlikte Tasarlayalım',
      'label_block' => true,
    ]);

    $this->add_control('desc', [
      'label' => 'Açıklama',
      'type' => \Elementor\Controls_Manager::TEXTAREA,
      'default' => 'Farklı bakış açılarını seviyoruz. İnovasyonu, saygıyı ve sonuç odaklı çalışmayı aynı masada buluşturuyoruz.',
      'rows' => 4,
    ]);

    $this->add_control('hero_image', [
      'label' => 'Hero Görsel',
      'type' => \Elementor\Controls_Manager::MEDIA,
      'default' => ['url' => ''],
    ]);

    $this->add_control('btn_positions_text', [
      'label' => 'Buton 1 Yazı',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Açık Pozisyonlar',
    ]);

    $this->add_control('btn_positions_anchor', [
      'label' => 'Buton 1 Anchor',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => '#acik-pozisyonlar',
      'description' => 'Sayfa içinde kaydırma için (ör: #acik-pozisyonlar)',
    ]);

    $this->add_control('btn_faq_text', [
      'label' => 'Buton 2 Yazı',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Sık Sorulanlar',
    ]);

    $this->add_control('btn_faq_anchor', [
      'label' => 'Buton 2 Anchor',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => '#sss',
    ]);

    $this->end_controls_section();


    /* STATS */
    $this->start_controls_section('stats', [
      'label' => 'İstatistik Kartları',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $rep_stats = new \Elementor\Repeater();

    $rep_stats->add_control('big', [
      'label' => 'Büyük Değer',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => '20+ Proje',
      'label_block' => true,
    ]);

    $rep_stats->add_control('small', [
      'label' => 'Alt Metin',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Canlı ürün & çözümler',
      'label_block' => true,
    ]);

    $this->add_control('stats_items', [
      'label' => 'Kartlar',
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $rep_stats->get_controls(),
      'default' => [
        ['big' => '20+ Proje', 'small' => 'Canlı ürün & çözümler'],
        ['big' => '8 Takım', 'small' => 'Disiplinler arası yapı'],
        ['big' => '%100 Hibrit', 'small' => 'Esnek çalışma'],
      ],
      'title_field' => '{{{ big }}}',
    ]);

    $this->end_controls_section();


    /* WHY ONLOI */
    $this->start_controls_section('why', [
      'label' => 'Neden Onloi?',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $this->add_control('why_title', [
      'label' => 'Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Neden Onloi?',
      'label_block' => true,
    ]);

    $this->add_control('why_tag', [
      'label' => 'Etiket (yeşil)',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Yeni',
    ]);

    $this->add_control('why_desc', [
      'label' => 'Açıklama',
      'type' => \Elementor\Controls_Manager::TEXTAREA,
      'default' => 'Kültürümüzü üç temel ilke taşır: öğrenme merakı, etkili iletişim ve kullanıcıya değer.',
      'rows' => 3,
    ]);

    $rep_why = new \Elementor\Repeater();

    $rep_why->add_control('icon_emoji', [
      'label' => 'İkon (emoji ya da kısa metin)',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => '💡',
    ]);

    $rep_why->add_control('title', [
      'label' => 'Kart Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Yenilikçi Kültür',
      'label_block' => true,
    ]);

    $rep_why->add_control('desc', [
      'label' => 'Kart Açıklama',
      'type' => \Elementor\Controls_Manager::TEXTAREA,
      'default' => 'Deney yaparız, ölçeriz, tekrarlarız. Fikirler hiyerarşiden önce gelir.',
      'rows' => 3,
    ]);

    $this->add_control('why_cards', [
      'label' => 'Kartlar',
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $rep_why->get_controls(),
      'default' => [
        ['icon_emoji'=>'💡','title'=>'Yenilikçi Kültür','desc'=>'Deney yaparız, ölçeriz, tekrarlarız. Fikirler hiyerarşiden önce gelir.'],
        ['icon_emoji'=>'📈','title'=>'Kariyer Rotası','desc'=>'Mentorluk, eğitim bütçesi ve gelişim planları ile somut ilerleme.'],
        ['icon_emoji'=>'🛡️','title'=>'Güvenli Alan','desc'=>'Şeffaf geri bildirim, saygı ve sorumluluk odaklı ekip çalışması.'],
      ],
      'title_field' => '{{{ title }}}',
    ]);

    $this->end_controls_section();


    /* PROCESS */
    $this->start_controls_section('process', [
      'label' => 'Başvuru Süreci',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $this->add_control('process_title', [
      'label' => 'Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Başvuru Süreci',
      'label_block' => true,
    ]);

    $rep_steps = new \Elementor\Repeater();
    $rep_steps->add_control('step_title', [
      'label' => 'Adım Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Başvuru',
      'label_block' => true,
    ]);
    $rep_steps->add_control('step_desc', [
      'label' => 'Adım Açıklama',
      'type' => \Elementor\Controls_Manager::TEXTAREA,
      'default' => 'Kısa formu doldur, CV/portfolyonu ekle.',
      'rows' => 2,
    ]);

    $this->add_control('process_steps', [
      'label' => 'Adımlar',
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $rep_steps->get_controls(),
      'default' => [
        ['step_title'=>'Başvuru','step_desc'=>'Kısa formu doldur, CV/portfolyonu ekle.'],
        ['step_title'=>'Ön Değerlendirme','step_desc'=>'Profilini role ve takıma göre inceleriz.'],
        ['step_title'=>'Teknik/Deneyim','step_desc'=>'Mini görev veya teknik sohbet.'],
        ['step_title'=>'Kültür Eşleşmesi','step_desc'=>'Ekip görüşmesi + geri bildirim.'],
      ],
      'title_field' => '{{{ step_title }}}',
    ]);

    $this->end_controls_section();


    /* OPEN POSITIONS */
    $this->start_controls_section('positions', [
      'label' => 'Açık Pozisyonlar',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $this->add_control('positions_title', [
      'label' => 'Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Açık Pozisyonlar',
      'label_block' => true,
    ]);

    $this->add_control('positions_desc', [
      'label' => 'Açıklama',
      'type' => \Elementor\Controls_Manager::TEXTAREA,
      'default' => 'İlgini çeken rolü seç ve başvurunu tamamla.',
      'rows' => 2,
    ]);

    $rep_pos = new \Elementor\Repeater();
    $rep_pos->add_control('pos_title', [
      'label' => 'Pozisyon',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Frontend Developer',
      'label_block' => true,
    ]);
    $rep_pos->add_control('pos_team', [
      'label' => 'Takım',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Product',
    ]);
    $rep_pos->add_control('pos_location', [
      'label' => 'Lokasyon',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Hibrit',
    ]);
    $rep_pos->add_control('pos_type', [
      'label' => 'Tip',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Tam Zamanlı',
    ]);
    $rep_pos->add_control('pos_url', [
      'label' => 'Detay Link',
      'type' => \Elementor\Controls_Manager::URL,
      'placeholder' => 'https://...',
      'show_external' => true,
      'default' => ['url' => '', 'is_external' => true, 'nofollow' => true],
    ]);

    $this->add_control('positions_items', [
      'label' => 'Pozisyon Listesi',
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $rep_pos->get_controls(),
      'default' => [
        ['pos_title'=>'Frontend Developer','pos_team'=>'Product','pos_location'=>'Hibrit','pos_type'=>'Tam Zamanlı','pos_url'=>['url'=>'#']],
        ['pos_title'=>'UI/UX Designer','pos_team'=>'Design','pos_location'=>'Remote','pos_type'=>'Tam Zamanlı','pos_url'=>['url'=>'#']],
        ['pos_title'=>'Backend Developer','pos_team'=>'Platform','pos_location'=>'Hibrit','pos_type'=>'Tam Zamanlı','pos_url'=>['url'=>'#']],
      ],
      'title_field' => '{{{ pos_title }}}',
    ]);

    $this->end_controls_section();


    /* FAQ */
    $this->start_controls_section('faq', [
      'label' => 'Sıkça Sorulan Sorular',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $this->add_control('faq_title', [
      'label' => 'Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Sıkça Sorulan Sorular',
      'label_block' => true,
    ]);

    $rep_faq = new \Elementor\Repeater();
    $rep_faq->add_control('q', [
      'label' => 'Soru',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Süreç ne kadar sürüyor?',
      'label_block' => true,
    ]);
    $rep_faq->add_control('a', [
      'label' => 'Cevap',
      'type' => \Elementor\Controls_Manager::TEXTAREA,
      'default' => 'Genellikle 1–2 hafta içinde tüm adımlar tamamlanır. Rol ve yoğunluğa göre değişebilir.',
      'rows' => 3,
    ]);

    $this->add_control('faq_items', [
      'label' => 'SSS',
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $rep_faq->get_controls(),
      'default' => [
        ['q'=>'Süreç ne kadar sürüyor?','a'=>'Genellikle 1–2 hafta içinde tamamlanır. Rol ve yoğunluğa göre değişebilir.'],
        ['q'=>'Hibrit çalışma nasıl işliyor?','a'=>'Takımın ritmine göre ofis günleri belirlenir; odak, verim ve iletişim dengesi korunur.'],
        ['q'=>'Staj/part-time seçenek var mı?','a'=>'Dönemsel olarak açılıyor. Açık pozisyonlar bölümünü takip edebilirsin.'],
      ],
      'title_field' => '{{{ q }}}',
    ]);

    $this->end_controls_section();


    /* CTA */
    $this->start_controls_section('cta', [
      'label' => 'Alt CTA',
      'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
    ]);

    $this->add_control('cta_title', [
      'label' => 'CTA Başlık',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Takımımıza Katıl',
      'label_block' => true,
    ]);

    $this->add_control('cta_desc', [
      'label' => 'CTA Açıklama',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Birlikte etki yaratalım. Hibrit ve esnek çalışma modelleri.',
      'label_block' => true,
    ]);

    $this->add_control('cta_btn_text', [
      'label' => 'CTA Buton Yazı',
      'type' => \Elementor\Controls_Manager::TEXT,
      'default' => 'Genel Başvuru Yap',
    ]);

    $this->add_control('cta_btn_url', [
      'label' => 'CTA Buton Link',
      'type' => \Elementor\Controls_Manager::URL,
      'placeholder' => 'https://...',
      'show_external' => true,
      'default' => ['url' => '#', 'is_external' => true, 'nofollow' => true],
    ]);

    $this->end_controls_section();
  }

  protected function render() {
    $s = $this->get_settings_for_display();

    /**
     * ✅ Açık Pozisyonlar: Silme/ekleme yok.
     * Sadece "tamamen boş" item'ları saymadan kontrol ediyoruz.
     * Eğer hiç dolu item yoksa, bölüm + hero butonu görünmez.
     */
    $has_positions = (!empty($s['positions_items']) && is_array($s['positions_items']));
    if ($has_positions) {
      $has_positions = false;
      foreach ($s['positions_items'] as $p) {
        $t = isset($p['pos_title']) ? trim((string)$p['pos_title']) : '';
        $u = isset($p['pos_url']['url']) ? trim((string)$p['pos_url']['url']) : '';
        if ($t !== '' || $u !== '') { $has_positions = true; break; }
      }
    }

    $hero_img = !empty($s['hero_image']['url']) ? esc_url($s['hero_image']['url']) : '';
    $cta_url  = !empty($s['cta_btn_url']['url']) ? esc_url($s['cta_btn_url']['url']) : '#';
    ?>
    <section class="ocp-wrap">
      <!-- HERO -->
      <div class="ocp-hero">
        <div class="ocp-hero__grid">
          <div class="ocp-hero__left">
            <span class="ocp-badge"><?php echo esc_html($s['badge']); ?></span>

            <h2 class="ocp-title"><?php echo esc_html($s['title']); ?></h2>
            <p class="ocp-desc"><?php echo esc_html($s['desc']); ?></p>

            <div class="ocp-hero__btns">
              <?php if ($has_positions): ?>
                <a class="ocp-btn ocp-btn--primary" href="<?php echo esc_attr($s['btn_positions_anchor']); ?>">
                  <?php echo esc_html($s['btn_positions_text']); ?>
                </a>
              <?php endif; ?>

              <a class="ocp-btn ocp-btn--ghost" href="<?php echo esc_attr($s['btn_faq_anchor']); ?>">
                <?php echo esc_html($s['btn_faq_text']); ?>
              </a>
            </div>

            <div class="ocp-stats">
              <?php if (!empty($s['stats_items'])) : ?>
                <?php foreach ($s['stats_items'] as $it): ?>
                  <div class="ocp-stat">
                    <div class="ocp-stat__big"><?php echo esc_html($it['big']); ?></div>
                    <div class="ocp-stat__small"><?php echo esc_html($it['small']); ?></div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <div class="ocp-hero__right">
            <div class="ocp-hero__img">
              <?php if ($hero_img): ?>
                <img src="<?php echo $hero_img; ?>" alt="Onloi kariyer" loading="lazy" decoding="async">
              <?php else: ?>
                <div class="ocp-hero__img--placeholder">Görsel ekleyin</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- WHY -->
      <div class="ocp-section">
        <div class="ocp-head">
          <div class="ocp-head__title">
            <h3><?php echo esc_html($s['why_title']); ?></h3>
            <?php if (!empty($s['why_tag'])): ?>
              <span class="ocp-tag"><?php echo esc_html($s['why_tag']); ?></span>
            <?php endif; ?>
          </div>
          <p class="ocp-sub"><?php echo esc_html($s['why_desc']); ?></p>
        </div>

        <div class="ocp-cards">
          <?php if (!empty($s['why_cards'])): ?>
            <?php foreach ($s['why_cards'] as $c): ?>
              <div class="ocp-card">
                <div class="ocp-card__icon"><?php echo esc_html($c['icon_emoji']); ?></div>
                <div class="ocp-card__body">
                  <div class="ocp-card__title"><?php echo esc_html($c['title']); ?></div>
                  <div class="ocp-card__desc"><?php echo esc_html($c['desc']); ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- PROCESS -->
      <div class="ocp-section">
        <div class="ocp-head">
          <h3><?php echo esc_html($s['process_title']); ?></h3>
        </div>

        <div class="ocp-steps">
          <?php if (!empty($s['process_steps'])): $i=1; ?>
            <?php foreach ($s['process_steps'] as $st): ?>
              <div class="ocp-step">
                <div class="ocp-step__num"><?php echo (int)$i; ?></div>
                <div class="ocp-step__title"><?php echo esc_html($st['step_title']); ?></div>
                <div class="ocp-step__desc"><?php echo esc_html($st['step_desc']); ?></div>
              </div>
            <?php $i++; endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($has_positions): ?>
        <!-- OPEN POSITIONS -->
        <div id="acik-pozisyonlar" class="ocp-section">
          <div class="ocp-head">
            <h3><?php echo esc_html($s['positions_title']); ?></h3>
            <p class="ocp-sub"><?php echo esc_html($s['positions_desc']); ?></p>
          </div>

          <div class="ocp-pos">
            <?php foreach ($s['positions_items'] as $p):

              // ✅ tamamen boş satırı atla (silme/ekleme yok, sadece görünüm kontrolü)
              $pt = isset($p['pos_title']) ? trim((string)$p['pos_title']) : '';
              $pu = isset($p['pos_url']['url']) ? trim((string)$p['pos_url']['url']) : '';
              if ($pt === '' && $pu === '') continue;

              $url = ($pu !== '') ? esc_url($pu) : '#';
              $target = !empty($p['pos_url']['is_external']) ? ' target="_blank"' : '';
              $nofollow = !empty($p['pos_url']['nofollow']) ? ' rel="nofollow"' : '';
            ?>
              <a class="ocp-pos__item" href="<?php echo $url; ?>"<?php echo $target . $nofollow; ?>>
                <div class="ocp-pos__left">
                  <div class="ocp-pos__title"><?php echo esc_html($pt); ?></div>
                  <div class="ocp-pos__meta">
                    <?php if (!empty($p['pos_team'])): ?><span><?php echo esc_html($p['pos_team']); ?></span><i></i><?php endif; ?>
                    <?php if (!empty($p['pos_location'])): ?><span><?php echo esc_html($p['pos_location']); ?></span><i></i><?php endif; ?>
                    <?php if (!empty($p['pos_type'])): ?><span><?php echo esc_html($p['pos_type']); ?></span><?php endif; ?>
                  </div>
                </div>
                <div class="ocp-pos__right">Detay →</div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- FAQ -->
      <div id="sss" class="ocp-section">
        <div class="ocp-head">
          <h3><?php echo esc_html($s['faq_title']); ?></h3>
        </div>

        <div class="ocp-faq" data-ocp-accordion>
          <?php if (!empty($s['faq_items'])): ?>
            <?php foreach ($s['faq_items'] as $f): ?>
              <div class="ocp-faq__item">
                <button class="ocp-faq__q" type="button" aria-expanded="false">
                  <span><?php echo esc_html($f['q']); ?></span>
                  <em class="ocp-faq__icon">+</em>
                </button>
                <div class="ocp-faq__a" hidden>
                  <div class="ocp-faq__aIn"><?php echo esc_html($f['a']); ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- CTA -->
      <div class="ocp-cta">
        <div class="ocp-cta__left">
          <div class="ocp-cta__title"><?php echo esc_html($s['cta_title']); ?></div>
          <div class="ocp-cta__desc"><?php echo esc_html($s['cta_desc']); ?></div>
        </div>

        <div class="ocp-cta__right">
          <a class="ocp-btn ocp-btn--cta" href="<?php echo $cta_url; ?>"
             <?php echo !empty($s['cta_btn_url']['is_external']) ? ' target="_blank"' : ''; ?>
             <?php echo !empty($s['cta_btn_url']['nofollow']) ? ' rel="nofollow"' : ''; ?>>
            <?php echo esc_html($s['cta_btn_text']); ?>
          </a>
        </div>
      </div>
    </section>
    <?php
  }
}
