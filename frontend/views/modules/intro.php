<?php
$data = $args['data'];
$offer_label = ($data['offer_label'] ?? '') ?: 'Angebot ansehen';
// -> Der Titel liegt doppelt übereinander: dunkel auf Creme und hell auf dem Showreel. So wechselt er beim Scrollen
// genau an der Bildkante die Farbe. Die helle Kopie ist für Screenreader unsichtbar.
$heading = function (string $tag, string $attributes = '') use ($data): void { ?>
    <<?= $tag ?> class="intro-heading"<?= $attributes ?>>
        <span class="greeting"><?= esc_html($data['greeting']) ?></span>
        <span class="intro"><?= esc_html($data['intro']) ?></span>
        <span class="name"><?= esc_html($data['name']) ?></span>
        <span class="subtitle"><?= esc_html($data['subtitle']) ?></span>
    </<?= $tag ?>>
<?php };
?>
<?php // -> Ablauf beim Scrollen: main.js setzt --p von 0 (Showreel bildschirmfüllend) bis 1 (Showreel in der Projektspalte) ?>
<section data-module="intro">
    <div class="intro-rail">
        <div class="intro-layer">
            <?php $heading('h1') ?>
        </div>
    </div>
    <div class="intro-rail intro-rail-front">
        <div class="intro-layer">
            <?php if ($data['showreel']) : ?>
                <div class="intro-light" aria-hidden="true">
                    <?php $heading('div') ?>
                </div>
            <?php endif; ?>
            <?php if ($data['offer_url']) : ?>
                <a class="button-contact intro-offer" href="<?= esc_url($data['offer_url']) ?>"><?= esc_html($offer_label) ?></a>
            <?php endif; ?>
        </div>
    </div>
    <div class="intro-side">
        <div class="intro-side-inner">
            <?php if (!empty($data['tagline'])) : ?>
                <p class="intro-tagline"><?= esc_html($data['tagline']) ?></p>
            <?php endif; ?>
            <?php if (!empty($data['category_links'])) : ?>
                <?php // -> Direkt zu Fotos oder Videos, über dem Porträt ?>
                <nav class="intro-categories" aria-label="Projekte nach Art">
                    <?php foreach ($data['category_links'] as $index => $link) : ?>
                        <?php if ($index > 0) : ?><span aria-hidden="true">·</span><?php endif; ?>
                        <a href="<?= esc_url($link['url']) ?>"><?= esc_html($link['label']) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
            <button class="intro-portrait" type="button" data-contact-open aria-label="Kontaktformular öffnen">
                <?php get_template_part('frontend/views/partials/picture', null, [
                    'media' => $data['portrait'],
                    'class' => 'intro-portrait-image',
                    'sizes' => '(max-width: 768px) 100vw, 40vw',
                ]) ?>
                <?php // -> Erstes der wechselnden Wörter (Globales), sonst der feste Text; main.js lässt die Wörter wechseln ?>
                <span class="intro-portrait-hover" aria-hidden="true"><?= esc_html(get_globals_form()['words'][0] ?? $data['portrait_hover']) ?></span>
            </button>
        </div>
    </div>
    <div class="intro-flow">
        <?php if ($data['showreel']) : ?>
            <div class="intro-stage">
                <div class="intro-window">
                    <?php get_template_part('frontend/views/partials/showreel', null, ['slides' => $data['showreel']]) ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="intro-projects" id="projekte">
            <h2 class="visually-hidden">Ausgewählte Projekte</h2>
            <?php foreach ($data['projects'] as $project) : ?>
                <?php get_template_part('frontend/views/teaser/project-highlight', null, ['project' => $project]) ?>
            <?php endforeach; ?>
            <?php if ($data['collection_url']) : ?>
                <a class="button-block intro-all-projects" href="<?= esc_url($data['collection_url']) ?>">Alle Projekte ansehen</a>
            <?php endif; ?>
            <?php get_template_part('frontend/views/partials/cta', null, [
                'title' => $data['cta_title'] ?? 'Lust auf ein gemeinsames Projekt?',
                'collection_url' => $data['collection_url'],
                'collection_label' => 'oder alle Projekte ansehen',
            ]) ?>
        </div>
    </div>
</section>
