<?php

// -> Kategorien eines Projekts
function get_project_categories(int $id): array
{
    $terms = get_the_terms($id, 'project_category');
    if (!$terms || is_wp_error($terms)) {
        return [];
    }
    // -> Foto und Video zuerst, danach die übrigen Kategorien alphabetisch
    $first = ['foto' => 0, 'video' => 1];
    usort($terms, fn ($a, $b) => [$first[$a->slug] ?? 2, mb_strtolower($a->name)] <=> [$first[$b->slug] ?? 2, mb_strtolower($b->name)]);
    return array_map(fn ($term) => [
        'name' => $term->name,
        'slug' => $term->slug,
    ], $terms);
}

// -> Alle Kategorien, denen mindestens ein Projekt zugewiesen ist
function get_used_project_categories(): array
{
    $terms = get_terms([
        'taxonomy' => 'project_category',
        'hide_empty' => true,
    ]);
    if (is_wp_error($terms)) {
        return [];
    }
    // -> Foto und Video zuerst, danach die übrigen Kategorien alphabetisch
    $first = ['foto' => 0, 'video' => 1];
    usort($terms, fn ($a, $b) => [$first[$a->slug] ?? 2, mb_strtolower($a->name)] <=> [$first[$b->slug] ?? 2, mb_strtolower($b->name)]);
    return array_map(fn ($term) => [
        'name' => $term->name,
        'slug' => $term->slug,
    ], $terms);
}

// -> Stammdaten eines Projekts, leere Felder werden weggelassen
function get_project_facts(int $id): array
{
    $facts = [
        'Datum' => carbon_get_post_meta($id, 'fact_date'),
        'Kunde' => carbon_get_post_meta($id, 'fact_client'),
        'Leistung' => carbon_get_post_meta($id, 'fact_service'),
        'Aufwand' => carbon_get_post_meta($id, 'fact_effort'),
        'Inspiration' => carbon_get_post_meta($id, 'fact_inspiration'),
    ];
    return array_filter($facts);
}

// -> Bildausschnitt des Titelbilds als CSS-Wert für object-position (im Projekt auf dem Bild angeklickt, Kasten «Bildausschnitt»)
function get_project_focus(int $id): string
{
    $point = get_post_meta($id, '_highlight_focus_point', true);
    if (preg_match('/^(\d{1,3}) (\d{1,3})$/', (string) $point, $match)) {
        return min(100, (int) $match[1]) . '% ' . min(100, (int) $match[2]) . '%';
    }
    // -> Früher als Auswahl gespeichert (Oben, Unten …)
    $positions = [
        'top' => '50% 0%', 'bottom' => '50% 100%', 'left' => '0% 50%', 'right' => '100% 50%',
        'top-left' => '0% 0%', 'top-right' => '100% 0%', 'bottom-left' => '0% 100%', 'bottom-right' => '100% 100%',
    ];
    return $positions[get_post_meta($id, '_highlight_focus', true)] ?? '50% 50%';
}

// -> Daten eines Projekts für die Projekte-Übersicht und die Startseite
function get_project_teaser_by_id(int $id): array
{
    // -> Ohne Titelbild = 0, d.h. kein Bild
    $highlight_image = carbon_get_post_meta($id, 'highlight_image') ?: 0;
    return [
        'id' => $id,
        'title' => get_the_title($id),
        'url' => get_permalink($id),
        'categories' => get_project_categories($id),
        // -> Priorität in der Projekte-Übersicht (gespeichert als Grösse: wide = hoch, narrow = niedrig)
        'priority' => ['wide' => 'high', 'narrow' => 'low'][carbon_get_post_meta($id, 'teaser_size')] ?? 'normal',
        'teaser_image' => get_responsive_media($highlight_image, 0, 'l'),
        'highlight_image' => get_media_by_id($highlight_image, 'l'),
        'highlight_text' => carbon_get_post_meta($id, 'highlight_text'),
        // -> Format in der Projekte-Übersicht: portrait (hoch), landscape (quer) oder leer (flexibel)
        'highlight_format' => carbon_get_post_meta($id, 'highlight_format') ?: '',
        'focus' => get_project_focus($id),
        // -> Bildbeschreibung aus der Mediathek, sonst der Projekttitel
        'alt' => get_post_meta((int) $highlight_image, '_wp_attachment_image_alt', true) ?: get_the_title($id),
        // -> Optionales Titelvideo (läuft stumm in Schlaufe), Titelbild dient als Vorschau
        'video' => carbon_get_post_meta($id, 'teaser_video') ? wp_get_attachment_url(carbon_get_post_meta($id, 'teaser_video')) : '',
    ];
}

// -> Alle veröffentlichten Projekte, sortiert nach Reihenfolge und Datum
function get_projects(): array
{
    $ids = get_posts([
        'post_type' => 'project',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'fields' => 'ids',
    ]);
    return array_map('get_project_teaser_by_id', $ids);
}

// -> Abschluss «Lust auf ein gemeinsames Projekt?» unter jedem Projekt; false, wenn das Projekt selbst einen Abschluss oder ein Kontaktformular hat
function get_project_cta(): array|false
{
    if (page_has_module('cta') || page_has_module('contact')) {
        return false;
    }
    return [
        // -> Ohne Link zur Projekte-Übersicht, darunter folgen ohnehin die anderen Projekte
        'title' => 'Lust auf ein gemeinsames Projekt?',
    ];
}

// -> Alle anderen Projekte für "Andere Projekte", beginnend mit dem nächsten in der Reihenfolge der Projekte-Übersicht
function get_other_projects(int $id): array
{
    $projects = get_projects();
    $index = array_search($id, array_column($projects, 'id'), true);
    if ($index === false) {
        return $projects;
    }
    return array_merge(array_slice($projects, $index + 1), array_slice($projects, 0, $index));
}

// -> Showreel der Startseite: eigenes Video, sonst die ersten fünf Projekte (Querformat) im Wechsel, als Titelvideo oder Foto.
// Erwartet die Felder des Bausteins «intro»; jedes Element hat 'media' (Bild), 'video' (URL oder leer) und 'focus'.
function get_showreel(array $module): array
{
    $slides = [];
    $still = $module['showreel_image'] ?? 0;
    $still_mobile = $module['showreel_image_mobile'] ?? 0;
    $clip = !empty($module['showreel_video']) ? (string) wp_get_attachment_url($module['showreel_video']) : '';
    foreach ($module['projects'] ?? [] as $project) {
        $id = (int) $project['id'];
        $media = get_responsive_media(carbon_get_post_meta($id, 'highlight_image'), 0, 'xl');
        if (!$media || $media['desktop']['type'] !== 'image' || $media['desktop']['width'] < $media['desktop']['height']) {
            continue;
        }
        $video = carbon_get_post_meta($id, 'teaser_video');
        $slides[] = [
            'media' => $media,
            'video' => $video ? (string) wp_get_attachment_url($video) : '',
            'focus' => get_project_focus($id),
        ];
        if (count($slides) === 5) {
            break;
        }
    }
    // -> Eigenes Standbild ersetzt das Bild des ersten Projekts
    $own = get_responsive_media($still, $still_mobile, 'xl');
    $first = $slides[0] ?? null;
    if ($own) {
        $first = ['media' => $own, 'video' => '', 'focus' => '50% 50%'];
    } elseif ($first && $still_mobile) {
        $first['media']['mobile'] = get_media_by_id($still_mobile, 'xl');
    }
    if (!$first) {
        return [];
    }
    if ($clip) {
        return [['video' => $clip] + $first];
    }
    return $own ? [$first, ...$slides] : [$first, ...array_slice($slides, 1)];
}
