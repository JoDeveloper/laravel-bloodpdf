<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2180 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI6432U($l1 + 288);
$l4 = $t0;
$l5 = (($l4 & 0xFFFFFFFF)) & 255;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = __loadI648U((($l1 + 292) & 0xFFFFFFFF));
$t3 = __loadI328U($l1 + 296);
$t4 = ((int)(__ltu64(($l4 | ($t2 << (32 & 63))), 1095216660480))) & ((int)(($l5 === 1)));
$l5 = $t3;
$t5 = (($t4 | ((int)(($l5 !== 255)))) === 0);
if ($t5) { break 1; }
$t6 = __loadI328U($l2 + 490);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$t8 = (($l5 & 255) === 0);
if ($t8) { break 1; }
$t9 = __loadI328U($l2 + 489);
$t10 = $t9;
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, $l3, $l1, 464);
F1513::run($l3);
__storeI32($l3 + 289, 0);
__storeI328($l3 + 288, 0);
__storeI64($l3 + 264, 0);
$t11 = F74::run($l0, 464, 2002572527);
__copy($__bloodpdfEngineM, $t11, $l3, 464);
do {
$t12 = __loadI64($l1 + 376);
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l1 + 360) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 364, 0);
__storeI32($l1 + 360, 1097345);
__storeI64($l1 + 372, 0);
__storeI32($l1 + 380, 0);
__storeI32($l1 + 293, 0);
} while (false);
$t14 = F74::run($l0, 464, 2002572527);
__copy($__bloodpdfEngineM, $t14, $l1, 464);
$__bloodpdfEngineG0 = ($l3 + 464) & 0xFFFFFFFF;
}
}
