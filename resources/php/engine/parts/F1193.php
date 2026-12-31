<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1193 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F844::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2);
$t0 = __loadI3216U($l3 + 238);
F845::run(($l3 + 188) & 0xFFFFFFFF, $l1, $t0);
$t1 = __loadI3216U($l3 + 236);
$l4 = $t1;
$l5 = $l4;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t2 = ($l4 === 0);
if ($t2) { break 1; }
F138::run(($l3 + 160) & 0xFFFFFFFF, 0, 0, 0, 2, $l5, 0, 1522653335);
$t3 = __loadI32($l3 + 160);
$l8 = $t3;
$t4 = __loadI64($l3 + 176);
$l9 = $t4;
} while (false);
$t5 = __loadI6432U($l3 + 224);
$l10 = $t5;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l5 === $l6);
if ($t6) { break 2; }
$l11 = __add64($l10, $l6);
$l12 = __shru64($l11, 13);
$t7 = __loadI64($l1 + 32);
$t8 = !__ltu64($l12, $t7);
if ($t8) { break 3; }
$l11 = $l11 & 8191;
$t9 = __loadI32($l1 + 24);
$l13 = ($t9 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t10 = __loadI64($l13 + 8);
$t11 = !__ltu64($l11, $t10);
if ($t11) { break 4; }
$t12 = __loadI32($l13);
$t13 = __loadI3216U((($t12 + (((($l11 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t13;
do {
$t14 = __ltu64($l6, $l9);
if ($t14) { break 1; }
F68::run(($l3 + 144) & 0xFFFFFFFF, $l8, $l6, $l9, 2, 1522653335);
$t15 = __loadI32($l3 + 144);
$l8 = $t15;
$t16 = __loadI64($l3 + 152);
$l9 = $t16;
} while (false);
__storeI3216((($l8 + $l7) & 0xFFFFFFFF), $l13);
$l6 = __add64($l6, 1);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$t17 = ($l4 === 0);
if ($t17) { break 3; }
$l14 = 0;
$l15 = 0;
$l16 = 0;
$t18 = __loadI32($l3 + 228);
$l4 = $t18;
$t19 = ($l4 === 4294967295);
if ($t19) { break 3; }
$l7 = 0;
$l6 = 0;
F138::run(($l3 + 120) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 1522653335);
$l11 = $l4;
$t20 = __loadI32($l3 + 120);
$l14 = $t20;
$t21 = __loadI64($l3 + 136);
$l16 = $t21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = ($l5 !== $l6);
if ($t22) { break 1; }
$l15 = $l5;
break 5;
} while (false);
$t23 = F1192::run($l1, __add64($l11, $l6));
$l17 = $t23;
do {
$t24 = __ltu64($l6, $l16);
if ($t24) { break 1; }
F68::run(($l3 + 104) & 0xFFFFFFFF, $l14, $l6, $l16, 8, 1522653335);
$t25 = __loadI32($l3 + 104);
$l14 = $t25;
$t26 = __loadI64($l3 + 112);
$l16 = $t26;
} while (false);
__storeF64((($l14 + $l7) & 0xFFFFFFFF), $l17);
$l6 = __add64($l6, 1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(12402652, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(12402652, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t27 = __loadI3216U($l3 + 200);
$l18 = $t27;
$t28 = $l18 & 4;
if ($t28) { break 1; }
$l11 = 0;
break 2;
} while (false);
F1188::run(($l3 + 88) & 0xFFFFFFFF, $l1, ($l2 & 0xFFFFFFFF));
$l11 = 0;
$t29 = __loadI64($l3 + 88);
$l6 = $t29;
$t30 = (($l6 & 255) !== 1);
if ($t30) { break 1; }
$l10 = __shru64($l6, 32);
$l6 = 0;
$l7 = 0;
$l13 = 0;
$l12 = 0;
do {
$t31 = __loadI64($l3 + 96);
$l11 = $t31;
$t32 = ($l11 === 0);
if ($t32) { break 1; }
F138::run(($l3 + 64) & 0xFFFFFFFF, 0, 0, 0, 4, $l11, 0, 1522653335);
$t33 = __loadI32($l3 + 64);
$l13 = $t33;
$t34 = __loadI64($l3 + 80);
$l12 = $t34;
} while (false);
$l4 = ((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l11 === $l6);
if ($t35) { break 2; }
$t36 = __loadI64($l1 + 128);
$t37 = !__ltu64((__add64($l10, $l6)), $t36);
if ($t37) { break 3; }
$t38 = __loadI32($l1 + 120);
$t39 = __loadF32((((($t38 + $l4) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
$l19 = $t39;
do {
$t40 = __ltu64($l6, $l12);
if ($t40) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l13, $l6, $l12, 4, 1522653335);
$t41 = __loadI32($l3 + 48);
$l13 = $t41;
$t42 = __loadI64($l3 + 56);
$l12 = $t42;
} while (false);
__storeF32((($l13 + $l7) & 0xFFFFFFFF), $l19);
$l6 = __add64($l6, 1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t43 = __loadI3216U($l3 + 198);
F1360::run(($l3 + 32) & 0xFFFFFFFF, $l1, $t43);
$t44 = __loadF64($l3 + 32);
$l17 = $t44;
$t45 = __loadF64($l3 + 40);
$l20 = $t45;
$t46 = __loadF32($l3 + 188);
$l19 = $t46;
$t47 = __loadF32($l3 + 216);
$l21 = $t47;
$t48 = __loadI3216U($l3 + 196);
$l7 = $t48;
F880::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t49 = __loadI32($l3 + 8);
$l1 = $t49;
$t50 = __loadI32($l3 + 12);
$l4 = $t50;
$t51 = __loadI64($l3 + 16);
$l6 = $t51;
$t52 = __loadI64($l3 + 24);
__storeI64($l0 + 64, $t52);
__storeI64($l0 + 56, $l6);
__storeI32($l0 + 52, $l4);
__storeI32($l0 + 48, $l1);
$t53 = __loadF32($l3 + 192);
$l22 = $t53;
$t54 = __loadF32($l3 + 220);
$l23 = $t54;
__fill($__bloodpdfEngineM, $l0, 0, 48);
__storeI32($l0 + 208, $l7);
__storeF64($l0 + 144, $l21);
__storeF64($l0 + 160, $l19);
__storeF64($l0 + 184, $l23);
__storeF64($l0 + 176, $l20);
__storeF64($l0 + 168, $l17);
__storeI64($l0 + 88, $l9);
__storeI64($l0 + 80, $l5);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l8);
__storeI32($l0 + 217, 0);
__storeI328($l0 + 216, 0);
__storeI64($l0 + 136, $l12);
__storeI64($l0 + 128, $l11);
__storeI32($l0 + 124, 0);
__storeI32($l0 + 120, $l13);
__storeI64($l0 + 112, $l16);
__storeI64($l0 + 104, $l15);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l14);
$t55 = __loadI32($l3 + 202);
__storeI32($l0 + 221, $t55);
$t56 = __loadI32($l3 + 232);
__storeI32($l0 + 212, $t56);
$t57 = __loadF64($l3 + 208);
__storeF64($l0 + 152, $t57);
$t58 = __loadI328U($l3 + 206);
__storeI328($l0 + 232, $t58);
__storeI328($l0 + 231, ($l18 >> (4 & 31)) & 1);
__storeI3216($l0 + 229, 0);
__storeI328($l0 + 228, ($l18 >> (3 & 31)) & 1);
__storeI328($l0 + 227, 0);
__storeI328($l0 + 226, ($l18 >> (1 & 31)) & 1);
__storeI328($l0 + 225, $l18 & 1);
__storeF64($l0 + 200, $l22);
__storeI64($l0 + 192, 0);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
return;
} while (false);
F41::run(761326667, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
