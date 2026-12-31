<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1258 {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 288) & 0xFFFFFFFF, 0, 184);
do {
do {
$t0 = __loadI64($l1 + 8);
$l5 = $t0;
$t1 = (((int)(($l5 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$t3 = __loadI64($l1 + 8);
$t4 = __loadI64($l1 + 16);
F1262::run($t2, $t3, $t4);
break 2;
} while (false);
$l6 = 0;
F138::run(($l3 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 2681115361);
$t5 = __loadI32($l3 + 80);
$l7 = $t5;
$t6 = __loadI64($l3 + 96);
$l8 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = ($l5 !== $l6);
if ($t7) { break 1; }
$t8 = __loadI32($l1);
$l9 = $t8;
$l10 = $l7;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t9 = ($l6 === $l5);
if ($t9) { break 1; }
$l11 = __add64($l6, 1);
$t10 = __loadI64((($l7 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t10;
$t11 = __loadI32((($l9 + (__mul32((($l12 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$l13 = $t11;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t12 = (((int)(($l6 === 0))) === 0);
if ($t12) { break 1; }
$l6 = 0;
break 4;
} while (false);
$t13 = __loadI64($l4);
$l14 = $t13;
$t14 = __loadI32((($l9 + (__mul32((($l14 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$t15 = (__s32($t14) <= __s32($l13));
if ($t15) { break 3; }
__storeI64((($l4 + 8) & 0xFFFFFFFF), $l14);
$l6 = __add64($l6, -1);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F138::run(($l3 + 40) & 0xFFFFFFFF, 0, 0, 0, 184, $l5, 0, 2681115361);
$l10 = ((($l3 + 288) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t16 = __loadI64($l1 + 16);
$l11 = $t16;
$t17 = __loadI32($l3 + 40);
$l13 = $t17;
$t18 = __loadI64($l3 + 56);
$l14 = $t18;
$l4 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l5 === $l6);
if ($t19) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 288) & 0xFFFFFFFF, ($l9 + $l4) & 0xFFFFFFFF, 184);
do {
$t20 = ($l11 !== 0);
if ($t20) { break 1; }
F1263::run(($l3 + 288) & 0xFFFFFFFF);
} while (false);
do {
$t21 = __ltu64($l6, $l14);
if ($t21) { break 1; }
F68::run(($l3 + 24) & 0xFFFFFFFF, $l13, $l6, $l14, 184, 2681115361);
$t22 = __loadI32($l3 + 24);
$l13 = $t22;
$t23 = __loadI64($l3 + 32);
$l14 = $t23;
} while (false);
$l1 = ($l13 + $l4) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l1 + 8) & 0xFFFFFFFF, $l10, 176);
__fill($__bloodpdfEngineM, $l10, 0, 176);
__storeI328($l1, 1);
$l6 = __add64($l6, 1);
$l4 = ($l4 + 184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t24 = __loadI64(0 + 437080);
$l6 = $t24;
$l12 = $l6 & 4294967295;
__storeI64(0 + 437080, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l6 & -4294967296));
F1262::run($l9, ($l9) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
__storeI6432(0 + 437080, $l6);
$l15 = ((((((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l1 = ($l3 + 264) & 0xFFFFFFFF;
$l16 = ($l3 + 240) & 0xFFFFFFFF;
$l17 = ($l3 + 216) & 0xFFFFFFFF;
$l18 = ($l3 + 112) & 0xFFFFFFFF;
$t25 = __loadI64($l0 + 16);
$l19 = $t25;
$t26 = __loadI64($l0 + 8);
$l20 = $t26;
$l12 = $l5;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l15 - (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t27 = ($l5 !== $l6);
if ($t27) { break 1; }
F1260::run($l13, $l12, $l14);
$t28 = ($l8 === 0);
if ($t28) { break 9; }
F70::run($l7);
break 9;
} while (false);
$t29 = __loadI64($l4);
$l11 = $t29;
$t30 = !__ltu64($l11, $l12);
if ($t30) { break 2; }
$l9 = ($l11 & 0xFFFFFFFF);
do {
$t31 = ($l14 !== 0);
if ($t31) { break 1; }
__storeI64($l3 + 472, 0);
__storeI64($l3 + 488, 0);
__storeI64($l3 + 480, $l12);
__storeI32($l3 + 472, $l13);
F1259::run(($l3 + 472) & 0xFFFFFFFF, $l12, $l12, 2681115361);
$t32 = __loadI64($l3 + 488);
$l14 = $t32;
$t33 = __loadI64($l3 + 480);
$l12 = $t33;
$t34 = __loadI32($l3 + 472);
$l13 = $t34;
} while (false);
$l9 = ($l13 + (__mul32($l9, 184))) & 0xFFFFFFFF;
$t35 = __loadI328U($l9);
$l10 = $t35;
__copy($__bloodpdfEngineM, ($l3 + 105) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 183);
__storeI328($l9, 0);
$l6 = __add64($l6, 1);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t36 = ($l10 === 0);
if ($t36) { continue 1; }
break;
}
$t37 = __loadI32($l0);
$l4 = $t37;
do {
$t38 = __ltu64($l20, $l19);
if ($t38) { break 1; }
F180::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l20, $l19, 224, 2681115361);
$t39 = __loadI32($l3 + 8);
$l4 = $t39;
$t40 = __loadI64($l3 + 16);
$l19 = $t40;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l19);
__storeI32($l0, $l4);
} while (false);
$l4 = ($l4 + (__mul32((($l20 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, $l18, 104);
$t41 = __loadI64($l17 + 16);
__storeI64($l4 + 136, $t41);
$t42 = __loadI64($l17 + 8);
__storeI64($l4 + 128, $t42);
$t43 = __loadI64($l17);
__storeI64($l4 + 120, $t43);
$t44 = __loadI64($l16);
__storeI64($l4 + 144, $t44);
$t45 = __loadI64($l16 + 8);
__storeI64($l4 + 152, $t45);
$t46 = __loadI64($l16 + 16);
__storeI64($l4 + 160, $t46);
$t47 = __loadI64($l1);
__storeI64($l4 + 168, $t47);
$t48 = __loadI64($l1 + 8);
__storeI64($l4 + 176, $t48);
$t49 = __loadI64($l1 + 16);
__storeI64($l4 + 184, $t49);
__storeI328($l4 + 192, 0);
__storeI32($l4 + 112, $l2);
__storeI328($l4, 0);
$l20 = __add64($l20, 1);
__storeI64($l0 + 8, $l20);
continue 2;
} while (false);
break;
}
F41::run(1340557680, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l7 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l6 = $l11;
continue 1;
}
} while (false);
do {
$t50 = __ltu64($l6, $l8);
if ($t50) { break 1; }
F68::run(($l3 + 64) & 0xFFFFFFFF, $l7, $l6, $l8, 8, 2681115361);
$t51 = __loadI32($l3 + 64);
$l7 = $t51;
$t52 = __loadI64($l3 + 72);
$l8 = $t52;
} while (false);
__storeI64((($l7 + $l4) & 0xFFFFFFFF), $l6);
$l6 = __add64($l6, 1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 496) & 0xFFFFFFFF;
}
}
