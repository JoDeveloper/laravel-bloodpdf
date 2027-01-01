<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1205 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
$t0 = !__ltu64($l2, 17);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 3; }
$t2 = __loadI32($l0);
$l4 = $t2;
do {
$t3 = __loadI64($l0 + 8);
$l5 = $t3;
$l6 = __add64($l5, $l2);
$t4 = __loadI64($l0 + 16);
$l7 = $t4;
$t5 = !__ltu64($l7, $l6);
if ($t5) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run($l3, $l4, $l5, $l7, $l5, (__ltu64($l8, $l6)) ? $l6 : $l8, 1, 1947486837);
$t6 = __loadI32($l3);
$l4 = $t6;
$t7 = __loadI64($l3 + 16);
__storeI64($l0 + 16, $t7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, $l6);
$l0 = ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = ($l2 & 0xFFFFFFFF);
$t8 = __ltu64($l2, 8);
if ($t8) { break 2; }
$t9 = __loadI64($l1);
__storeI64($l0, $t9);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t10 = __loadI64((($l1 + $l4) & 0xFFFFFFFF));
__storeI64((($l0 + $l4) & 0xFFFFFFFF), $t10);
break 3;
} while (false);
$t11 = __loadI32($l0);
$l4 = $t11;
do {
$t12 = __loadI64($l0 + 8);
$l5 = $t12;
$l6 = __add64($l5, $l2);
$t13 = __loadI64($l0 + 16);
$l7 = $t13;
$t14 = !__ltu64($l7, $l6);
if ($t14) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run(($l3 + 24) & 0xFFFFFFFF, $l4, $l5, $l7, $l5, (__ltu64($l8, $l6)) ? $l6 : $l8, 1, 1947486837);
$t15 = __loadI32($l3 + 24);
$l4 = $t15;
$t16 = __loadI64($l3 + 40);
$l7 = $t16;
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, $l6);
$t17 = __ltu64(4294967295, ($l6 | $l5));
if ($t17) { break 3; }
$t18 = __ltu64($l7, $l2);
if ($t18) { break 3; }
$t19 = __ltu64((__sub64($l7, $l2)), $l5);
if ($t19) { break 3; }
$l0 = ($l2 & 0xFFFFFFFF);
$t20 = ($l0 === 0);
if ($t20) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l0);
break 2;
} while (false);
do {
$t21 = __ltu64($l2, 4);
if ($t21) { break 1; }
$t22 = __loadI32($l1);
__storeI32($l0, $t22);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t23 = __loadI32((($l1 + $l4) & 0xFFFFFFFF));
__storeI32((($l0 + $l4) & 0xFFFFFFFF), $t23);
break 2;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t24 = __loadI328U((($l1 + $l4) & 0xFFFFFFFF));
$l9 = $t24;
$t25 = __loadI328U($l1);
$l10 = $t25;
do {
$t26 = ($l2 !== 3);
if ($t26) { break 1; }
__storeI328($l0, $l10);
$t27 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
__storeI328((($l0 + 1) & 0xFFFFFFFF), $t27);
__storeI328((($l0 + $l4) & 0xFFFFFFFF), $l9);
break 2;
} while (false);
__storeI328($l0, $l10);
__storeI328((($l0 + $l4) & 0xFFFFFFFF), $l9);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(973743418, 55);
throw new \RuntimeException('wasm trap: unreachable');
}
}
