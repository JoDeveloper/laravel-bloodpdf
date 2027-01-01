<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1752 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
do {
$t0 = __loadI64($l1 + 128);
$t1 = __ltu64($l5, $t0);
if ($t1) { break 1; }
F48::run(1891069501, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI32($l1 + 120);
$t3 = __loadI32((($t2 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t4 = F1378::run($l0, $l1, $t3, $l6);
$l5 = $t4;
F98::run($l2, 1094018, 2);
$t5 = __loadF64($l3 + 592);
F1750::run($l0, $l1, $l2, $l7, $l8, $t5, 1, $l9, $l10);
F1382::run($l2, 1224544, $l5);
F98::run($l2, 1094886, 5);
F1751::run($l2, $l3);
$t6 = __loadI32($l3 + 520);
$t7 = __loadI64($l3 + 528);
$l11 = $t7;
F1391::run($l2, (($l11 === 0)) ? 1298368 : $t6, $l11, $l4);
F98::run($l2, 1094881, 4);
}
}
