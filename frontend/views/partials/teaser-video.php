<?php
// -> Titelvideo über dem Titelbild: stumm, in Schlaufe, startet erst wenn sichtbar (main.js).
// Bewusst ohne «poster»: das Titelbild liegt schon darunter, ein poster würde es nochmals in voller Grösse laden
$project = $args['project'];
if (empty($project['video'])) {
    return;
}
?>
<video
    class="teaser-video <?= esc_attr($args['class'] ?? '') ?>"
    muted
    loop
    playsinline
    preload="none"
    aria-hidden="true"
    data-teaser-video
>
    <source src="<?= esc_url($project['video']) ?>" type="video/mp4">
</video>
