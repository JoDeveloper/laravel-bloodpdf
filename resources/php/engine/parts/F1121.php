<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1121 {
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
do {
$t0 = ($l1 === 4294967295);
if ($t0) { break 1; }
$t1 = ($l3 > 63);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 152);
$l5 = $t2;
$t3 = !__ltu64($l1, $l5);
if ($t3) { break 1; }
do {
do {
$t4 = __loadI32($l0 + 144);
$l6 = $t4;
$l7 = ($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t5 = __loadI328U($l7 + 26);
$t6 = ($t5 + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } else { break 3; }
} while (false);
F1225::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1);
$t7 = __loadI64($l4 + 40);
$l5 = $t7;
__storeI64($l4 + 64, $l5);
$t8 = __loadI64($l4 + 32);
$l8 = $t8;
__storeI64($l4 + 56, $l8);
$t9 = __loadI32($l4 + 28);
$l3 = $t9;
__storeI32($l4 + 52, $l3);
$t10 = __loadI32($l4 + 24);
$l1 = $t10;
__storeI32($l4 + 48, $l1);
do {
$t11 = __loadI64($l2 + 16);
$l9 = $t11;
$t12 = __loadI64($l2 + 8);
$l10 = $t12;
$t13 = ((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $l10) !== 0)));
if ($t13) { break 1; }
$t14 = __ltu64(-6917529027641081857, $l5);
if ($t14) { break 1; }
__storeI64($l2 + 16, $l5);
__storeI64($l2 + 8, $l8);
__storeI32($l2 + 4, $l3);
__storeI32($l2, $l1);
break 3;
} while (false);
do {
$l3 = (int)(($l5 < -6917529027641081856));
$l8 = ($l3) ? ((__shru64($l5, 56)) & 31) : $l8;
$t15 = ($l8 === 0);
if ($t15) { break 1; }
$l3 = ($l3) ? (($l4 + 48) & 0xFFFFFFFF) : $l1;
$t16 = __loadI32($l2);
$l1 = $t16;
do {
$t17 = __ltu64($l9, $l10);
if ($t17) { break 1; }
$t18 = __ltu64((__sub64($l9, $l10)), $l8);
if ($t18) { break 1; }
$t19 = ($l9 < 1);
if ($t19) { break 1; }
$t20 = ($l1 === 0);
if ($t20) { break 1; }
do {
$l0 = ($l8 & 0xFFFFFFFF);
$t21 = ($l0 === 0);
if ($t21) { break 1; }
__copy($__bloodpdfEngineM, ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, $l0);
} while (false);
__storeI64($l2 + 8, __add64($l10, $l8));
break 2;
} while (false);
__storeI64($l4 + 88, $l9);
__storeI64($l4 + 80, $l10);
__storeI32($l4 + 72, $l1);
$t22 = __loadI32($l2 + 4);
__storeI32($l4 + 76, $t22);
F265::run($l4, (($l4 + 72) & 0xFFFFFFFF), $l3, $l8, 965773511);
$t23 = __loadI32($l4);
$l1 = $t23;
$t24 = __loadI32($l4 + 4);
$l3 = $t24;
$t25 = __loadI64($l4 + 8);
$l9 = $t25;
$t26 = __loadI64($l4 + 16);
__storeI64($l2 + 16, $t26);
__storeI64($l2 + 8, $l9);
__storeI32($l2 + 4, $l3);
__storeI32($l2, $l1);
} while (false);
$t27 = ($l5 < 1);
if ($t27) { break 2; }
$t28 = __loadI64($l4 + 64);
$t29 = ($t28 < 1);
if ($t29) { break 2; }
F61::run(($l4 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = ($l3 + 1) & 0xFFFFFFFF;
$t30 = __loadI32($l7 + 4);
$l3 = $t30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l3;
$t31 = ($l1 === 4294967295);
if ($t31) { break 2; }
F1121::run($l0, $l1, $l2, $l11);
$l3 = 4294967295;
$t32 = !__ltu64($l1, $l5);
if ($t32) { continue 1; }
$t33 = __loadI32((($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 8);
$l3 = $t33;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
