<?php
declare(strict_types=1);

/**
 * Instalador de un solo uso.
 *
 * Existe porque este repositorio es PUBLICO y el texto del manuscrito no puede
 * viajar dentro de el. El codigo llega por git; el libro llega por aqui, en una
 * peticion HTTPS, y esta pagina se borra en el commit siguiente.
 *
 * Del token solo esta su SHA-256, igual que la clave del webhook de Telegram en
 * n8n. Y en cuanto haya una sola nota de un lector, deja de instalar.
 */

require __DIR__ . '/_lib/bootstrap.php';

const HUELLA_TOKEN = '69058d3eda004cabdb03dd85e990bb0ea5f444f85333d60944a32b07cb8d15f0';

function exigir_token(): void
{
    $dado = (string)($_SERVER['HTTP_X_INSTALAR'] ?? '');
    if ($dado === '' || !hash_equals(HUELLA_TOKEN, hash('sha256', $dado))) {
        header('Content-Type: text/plain; charset=utf-8');
        http_response_code(404);
        echo "No such file or directory\n";
        exit;
    }
}

function hay_notas(): bool
{
    try {
        return instalado() && (int)db()->query('SELECT COUNT(*) FROM notas')->fetchColumn() > 0;
    } catch (Throwable) {
        return false;
    }
}

exigir_token();

$accion = $_GET['a'] ?? 'diag';

