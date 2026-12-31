<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F157 {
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
$t3 = __loadI328U($l2 + 26);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l2 + 16);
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
$t10 = __loadI32($l2 + 12);
$l3 = $t10;
$l2 = __mul32($l3, 12);
$l6 = $l5;
$l11 = $l3;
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
$t24 = F20::run(($l7) ? $l3 : $t23, $l10, $l9);
$t25 = $t24;
if ($t25) { break 2; }
} while (false);
do {
$t26 = __loadI32($l5 + 8);
$l2 = $t26;
$t27 = $l2;
if ($t27) { break 1; }
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 309776);
__storeI328($l0, 1);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
break 7;
} while (false);
do {
$l12 = $l2;
$t28 = __loadI32($l5 + 4);
$l3 = $t28;
$l11 = __add64($l12, $l3);
$t29 = __loadI64($l1 + 208);
$l6 = $t29;
$t30 = __loadI64($l1 + 200);
$l5 = (int)(($l6 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l6, 56)) & 31) : $t30;
$t31 = __ltu64($l6, $l11);
if ($t31) { break 1; }
$t32 = __loadI32($l1 + 192);
$l5 = ($l5) ? (($l1 + 192) & 0xFFFFFFFF) : $t32;
$l1 = ($l5 + $l3) & 0xFFFFFFFF;
$t33 = __loadI328S($l1);
$l3 = $t33;
$t34 = (__s32($l3) <= __s32(4294967231));
if ($t34) { break 5; }
do {
$t35 = ($l11 === $l6);
if ($t35) { break 1; }
$t36 = __loadI328S((($l5 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = (__s32($t36) <= __s32(4294967231));
if ($t37) { break 7; }
} while (false);
do {
do {
$t38 = ($l2 > 15);
if ($t38) { break 1; }
do {
do {
$t39 = ($l2 < 8);
if ($t39) { break 1; }
$t40 = __loadI64($l1);
$l6 = $t40;
$l11 = 0;
$t41 = ($l2 === 8);
if ($t41) { break 2; }
$t42 = __loadI64((((($l1 + $l2) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l11 = __shru64($t42, (__sub64(128, ($l12 << (3 & 63)))));
break 2;
} while (false);
do {
do {
$t43 = ($l2 < 4);
if ($t43) { break 1; }
$l6 = __add64($l12, -4);
$t44 = __loadI6432U((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = __loadI6432U($l1);
$l6 = ($t44 << (($l6 << (3 & 63)) & 63)) | $t45;
break 2;
} while (false);
do {
$t46 = ($l2 === 1);
if ($t46) { break 1; }
$t47 = __loadI6416U($l1);
$l6 = $t47;
$l11 = 0;
$t48 = ($l2 === 2);
if ($t48) { break 3; }
$t49 = __loadI648U($l1 + 2);
$l6 = ($t49 << (16 & 63)) | $l6;
break 3;
} while (false);
$l6 = $l3 & 255;
} while (false);
$l11 = 0;
} while (false);
$l12 = ($l12 << (56 & 63)) | (PHP_INT_MIN);
$l1 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$l2 = ($l6 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t50 = ($l2 > 23);
if ($t50) { break 1; }
$t51 = __loadI64($l1 + 8);
$l11 = $t51;
$t52 = __loadI64($l1);
$l6 = $t52;
$l8 = 0;
do {
$t53 = ($l2 === 16);
if ($t53) { break 1; }
$t54 = __loadI64((((($l1 + $l2) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = __shru64($t54, (__sub64(192, ($l12 << (3 & 63)))));
} while (false);
$l12 = (($l12 << (56 & 63)) | $l8) | (PHP_INT_MIN);
$l1 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$l2 = ($l6 & 0xFFFFFFFF);
break 2;
} while (false);
F1216::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l12, 3033430771);
$t55 = __loadI64($l4 + 24);
$l12 = $t55;
$t56 = __loadI64($l4 + 16);
$l11 = $t56;
$t57 = __loadI32($l4 + 12);
$l1 = $t57;
$t58 = __loadI32($l4 + 8);
$l2 = $t58;
} while (false);
__storeI32($l0 + 8, $l2);
__storeI328($l0, 1);
__storeI32($l0 + 12, $l1);
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 24, $l12);
break 7;
} while (false);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 309776);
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
F46::run(1516715385, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1516715385, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
