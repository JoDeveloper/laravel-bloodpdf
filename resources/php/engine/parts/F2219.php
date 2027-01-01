<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2219 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F2807::run($l0);
$t0 = __loadI32($l0 + 24);
$t1 = __loadI64($l0 + 32);
$t2 = __loadI64($l0 + 40);
F3152::run($t0, $t1, $t2);
do {
$t3 = __loadI64($l0 + 64);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI6432U($l0 + 48);
F85::run($t5);
} while (false);
F1909::run(($l0 + 72) & 0xFFFFFFFF);
}
}
