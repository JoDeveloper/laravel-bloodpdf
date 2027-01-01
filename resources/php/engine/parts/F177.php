<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F177 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = __loadI64($l3);
$t1 = F2602::run($l1, $l2, $t0);
$l7 = $t1;
$t2 = __ltu64($l7, $l2);
if ($t2) { break 1; }
__storeI64($l0 + 64, $l7);
__storeI328($l0 + 8, 0);
__storeI64($l3, $l7);
__storeI328($l0 + 72, 11);
__storeI64($l0 + 56, 0);
__storeI64($l0 + 48, 12);
__storeI32($l0 + 44, 0);
__storeI32($l0 + 40, 1057544);
break 2;
} while (false);
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$l10 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI328U($l10);
$l11 = $t3;
$t4 = ($l11 === 123);
if ($t4) { break 1; }
$t5 = ($l11 === 45);
if ($t5) { break 4; }
$t6 = ($l11 === 91);
if ($t6) { break 2; }
$t7 = ($l11 !== 34);
if ($t7) { break 3; }
do {
$l5 = __add64($l7, 1);
$t8 = F2620::run($l1, $l2, $l5);
$l4 = $t8;
$t9 = !__ltu64($l4, $l2);
if ($t9) { break 1; }
$t10 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t11 = ($t10 !== 34);
if ($t11) { break 1; }
__storeI64($l3, __add64($l4, 1));
$t12 = !__ltu64($l7, $l4);
if ($t12) { break 7; }
F645::run(($l6 + 32) & 0xFFFFFFFF, ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l4, $l5), 3037630051);
$t13 = __loadI32($l6 + 32);
$l1 = $t13;
$t14 = __loadI32($l6 + 36);
$l3 = $t14;
$t15 = __loadI64($l6 + 40);
$l2 = $t15;
$t16 = __loadI64($l6 + 48);
__storeI64($l0 + 32, $t16);
__storeI64($l0 + 24, $l2);
__storeI32($l0 + 20, $l3);
__storeI32($l0 + 16, $l1);
__storeI328($l0 + 8, 3);
$l11 = 0;
break 11;
} while (false);
F2704::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l7, $l4, 1276600);
$l1 = ($l6 + 64) & 0xFFFFFFFF;
do {
$t17 = __loadI328U($l6 + 56);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = __loadI64($l1 + 16);
__storeI64($l8 + 16, $t19);
$t20 = __loadI64($l1 + 8);
__storeI64($l8 + 8, $t20);
$t21 = __loadI64($l1);
__storeI64($l8, $t21);
__storeI328($l9, 3);
$l11 = 0;
break 11;
} while (false);
__copy($__bloodpdfEngineM, $l9, $l1, 72);
break 9;
} while (false);
$l12 = 0;
__storeI64($l6 + 240, 0);
$l11 = 0;
__storeI328($l6 + 264, 0);
__storeI64($l6 + 248, 0);
__storeI64($l6 + 256, $l5);
__storeI64($l6 + 216, 0);
__storeI64($l6 + 224, 0);
__storeI64($l6 + 232, 0);
__storeI64($l6 + 192, 0);
__storeI64($l6 + 200, 0);
__storeI64($l6 + 208, 0);
$l5 = 0;
$l13 = 0;
$l14 = 0;
$l10 = 0;
do {
$t22 = F2672::run($l1, $l2, $l7, $l4, ($l6 + 240) & 0xFFFFFFFF);
$l7 = $t22;
$t23 = ($l7 === 0);
if ($t23) { break 1; }
do {
$t24 = !__ltu64($l7, $l2);
if ($t24) { break 1; }
$t25 = __loadI328U((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t26 = ($t25 !== 125);
if ($t26) { break 1; }
$l7 = __add64($l7, 1);
break 9;
} while (false);
$t27 = F2691::run($l1, $l2, $l7, __add64($l4, 1), ($l6 + 216) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF);
$l7 = $t27;
$t28 = ($l7 !== 0);
if ($t28) { break 8; }
$t29 = __loadI64($l6 + 232);
$l12 = $t29;
$t30 = __loadI64($l6 + 224);
$l5 = $t30;
$t31 = __loadI32($l6 + 216);
$l11 = $t31;
$t32 = __loadI64($l6 + 208);
$l13 = $t32;
$t33 = __loadI64($l6 + 200);
$l14 = $t33;
$t34 = __loadI32($l6 + 192);
$l10 = $t34;
} while (false);
F2679::run($l10, $l14, $l13);
F2692::run($l11, $l5, $l12);
F2716::run($l9, $l1, $l2, $l3, ($l6 + 240) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l6 + 160, 0);
$l11 = 0;
__storeI328($l6 + 184, 0);
__storeI64($l6 + 168, 0);
__storeI64($l6 + 176, $l5);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 152, 0);
do {
$t35 = F2678::run($l1, $l2, $l7, $l4, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 160) & 0xFFFFFFFF);
$l7 = $t35;
$t36 = ($l7 !== 0);
if ($t36) { break 1; }
$t37 = __loadI32($l6 + 136);
$t38 = __loadI64($l6 + 144);
$t39 = __loadI64($l6 + 152);
F2679::run($t37, $t38, $t39);
F2716::run($l9, $l1, $l2, $l3, ($l6 + 160) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l3, $l7);
$t40 = __loadI64($l6 + 136);
__storeI64($l8, $t40);
$t41 = __loadI64($l6 + 144);
__storeI64($l8 + 8, $t41);
$t42 = __loadI64($l6 + 152);
__storeI64($l8 + 16, $t42);
__storeI328($l9, 4);
break 8;
} while (false);
$t43 = (((($l11 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t43) { break 2; }
} while (false);
do {
$t44 = F2659::run($l1, $l2, $l7);
$l4 = $t44;
$t45 = ($l4 === 0);
if ($t45) { break 1; }
$t46 = F2606::run($l1, $l2, $l4);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
__storeI64($l3, $l4);
$t48 = __ltu64($l4, $l7);
if ($t48) { break 4; }
$t49 = __ltu64($l2, $l4);
if ($t49) { break 4; }
F645::run(($l6 + 8) & 0xFFFFFFFF, $l10, __sub64($l4, $l7), 3037630051);
$t50 = __loadI32($l6 + 8);
$l1 = $t50;
$t51 = __loadI32($l6 + 12);
$l3 = $t51;
$t52 = __loadI64($l6 + 16);
$l2 = $t52;
$t53 = __loadI64($l6 + 24);
__storeI64($l0 + 32, $t53);
__storeI64($l0 + 24, $l2);
__storeI32($l0 + 20, $l3);
__storeI32($l0 + 16, $l1);
__storeI328($l0 + 8, 2);
$l11 = 0;
break 7;
} while (false);
F2671::run($l9, $l1, $l2, $l3, $l7, 1276600);
break 5;
} while (false);
do {
do {
do {
$t54 = ($l11 === 102);
if ($t54) { break 1; }
$t55 = ($l11 === 110);
if ($t55) { break 2; }
$t56 = ($l11 !== 116);
if ($t56) { break 3; }
$t57 = __ltu64((__sub64($l2, $l7)), 4);
if ($t57) { break 3; }
$t58 = __loadI32($l10);
$t59 = ($t58 !== 1702195828);
if ($t59) { break 3; }
$l4 = __add64($l7, 4);
$t60 = F2606::run($l1, $l2, $l4);
$t61 = (($t60 & 1) === 0);
if ($t61) { break 3; }
__storeI328($l9, 1);
__storeI64($l3, $l4);
__storeI328($l8, 1);
$l11 = 0;
break 8;
} while (false);
$t62 = F2711::run($l1, $l2, $l7);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 2; }
$l4 = __add64($l7, 5);
$t64 = F2606::run($l1, $l2, $l4);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 2; }
__storeI328($l9, 1);
__storeI64($l3, $l4);
$l11 = 0;
__storeI328($l8, 0);
break 7;
} while (false);
$t66 = __ltu64((__sub64($l2, $l7)), 4);
if ($t66) { break 1; }
$t67 = __loadI32($l10);
$t68 = ($t67 !== 1819047278);
if ($t68) { break 1; }
$l4 = __add64($l7, 4);
$t69 = F2606::run($l1, $l2, $l4);
$t70 = (($t69 & 1) === 0);
if ($t70) { break 1; }
$l11 = 0;
__storeI328($l9, 0);
__storeI64($l3, $l4);
break 6;
} while (false);
F2671::run($l9, $l1, $l2, $l3, $l7, 1276600);
break 4;
} while (false);
F48::run(1518815025, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518815025, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l7);
$t71 = __loadI64($l6 + 216);
__storeI64($l8, $t71);
$t72 = __loadI64($l6 + 224);
__storeI64($l8 + 8, $t72);
$t73 = __loadI64($l6 + 232);
__storeI64($l8 + 16, $t73);
$l1 = ($l0 + 40) & 0xFFFFFFFF;
$t74 = __loadI64($l6 + 192);
__storeI64($l1, $t74);
$t75 = __loadI64($l6 + 200);
__storeI64($l1 + 8, $t75);
$t76 = __loadI64($l6 + 208);
__storeI64($l1 + 16, $t76);
__storeI328($l9, 5);
$l11 = 0;
break 2;
} while (false);
$l11 = 1;
} while (false);
__storeI328($l0, $l11);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
