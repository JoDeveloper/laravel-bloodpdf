<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F766 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l1 = ($l1 + 141) & 0xFFFFFFFF;
$t0 = F411::run($l0);
$t1 = __loadF64($l0 + 5928);
$l4 = ($t0 + $t1) - $l4;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l1 + 4294967259) & 0xFFFFFFFF));
$t4 = !__ltu64($l3, $t3);
if ($t4) { break 1; }
$l6 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t5 = __loadI328U($l6);
$t6 = $t5;
if ($t6) { break 1; }
do {
$t7 = __loadI64($l0 + 5456);
$l7 = $t7;
$t8 = __loadI32((($l1 + 4294967291) & 0xFFFFFFFF));
$l8 = $t8;
$l9 = $l8;
$t9 = !__ltu64($l9, $l7);
if ($t9) { break 1; }
$t10 = __loadI64((($l1 + 4294967275) & 0xFFFFFFFF));
$l10 = $t10;
$t11 = __loadI32($l0 + 5448);
$l11 = $t11;
$l8 = __mul32($l8, 920);
$l12 = ($l11 + $l8) & 0xFFFFFFFF;
$t12 = __loadI64((($l12 + 600) & 0xFFFFFFFF));
$l13 = $t12;
$t13 = !__ltu64($l10, $l13);
if ($t13) { break 1; }
$t14 = __loadI64((($l1 + 4294967283) & 0xFFFFFFFF));
$l14 = $t14;
$t15 = __loadI32((($l12 + 592) & 0xFFFFFFFF));
$l15 = $t15;
$l12 = __mul32((($l10 & 0xFFFFFFFF)), 104);
$l16 = ($l15 + $l12) & 0xFFFFFFFF;
$t16 = __loadI64((($l16 + 40) & 0xFFFFFFFF));
$t17 = !__ltu64($l14, $t16);
if ($t17) { break 1; }
$t18 = __loadI32((($l16 + 32) & 0xFFFFFFFF));
$l16 = __mul32((($l14 & 0xFFFFFFFF)), 104);
$t19 = __loadF64((((($t18 + $l16) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t20 = F152::run(0.0, $l4 - $t19);
$l17 = $t20;
$t21 = __loadI328U($l1);
$l18 = $t21;
F635::run(($l5 + 8) & 0xFFFFFFFF, 11, 0);
do {
$t22 = __loadI64($l0 + 5464);
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l7);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l11);
F562::run(($l5 + 216) & 0xFFFFFFFF, $l7, $l7, 39660645);
$t24 = __loadI32($l5 + 216);
$l11 = $t24;
$t25 = __loadI64($l5 + 224);
$l7 = $t25;
$t26 = __loadI64($l5 + 232);
__storeI64($l0 + 5464, $t26);
__storeI64($l0 + 5456, $l7);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l11);
$l15 = ($l11 + $l8) & 0xFFFFFFFF;
$t27 = __loadI64((($l15 + 600) & 0xFFFFFFFF));
$l13 = $t27;
$t28 = __loadI32((($l15 + 592) & 0xFFFFFFFF));
$l15 = $t28;
} while (false);
$t29 = !__ltu64($l10, $l13);
if ($t29) { break 5; }
do {
$l11 = ($l11 + $l8) & 0xFFFFFFFF;
$l19 = ($l11 + 608) & 0xFFFFFFFF;
$t30 = __loadI64($l19);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l13);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l15);
F477::run(($l5 + 216) & 0xFFFFFFFF, $l13, $l13, 39660645);
$t32 = __loadI32($l5 + 216);
$l15 = $t32;
$t33 = __loadI64($l5 + 224);
$l7 = $t33;
$t34 = __loadI64($l5 + 232);
__storeI64($l19, $t34);
__storeI64((($l11 + 600) & 0xFFFFFFFF), $l7);
__storeI32((($l11 + 596) & 0xFFFFFFFF), 0);
__storeI32((($l11 + 592) & 0xFFFFFFFF), $l15);
} while (false);
$l11 = ($l15 + $l12) & 0xFFFFFFFF;
$l19 = ($l11 + 40) & 0xFFFFFFFF;
$t35 = __loadI64($l19);
$l7 = $t35;
$t36 = !__ltu64($l14, $l7);
if ($t36) { break 6; }
$l20 = ($l11 + 32) & 0xFFFFFFFF;
$t37 = __loadI32($l20);
$l15 = $t37;
do {
$l21 = ($l11 + 48) & 0xFFFFFFFF;
$t38 = __loadI64($l21);
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l7);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l15);
F477::run(($l5 + 216) & 0xFFFFFFFF, $l7, $l7, 39660645);
$t40 = __loadI32($l5 + 216);
$l15 = $t40;
$t41 = __loadI64($l5 + 224);
$l7 = $t41;
$t42 = __loadI64($l5 + 232);
__storeI64($l21, $t42);
__storeI64($l19, $l7);
__storeI32((($l11 + 36) & 0xFFFFFFFF), 0);
__storeI32($l20, $l15);
} while (false);
$l11 = ($l15 + $l16) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 112) & 0xFFFFFFFF, $l11, 104);
__copy($__bloodpdfEngineM, $l11, ($l5 + 8) & 0xFFFFFFFF, 104);
F724::run($l0, ($l5 + 112) & 0xFFFFFFFF, $l18, 0, $l17);
$t43 = __loadI64($l0 + 5456);
$l7 = $t43;
$t44 = !__ltu64($l9, $l7);
if ($t44) { break 7; }
$t45 = __loadI32($l0 + 5448);
$l11 = $t45;
$t46 = __loadI64((((($l11 + $l8) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l9 = $t46;
$t47 = !__ltu64($l10, $l9);
if ($t47) { break 8; }
do {
$t48 = __loadI64($l0 + 5464);
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l7);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l11);
F562::run(($l5 + 216) & 0xFFFFFFFF, $l7, $l7, 39660645);
$t50 = __loadI32($l5 + 216);
$l11 = $t50;
$t51 = __loadI64($l5 + 224);
$l9 = $t51;
$t52 = __loadI64($l5 + 232);
__storeI64($l0 + 5464, $t52);
__storeI64($l0 + 5456, $l9);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l11);
$t53 = __loadI64((((($l11 + $l8) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l9 = $t53;
} while (false);
$t54 = !__ltu64($l10, $l9);
if ($t54) { break 9; }
$l11 = ($l11 + $l8) & 0xFFFFFFFF;
$l15 = ($l11 + 592) & 0xFFFFFFFF;
$t55 = __loadI32($l15);
$l8 = $t55;
do {
$l18 = ($l11 + 608) & 0xFFFFFFFF;
$t56 = __loadI64($l18);
$t57 = ($t56 !== 0);
if ($t57) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l9);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l8);
F477::run(($l5 + 216) & 0xFFFFFFFF, $l9, $l9, 39660645);
$t58 = __loadI32($l5 + 216);
$l8 = $t58;
$t59 = __loadI64($l5 + 224);
$l9 = $t59;
$t60 = __loadI64($l5 + 232);
__storeI64($l18, $t60);
__storeI64((($l11 + 600) & 0xFFFFFFFF), $l9);
__storeI32((($l11 + 596) & 0xFFFFFFFF), 0);
__storeI32($l15, $l8);
} while (false);
$l8 = ($l8 + $l12) & 0xFFFFFFFF;
$l11 = ($l8 + 40) & 0xFFFFFFFF;
$t61 = __loadI64($l11);
$l9 = $t61;
$t62 = !__ltu64($l14, $l9);
if ($t62) { break 10; }
$l15 = ($l8 + 32) & 0xFFFFFFFF;
$t63 = __loadI32($l15);
$l12 = $t63;
do {
$l18 = ($l8 + 48) & 0xFFFFFFFF;
$t64 = __loadI64($l18);
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, $l9);
__storeI32($l5 + 220, 0);
__storeI32($l5 + 216, $l12);
F477::run(($l5 + 216) & 0xFFFFFFFF, $l9, $l9, 39660645);
$t66 = __loadI32($l5 + 216);
$l12 = $t66;
$t67 = __loadI64($l5 + 224);
$l9 = $t67;
$t68 = __loadI64($l5 + 232);
__storeI64($l18, $t68);
__storeI64($l11, $l9);
__storeI32((($l8 + 36) & 0xFFFFFFFF), 0);
__storeI32($l15, $l12);
} while (false);
$l8 = ($l12 + $l16) & 0xFFFFFFFF;
$t69 = __loadI32((($l8 + 32) & 0xFFFFFFFF));
$t70 = __loadI64((($l8 + 40) & 0xFFFFFFFF));
$t71 = __loadI64((($l8 + 48) & 0xFFFFFFFF));
F476::run($t69, $t70, $t71);
__copy($__bloodpdfEngineM, $l8, ($l5 + 112) & 0xFFFFFFFF, 104);
} while (false);
__storeI328($l1, 0);
__storeI328($l6, 1);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 144) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 240) & 0xFFFFFFFF;
return;
} while (false);
F48::run(19830322, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(19830322, 117);
throw new \RuntimeException('wasm trap: unreachable');
}
}
