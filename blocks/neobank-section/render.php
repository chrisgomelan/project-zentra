<?php
/**
 * Render file for Neobank Section Block
 * Uses attributes from block.json for instant loading
 */

$features = $attributes['features'] ?? [];
$section_title = $attributes['sectionTitle'] ?? '';
$section_description = $attributes['sectionDescription'] ?? '';

$journey_title = $attributes['journeyTitle'] ?? '';
$journey_description = $attributes['journeyDescription'] ?? '';
$journey_cards = $attributes['journeyCards'] ?? [];
$security_slides = $attributes['securitySlides'] ?? [];
$security_slides_title = $attributes['securitySlidesTitle'] ?? '';
$security_slides_description = $attributes['securitySlidesDescription'] ?? '';

$block_id = 'neobank-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="neobank-block-container" id="<?php echo esc_attr($block_id); ?>">
    <?php if ($section_title): ?>
        <div class="z-section-banner-wrapper">
            <h2 class="z-section-banner">
                <?php echo esc_html($section_title); ?>
            </h2>
            <?php if ($section_description): ?>
                <div class="z-section-description">
                    <?php echo esc_html($section_description); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>


    <div class="feature-slider-wrapper" id="<?php echo esc_attr($block_id . '-slider'); ?>">

        <script>
            (function () {
                const features = <?php echo json_encode($features); ?>;
                const containerId = '<?php echo $block_id . '-slider'; ?>';

                function initFeatureSlider(data, containerId) {
                    const wrapper = document.getElementById(containerId);
                    if (!wrapper || !data.length) return;

                    const track = document.createElement('div');
                    track.className = 'feature-slides-track';

                    const dotsContainer = document.createElement('div');
                    dotsContainer.className = 'feature-dots-container';

                    let inputsHTML = '';

                    data.forEach((slide, index) => {
                        const isChecked = index === 0 ? 'checked' : '';
                        const inputId = `${containerId}-${slide.id}`;
                        inputsHTML += `<input type="radio" name="${containerId}-radios" id="${inputId}" ${isChecked}>`;

                        const slideEl = document.createElement('div');
                        slideEl.className = 'feature-slide';

                        const featuresListHTML = slide.points.map(point => `<li>${point}</li>`).join('');

                        slideEl.innerHTML = `
                        <div class="feature-image">
                            <img src="${slide.image.src}" alt="${slide.image.alt}">
                        </div>
                        <div class="feature-content">
                            <span class="feature-badge">${slide.badge}</span>
                            <div class="feature-box">
                                <ul>
                                    ${featuresListHTML}
                                </ul>
                            </div>
                        </div>
                    `;
                        track.appendChild(slideEl);

                        const dot = document.createElement('label');
                        dot.setAttribute('for', inputId);
                        dotsContainer.appendChild(dot);
                    });

                    wrapper.innerHTML = inputsHTML;
                    wrapper.appendChild(track);
                    wrapper.appendChild(dotsContainer);

                    // Add dynamic styles for this instance
                    const style = document.createElement('style');
                    let css = '';
                    data.forEach((slide, index) => {
                        const inputId = `${containerId}-${slide.id}`;
                        const offset = -(index * 33.333);
                        css += `#${inputId}:checked ~ .feature-slides-track { transform: translateX(${offset}%); }\n`;
                        css += `#${inputId}:checked ~ .feature-slides-track .feature-slide:nth-child(${index + 1}) { opacity: 1; }\n`;
                        css += `#${inputId}:checked ~ .feature-dots-container label[for="${inputId}"] { width: 35px; background-color: #132840; border-radius: 10px; }\n`;
                    });
                    style.textContent = css;
                    document.head.appendChild(style);

                    const slidesInputs = wrapper.querySelectorAll('input[type="radio"]');
                    let currentSlide = 0;
                    let autoplayInterval;

                    function nextSlide() {
                        currentSlide = (currentSlide + 1) % slidesInputs.length;
                        slidesInputs[currentSlide].checked = true;
                    }

                    function startAutoplay() {
                        autoplayInterval = setInterval(nextSlide, 5000);
                    }

                    function resetAutoplay() {
                        clearInterval(autoplayInterval);
                        startAutoplay();
                    }

                    startAutoplay();

                    slidesInputs.forEach((input, i) => {
                        input.addEventListener('change', () => {
                            currentSlide = i;
                            resetAutoplay();
                        });
                    });
                }

                initFeatureSlider(features, containerId);

            })();
        </script>
    </div>

    <!-- Journey Section -->
    <?php if ($journey_title): ?>
        <div class="z-section-banner-wrapper" style="margin-top: 6rem;">
            <h2 class="z-section-banner">
                <?php echo esc_html($journey_title); ?>
            </h2>
            <?php if ($journey_description): ?>
                <div class="z-section-description">
                    <?php echo esc_html($journey_description); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($journey_cards): ?>
        <div class="z-journey-cards-grid">
            <?php foreach ($journey_cards as $card): ?>
                <div class="z-journey-card">
                    <div class="z-card-image">
                        <img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['alt'] ?? $card['title']); ?>">
                    </div>
                    <div class="z-card-content">
                        <h3><?php echo esc_html($card['title']); ?></h3>
                        <p><?php echo esc_html($card['description']); ?></p>

                        <div class="z-card-buttons">
                            <?php if (isset($card['buttons'])): ?>
                                <?php foreach ($card['buttons'] as $btn): ?>
                                    <a href="<?php echo esc_url($btn['link']); ?>"
                                        class="z-btn z-btn-<?php echo esc_attr($btn['type'] ?? 'primary'); ?>">
                                        <?php echo esc_html($btn['text']); ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <a href="<?php echo esc_url($card['buttonLink'] ?? '#'); ?>" class="z-btn z-btn-primary">
                                    <?php echo esc_html($card['buttonText']); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


    <!-- Security Section -->
    <?php if ($security_slides_title): ?>
        <div class="z-section-banner-wrapper" style="margin-top: 6rem;">
            <h2 class="z-section-banner">
                <?php echo esc_html($security_slides_title); ?>
            </h2>
            <?php if ($security_slides_description): ?>
                <div class="z-section-description">
                    <?php echo esc_html($security_slides_description); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- User Provided Security Slider -->
    <?php if (!empty($security_slides)): ?>
        <div class="slider2-card" id="slider2-card">
            <div class="slider2-img">
                <img id="slider2-img" src="<?php echo esc_url($security_slides[0]['img']); ?>" alt="<?php echo esc_attr($security_slides[0]['alt'] ?? 'Slider Image'); ?>">
            </div>
            <div class="slider2-content">
                <h2 id="slider2-title"><?php echo esc_html($security_slides[0]['title']); ?></h2>
                <p id="slider2-desc1"><?php echo esc_html($security_slides[0]['desc1']); ?></p>
                <p id="slider2-desc2"><?php echo esc_html($security_slides[0]['desc2']); ?></p>
                <div class="slider2-dots" id="slider2-dots">
                    <?php foreach ($security_slides as $index => $slide): ?>
                        <span class="slider2-dot <?php echo $index === 0 ? 'active' : ''; ?>"
                            data-index="<?php echo $index; ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <script>
            (function () {
                const slider2Slides = <?php echo json_encode($security_slides); ?>;
                if (!slider2Slides || slider2Slides.length === 0) return;

                let slider2Current = 0;
                const img = document.getElementById('slider2-img');
                const title = document.getElementById('slider2-title');
                const desc1 = document.getElementById('slider2-desc1');
                const desc2 = document.getElementById('slider2-desc2');
                const dots = document.querySelectorAll('#slider2-dots .slider2-dot');

                function showSlider2Slide(idx) {
                    const slide = slider2Slides[idx];
                    if (img) {
                        img.src = slide.img;
                        img.alt = slide.alt || 'Slider Image';
                    }
                    dots.forEach((dot, i) => {
                        dot.classList.toggle('active', i === idx);
                    });
                    slider2Current = idx;
                }

                dots.forEach(dot => {
                    dot.addEventListener('click', function () {
                        showSlider2Slide(Number(this.dataset.index));
                    });
                });

                // Optional: auto-slide every 5 seconds
                setInterval(() => {
                    let next = (slider2Current + 1) % slider2Slides.length;
                    showSlider2Slide(next);
                }, 5000);

                // Re-initialize locally in JS to sync exactly
                showSlider2Slide(0);
            })();
        </script>
    <?php endif; ?>

</div>