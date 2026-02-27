<?php
/**
 * Render file for Zentra Hero Block
 * Uses attributes from block.json for instant loading
 */

// Attributes are automatically passed to this file by WordPress
$hero_data = [
    'autoplay_interval_ms' => $attributes['autoplay_interval_ms'] ?? 5000,
    'slides' => array_map(function ($slide) {
        if (isset($slide['title'])) {
            // Decode entities first in case they were escaped, then kses to keep it safe
            $slide['title'] = wp_kses(html_entity_decode($slide['title']), array('br' => array(), 'span' => array(), 'strong' => array()));
        }
        return $slide;
    }, $attributes['slides'] ?? [])
];

// Uniqid to prevent conflict if multiple heroes are on one page
$block_id = 'hero-' . substr(md5(serialize($attributes)), 0, 8);
?>

<div class="zentra-hero-wrapper" id="<?php echo esc_attr($block_id); ?>">
    <script>
        (function () {
            const heroData = <?php echo json_encode($hero_data); ?>;
            const blockId = '<?php echo $block_id; ?>';

            function initSlider(data, containerId) {
                const wrapper = document.getElementById(containerId);
                if (!wrapper || !data.slides) return;

                const track = document.createElement('div');
                track.className = 'zentra-slides-track';

                const dotsContainer = document.createElement('div');
                dotsContainer.className = 'z-dots-container';

                let inputsHTML = '';

                data.slides.forEach((slide, index) => {
                    const isChecked = index === 0 ? 'checked' : '';
                    const inputId = `${containerId}-${slide.id}`;
                    inputsHTML += `<input type="radio" name="${containerId}-radios" id="${inputId}" ${isChecked}>`;

                    const slideEl = document.createElement('div');
                    slideEl.className = 'zentra-slide';

                    let buttonsHTML = '';
                    if (slide.buttons && slide.buttons.length > 0) {
                        buttonsHTML = slide.buttons.map(btn => `
                            <div class="wp-block-button ${btn.style_class}">
                                <a href="${btn.link}" class="wp-block-button__link wp-element-button">${btn.text}</a>
                            </div>
                        `).join('');
                    }

                    let bottomFeaturesHTML = '';
                    if (slide.bottom_features && slide.bottom_features.length > 0) {
                        const featuresSpan = slide.bottom_features.map(feat => `<span>${feat}</span>`).join('');
                        bottomFeaturesHTML = `<div class="z-bottom-features">${featuresSpan}</div>`;
                    }

                    slideEl.innerHTML = `
                        ${slide.background_image ? `
                            ${slide.image_type === 'img'
                                ? `<img src="${slide.background_image}" class="z-bg-image z-bg-img" alt="${slide.background_image_alt || ''}" />`
                                : `<div class="z-bg-image" style="background-image: url('${slide.background_image}');" role="img" aria-label="${slide.background_image_alt || ''}"></div>`
                            }
                        ` : ''}
                        
                        ${slide.side_image ? `<img src="${slide.side_image}" class="z-side-image" alt="${slide.side_image_alt || ''}" style="background-image: none;" />` : ''}

                        <div class="z-curve-overlay"></div>
                        ${index === 1 ? '<div class="z-blob-bottomright"></div>' : ''}
                        <div class="z-content">
                            <h1>${slide.title}</h1>
                            <p class="z-description ${slide.description_class || ''}">${slide.description}</p>
                            <div class="z-buttons">${buttonsHTML}</div>
                        </div>
                        ${bottomFeaturesHTML}
                    `;

                    track.appendChild(slideEl);

                    const dot = document.createElement('label');
                    dot.setAttribute('for', inputId);
                    dotsContainer.appendChild(dot);
                });

                wrapper.innerHTML = inputsHTML;
                wrapper.appendChild(track);
                wrapper.appendChild(dotsContainer);

                // Add specific styles for this instance's radio logic
                const style = document.createElement('style');
                let css = '';
                data.slides.forEach((slide, index) => {
                    const inputId = `${containerId}-${slide.id}`;
                    const offset = -(index * 33.333);
                    css += `#${inputId}:checked ~ .zentra-slides-track { transform: translateX(${offset}%); }\n`;
                    css += `#${inputId}:checked ~ .zentra-slides-track .zentra-slide:nth-child(${index + 1}) { opacity: 1; }\n`;
                    css += `#${inputId}:checked ~ .z-dots-container label[for="${inputId}"] { width: 35px; background-color: #132840; border-radius: 10px; }\n`;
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
                    autoplayInterval = setInterval(nextSlide, data.autoplay_interval_ms || 5000);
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

            initSlider(heroData, blockId);
        })();
    </script>
</div>