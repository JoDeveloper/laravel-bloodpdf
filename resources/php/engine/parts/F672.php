<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F672 {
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
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI64($l1 + 152);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 144);
$l2 = ($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32((($l2 + 16) & 0xFFFFFFFF));
$l5 = $t5;
$t6 = $l5;
if ($t6) { break 2; }
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$t7 = __loadI64($l3 + 16);
$l6 = $t7;
$t8 = __loadI64($l3 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t8;
$l9 = ($l8 & 0xFFFFFFFF);
$t9 = __loadI32($l3);
$l10 = ($l7) ? $l3 : $t9;
$t10 = __loadI32((($l2 + 12) & 0xFFFFFFFF));
$l3 = $t10;
$l2 = __mul32($l3, 12);
$l11 = $l3;
$l6 = $l5;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l6 === 0);
if ($t11) { break 2; }
$t12 = __loadI64($l1 + 176);
$t13 = !__ltu64($l11, $t12);
if ($t13) { break 2; }
do {
$t14 = __loadI64($l1 + 224);
$t15 = __loadI32($l1 + 168);
$l5 = ($t15 + $l2) & 0xFFFFFFFF;
$t16 = __loadI32($l5);
$l3 = $t16;
$t17 = !__ltu64($l3, $t14);
if ($t17) { break 1; }
$t18 = __loadI32($l1 + 216);
$l3 = ($t18 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t19 = __loadI64($l3 + 16);
$l12 = $t19;
$t20 = __loadI64($l3 + 8);
$l7 = (int)(($l12 < -6917529027641081856));
$t21 = ((($l7) ? ((__shru64($l12, 56)) & 31) : $t20) !== $l8);
if ($t21) { break 1; }
do {
$t22 = ($l8 === 0);
if ($t22) { break 1; }
$t23 = __loadI32($l3);
$t24 = F21::run(($l7) ? $l3 : $t23, $l10, $l9);
$t25 = $t24;
if ($t25) { break 2; }
} while (false);
do {
$t26 = __loadI32($l5 + 8);
$l2 = $t26;
$t27 = $l2;
if ($t27) { break 1; }
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097374);
__storeI328($l0, 1);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 7;
} while (false);
do {
$l12 = $l2;
$t28 = __loadI32($l5 + 4);
$l2 = $t28;
$l11 = __add64($l12, $l2);
$t29 = __loadI64($l1 + 208);
$l6 = $t29;
$t30 = __loadI64($l1 + 200);
$l3 = (int)(($l6 < -6917529027641081856));
$l6 = ($l3) ? ((__shru64($l6, 56)) & 31) : $t30;
$t31 = __ltu64($l6, $l11);
if ($t31) { break 1; }
$t32 = __loadI32($l1 + 192);
$l3 = ($l3) ? (($l1 + 192) & 0xFFFFFFFF) : $t32;
$l1 = ($l3 + $l2) & 0xFFFFFFFF;
$t33 = __loadI328S($l1);
$t34 = (__s32($t33) <= __s32(4294967231));
if ($t34) { break 5; }
do {
$t35 = ($l11 === $l6);
if ($t35) { break 1; }
$t36 = __loadI328S((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = (__s32($t36) <= __s32(4294967231));
if ($t37) { break 7; }
} while (false);
F644::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l12, 3033430771);
$t38 = __loadI32($l4 + 8);
$l1 = $t38;
$t39 = __loadI32($l4 + 12);
$l2 = $t39;
$t40 = __loadI64($l4 + 16);
$l6 = $t40;
$t41 = __loadI64($l4 + 24);
__storeI64($l0 + 24, $t41);
__storeI64($l0 + 16, $l6);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l1);
__storeI328($l0, 1);
break 7;
} while (false);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 1097374);
__storeI328($l0, 1);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 6;
} while (false);
$l6 = __add64($l6, -1);
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F52::run(1516715385, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1516715385, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
