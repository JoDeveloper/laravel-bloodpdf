<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1172 {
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
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1111::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2);
$t0 = __loadI3216U($l3 + 206);
F141::run(($l3 + 156) & 0xFFFFFFFF, $l1, $t0);
$t1 = __loadI3216U($l3 + 204);
$l4 = $t1;
$l5 = $l4;
do {
do {
$t2 = $l4;
if ($t2) { break 1; }
$l6 = 0;
$l7 = 0;
break 2;
} while (false);
F78::run(($l3 + 96) & 0xFFFFFFFF, 0, 0, 0, 2, $l5, 0, 1522653335);
$t3 = __loadI32($l3 + 96);
$l7 = $t3;
$t4 = __loadI64($l3 + 112);
$l6 = $t4;
} while (false);
$t5 = __loadI6432U($l3 + 192);
$l8 = $t5;
$l9 = $l5;
$l10 = $l7;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === 0);
if ($t6) { break 2; }
$l11 = __shru64($l8, 13);
$t7 = __loadI64($l1 + 32);
$t8 = !__ltu64($l11, $t7);
if ($t8) { break 4; }
$l12 = $l8 & 8191;
$t9 = __loadI32($l1 + 24);
$l13 = ($t9 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t10 = __loadI64($l13 + 8);
$t11 = !__ltu64($l12, $t10);
if ($t11) { break 3; }
$t12 = __loadI32($l13);
$t13 = __loadI3216U((($t12 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI3216($l10, $t13);
$l9 = __add64($l9, -1);
$l8 = __add64($l8, 1);
$l10 = ($l10 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l11 = 0;
$l12 = 0;
$t14 = ($l4 === 0);
if ($t14) { break 3; }
$l16 = 0;
$l11 = 0;
$l12 = 0;
$t15 = __loadI32($l3 + 196);
$l10 = $t15;
$t16 = ($l10 === 4294967295);
if ($t16) { break 3; }
F78::run(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 1522653335);
$l9 = $l10;
$t17 = __loadI64($l3 + 88);
$l12 = $t17;
$l8 = $l5;
$t18 = __loadI32($l3 + 72);
$l16 = $t18;
$l10 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = (((int)(($l8 === 0))) === 0);
if ($t19) { break 1; }
$l11 = $l5;
break 5;
} while (false);
$t20 = F1285::run($l1, $l9);
__storeF64($l10, $t20);
$l8 = __add64($l8, -1);
$l9 = __add64($l9, 1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(12402652, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(12402652, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t21 = __loadI3216U($l3 + 168);
$l13 = $t21;
$t22 = $l13 & 4;
if ($t22) { break 1; }
$l10 = 0;
$l8 = 0;
break 2;
} while (false);
F2195::run(($l3 + 144) & 0xFFFFFFFF, $l1, ($l2 & 0xFFFFFFFF));
$l15 = 0;
$l10 = 0;
$l8 = 0;
$t23 = __loadI328U($l3 + 144);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
$t25 = __loadI32($l3 + 148);
$l4 = $t25;
$l10 = 0;
$l9 = 0;
do {
$t26 = __loadI6416U($l3 + 152);
$l8 = $t26;
$t27 = ($l8 === 0);
if ($t27) { break 1; }
F78::run(($l3 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 1522653335);
$t28 = __loadI32($l3 + 48);
$l10 = $t28;
$t29 = __loadI64($l3 + 64);
$l9 = $t29;
} while (false);
__storeI64($l3 + 136, $l9);
__storeI64($l3 + 128, 0);
__storeI32($l3 + 124, 0);
__storeI32($l3 + 120, $l10);
$l10 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l9 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l8 === 0);
if ($t30) { break 2; }
$t31 = __loadI64($l1 + 128);
$t32 = !__ltu64($l9, $t31);
if ($t32) { break 4; }
$t33 = __loadI32($l1 + 120);
$t34 = __loadF32((($t33 + $l10) & 0xFFFFFFFF));
$l17 = $t34;
$t35 = F74::run(($l3 + 120) & 0xFFFFFFFF, 4, 1522653335);
__storeF32($t35, $l17);
$l8 = __add64($l8, -1);
$l9 = __add64($l9, 1);
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI64($l3 + 136);
$l8 = $t36;
$t37 = __loadI64($l3 + 128);
$l14 = $t37;
$t38 = __loadI32($l3 + 124);
$l10 = $t38;
$t39 = __loadI32($l3 + 120);
$l15 = $t39;
} while (false);
$t40 = __loadI3216U($l3 + 166);
F2313::run(($l3 + 32) & 0xFFFFFFFF, $l1, $t40);
$t41 = __loadF64($l3 + 32);
$l18 = $t41;
$t42 = __loadF64($l3 + 40);
$l19 = $t42;
$t43 = __loadF32($l3 + 156);
$l17 = $t43;
$t44 = __loadF32($l3 + 184);
$l20 = $t44;
$t45 = __loadI3216U($l3 + 164);
$l4 = $t45;
F2371::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t46 = __loadI32($l3 + 8);
$l1 = $t46;
$t47 = __loadI32($l3 + 12);
$l21 = $t47;
$t48 = __loadI64($l3 + 16);
$l9 = $t48;
$t49 = __loadI64($l3 + 24);
__storeI64($l0 + 136, $t49);
__storeI64($l0 + 128, $l9);
__storeI32($l0 + 124, $l21);
__storeI32($l0 + 120, $l1);
$t50 = __loadF32($l3 + 160);
$l22 = $t50;
$t51 = __loadF32($l3 + 188);
$l23 = $t51;
__fill($__bloodpdfEngineM, $l0, 0, 120);
__storeI32($l0 + 280, $l4);
__storeF64($l0 + 216, $l20);
__storeF64($l0 + 232, $l17);
__storeF64($l0 + 256, $l23);
__storeF64($l0 + 248, $l19);
__storeF64($l0 + 240, $l18);
__storeI64($l0 + 160, $l6);
__storeI64($l0 + 152, $l5);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l7);
__storeI328($l0 + 299, 0);
__storeI328($l0 + 298, ($l13 >> (1 & 31)) & 1);
__storeI328($l0 + 297, $l13 & 1);
__storeI64($l0 + 184, $l12);
__storeI64($l0 + 176, $l11);
__storeI32($l0 + 172, 0);
__storeI32($l0 + 168, $l16);
$t52 = __loadI32($l3 + 170);
__storeI32($l0 + 293, $t52);
$t53 = __loadI32($l3 + 200);
__storeI32($l0 + 284, $t53);
$t54 = __loadF64($l3 + 176);
__storeF64($l0 + 224, $t54);
$t55 = __loadI328U($l3 + 174);
$l1 = $t55;
__storeI328($l0 + 300, ($l13 >> (3 & 31)) & 1);
__storeI64($l0 + 208, $l8);
__storeI64($l0 + 200, $l14);
__storeI32($l0 + 196, $l10);
__storeI32($l0 + 192, $l15);
__storeI32($l0 + 289, 0);
__storeI328($l0 + 288, 0);
__storeI328($l0 + 303, ($l13 >> (4 & 31)) & 1);
__storeI3216($l0 + 301, 0);
__storeI64($l0 + 264, 0);
__storeF64($l0 + 272, $l22);
__storeI328($l0 + 304, $l1);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(761326667, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
