<?php
$data = $args['data'];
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
            <?php // -> Kontakt-Button: wechselt von selbst durch die Wörter aus Globales (Kaffee?, Portrait? …), zeigt so gleich, was ich mache ?>
            <button class="button-contact intro-offer" type="button" data-contact-open data-words-auto>Kontakt</button>
        </div>
    </div>
    <div class="intro-side">
        <div class="intro-side-inner">
            <?php if (!empty($data['category_links'])) : ?>
                <?php // -> Direkt zu den Foto- oder Videoprojekten ?>
                <nav class="intro-categories" aria-label="Projekte nach Art">
                    <?php foreach ($data['category_links'] as $link) : ?>
                        <a href="<?= esc_url($link['url']) ?>"><?= esc_html($link['label']) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
            <?php if (!empty($data['tagline'])) : ?>
                <p class="intro-tagline"><?= esc_html($data['tagline']) ?></p>
            <?php endif; ?>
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
<?php if ($data['showreel']) : ?>
    <?php
    $question = ($data['cta_title'] ?? '') ?: 'Lust auf mehr?';
    // -> Gleiche Bilder und Videos wie am Anfang, aber mit einem anderen beginnend
    $closing = array_merge(array_slice($data['showreel'], 2), array_slice($data['showreel'], 0, 2));
    ?>
    <section class="outro" data-outro>
        <div class="outro-window">
            <h2 class="outro-title"><?= esc_html($question) ?></h2>
            <div class="outro-front">
                <?php // -> Links «Was ich mache» (Projekte), Mitte Kontakt, rechts «Wer ich bin» (Über mich) ?>
                <div class="outro-actions">
                    <?php if ($data['collection_url']) : ?>
                        <a class="outro-link outro-link-start" href="<?= esc_url($data['collection_url']) ?>">Was ich mache</a>
                    <?php endif; ?>
                    <button class="button-contact" type="button" data-contact-open>Kontakt</button>
                    <?php if ($data['about_url']) : ?>
                        <a class="outro-link outro-link-end" href="<?= esc_url($data['about_url']) ?>">Wer ich bin</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php get_template_part('frontend/views/partials/showreel', null, ['slides' => $closing, 'eager' => false]) ?>
            <div class="outro-light" aria-hidden="true">
                <div class="outro-title"><?= esc_html($question) ?></div>
            </div>
        </div>
    </section>
<?php endif; ?>
