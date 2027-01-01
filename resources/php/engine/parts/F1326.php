<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1326 {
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
$l9 = ($__bloodpdfEngineG0 - 3856) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = F1904::run($l0, $l1, $l3, $l4, $l5, $l7);
$l4 = $t0;
F548::run(($l9 + 24) & 0xFFFFFFFF, ($l0 + 1128) & 0xFFFFFFFF, $l3);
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
__copy($__bloodpdfEngineM, ($l9 + 728) & 0xFFFFFFFF, ($t4 + (__mul32($l11, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l9 + 728) & 0xFFFFFFFF);
$t5 = __loadI64($l2 + 8);
$l12 = $t5;
$t6 = __loadI328U($l9 + 3814);
$t7 = ($t6 !== 1);
if ($t7) { break 2; }
$t8 = __loadI328U($l9 + 3763);
$t9 = ($t8 === 20);
if ($t9) { break 3; }
$t10 = __loadI32($l9 + 2872);
$t11 = __loadI64($l9 + 2880);
$l13 = $t11;
F1124::run($l9, $l0, ($l9 + 728) & 0xFFFFFFFF, (($l13 === 0)) ? 1298624 : $t10, $l13, $l3);
$t12 = __loadI64($l9 + 16);
$l13 = $t12;
__storeI64($l9 + 720, $l13);
$t13 = __loadI64($l9 + 8);
$l14 = $t13;
__storeI64($l9 + 712, $l14);
$t14 = __loadI64($l9);
__storeI64($l9 + 704, $t14);
do {
$t15 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14) === 0);
if ($t15) { break 1; }
$l15 = ($l9 + 192) & 0xFFFFFFFF;
$t16 = F134::run(($l9 + 728) & 0xFFFFFFFF, $l6);
$l16 = $t16;
F807::run(($l9 + 728) & 0xFFFFFFFF);
do {
$t17 = (($l16 & 1) === 0);
if ($t17) { break 1; }
F1125::run($l15, $l0, $l1, $l2, $l11, $l5, $l6, $l7);
} while (false);
F1126::run(($l9 + 672) & 0xFFFFFFFF, $l0, $l1, $l5);
$t18 = __loadI64($l0 + 264);
$t19 = !__ltu64($l10, $t18);
if ($t19) { break 5; }
$t20 = __loadI64($l0 + 1624);
$t21 = !__ltu64($l3, $t20);
if ($t21) { break 6; }
$t22 = __loadI32($l0 + 256);
$t23 = __loadI32($l0 + 1616);
$t24 = __loadI32((((($t23 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1115::run($l2, $l1, ($l9 + 704) & 0xFFFFFFFF, ($t22 + (__mul32($l11, 3128))) & 0xFFFFFFFF, $l11, $t24, $l7, 0, 0, ($l9 + 672) & 0xFFFFFFFF, $l8);
do {
$t25 = ($l13 < 1);
if ($t25) { break 1; }
F64::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
$t26 = (($l16 & 1) === 0);
if ($t26) { break 7; }
__copy($__bloodpdfEngineM, ($l9 + 432) & 0xFFFFFFFF, $l15, 240);
F1127::run($l2, $l15);
F64::run(($l9 + 504) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t27 = ($l13 < 1);
if ($t27) { break 1; }
F64::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
F807::run(($l9 + 728) & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(495395388, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F807::run(($l9 + 728) & 0xFFFFFFFF);
break 4;
} while (false);
F807::run(($l9 + 728) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(495395388, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(495395388, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t28 = __loadI64($l2 + 8);
$l10 = $t28;
$t29 = !__ltu64($l12, $l10);
if ($t29) { break 1; }
$t30 = __loadI32($l2);
$l0 = $t30;
do {
$t31 = __loadI64($l2 + 16);
$t32 = (((int)(($t31 === 0))) === 0);
if ($t32) { break 1; }
__storeI64($l9 + 56, 0);
__storeI64($l9 + 48, $l10);
__storeI32($l9 + 44, 0);
__storeI32($l9 + 40, $l0);
F1111::run(($l9 + 40) & 0xFFFFFFFF, $l10, $l10, 990790777);
$t33 = __loadI32($l9 + 40);
$l0 = $t33;
$t34 = __loadI64($l9 + 48);
$l13 = $t34;
$t35 = __loadI64($l9 + 56);
__storeI64($l2 + 16, $t35);
__storeI64($l2 + 8, $l13);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l0);
} while (false);
$l10 = __sub64($l10, $l12);
$l0 = ((((__mul32((($l12 & 0xFFFFFFFF)), 352)) + $l0) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l10 === 0);
if ($t36) { break 3; }
__storeI32($l0, $l4);
$l10 = __add64($l10, -1);
$l0 = ($l0 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t37 = __loadI64($l0 + 264);
$t38 = __ltu64($l5, $t37);
if ($t38) { break 1; }
F48::run(495395388, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = __loadI32($l0 + 256);
$l0 = ($t39 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t40 = __loadI32($l0 + 1952);
$t41 = __loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t42 = __loadI3216U($l0 + 3012);
$t43 = __loadI328U($l0 + 3049);
$t44 = F1102::run($l1, $t40, $t41, $t42, $t43, 100.0);
$l5 = $t44;
__storeI64($l9 + 52, 0);
__storeI32($l9 + 48, 1097345);
__storeI328($l9 + 40, 0);
__storeI64($l9 + 60, 0);
__storeI32($l9 + 68, 0);
F1135::run(($l9 + 112) & 0xFFFFFFFF, $l0);
F1120::run($l2, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $l5, 0.0, 0.0, 0.0, 0.0, $l7);
$t45 = __loadI64($l2 + 8);
$l12 = $t45;
$t46 = !__ltu64($l10, $l12);
if ($t46) { break 2; }
$t47 = __loadI32($l2);
$l0 = $t47;
do {
$t48 = __loadI64($l2 + 16);
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
__storeI64($l9 + 56, 0);
__storeI64($l9 + 48, $l12);
__storeI32($l9 + 44, 0);
__storeI32($l9 + 40, $l0);
F1111::run(($l9 + 40) & 0xFFFFFFFF, $l12, $l12, 990790777);
$t50 = __loadI32($l9 + 40);
$l0 = $t50;
$t51 = __loadI64($l9 + 48);
$l12 = $t51;
$t52 = __loadI64($l9 + 56);
__storeI64($l2 + 16, $t52);
__storeI64($l2 + 8, $l12);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l0);
} while (false);
__storeI32((((($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF), $l4);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 3856) & 0xFFFFFFFF;
return;
} while (false);
F48::run(495395388, 155);
throw new \RuntimeException('wasm trap: unreachable');
}
}
