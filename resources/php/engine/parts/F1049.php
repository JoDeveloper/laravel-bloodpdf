<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1049 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 + 4294967291) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = __loadI64($l0 + 24);
$t3 = ($t2 === 0);
if ($t3) { break 2; }
$t4 = __loadI6432U($l0 + 8);
F85::run($t4);
return;
} while (false);
F64::run(($l0 + 8) & 0xFFFFFFFF);
} while (false);
}
}
