<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F613 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F450::run(($l0 + 976) & 0xFFFFFFFF);
$t0 = __loadI32($l0 + 1728);
$t1 = __loadI64($l0 + 1736);
$t2 = __loadI64($l0 + 1744);
F69::run($t0, $t1, $t2);
F1276::run(($l0 + 1752) & 0xFFFFFFFF);
F451::run(($l0 + 1248) & 0xFFFFFFFF);
F451::run(($l0 + 1376) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 1776);
$t4 = __loadI64($l0 + 1784);
$t5 = __loadI64($l0 + 1792);
F448::run($t3, $t4, $t5);
do {
$t6 = __loadI64($l0 + 1816);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 1800);
F70::run($t8);
} while (false);
F2530::run(($l0 + 1824) & 0xFFFFFFFF);
F1827::run($l0);
}
}
