<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2666 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = __sub64($l3, $l2);
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __ltu64($l5, 24);
if ($t0) { break 2; }
$t1 = !__ltu64($l2, 330);
if ($t1) { break 3; }
F645::run($l4, $l6, 23, 1509466665);
$t2 = __loadI64($l4 + 16);
$l7 = $t2;
__storeI64($l4 + 88, $l7);
$t3 = __loadI64($l4 + 8);
$l8 = $t3;
__storeI64($l4 + 80, $l8);
$t4 = __loadI32($l4 + 4);
$l9 = $t4;
__storeI32($l4 + 76, $l9);
$t5 = __loadI32($l4);
$l10 = $t5;
__storeI32($l4 + 72, $l10);
do {
do {
$t6 = __loadI64($l0 + 16);
$l11 = $t6;
$t7 = __loadI64($l0 + 8);
$t8 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t7) !== 0)));
if ($t8) { break 1; }
$t9 = __ltu64(-6917529027641081857, $l7);
if ($t9) { break 1; }
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l10);
break 2;
} while (false);
$l9 = (int)(($l7 < -6917529027641081856));
F472::run($l0, ($l9) ? (($l4 + 72) & 0xFFFFFFFF) : $l10, ($l9) ? ((__shru64($l7, 56)) & 31) : $l8, 1509466665);
$t10 = ($l7 < 1);
if ($t10) { break 1; }
$t11 = __loadI64($l4 + 88);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$l2 = __add64($l2, 23);
$l5 = __add64($l5, -23);
$l6 = ($l6 + 23) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t13 = !__ltu64($l2, $l3);
if ($t13) { break 1; }
$t14 = !__ltu64($l3, 353);
if ($t14) { break 3; }
F645::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, 1509466665);
$t15 = __loadI64($l4 + 40);
$l7 = $t15;
__storeI64($l4 + 64, $l7);
$t16 = __loadI64($l4 + 32);
$l2 = $t16;
__storeI64($l4 + 56, $l2);
$t17 = __loadI32($l4 + 28);
$l10 = $t17;
__storeI32($l4 + 52, $l10);
$t18 = __loadI32($l4 + 24);
$l6 = $t18;
__storeI32($l4 + 48, $l6);
do {
$t19 = __loadI64($l0 + 16);
$l5 = $t19;
$t20 = __loadI64($l0 + 8);
$t21 = ((int)(($l5 !== (PHP_INT_MIN)))) & ((int)((($l5 | $t20) !== 0)));
if ($t21) { break 1; }
$t22 = __ltu64(-6917529027641081857, $l7);
if ($t22) { break 1; }
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l10);
__storeI32($l0, $l6);
break 2;
} while (false);
$l10 = (int)(($l7 < -6917529027641081856));
F472::run($l0, ($l10) ? (($l4 + 48) & 0xFFFFFFFF) : $l6, ($l10) ? ((__shru64($l7, 56)) & 31) : $l2, 1509466665);
$t23 = ($l7 < 1);
if ($t23) { break 1; }
$t24 = __loadI64($l4 + 64);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(754733332, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(754733332, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
