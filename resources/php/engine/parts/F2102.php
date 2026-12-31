<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2102 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F2103::run($l8, $l1, $l2, $l3, $l4, $l7);
do {
$l9 = __add64($l7, $l4);
$t0 = __ltu64(4294967295, (((($l4 | (__add64($l7, $l6))) | $l6) | $l7) | $l9));
if ($t0) { break 1; }
$t1 = __loadI64($l8 + 8);
$l3 = $t1;
$t2 = __ltu64($l3, $l4);
if ($t2) { break 1; }
$t3 = __loadI64($l8 + 16);
$l2 = $t3;
$l10 = (($l2 === 0)) ? $l3 : $l2;
$t4 = __ltu64($l10, $l7);
if ($t4) { break 1; }
$t5 = __ltu64((__sub64($l10, $l7)), $l4);
if ($t5) { break 1; }
$t6 = __loadI64($l5 + 16);
$l10 = $t6;
$t7 = __loadI64($l5 + 8);
$l11 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t7;
$t8 = __ltu64($l11, $l7);
if ($t8) { break 1; }
$t9 = __ltu64((__sub64($l11, $l7)), $l6);
if ($t9) { break 1; }
$t10 = __loadI32($l5);
$l12 = $t10;
$t11 = __loadI32($l8);
$l1 = $t11;
do {
do {
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l11 = $l3;
break 2;
} while (false);
__storeI64($l8 + 24, 0);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, $l3);
__storeI32($l8 + 24, $l1);
F1638::run(($l8 + 24) & 0xFFFFFFFF, $l3, $l3, 3242905053);
$t13 = __loadI64($l8 + 40);
$l2 = $t13;
$t14 = __loadI64($l8 + 32);
$l11 = $t14;
$t15 = __loadI32($l8 + 24);
$l1 = $t15;
} while (false);
do {
$l13 = ($l7 & 0xFFFFFFFF);
$t16 = ($l13 === 0);
if ($t16) { break 1; }
__copy($__bloodpdfEngineM, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, (((($l10 < -6917529027641081856)) ? $l5 : $l12) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l13);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, (__ltu64($l3, $l9)) ? $l9 : $l11);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1621452526, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
