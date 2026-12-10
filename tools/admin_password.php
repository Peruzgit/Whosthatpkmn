<?php
// Sets the password of the statistics page /admin/.
//
//   ddev exec php tools/admin_password.php
//
// Writes storage/admin.hash (only a hash: the password itself is never saved).
// Then upload it to the server with the next upload (tools/upload_ftp.py does it).
if (PHP_SAPI !== 'cli') exit;

function ask(string $q): string
{
    echo $q;
    system('stty -echo 2>/dev/null');      // do not show the password while typing
    $s = trim((string) fgets(STDIN));
    system('stty echo 2>/dev/null');
    echo "\n";
    return $s;
}

$p = ask('Nuova password (almeno 10 caratteri): ');
if (mb_strlen($p) < 10) exit("Troppo corta, riprova.\n");
if (ask('Ripetila: ') !== $p) exit("Le due password non coincidono, riprova.\n");

file_put_contents(dirname(__DIR__) . '/storage/admin.hash', password_hash($p, PASSWORD_DEFAULT));
echo "Fatto: storage/admin.hash. Caricalo sul server con il prossimo upload.\n";
