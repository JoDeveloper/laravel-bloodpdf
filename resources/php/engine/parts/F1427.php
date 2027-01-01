<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1427 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1048::run($l3, $l2);
do {
do {
do {
do {
$t0 = F1387::run($l5);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = (($l11 & 255) === 0);
if ($t2) { break 2; }
} while (false);
F98::run($l2, 1093989, 2);
F1388::run($l2, $l4, $l5, $l6, $l13);
F98::run($l2, 1094022, 4);
F1389::run($l2, $l8, $l9);
do {
$t3 = __loadI328U($l10);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
F1398::run($l2, ($l10 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = (($l11 & 255) === 0);
if ($t5) { break 2; }
F1390::run($l2, 1220864, $l12);
F98::run($l2, 1094827, 6);
return;
} while (false);
$t6 = __loadI64($l1 + 128);
$t7 = !__ltu64($l7, $t6);
if ($t7) { break 2; }
$t8 = __loadI32($l1 + 120);
$t9 = __loadI32((($t8 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t10 = F1386::run($l0, $l1, $t9, $l10);
$l1 = $t10;
F98::run($l2, 1093989, 2);
F1389::run($l2, $l8, $l9);
F1390::run($l2, 1220352, $l1);
F98::run($l2, 1093992, 5);
F1388::run($l2, $l4, $l5, $l6, 8);
F98::run($l2, 1094841, 4);
F661::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
return;
} while (false);
F1443::run($l2, $l7);
return;
} while (false);
F48::run(772308759, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
