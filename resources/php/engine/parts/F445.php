<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F445 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 8);
$t2 = __loadI64($l0 + 16);
F2818::run($t0, $t1, $t2);
$t3 = __loadI32($l0 + 24);
$t4 = __loadI64($l0 + 32);
$t5 = __loadI64($l0 + 40);
F3078::run($t3, $t4, $t5);
$t6 = __loadI32($l0 + 48);
$t7 = __loadI64($l0 + 56);
$t8 = __loadI64($l0 + 64);
F3104::run($t6, $t7, $t8);
F661::run(($l0 + 72) & 0xFFFFFFFF);
F3105::run(($l0 + 96) & 0xFFFFFFFF);
F2808::run(($l0 + 120) & 0xFFFFFFFF);
F3105::run(($l0 + 144) & 0xFFFFFFFF);
do {
$t9 = __loadI64($l0 + 184);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l0 + 168);
F85::run($t11);
} while (false);
do {
$t12 = __loadI64($l0 + 208);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI6432U($l0 + 192);
F85::run($t14);
} while (false);
}
}
