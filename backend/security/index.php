<?php
/**
 * Absicherung im Theme: Login-Name nicht preisgeben, Sicherheits-Header, Kommentare und XML-RPC aus.
 * Ergänzt das Plugin All-In-One Security (Login-Schutz, Firewall).
 */

// -> Benutzerliste der REST-API nur für angemeldete Personen (sonst ist der Login-Name öffentlich)
add_filter('rest_endpoints', function (array $endpoints): array {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// -> Autorenseiten (/author/… und ?author=1) gibt es nicht: zurück zur Startseite
// -> Priorität 1, damit WordPress ?author=1 nicht vorher auf /author/<login-name>/ umleitet
add_action('template_redirect', function () {
    if (is_author() || (isset($_GET['author']) && !is_admin())) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 1);

// -> Autor auch nicht in Einbettungen (oEmbed) und in der Sitemap nennen
add_filter('oembed_response_data', function (array $data): array {
    unset($data['author_name'], $data['author_url']);
    return $data;
});
add_filter('wp_sitemaps_add_provider', fn ($provider, string $name) => $name === 'users' ? false : $provider, 10, 2);

// -> Beim Login nicht verraten, ob der Benutzername oder das Passwort falsch war
add_filter('login_errors', fn () => 'Die Anmeldung hat nicht geklappt. Bitte Angaben prüfen.');

// -> XML-RPC und Kommentare ausschalten (werden nicht gebraucht)
add_filter('xmlrpc_enabled', '__return_false');
add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);
remove_action('wp_head', 'wp_generator');

// -> Sicherheits-Header für alle Seiten
add_action('send_headers', function () {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()');
    if (is_ssl()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
});

// -> Plugins automatisch aktualisieren (Folien «Sicherheit»: regelmässige Updates); WordPress selbst macht kleine Updates ohnehin automatisch
add_filter('auto_update_plugin', '__return_true');