if ($accion === 'diag') {
    $datos = carpeta_datos();
    json_salida([
        'ok'               => true,
        'php'              => PHP_VERSION,
        'pdo_sqlite'       => extension_loaded('pdo_sqlite'),
        'sqlite'           => db()->query('SELECT sqlite_version()')->fetchColumn(),
        'fileinfo'         => extension_loaded('fileinfo'),
        'curl'             => extension_loaded('curl'),
        'document_root'    => $_SERVER['DOCUMENT_ROOT'] ?? null,
        'carpeta_datos'    => $datos,
        'padre_escribible' => is_writable(dirname($datos)),
        'datos_existe'     => is_dir($datos),
        'instalado'        => instalado(),
        'con_notas'        => hay_notas(),
        'post_max'         => ini_get('post_max_size'),
        'subida_max'       => ini_get('upload_max_filesize'),
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Solo POST.', 405);
}
if (hay_notas()) {
    json_error('Ya hay notas de lectores. No se reinstala encima.', 409);
}

$datos = carpeta_datos();
if (!is_dir($datos) && !mkdir($datos, 0770, true)) {
    json_error('No puedo crear ' . $datos, 500);
}

$d = entrada();

// Antes de vaciar nada, una copia entera al lado, fuera de public_html. VACUUM
// INTO saca una base coherente aunque haya cambios pendientes en el WAL. Si la
// copia no queda escrita, iniciar no sigue.
function respaldar(): ?string
{
    if (!instalado()) {
        return null;
    }
    $copia = carpeta_datos() . '/revision-' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.db';
    db()->exec('VACUUM INTO ' . db()->quote($copia));
    clearstatcache();
    if (!is_file($copia) || filesize($copia) === 0) {
        json_error('No he podido guardar la copia. No toco nada.', 500);
    }
    return basename($copia);
}

if ($accion === 'iniciar') {
    if (strlen((string)($d['panel_clave'] ?? '')) < 10 || empty($d['lectores'])) {
        json_error('Faltan la clave del panel o los lectores.');
    }
    $copia = respaldar();

    // Vaciar, recrear y repartir claves va en una sola transaccion: o queda todo
    // o no cambia nada. Y las notas se cuentan otra vez con la base ya cerrada a
    // los demas, por si ha entrado una mientras se hacia la copia.
    db()->exec('BEGIN IMMEDIATE');
    $tablas = db()->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")
                  ->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('notas', $tablas, true)
        && (int)db()->query('SELECT COUNT(*) FROM notas')->fetchColumn() > 0) {
        db()->exec('ROLLBACK');
        json_error('Acaba de entrar una nota. No toco nada.', 409);
    }
    foreach ($tablas as $tabla) {
        db()->exec('DROP TABLE IF EXISTS "' . $tabla . '"');
    }

    $sql = file_get_contents(__DIR__ . '/_lib/esquema.sqlite.sql');
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $sentencia) {
        db()->exec($sentencia);
    }

    $poner = db()->prepare('INSERT OR REPLACE INTO ajustes (clave, valor) VALUES (?, ?)');
    $poner->execute(['secreto', bin2hex(random_bytes(32))]);
    $poner->execute(['panel_hash', password_hash((string)($d['panel_clave'] ?? ''), PASSWORD_DEFAULT)]);
    $poner->execute(['telegram_url', (string)($d['telegram_url'] ?? '')]);
    $poner->execute(['telegram_key', (string)($d['telegram_key'] ?? '')]);

    $claves  = [];
    $insEj   = db()->prepare(
        'INSERT INTO ejemplares (numero, nombre, perfil, lente, token, pin_hash, estado, color, creado_en)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insPeso = db()->prepare('INSERT INTO pesos (ejemplar_id, dimension, peso) VALUES (?, ?, ?)');

    foreach ((array)($d['lectores'] ?? []) as $i => $l) {
        $numero = (int)($l['numero'] ?? $i + 1);
        $nombre = (string)($l['nombre'] ?? ('Ejemplar ' . $numero));
        $token  = bin2hex(random_bytes(9));
        $pin    = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $insEj->execute([
            $numero, $nombre, (string)($l['perfil'] ?? ''), (string)($l['lente'] ?? ''),
            $token, password_hash($pin, PASSWORD_DEFAULT), 'activo',
            preg_match('/^#[0-9A-Fa-f]{6}$/', (string)($l['color'] ?? '')) ? $l['color'] : '#E0463C',
            ahora(),
        ]);
        $id = (int)db()->lastInsertId();
        foreach (DIMENSIONES as $dim) {
            $insPeso->execute([$id, $dim, max(0, min(3, (int)($l['pesos'][$dim] ?? 1)))]);
        }
        $claves[] = ['numero' => $numero, 'nombre' => $nombre, 'token' => $token, 'pin' => $pin];
    }

    db()->exec('COMMIT');

    // Los audios de antes no se borran: se apartan con la misma fecha.
    if (glob($datos . '/audio/*')) {
        rename($datos . '/audio', $datos . '/audio-' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(2)));
    }

    json_salida(['ok' => true, 'copia' => $copia, 'ejemplares' => $claves]);
}

if ($accion === 'versiculos') {
    $ins = db()->prepare(
        'INSERT OR REPLACE INTO versiculos (n, capitulo, cap_num, cap_titulo, seccion, texto, palabras)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    db()->beginTransaction();
    foreach ((array)($d['versiculos'] ?? []) as $v) {
        $ins->execute([
            (int)$v['n'], (string)$v['capitulo'], (int)$v['cap_num'], (string)$v['cap_titulo'],
            $v['seccion'] ?? null, (string)$v['texto'], (int)$v['palabras'],
        ]);
    }
    db()->commit();
    json_salida(['ok' => true, 'total' => (int)db()->query('SELECT COUNT(*) FROM versiculos')->fetchColumn()]);
}

if ($accion === 'cerrar') {
    json_salida([
        'ok'          => true,
        'versiculos'  => (int)db()->query('SELECT COUNT(*) FROM versiculos')->fetchColumn(),
        'ejemplares'  => (int)db()->query('SELECT COUNT(*) FROM ejemplares')->fetchColumn(),
        'capitulos'   => (int)db()->query('SELECT COUNT(DISTINCT cap_num) FROM versiculos')->fetchColumn(),
        'audio_listo' => is_dir(carpeta_audio()) && is_writable(carpeta_audio()),
    ]);
}

json_error('Accion desconocida.', 404);
