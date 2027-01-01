<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1123 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1941::run(($l0 + 48) & 0xFFFFFFFF);
F2815::run(($l0 + 72) & 0xFFFFFFFF);
F1941::run(($l0 + 96) & 0xFFFFFFFF);
F1941::run(($l0 + 120) & 0xFFFFFFFF);
F1941::run(($l0 + 144) & 0xFFFFFFFF);
F1941::run(($l0 + 168) & 0xFFFFFFFF);
F1941::run(($l0 + 192) & 0xFFFFFFFF);
F1941::run(($l0 + 216) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 240);
F85::run($t2);
} while (false);
}
}
