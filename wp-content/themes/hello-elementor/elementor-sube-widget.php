<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Sube_Harita_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'sube_harita';
    }

    public function get_style_depends() {
        return ['sube-widget-style'];
    }

    public function get_script_depends() {
        return ['jquery'];
    }

    public function get_title() {
        return esc_html__('Bayi Harita', 'textdomain');
    }

    public function get_icon() {
        return 'eicon-google-maps';
    }

    public function get_categories() {
        return ['general'];
    }

    public function get_keywords() {
        return ['şube', 'harita', 'map', 'location'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('İçerik', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'widget_title',
            [
                'label' => esc_html__('Widget Başlığı', 'textdomain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Bayilerimiz', 'textdomain'),
                'placeholder' => esc_html__('Başlık yazın', 'textdomain'),
            ]
        );

        $this->add_control(
            'harita_yukseklik',
            [
                'label' => esc_html__('Harita Yüksekliği', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 800,
                        'step' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 400,
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Stil', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'baslik_renk',
            [
                'label' => esc_html__('Başlık Rengi', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .sube-widget-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'baslik_typography',
                'selector' => '{{WRAPPER}} .sube-widget-title',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $subeler = get_option('sube_listesi', array());
        $iller = array();
        
        // İlleri topla ve alfabetik sırala
        foreach ($subeler as $sube) {
            if (!in_array($sube['il'], $iller)) {
                $iller[] = $sube['il'];
            }
        }
        sort($iller); // Alfabetik sıralama

        // Benzersiz map ID oluştur
        $map_id = 'sube-map-' . uniqid();

        ?>
        <div class="sube-harita-widget">
            <?php if (!empty($settings['widget_title'])): ?>
                <h3 class="sube-widget-title"><?php echo esc_html($settings['widget_title']); ?></h3>
            <?php endif; ?>
            
            <div class="sube-container">
                <div class="sube-form-column">
                    <div class="sube-form">
                        <div class="sube-form-fields">
                            <div class="form-group">
                                <label for="il-select-<?php echo $map_id; ?>">İl Seçin:</label>
                                <select id="il-select-<?php echo $map_id; ?>" class="sube-select" required>
                                    <option value="" disabled selected>İl Seçin</option>
                                    <?php foreach ($iller as $il): ?>
                                        <option value="<?php echo esc_attr($il); ?>"><?php echo esc_html($il); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="ilce-select-<?php echo $map_id; ?>">İlçe Seçin:</label>
                                <select id="ilce-select-<?php echo $map_id; ?>" class="sube-select" disabled required>
                                    <option value="" disabled selected>Önce il seçin</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="sube-select-<?php echo $map_id; ?>">Bayi Seçin:</label>
                                <select id="sube-select-<?php echo $map_id; ?>" class="sube-select" disabled required>
                                    <option value="" disabled selected>Önce ilçe seçin</option>
                                </select>
                            </div>
                        </div>
                        
                        <div id="sube-detay-<?php echo $map_id; ?>" class="sube-detay show">
                            <div class="sube-detay-content">
                                <h4 id="sube-adi-<?php echo $map_id; ?>">Bayi Seçin</h4>
                                <pre id="sube-adres-<?php echo $map_id; ?>">Lütfen yukarıdan il, ilçe ve bayi seçimi yapın.</pre>
                            </div>
                            <div class="sube-detay-button">
                                <button id="yol-tarifi-btn-<?php echo $map_id; ?>" class="yol-tarifi-btn" style="display: none;">Yol Tarifi</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="sube-map-column">
                    <div id="<?php echo $map_id; ?>" style="height: <?php echo esc_attr($settings['harita_yukseklik']['size']); ?>px; width: 100%;"></div>
                </div>
            </div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            var mapId = '<?php echo $map_id; ?>';
            var map;
            var marker;
            var allSubeLayer;
            var allSubeMarkerByName = {};
            
            function escapeHtml(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }
            
            function ensureAllSubeLayer() {
                if (!allSubeLayer) {
                    allSubeLayer = L.layerGroup().addTo(map);
                }
            }
            
            function renderAllSubeler(subeler) {
                ensureAllSubeLayer();
                allSubeLayer.clearLayers();
                allSubeMarkerByName = {};
                
                if (!Array.isArray(subeler)) return;

                var bounds = L.latLngBounds([]);
                
                subeler.forEach(function(sube) {
                    if (!sube || sube.lat === undefined || sube.lng === undefined) return;

                    var lat = parseFloat(String(sube.lat).replace(',', '.'));
                    var lng = parseFloat(String(sube.lng).replace(',', '.'));
                    if (!isFinite(lat) || !isFinite(lng)) return;
                    
                    var popupHtml =
                        '<b>' + escapeHtml(sube.adi || '') + '</b>' +
                        (sube.adres ? '<br>' + escapeHtml(sube.adres) : '') +
                        (sube.telefon ? '<br><b>Tel:</b> ' + escapeHtml(sube.telefon) : '');
                    
                    var m = L.marker([lat, lng]).addTo(allSubeLayer).bindPopup(popupHtml);
                    bounds.extend([lat, lng]);
                    if (sube.adi) {
                        allSubeMarkerByName[sube.adi] = m;
                    }
                });

                // İlk yüklemede tüm marker'lar görünür olsun
                if (bounds.isValid && bounds.isValid()) {
                    map.fitBounds(bounds, { padding: [30, 30], maxZoom: 10 });
                }
            }
            
            function loadAllSubeler() {
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'get_all_subeler'
                    },
                    success: function(response) {
                        if (response && response.success && response.data && response.data.subeler) {
                            renderAllSubeler(response.data.subeler);
                        }
                    }
                });
            }
            
            // Haritayı başlat - Türkiye geneli görünümü
            function initMap() {
                map = L.map(mapId).setView([39.0, 35.0], 6); // Türkiye merkezi koordinatları ve zoom seviyesi
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // İlk yüklemede tüm bayileri haritada göster
                loadAllSubeler();
            }
            
            // İl değiştiğinde ilçeleri getir ve haritayı güncelle
            $('#il-select-' + mapId).change(function() {
                var il = $(this).val();
                $('#ilce-select-' + mapId).prop('disabled', true).html('<option value="" disabled selected>Yükleniyor...</option>');
                $('#sube-select-' + mapId).prop('disabled', true).html('<option value="" disabled selected>Önce ilçe seçin</option>');
                $('#sube-detay-' + mapId).removeClass('show').addClass('hide');
                $('#sube-adi-' + mapId).text('Bayi Seçin');
                $('#sube-adres-' + mapId).text('Lütfen yukarıdan il, ilçe ve bayi seçimi yapın.');
                $('#yol-tarifi-btn-' + mapId).hide();
                
                if (il) {
                    $('#' + mapId).addClass('map-loading');
                    
                    $.ajax({
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: 'POST',
                        data: {
                            action: 'get_ilceler',
                            il: il
                        },
                        success: function(response) {
                            if (response.success) {
                                var options = '<option value="" disabled selected>İlçe Seçin</option>';
                                // İlçeleri alfabetik sırala
                                var ilceler = response.data.ilceler.sort();
                                $.each(ilceler, function(index, ilce) {
                                    options += '<option value="' + ilce + '">' + ilce + '</option>';
                                });
                                $('#ilce-select-' + mapId).html(options).prop('disabled', false);
                                
                                if (response.data.coordinates && response.data.coordinates.lat && response.data.coordinates.lng) {
                                    if (marker) {
                                        map.removeLayer(marker);
                                    }
                                    
                                    map.setView([response.data.coordinates.lat, response.data.coordinates.lng], 10);
                                    
                                    marker = L.marker([response.data.coordinates.lat, response.data.coordinates.lng]).addTo(map)
                                        .bindPopup('<b>' + il + '</b><br>İl merkezi')
                                        .openPopup();
                                }
                            }
                            
                            $('#' + mapId).removeClass('map-loading');
                        },
                        error: function() {
                            $('#' + mapId).removeClass('map-loading');
                        }
                    });
                } else {
                    $('#ilce-select-' + mapId).html('<option value="" disabled selected>Önce il seçin</option>');
                }
            });
            
            // İlçe değiştiğinde şubeleri getir ve haritayı güncelle
            $('#ilce-select-' + mapId).change(function() {
                var il = $('#il-select-' + mapId).val();
                var ilce = $(this).val();
                $('#sube-select-' + mapId).prop('disabled', true).html('<option value="" disabled selected>Yükleniyor...</option>');
                $('#sube-detay-' + mapId).removeClass('show').addClass('hide');
                $('#sube-adi-' + mapId).text('Bayi Seçin');
                $('#sube-adres-' + mapId).text('Lütfen yukarıdan il, ilçe ve bayi seçimi yapın.');
                $('#yol-tarifi-btn-' + mapId).hide();
                
                if (il && ilce) {
                    $('#' + mapId).addClass('map-loading');
                    
                    $.ajax({
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: 'POST',
                        data: {
                            action: 'get_subeler',
                            il: il,
                            ilce: ilce
                        },
                        success: function(response) {
                            if (response.success) {
                                var options = '<option value="" disabled selected>Bayi Seçin</option>';
                                // Bayileri alfabetik sırala
                                var subeler = response.data.subeler.sort(function(a, b) {
                                    return a.adi.localeCompare(b.adi, 'tr');
                                });
                                $.each(subeler, function(index, sube) {
                                    options += '<option value="' + sube.adi + '">' + sube.adi + '</option>';
                                });
                                $('#sube-select-' + mapId).html(options).prop('disabled', false);
                                
                                if (response.data.coordinates && response.data.coordinates.lat && response.data.coordinates.lng) {
                                    if (marker) {
                                        map.removeLayer(marker);
                                    }
                                    
                                    map.setView([response.data.coordinates.lat, response.data.coordinates.lng], 12);
                                    
                                    marker = L.marker([response.data.coordinates.lat, response.data.coordinates.lng]).addTo(map)
                                        .bindPopup('<b>' + ilce + ', ' + il + '</b><br>İlçe merkezi')
                                        .openPopup();
                                }
                            }
                            
                            $('#' + mapId).removeClass('map-loading');
                        },
                        error: function() {
                            $('#' + mapId).removeClass('map-loading');
                        }
                    });
                } else {
                    $('#sube-select-' + mapId).html('<option value="" disabled selected>Önce ilçe seçin</option>');
                }
            });
            
            // Bayi değiştiğinde haritayı güncelle
            $('#sube-select-' + mapId).change(function() {
                var sube_adi = $(this).val();
                
                if (sube_adi) {
                    $.ajax({
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        type: 'POST',
                        data: {
                            action: 'get_sube_detay',
                            sube_adi: sube_adi
                        },
                        success: function(response) {
                            if (response.success) {
                                var sube = response.data;
                                
                                $('#sube-adi-' + mapId).text(sube.adi);
                                $('#sube-adres-' + mapId).text(sube.adres);
                                if (sube.telefon) {
    $('#sube-adres-' + mapId).append('<br><strong>Telefon:</strong> ' + sube.telefon);
}

                                $('#sube-detay-' + mapId).removeClass('hide').addClass('show');
                                $('#yol-tarifi-btn-' + mapId).show().data('lat', sube.lat).data('lng', sube.lng);
                                
                                if (marker) {
                                    map.removeLayer(marker);
                                    marker = null;
                                }
                                
                                map.setView([sube.lat, sube.lng], 16);
                                
                                // Eğer tüm bayiler katmanında bu bayi marker'ı varsa onu kullan (çift marker olmasın)
                                if (allSubeMarkerByName[sube.adi]) {
                                    allSubeMarkerByName[sube.adi].openPopup();
                                } else {
                                    marker = L.marker([sube.lat, sube.lng]).addTo(map)
                                        .bindPopup('<b>' + escapeHtml(sube.adi) + '</b><br>' + escapeHtml(sube.adres || '') + (sube.telefon ? '<br><b>Tel:</b> ' + escapeHtml(sube.telefon) : ''))
                                        .openPopup();
                                }
                            }
                        }
                    });
                } else {
                    $('#sube-detay-' + mapId).removeClass('show').addClass('hide');
                    $('#sube-adi-' + mapId).text('Bayi Seçin');
                    $('#sube-adres-' + mapId).text('Lütfen yukarıdan il, ilçe ve bayi seçimi yapın.');
                    $('#yol-tarifi-btn-' + mapId).hide();
                }
            });
            
            // Yol tarifi butonu tıklama
            $('#yol-tarifi-btn-' + mapId).click(function() {
                var lat = $(this).data('lat');
                var lng = $(this).data('lng');
                
                if (lat && lng) {
                    var googleMapsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng;
                    window.open(googleMapsUrl, '_blank');
                }
            });
            
            // Leaflet CSS ve JS yükle
            if (typeof L === 'undefined') {
                $('<link>')
                    .attr('rel', 'stylesheet')
                    .attr('href', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css')
                    .appendTo('head');
                
                $.getScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', function() {
                    initMap();
                });
            } else {
                initMap();
            }
        });
        </script>
        <?php
    }

    protected function content_template() {
        ?>
        <div class="sube-harita-widget">
            <# if ( settings.widget_title ) { #>
                <h3 class="sube-widget-title">{{{ settings.widget_title }}}</h3>
            <# } #>
            
            <div class="sube-container">
                <div class="sube-form-column">
                    <div class="sube-form">
                        <div class="form-group">
                            <label>İl Seçin:</label>
                            <select class="sube-select">
                                <option>İl Seçin</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>İlçe Seçin:</label>
                            <select class="sube-select">
                                <option>Önce il seçin</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Bayi Seçin:</label>
                            <select class="sube-select">
                                <option>Önce ilçe seçin</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="sube-map-column">
                    <div style="height: {{{ settings.harita_yukseklik.size }}}px; width: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center; color: #666;">
                        Harita Önizlemesi
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
