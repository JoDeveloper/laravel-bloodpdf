<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1579 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
do {
$l6 = $l2 & 255;
$t0 = ($l6 > 4);
if ($t0) { break 1; }
$t1 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 19;
if ($t1) { break 2; }
} while (false);
$t2 = __loadI64($l1 + 16);
$l7 = $t2;
__storeI64($l5 + 72, $l7);
$t3 = __loadI64($l1 + 8);
__storeI64($l5 + 64, $t3);
$t4 = __loadI64($l1);
__storeI64($l5 + 56, $t4);
do {
do {
$t5 = ($l7 > 0);
if ($t5) { break 1; }
$t6 = ($l7 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run(($l5 + 56) & 0xFFFFFFFF);
$t7 = __loadI64($l5 + 72);
$l7 = $t7;
} while (false);
$t8 = __loadI64($l5 + 64);
$l8 = $t8;
$t9 = __loadI32($l5 + 60);
$l6 = $t9;
$t10 = __loadI32($l5 + 56);
$l3 = $t10;
break 2;
} while (false);
$t11 = __loadI64($l1 + 16);
$l7 = $t11;
$t12 = __loadI64($l1 + 8);
$l6 = (int)(($l7 < -6917529027641081856));
$l9 = ($l6) ? ((__shru64($l7, 56)) & 31) : $t12;
$l7 = 0;
$l10 = $l3 & 1;
$l11 = (int)((($l2 & 255) === 4));
$t13 = __loadI32($l1);
$l12 = ($l6) ? $l1 : $t13;
$l6 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l10 === 0);
if ($t14) { break 2; }
$t15 = !__ltu64($l7, $l9);
if ($t15) { break 2; }
do {
$t16 = __loadI328U($l6);
$l3 = $t16;
$t17 = ($l3 === 9);
if ($t17) { break 1; }
$t18 = ($l3 === 32);
if ($t18) { break 1; }
$t19 = $l11;
if ($t19) { break 3; }
$t20 = ($l3 > 13);
if ($t20) { break 3; }
$t21 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 13312) === 0);
if ($t21) { break 3; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l6 = ((((($l9 & 0xFFFFFFFF)) + $l12) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l10 = $l4 & 1;
$l11 = (int)((($l2 & 255) === 4));
$l8 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l10 === 0);
if ($t22) { break 2; }
$t23 = !__ltu64($l7, $l8);
if ($t23) { break 2; }
do {
$t24 = __loadI328U($l6);
$l3 = $t24;
$t25 = ($l3 === 9);
if ($t25) { break 1; }
$t26 = ($l3 === 32);
if ($t26) { break 1; }
$t27 = $l11;
if ($t27) { break 3; }
$t28 = ($l3 > 13);
if ($t28) { break 3; }
$t29 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 13312) === 0);
if ($t29) { break 3; }
} while (false);
$l8 = __add64($l8, -1);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t30 = ($l7 !== 0);
if ($t30) { break 1; }
$t31 = ($l8 !== $l9);
if ($t31) { break 1; }
$t32 = __loadI64($l1 + 16);
$l7 = $t32;
__storeI64($l5 + 48, $l7);
$t33 = __loadI64($l1 + 8);
__storeI64($l5 + 40, $t33);
$t34 = __loadI64($l1);
__storeI64($l5 + 32, $t34);
do {
do {
$t35 = ($l7 > 0);
if ($t35) { break 1; }
$t36 = ($l7 !== -5764607523034234880);
if ($t36) { break 2; }
} while (false);
F73::run(($l5 + 32) & 0xFFFFFFFF);
$t37 = __loadI64($l5 + 48);
$l7 = $t37;
} while (false);
$t38 = __loadI64($l5 + 40);
$l8 = $t38;
$t39 = __loadI32($l5 + 36);
$l6 = $t39;
$t40 = __loadI32($l5 + 32);
$l3 = $t40;
break 2;
} while (false);
$t41 = __ltu64($l8, $l7);
if ($t41) { break 2; }
$t42 = __ltu64($l9, $l8);
if ($t42) { break 2; }
do {
$t43 = ($l7 === $l9);
if ($t43) { break 1; }
$t44 = __loadI328S((($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = (__s32($t44) <= __s32(4294967231));
if ($t45) { break 4; }
} while (false);
do {
$t46 = ($l8 === $l9);
if ($t46) { break 1; }
$t47 = __loadI328S((($l12 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t48 = (__s32($t47) <= __s32(4294967231));
if ($t48) { break 5; }
} while (false);
F644::run(($l5 + 8) & 0xFFFFFFFF, ($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l7), 2106947255);
$t49 = __loadI64($l5 + 24);
$l7 = $t49;
$t50 = __loadI64($l5 + 16);
$l8 = $t50;
$t51 = __loadI32($l5 + 12);
$l6 = $t51;
$t52 = __loadI32($l5 + 8);
$l3 = $t52;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1053473627, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1053473627, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1053473627, 139);
throw new \RuntimeException('wasm trap: unreachable');
}
}
