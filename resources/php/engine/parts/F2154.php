<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2154 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = F2095::run($l0, $l1, $l2);
$l8 = $t0;
$t1 = !__ltu64($l2, $l8);
if ($t1) { break 1; }
$t2 = !__ltu64($l8, $l1);
if ($t2) { break 1; }
do {
$t3 = __loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t3;
$t4 = ($l9 === 44);
if ($t4) { break 1; }
$t5 = ($l9 === ($l3 & 255));
if ($t5) { break 1; }
$l3 = ($l9 + 4294967287) & 0xFFFFFFFF;
$t6 = ($l3 > 23);
if ($t6) { break 2; }
$t7 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t7) { break 2; }
} while (false);
F2132::run(($l6 + 24) & 0xFFFFFFFF, ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l2), 2414365139);
$t8 = __loadI32($l4);
$l0 = $t8;
$t9 = __loadI64($l6 + 40);
$l1 = $t9;
$t10 = __loadI64($l6 + 32);
$l7 = $t10;
$t11 = __loadI32($l6 + 28);
$l3 = $t11;
$t12 = __loadI32($l6 + 24);
$l10 = $t12;
do {
$t13 = __loadI64($l4 + 8);
$l2 = $t13;
$t14 = __loadI64($l4 + 16);
$l11 = $t14;
$t15 = __ltu64($l2, $l11);
if ($t15) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l2, $l11, 56, 2414365139);
$t16 = __loadI32($l6 + 8);
$l0 = $t16;
$t17 = __loadI64($l6 + 16);
$l11 = $t17;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l11);
__storeI32($l4, $l0);
} while (false);
__storeI328($l5, $l9);
__storeI64($l4 + 8, __add64($l2, 1));
$l0 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l0 + 24, $l1);
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l10);
__storeI328($l0, 2);
$l7 = $l8;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
return $l7;
}
}
