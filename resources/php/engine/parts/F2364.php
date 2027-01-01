<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2364 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F184::run(($l4 + 120) & 0xFFFFFFFF, $l1, 1234456);
$t0 = F197::run(($l4 + 120) & 0xFFFFFFFF, 1.0);
$l5 = $t0;
do {
$t1 = __loadI328U($l4 + 120);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F180::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 64) & 0xFFFFFFFF, $l1, 1234048);
$t3 = F197::run(($l4 + 64) & 0xFFFFFFFF, 0.0);
$l6 = $t3;
do {
$t4 = __loadI328U($l4 + 64);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F180::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 8) & 0xFFFFFFFF, $l1, 1234024);
$t6 = F197::run(($l4 + 8) & 0xFFFFFFFF, 0.8);
$l7 = $t6;
do {
$t7 = __loadI328U($l4 + 8);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F180::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t9 = F198::run(1.0, $l5);
$t10 = $l3 * $l7;
$l3 = $t9;
$l5 = __fdiv($t10, $l3);
__storeF64($l0 + 8, $l5);
__storeF64($l0, ((($l6 + (0.5)) - ($l3 * (0.5))) * $l5) + $l2);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
