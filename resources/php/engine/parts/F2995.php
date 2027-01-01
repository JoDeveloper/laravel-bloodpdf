<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2995 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1909::run($l0);
F661::run(($l0 + 24) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 64);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 48);
F85::run($t2);
} while (false);
$t3 = __loadI32($l0 + 72);
$t4 = __loadI64($l0 + 80);
$t5 = __loadI64($l0 + 88);
F352::run($t3, $t4, $t5);
$t6 = __loadI32($l0 + 96);
$t7 = __loadI64($l0 + 104);
$t8 = __loadI64($l0 + 112);
F454::run($t6, $t7, $t8);
}
}
