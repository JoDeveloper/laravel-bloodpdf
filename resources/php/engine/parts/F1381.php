<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1381 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l9 = ($__bloodpdfEngineG0 - 3696) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = F1928::run($l0, $l1, $l3, $l4, $l5, $l7);
$l4 = $t0;
F582::run(($l9 + 24) & 0xFFFFFFFF, ($l0 + 952) & 0xFFFFFFFF, $l3);
do {
do {
do {
do {
do {
do {
$t1 = __loadI64($l0 + 264);
$t2 = __loadI64($l9 + 24);
$l10 = $t2;
$l11 = ((($l10 & 255) === 0)) ? $l5 : (((__shru64($l10, 32)) & 0xFFFFFFFF));
$l10 = $l11;
$t3 = !__ltu64($l10, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l9 + 712) & 0xFFFFFFFF, ($t4 + (__mul32($l11, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l9 + 712) & 0xFFFFFFFF);
$t5 = __loadI64($l2 + 8);
$l12 = $t5;
$t6 = __loadI328U($l9 + 3612);
$t7 = ($t6 !== 1);
if ($t7) { break 2; }
$t8 = __loadI328U($l9 + 3563);
$t9 = ($t8 === 20);
if ($t9) { break 3; }
$t10 = __loadI32($l9 + 2752);
$t11 = __loadI64($l9 + 2760);
$l13 = $t11;
F1113::run($l9, $l0, ($l9 + 712) & 0xFFFFFFFF, (($l13 === 0)) ? 437376 : $t10, $l13, $l3);
$t12 = __loadI64($l9 + 16);
$l13 = $t12;
__storeI64($l9 + 704, $l13);
$t13 = __loadI64($l9 + 8);
$l14 = $t13;
__storeI64($l9 + 696, $l14);
$t14 = __loadI64($l9);
__storeI64($l9 + 688, $t14);
do {
$t15 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14) === 0);
if ($t15) { break 1; }
$l15 = ($l9 + 176) & 0xFFFFFFFF;
$t16 = F248::run(($l9 + 712) & 0xFFFFFFFF, $l6);
$l16 = $t16;
F918::run(($l9 + 712) & 0xFFFFFFFF);
$l17 = 0;
do {
$t17 = (($l16 & 1) === 0);
if ($t17) { break 1; }
F1131::run($l15, $l0, $l1, $l2, $l11, $l5, $l6, $l7);
$l17 = 1;
} while (false);
__storeI328($l9 + 168, $l17);
F1132::run(($l9 + 656) & 0xFFFFFFFF, $l0, $l1, $l5);
$t18 = __loadI64($l0 + 264);
$t19 = !__ltu64($l10, $t18);
if ($t19) { break 5; }
$t20 = __loadI64($l0 + 1512);
$t21 = !__ltu64($l3, $t20);
if ($t21) { break 6; }
$t22 = __loadI32($l0 + 256);
$t23 = __loadI32($l0 + 1504);
$t24 = __loadI32((($t23 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 20);
$t25 = __loadF64($l9 + 656);
$t26 = __loadF64($l9 + 664);
$t27 = __loadF64($l9 + 672);
$t28 = __loadF64($l9 + 680);
F1133::run($l2, $l1, ($l9 + 688) & 0xFFFFFFFF, ($t22 + (__mul32($l11, 2936))) & 0xFFFFFFFF, $l11, $t24, $l7, 0, 0, $t25, $t26, $t27, $t28, $l8);
do {
$t29 = ($l13 < 1);
if ($t29) { break 1; }
F61::run(($l9 + 688) & 0xFFFFFFFF);
} while (false);
$t30 = (($l16 & 1) === 0);
if ($t30) { break 7; }
__copy($__bloodpdfEngineM, ($l9 + 416) & 0xFFFFFFFF, $l15, 240);
F1135::run($l2, $l15);
F61::run(($l9 + 488) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t31 = ($l13 < 1);
if ($t31) { break 1; }
F61::run(($l9 + 688) & 0xFFFFFFFF);
} while (false);
F918::run(($l9 + 712) & 0xFFFFFFFF);
break 6;
} while (false);
F41::run(495395388, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F918::run(($l9 + 712) & 0xFFFFFFFF);
break 4;
} while (false);
F918::run(($l9 + 712) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(495395388, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(495395388, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t32 = __loadI64($l2 + 8);
$l10 = $t32;
$t33 = !__ltu64($l12, $l10);
if ($t33) { break 1; }
do {
$t34 = __loadI64($l2 + 16);
$t35 = (((int)(($t34 === 0))) === 0);
if ($t35) { break 1; }
__storeI64($l9 + 3648, 0);
__storeI64($l9 + 3664, 0);
__storeI64($l9 + 3656, $l10);
$t36 = __loadI32($l2);
__storeI32($l9 + 3648, $t36);
F1137::run(($l9 + 3648) & 0xFFFFFFFF, $l10, $l10, 990790777);
$t37 = __loadI32($l9 + 3648);
__storeI32($l2, $t37);
$t38 = __loadI64($l9 + 3656);
__storeI64($l2 + 8, $t38);
$t39 = __loadI64($l9 + 3664);
__storeI64($l2 + 16, $t39);
} while (false);
$l10 = __sub64($l10, $l12);
$t40 = __loadI32($l2);
$l0 = ((((__mul32((($l12 & 0xFFFFFFFF)), 304)) + $t40) & 0xFFFFFFFF) + 288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l10 === 0);
if ($t41) { break 3; }
__storeI32($l0, $l4);
$l10 = __add64($l10, -1);
$l0 = ($l0 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t42 = __loadI64($l0 + 264);
$t43 = __ltu64($l5, $t42);
if ($t43) { break 1; }
F41::run(495395388, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = __loadI32($l0 + 256);
$l0 = ($t44 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t45 = __loadI32($l0 + 1848);
$t46 = __loadI64((($l0 + 1856) & 0xFFFFFFFF));
$t47 = __loadI3216U($l0 + 2828);
$t48 = __loadI328U($l0 + 2865);
$t49 = F158::run($l1, $t45, $t46, $t47, $t48, 100.0);
$l5 = $t49;
__storeI64($l9 + 52, 0);
__storeI32($l9 + 48, 309776);
__storeI328($l9 + 40, 0);
__storeI64($l9 + 60, 0);
__storeI32($l9 + 68, 0);
F1124::run(($l9 + 96) & 0xFFFFFFFF, $l0);
F1141::run($l2, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 96) & 0xFFFFFFFF, $l5, 0.0, 0.0, 0.0, 0.0, $l7);
$t50 = __loadI64($l2 + 8);
$l12 = $t50;
$t51 = !__ltu64($l10, $l12);
if ($t51) { break 2; }
$t52 = __loadI32($l2);
$l0 = $t52;
do {
$t53 = __loadI64($l2 + 16);
$t54 = ($t53 !== 0);
if ($t54) { break 1; }
__storeI64($l9 + 3672, 0);
__storeI64($l9 + 3688, 0);
__storeI64($l9 + 3680, $l12);
__storeI32($l9 + 3672, $l0);
F1137::run(($l9 + 3672) & 0xFFFFFFFF, $l12, $l12, 990790777);
$t55 = __loadI32($l9 + 3672);
$l0 = $t55;
__storeI32($l2, $l0);
$t56 = __loadI64($l9 + 3680);
__storeI64($l2 + 8, $t56);
$t57 = __loadI64($l9 + 3688);
__storeI64($l2 + 16, $t57);
} while (false);
__storeI32((($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF) + 288, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 3696) & 0xFFFFFFFF;
return;
} while (false);
F41::run(495395388, 155);
throw new \RuntimeException('wasm trap: unreachable');
}
}
