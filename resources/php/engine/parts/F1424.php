<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1424 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
F98::run(($l2 + 8) & 0xFFFFFFFF, 1093085, 24);
$t0 = __loadI3216U($l1);
F668::run(($l2 + 8) & 0xFFFFFFFF, __fdiv(((float)$t0), (1000.0)));
F98::run(($l2 + 8) & 0xFFFFFFFF, 1093521, 5);
$t1 = __loadI3216U($l1 + 2);
F668::run(($l2 + 8) & 0xFFFFFFFF, __fdiv(((float)$t1), (1000.0)));
F98::run(($l2 + 8) & 0xFFFFFFFF, 1057417, 9);
do {
$t2 = __loadI328U($l1 + 4);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
F98::run(($l2 + 8) & 0xFFFFFFFF, 1093150, 5);
do {
do {
$t4 = ($l1 <= 15);
if ($t4) { break 1; }
$l1 = 1055770;
$l3 = 7;
break 2;
} while (false);
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 255;
$t5 = __loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1235968);
$l1 = $t5;
$t6 = __loadI64((($l4 << (3 & 31)) & 0xFFFFFFFF) + 1235848);
$l3 = $t6;
} while (false);
F98::run(($l2 + 8) & 0xFFFFFFFF, $l1, $l3);
} while (false);
F98::run(($l2 + 8) & 0xFFFFFFFF, 1068089, 3);
$t7 = F847::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t7;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}
}
