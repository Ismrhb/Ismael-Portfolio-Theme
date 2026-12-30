<?php
// -> Showreel der Startseite. Das erste Bild lädt sofort, alles Weitere erst durch main.js und nur auf dem Desktop:
// auf dem Handy, bei "Bewegung reduzieren" und im Datensparmodus bleibt das Standbild.
$slides = $args['slides'];
?>
<div class="showreel" data-showreel>
    <?php foreach ($slides as $index => $slide) : ?>
        <div class="showreel-slide<?= $index === 0 ? ' is-active' : '' ?>" style="--focus: <?= esc_attr($slide['focus']) ?>"<?= $index > 0 ? ' hidden' : '' ?>>
            <?php get_template_part('frontend/views/partials/picture', null, [
                'media' => $slide['media'],
                'alt' => '',
                'class' => 'showreel-image',
                'sizes' => '(max-width: 768px) 60vh, 100vw',
                'eager' => $index === 0 && ($args['eager'] ?? true),
            ]) ?>
            <?php if ($slide['video']) : ?>
                <video class="showreel-video" muted playsinline preload="none" aria-hidden="true"<?= count($slides) === 1 ? ' loop' : '' ?> data-src="<?= esc_url($slide['video']) ?>"></video>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <div class="showreel-veil"></div>
    <button class="showreel-pause" type="button" aria-pressed="false" aria-label="Showreel anhalten" hidden>
        <span class="icon-swap" aria-hidden="true">
            <?php get_template_part('frontend/views/partials/icon', null, ['name' => 'pause']) ?>
            <?php get_template_part('frontend/views/partials/icon', null, ['name' => 'play']) ?>
        </span>
    </button>
</div>
