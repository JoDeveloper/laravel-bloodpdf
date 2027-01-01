<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2119 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = !__ltu64(23, $l4);
if ($t0) { break 1; }
F2594::run($l0, $l1, $l2, $l3, $l4);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t1 = __loadI64($l0 + 16);
$l6 = $t1;
$t2 = __loadI64($l0 + 8);
$l7 = $t2;
$t3 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7) !== 0);
if ($t3) { break 1; }
__storeI64($l5 + 136, $l3);
__storeI64($l5 + 128, $l2);
__storeI64($l5 + 120, $l1);
F644::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, $l4, 1829779277);
$t4 = __loadI64($l5 + 24);
$l4 = $t4;
__storeI64($l5 + 48, $l4);
$t5 = __loadI64($l5 + 16);
$l1 = $t5;
__storeI64($l5 + 40, $l1);
$t6 = __loadI32($l5 + 12);
$l8 = $t6;
__storeI32($l5 + 36, $l8);
$t7 = __loadI32($l5 + 8);
$l9 = $t7;
__storeI32($l5 + 32, $l9);
$t8 = ((int)(($l6 !== (PHP_INT_MIN)))) & ((int)((($l6 | $l7) !== 0)));
if ($t8) { break 2; }
$t9 = !__ltu64($l4, -6917529027641081856);
if ($t9) { break 2; }
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, $l8);
__storeI32($l0, $l9);
break 7;
} while (false);
$l6 = 16;
$t10 = __ltu64(16, $l4);
if ($t10) { break 2; }
__storeI64($l5 + 112, -8070450532247928832);
__storeI64($l5 + 104, $l2);
__storeI6432($l5 + 96, $l1);
__storeI6432($l5 + 100, __shru64($l1, 32));
$t11 = ($l4 === 16);
if ($t11) { break 3; }
$l6 = $l4;
$t12 = __loadI328S((((($l5 + 96) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t13 = (__s32($t12) > __s32(4294967231));
if ($t13) { break 3; }
F52::run(914889638, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = (int)(($l4 < -6917529027641081856));
F472::run($l0, ($l8) ? (($l5 + 32) & 0xFFFFFFFF) : $l9, ($l8) ? ((__shru64($l4, 56)) & 31) : $l1, 1829779277);
$t14 = ($l4 < 1);
if ($t14) { break 5; }
$t15 = __loadI64($l5 + 48);
$t16 = ($t15 < 1);
if ($t16) { break 5; }
F64::run(($l5 + 32) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l5 + 88, $l3);
__storeI64($l5 + 80, $l2);
__storeI64($l5 + 64, $l2);
__storeI6432($l5 + 56, $l1);
__storeI6432($l5 + 60, __shru64($l1, 32));
$t17 = __loadI64($l5 + 87);
__storeI64($l5 + 72, (__shru64($t17, 8)) | -7566047373982433280);
$l6 = 23;
$t18 = ($l4 !== 23);
if ($t18) { break 2; }
break 3;
} while (false);
F472::run($l0, ($l5 + 96) & 0xFFFFFFFF, $l6, 1829779277);
$t19 = __loadI64($l5 + 112);
$t20 = ($t19 < 1);
if ($t20) { break 3; }
F64::run(($l5 + 96) & 0xFFFFFFFF);
break 3;
} while (false);
$l6 = $l4;
$t21 = __loadI328S((((($l5 + 56) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (__s32($t21) > __s32(4294967231));
if ($t22) { break 1; }
F52::run(914889638, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F472::run($l0, ($l5 + 56) & 0xFFFFFFFF, $l6, 1829779277);
$t23 = __loadI64($l5 + 72);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
}
}
