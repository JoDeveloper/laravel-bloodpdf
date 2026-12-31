<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2166 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F2103::run($l7, $l1, $l2, $l3, $l4, $l6);
do {
$l8 = __add64($l6, $l4);
$t0 = __ltu64(4294967295, (($l6 | $l4) | $l8));
if ($t0) { break 1; }
$t1 = __loadI64($l7 + 8);
$l3 = $t1;
$t2 = __ltu64($l3, $l4);
if ($t2) { break 1; }
$t3 = __loadI64($l7 + 16);
$l2 = $t3;
$l9 = (($l2 === 0)) ? $l3 : $l2;
$t4 = __ltu64($l9, $l6);
if ($t4) { break 1; }
$t5 = __ltu64((__sub64($l9, $l6)), $l4);
if ($t5) { break 1; }
$t6 = __loadI64($l5 + 16);
$l9 = $t6;
$t7 = __loadI64($l5 + 8);
$t8 = __ltu64(((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t7), $l6);
if ($t8) { break 1; }
$t9 = __loadI32($l5);
$l10 = $t9;
$t10 = __loadI32($l7);
$l1 = $t10;
do {
do {
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l11 = $l3;
break 2;
} while (false);
__storeI64($l7 + 24, 0);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, $l3);
__storeI32($l7 + 24, $l1);
F1638::run(($l7 + 24) & 0xFFFFFFFF, $l3, $l3, 1131715355);
$t12 = __loadI64($l7 + 40);
$l2 = $t12;
$t13 = __loadI64($l7 + 32);
$l11 = $t13;
$t14 = __loadI32($l7 + 24);
$l1 = $t14;
} while (false);
do {
$l12 = ($l6 & 0xFFFFFFFF);
$t15 = ($l12 === 0);
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, (($l9 < -6917529027641081856)) ? $l5 : $l10, $l12);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, (__ltu64($l3, $l8)) ? $l8 : $l11);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
F41::run(565857677, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
