<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2144 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l7 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI64($l4 + 8);
$l8 = $t0;
$l9 = __mul32((($l8 & 0xFFFFFFFF)), 24);
$t1 = __loadI64($l4 + 16);
$l10 = $t1;
$l11 = ((($l7 + 112) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = __ltu64($l2, $l1);
if ($t2) { break 1; }
__storeI328($l6 + 24, 3);
break 6;
} while (false);
do {
$t3 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = ($t3 === 34);
if ($t4) { break 1; }
do {
$t5 = F2051::run($l0, $l1, $l2);
$l2 = $t5;
$t6 = !__ltu64($l2, $l1);
if ($t6) { break 1; }
$t7 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t8 = ($t7 === 34);
if ($t8) { break 2; }
} while (false);
__storeI328($l6 + 24, 3);
break 6;
} while (false);
do {
do {
do {
do {
do {
do {
$l12 = __add64($l2, 1);
$t9 = F2073::run($l0, $l1, $l12);
$l13 = $t9;
$t10 = !__ltu64($l13, $l1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t12 = ($t11 !== 34);
if ($t12) { break 1; }
do {
$t13 = !__ltu64($l2, $l13);
if ($t13) { break 1; }
F2132::run(($l7 + 24) & 0xFFFFFFFF, ($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l13, $l12), 1148951839);
$t14 = __loadI32($l4);
$l14 = $t14;
$t15 = __loadI64($l7 + 40);
$l2 = $t15;
$t16 = __loadI64($l7 + 32);
$l12 = $t16;
$t17 = __loadI32($l7 + 28);
$l15 = $t17;
$t18 = __loadI32($l7 + 24);
$l16 = $t18;
do {
$t19 = __ltu64($l8, $l10);
if ($t19) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l14, $l8, $l10, 24, 1148951839);
$t20 = __loadI32($l7 + 8);
$l14 = $t20;
$t21 = __loadI64($l7 + 16);
$l10 = $t21;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l10);
__storeI32($l4, $l14);
} while (false);
$l14 = ($l14 + $l9) & 0xFFFFFFFF;
__storeI32($l14, $l16);
__storeI64($l4 + 8, __add64($l8, 1));
__storeI64((($l14 + 16) & 0xFFFFFFFF), $l2);
__storeI64((($l14 + 8) & 0xFFFFFFFF), $l12);
__storeI32((($l14 + 4) & 0xFFFFFFFF), $l15);
$l2 = __add64($l13, 1);
break 3;
} while (false);
F41::run(574475919, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t22 = F2073::run($l0, $l1, $l12);
$l13 = $t22;
$t23 = !__ltu64($l13, $l1);
if ($t23) { break 1; }
$t24 = __loadI328U((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t25 = ($t24 !== 34);
if ($t25) { break 1; }
$t26 = !__ltu64($l2, $l13);
if ($t26) { break 3; }
F2132::run(($l7 + 64) & 0xFFFFFFFF, ($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l13, $l12), 1316522041);
$t27 = __loadI32($l4);
$l14 = $t27;
$t28 = __loadI64($l7 + 80);
$l2 = $t28;
$t29 = __loadI64($l7 + 72);
$l12 = $t29;
$t30 = __loadI32($l7 + 68);
$l15 = $t30;
$t31 = __loadI32($l7 + 64);
$l16 = $t31;
do {
$t32 = __ltu64($l8, $l10);
if ($t32) { break 1; }
F68::run(($l7 + 48) & 0xFFFFFFFF, $l14, $l8, $l10, 24, 1316522041);
$t33 = __loadI32($l7 + 48);
$l14 = $t33;
$t34 = __loadI64($l7 + 56);
$l10 = $t34;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l10);
__storeI32($l4, $l14);
} while (false);
$l14 = ($l14 + $l9) & 0xFFFFFFFF;
__storeI32($l14, $l16);
__storeI64($l4 + 8, __add64($l8, 1));
__storeI64((($l14 + 16) & 0xFFFFFFFF), $l2);
__storeI64((($l14 + 8) & 0xFFFFFFFF), $l12);
__storeI32((($l14 + 4) & 0xFFFFFFFF), $l15);
$l2 = __add64($l13, 1);
break 2;
} while (false);
__storeI64($l7 + 232, 0);
__storeI64($l7 + 224, 3);
__storeI32($l7 + 220, 0);
__storeI32($l7 + 216, 266003);
F2089::run(($l7 + 112) & 0xFFFFFFFF, $l0, $l1, ($l7 + 312) & 0xFFFFFFFF, $l2, $l13, ($l7 + 216) & 0xFFFFFFFF);
$t35 = __loadI328U($l7 + 112);
$t36 = $t35;
if ($t36) { break 3; }
$t37 = __loadI64($l11 + 16);
__storeI64($l7 + 208, $t37);
$t38 = __loadI64($l11 + 8);
__storeI64($l7 + 200, $t38);
$t39 = __loadI64($l11);
__storeI64($l7 + 192, $t39);
$t40 = __loadI32($l4);
$l14 = $t40;
do {
$t41 = __ltu64($l8, $l10);
if ($t41) { break 1; }
F68::run(($l7 + 88) & 0xFFFFFFFF, $l14, $l8, $l10, 24, 1316522041);
$t42 = __loadI32($l7 + 88);
$l14 = $t42;
$t43 = __loadI64($l7 + 96);
$l10 = $t43;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l10);
__storeI32($l4, $l14);
} while (false);
$l14 = ($l14 + $l9) & 0xFFFFFFFF;
$t44 = __loadI64($l7 + 208);
__storeI64($l14 + 16, $t44);
$t45 = __loadI64($l7 + 200);
__storeI64($l14 + 8, $t45);
$t46 = __loadI64($l7 + 192);
__storeI64($l14, $t46);
__storeI64($l4 + 8, __add64($l8, 1));
$t47 = __loadI64($l7 + 312);
$l2 = $t47;
$t48 = ($l2 === 0);
if ($t48) { break 9; }
} while (false);
$t49 = !__ltu64($l2, $l1);
if ($t49) { break 3; }
$t50 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t51 = ($t50 !== 58);
if ($t51) { break 3; }
break 4;
} while (false);
F41::run(658261020, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 240) & 0xFFFFFFFF, $l11, 72);
F295::run(($l7 + 240) & 0xFFFFFFFF);
__storeI328($l6 + 24, 7);
__storeI64($l6 + 8, $l13);
__storeI64($l6, $l2);
break 6;
} while (false);
$t52 = F2051::run($l0, $l1, $l2);
$l2 = $t52;
$t53 = !__ltu64($l2, $l1);
if ($t53) { break 4; }
$t54 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t55 = ($t54 !== 58);
if ($t55) { break 4; }
} while (false);
do {
$l12 = __add64($l2, 1);
$t56 = !__ltu64($l12, $l1);
if ($t56) { break 1; }
$t57 = __loadI328U((($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t58 = ($t57 > 32);
if ($t58) { break 1; }
$t59 = F2051::run($l0, $l1, $l12);
$l12 = $t59;
} while (false);
__storeI328($l7 + 111, 0);
$t60 = F2145::run($l0, $l1, $l12, 125, $l5, ($l7 + 111) & 0xFFFFFFFF);
$l2 = $t60;
do {
do {
$t61 = __loadI328U($l7 + 111);
$l14 = $t61;
$t62 = ($l14 === 44);
if ($t62) { break 1; }
do {
$t63 = ($l14 !== 125);
if ($t63) { break 1; }
$l1 = __add64($l2, 1);
break 9;
} while (false);
do {
$t64 = ($l2 !== 0);
if ($t64) { break 1; }
$t65 = F2146::run($l0, $l1, $l12, $l3, $l5, $l6);
$l2 = $t65;
$t66 = ($l2 === 0);
if ($t66) { break 7; }
} while (false);
$t67 = F2051::run($l0, $l1, $l2);
$l2 = $t67;
$t68 = !__ltu64($l2, $l1);
if ($t68) { break 4; }
$t69 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t69;
$t70 = ($l14 !== 44);
if ($t70) { break 2; }
} while (false);
$l8 = __add64($l8, 1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 2;
} while (false);
break;
}
$t71 = ($l14 !== 125);
if ($t71) { break 1; }
$l1 = __add64($l2, 1);
break 5;
} while (false);
__storeI328($l6 + 24, 5);
$l1 = 0;
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
break 4;
} while (false);
__storeI328($l6 + 24, 4);
$l1 = 0;
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
break 3;
} while (false);
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 320) & 0xFFFFFFFF;
return $l1;
}
}
