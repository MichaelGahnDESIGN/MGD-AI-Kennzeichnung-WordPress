<?php
/** config/optionen.json: Katalog gültig, Standards = Plugin-Standards, Export ohne Fremdfelder, Import-Rundreise. */
define('ABSPATH', __DIR__);
$root = dirname(__DIR__) . '/';
spl_autoload_register(static function (string $c) use ($root): void {
    $p = 'Mgd\\AiImageLabels\\Kit\\';
    if (str_starts_with($c, $p)) { $f = $root . 'includes/Kit/' . str_replace('\\', '/', substr($c, strlen($p))) . '.php'; if (is_file($f)) { require $f; } }
});
require $root . 'includes/class-plugin-options.php';
function check(bool $ok, string $name): void { if (!$ok) { fwrite(STDERR, 'FAIL ' . $name . "\n"); exit(1); } }

use Mgd\AiImageLabels\Kit\Config\{OptionCatalog, ConfigService, ConfigStore, ConfigFile};

$cat = OptionCatalog::fromJson((string) file_get_contents($root . 'config/optionen.json'));
check($cat !== null, 'Katalog gültig');
$d = MGD_AI_Image_Labels_Plugin_Options::get_defaults();
check($cat->exportable() === array_keys($d), 'alle Plugin-Optionen im Katalog');
foreach ($d as $id => $value) { check($cat->option($id)['default'] === $value, 'Standard gleich: ' . $id); }

final class Mem implements ConfigStore {
    public array $v = []; public array $s = [];
    public function values(): array { return $this->v; }
    public function save(array $values): bool { $this->v = $values; return true; }
    public function snapshots(): array { return $this->s; }
    public function saveSnapshots(array $snapshots): bool { $this->s = $snapshots; return true; }
}
// gleiche Prüfung wie in der Hauptdatei
$clean = static function (array $w): ?array {
    $c = MGD_AI_Image_Labels_Plugin_Options::sanitize_options($w);
    foreach ($w as $k => $v) { if (isset($c[$k]) && $c[$k] !== $v) { return null; } }
    return $c;
};
// Dummy-Werte, die nie in der Datei landen dürfen
$st = new Mem(); $st->v = array_merge($d, array('font_size' => '14', 'radius' => '8', 'theme' => 'dark', 'license_key' => 'DUMMY-LIZENZ', 'api_token' => 'DUMMY-TOKEN'));
$r = (new ConfigService($cat, $st, null, $clean))->export('wordpress', '2.5.11');
$json = ConfigFile::toJson($r['file']);
foreach (array('license', 'token', 'DUMMY') as $x) { check(!str_contains($json, $x), 'nicht im Export: ' . $x); }

// anderes System: Import prüft + übernimmt
$st2 = new Mem(); $st2->v = $d;
$svc2 = new ConfigService($cat, $st2, null, $clean);
$p = $svc2->previewFile($json, 'wordpress');
check($p['ok'], 'Datei-Vorschau ok');
$f = ConfigFile::parse($json)['file'];
$a = $svc2->apply($f['options'], $p['revision'], array_column($p['changes'], 'id'));
check($a['ok'], 'Import ok');
check($st2->v['font_size'] === '14' && $st2->v['radius'] === '8' && $st2->v['theme'] === 'dark', 'Werte übernommen');
check($svc2->rollback($a['snapshot'])['ok'] && $st2->v['theme'] === 'auto', 'Rollback');
$rev = $svc2->readCurrent()['revision'];
check(!$svc2->apply(array('radius' => 'abc'), $rev, array('radius'))['ok'], 'kaputter Radius abgelehnt');
echo "ok\n";
