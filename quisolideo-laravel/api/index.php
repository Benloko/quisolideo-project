<?php

/**
 * Point d'entrée Vercel.
 *
 * Les fonctions Vercel ont un système de fichiers en lecture seule,
 * hormis /tmp. On y copie la base de démonstration au démarrage de
 * chaque instance : le site est entièrement navigable, mais les
 * écritures (messages, inscriptions, newsletter) ne sont pas
 * persistantes. C'est volontaire pour la phase de test gratuite.
 */
$demoSource = __DIR__.'/../database/demo.db';
$demoTarget = getenv('DB_DATABASE') ?: '/tmp/quisolideo.sqlite';

if (! is_file($demoTarget) && is_file($demoSource)) {
    if (! is_dir(dirname($demoTarget))) {
        @mkdir(dirname($demoTarget), 0777, true);
    }

    @copy($demoSource, $demoTarget);
    @chmod($demoTarget, 0666);
}

// Laravel exige que les répertoires de cache, de vues compilées et de
// fichiers publics existent et soient accessibles en écriture. Sur Vercel,
// seul /tmp est modifiable : on les y crée avant le bootstrap.
foreach ([
    dirname(getenv('APP_CONFIG_CACHE') ?: '/tmp/cache/config.php'),
    dirname(getenv('APP_ROUTES_CACHE') ?: '/tmp/cache/routes.php'),
    dirname(getenv('APP_EVENTS_CACHE') ?: '/tmp/cache/events.php'),
    dirname(getenv('APP_PACKAGES_CACHE') ?: '/tmp/cache/packages.php'),
    dirname(getenv('APP_SERVICES_CACHE') ?: '/tmp/cache/services.php'),
    getenv('VIEW_COMPILED_PATH') ?: '/tmp/views',
    getenv('PUBLIC_DISK_ROOT') ?: '/tmp/storage/app/public',
] as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0777, true);
    }
}

require __DIR__.'/../public/index.php';
