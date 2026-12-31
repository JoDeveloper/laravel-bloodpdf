<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F873 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 128);
if ($t0) { break 1; }
$t1 = __loadI6432U($l0 + 96);
$l5 = __add64($t1, -1);
$t2 = __loadI32($l2);
$l6 = $t2;
$t3 = __loadI6416U($l0 + 100);
$l7 = $t3;
$l8 = 0;
$l9 = (($l4 + 96) & 0xFFFFFFFF);
$l10 = (($l4 + 120) & 0xFFFFFFFF);
$l11 = ($l1 + 216) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === $l8);
if ($t4) { break 2; }
$l8 = __add64($l8, 1);
$l12 = __add64($l5, $l8);
$t5 = __loadI64($l11);
$t6 = !__ltu64($l12, $t5);
if ($t6) { continue 1; }
F880::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l12);
$t7 = __loadI64($l4 + 64);
$l13 = $t7;
__storeI64($l4 + 88, $l13);
$t8 = __loadI64($l4 + 56);
$l14 = $t8;
__storeI64($l4 + 80, $l14);
$t9 = __loadI64($l4 + 48);
__storeI64($l4 + 72, $t9);
do {
$t10 = __loadI64($l2 + 16);
$l15 = $t10;
$t11 = __loadI64($l2 + 8);
$l12 = $t11;
$t12 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l12) === 0);
if ($t12) { break 1; }
$t13 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14) === 0);
if ($t13) { break 1; }
do {
$t14 = ($l15 < 1);
if ($t14) { break 1; }
$t15 = !__ltu64($l12, $l15);
if ($t15) { break 1; }
__storeI328((($l6 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l12 = __add64($l12, 1);
__storeI64($l2 + 8, $l12);
break 2;
} while (false);
__storeI64($l4 + 136, $l15);
__storeI64($l4 + 128, $l12);
__storeI32($l4 + 120, $l6);
$t16 = __loadI32($l2 + 4);
__storeI32($l4 + 124, $t16);
F301::run(($l4 + 24) & 0xFFFFFFFF, $l10, 306681, 1, 287036051);
$t17 = __loadI32($l4 + 24);
$l6 = $t17;
$t18 = __loadI32($l4 + 28);
$l16 = $t18;
$t19 = __loadI64($l4 + 32);
$l12 = $t19;
$t20 = __loadI64($l4 + 40);
__storeI64($l2 + 16, $t20);
__storeI64($l2 + 8, $l12);
__storeI32($l2 + 4, $l16);
__storeI32($l2, $l6);
} while (false);
do {
$t21 = __loadI64($l4 + 88);
$l15 = $t21;
$t22 = __loadI64($l4 + 80);
$l16 = (int)(($l15 < -6917529027641081856));
$l15 = ($l16) ? ((__shru64($l15, 56)) & 31) : $t22;
$t23 = ($l15 === 0);
if ($t23) { break 1; }
$t24 = __loadI32($l4 + 72);
$l16 = ($l16) ? (($l4 + 72) & 0xFFFFFFFF) : $t24;
$t25 = __loadI64($l2 + 16);
$l13 = $t25;
do {
$t26 = ($l6 === 0);
if ($t26) { break 1; }
$t27 = ($l13 < 1);
if ($t27) { break 1; }
$t28 = __ltu64($l13, $l12);
if ($t28) { break 1; }
$t29 = __ltu64((__sub64($l13, $l12)), $l15);
if ($t29) { break 1; }
do {
$l17 = ($l15 & 0xFFFFFFFF);
$t30 = ($l17 === 0);
if ($t30) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l16, $l17);
} while (false);
__storeI64($l2 + 8, __add64($l12, $l15));
break 2;
} while (false);
__storeI64($l4 + 112, $l13);
__storeI64($l4 + 104, $l12);
__storeI32($l4 + 96, $l6);
$t31 = __loadI32($l2 + 4);
__storeI32($l4 + 100, $t31);
F265::run($l4, $l9, $l16, $l15, 287036051);
$t32 = __loadI32($l4);
$l6 = $t32;
$t33 = __loadI32($l4 + 4);
$l16 = $t33;
$t34 = __loadI64($l4 + 8);
$l12 = $t34;
$t35 = __loadI64($l4 + 16);
__storeI64($l2 + 16, $t35);
__storeI64($l2 + 8, $l12);
__storeI32($l2 + 4, $l16);
__storeI32($l2, $l6);
} while (false);
$t36 = __loadI64($l4 + 88);
$t37 = ($t36 < 1);
if ($t37) { continue 1; }
F61::run(($l4 + 72) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t38 = __loadI64($l0 + 40);
$l8 = $t38;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l8 === 0);
if ($t39) { break 2; }
$t40 = __loadI32($l0 + 32);
F873::run(($t40 + $l11) & 0xFFFFFFFF, $l1, $l2, $l3);
$l8 = __add64($l8, -1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
}
}
