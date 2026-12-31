<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F289 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = __loadI64($l3);
$t1 = F2051::run($l1, $l2, $t0);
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
__storeI32($l0 + 40, 270024);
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
$l4 = __add64($l7, 1);
$t8 = F2073::run($l1, $l2, $l4);
$l5 = $t8;
$t9 = !__ltu64($l5, $l2);
if ($t9) { break 1; }
$t10 = __loadI328U((($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t11 = ($t10 !== 34);
if ($t11) { break 1; }
__storeI64($l3, __add64($l5, 1));
$t12 = !__ltu64($l7, $l5);
if ($t12) { break 7; }
F1443::run(($l6 + 24) & 0xFFFFFFFF, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l5, $l4), 3037630051);
$t13 = __loadI32($l6 + 24);
$l1 = $t13;
$t14 = __loadI32($l6 + 28);
$l3 = $t14;
$t15 = __loadI64($l6 + 32);
$l2 = $t15;
$t16 = __loadI64($l6 + 40);
__storeI64($l0 + 32, $t16);
__storeI64($l0 + 24, $l2);
__storeI32($l0 + 20, $l3);
__storeI32($l0 + 16, $l1);
__storeI328($l0 + 8, 3);
$l11 = 0;
break 10;
} while (false);
__storeI64($l6 + 192, 0);
__storeI64($l6 + 184, 12);
$l11 = 0;
__storeI32($l6 + 180, 0);
__storeI32($l6 + 176, 270024);
F2089::run(($l6 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l7, $l5, ($l6 + 176) & 0xFFFFFFFF);
$l1 = ($l6 + 56) & 0xFFFFFFFF;
do {
$t17 = __loadI328U($l6 + 48);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = __loadI64($l1 + 16);
__storeI64($l8 + 16, $t19);
$t20 = __loadI64($l1 + 8);
__storeI64($l8 + 8, $t20);
$t21 = __loadI64($l1);
__storeI64($l8, $t21);
__storeI328($l9, 3);
break 10;
} while (false);
__copy($__bloodpdfEngineM, $l9, $l1, 72);
break 8;
} while (false);
__storeI64($l6 + 304, 0);
$l11 = 0;
__storeI328($l6 + 328, 0);
__storeI64($l6 + 312, 0);
__storeI64($l6 + 320, $l5);
__storeI64($l6 + 280, 0);
__storeI64($l6 + 288, 0);
__storeI64($l6 + 296, 0);
__storeI64($l6 + 256, 0);
__storeI64($l6 + 264, 0);
__storeI64($l6 + 272, 0);
do {
$t22 = F2090::run($l1, $l2, $l7, $l4, ($l6 + 280) & 0xFFFFFFFF, ($l6 + 256) & 0xFFFFFFFF, ($l6 + 304) & 0xFFFFFFFF);
$l7 = $t22;
$t23 = ($l7 !== 0);
if ($t23) { break 1; }
$t24 = __loadI32($l6 + 256);
$t25 = __loadI64($l6 + 264);
$t26 = __loadI64($l6 + 272);
F2091::run($t24, $t25, $t26);
$t27 = __loadI32($l6 + 280);
$t28 = __loadI64($l6 + 288);
$t29 = __loadI64($l6 + 296);
F2092::run($t27, $t28, $t29);
F2093::run($l9, $l1, $l2, $l3, ($l6 + 304) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l3, $l7);
$t30 = __loadI64($l6 + 280);
__storeI64($l8, $t30);
$t31 = __loadI64($l6 + 288);
__storeI64($l8 + 8, $t31);
$t32 = __loadI64($l6 + 296);
__storeI64($l8 + 16, $t32);
$l1 = ($l0 + 40) & 0xFFFFFFFF;
$t33 = __loadI64($l6 + 256);
__storeI64($l1, $t33);
$t34 = __loadI64($l6 + 264);
__storeI64($l1 + 8, $t34);
$t35 = __loadI64($l6 + 272);
__storeI64($l1 + 16, $t35);
__storeI328($l9, 5);
break 8;
} while (false);
__storeI64($l6 + 224, 0);
$l11 = 0;
__storeI328($l6 + 248, 0);
__storeI64($l6 + 232, 0);
__storeI64($l6 + 240, $l5);
__storeI64($l6 + 200, 0);
__storeI64($l6 + 208, 0);
__storeI64($l6 + 216, 0);
do {
$t36 = F2094::run($l1, $l2, $l7, $l4, ($l6 + 200) & 0xFFFFFFFF, ($l6 + 224) & 0xFFFFFFFF);
$l7 = $t36;
$t37 = ($l7 !== 0);
if ($t37) { break 1; }
$t38 = __loadI32($l6 + 200);
$t39 = __loadI64($l6 + 208);
$t40 = __loadI64($l6 + 216);
F2091::run($t38, $t39, $t40);
F2093::run($l9, $l1, $l2, $l3, ($l6 + 224) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l3, $l7);
$t41 = __loadI64($l6 + 200);
__storeI64($l8, $t41);
$t42 = __loadI64($l6 + 208);
__storeI64($l8 + 8, $t42);
$t43 = __loadI64($l6 + 216);
__storeI64($l8 + 16, $t43);
__storeI328($l9, 4);
break 7;
} while (false);
$t44 = (((($l11 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t44) { break 2; }
} while (false);
do {
$t45 = F2095::run($l1, $l2, $l7);
$l5 = $t45;
$t46 = ($l5 === 0);
if ($t46) { break 1; }
$t47 = F2055::run($l1, $l2, $l5);
$t48 = (($t47 & 1) === 0);
if ($t48) { break 1; }
__storeI64($l3, $l5);
$t49 = __ltu64($l5, $l7);
if ($t49) { break 4; }
$t50 = __ltu64($l2, $l5);
if ($t50) { break 4; }
F1443::run($l6, $l10, __sub64($l5, $l7), 3037630051);
$t51 = __loadI32($l6);
$l1 = $t51;
$t52 = __loadI32($l6 + 4);
$l3 = $t52;
$t53 = __loadI64($l6 + 8);
$l2 = $t53;
$t54 = __loadI64($l6 + 16);
__storeI64($l0 + 32, $t54);
__storeI64($l0 + 24, $l2);
__storeI32($l0 + 20, $l3);
__storeI32($l0 + 16, $l1);
__storeI328($l0 + 8, 2);
$l11 = 0;
break 6;
} while (false);
__storeI64($l6 + 168, 0);
__storeI64($l6 + 160, 12);
__storeI32($l6 + 156, 0);
__storeI32($l6 + 152, 270024);
F2081::run($l9, $l1, $l2, $l3, $l7, ($l6 + 152) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
do {
$t55 = ($l11 === 102);
if ($t55) { break 1; }
$t56 = ($l11 === 110);
if ($t56) { break 2; }
$t57 = ($l11 !== 116);
if ($t57) { break 3; }
$t58 = __ltu64((__sub64($l2, $l7)), 4);
if ($t58) { break 3; }
$t59 = __loadI32($l10);
$t60 = ($t59 !== 1702195828);
if ($t60) { break 3; }
$l5 = __add64($l7, 4);
$t61 = F2055::run($l1, $l2, $l5);
$t62 = (($t61 & 1) === 0);
if ($t62) { break 3; }
__storeI328($l9, 1);
__storeI64($l3, $l5);
__storeI328($l8, 1);
$l11 = 0;
break 7;
} while (false);
$t63 = F2072::run($l1, $l2, $l7);
$t64 = (($t63 & 1) === 0);
if ($t64) { break 2; }
$l5 = __add64($l7, 5);
$t65 = F2055::run($l1, $l2, $l5);
$t66 = (($t65 & 1) === 0);
if ($t66) { break 2; }
__storeI328($l9, 1);
__storeI64($l3, $l5);
$l11 = 0;
__storeI328($l8, 0);
break 6;
} while (false);
$t67 = __ltu64((__sub64($l2, $l7)), 4);
if ($t67) { break 1; }
$t68 = __loadI32($l10);
$t69 = ($t68 !== 1819047278);
if ($t69) { break 1; }
$l5 = __add64($l7, 4);
$t70 = F2055::run($l1, $l2, $l5);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 1; }
$l11 = 0;
__storeI328($l9, 0);
__storeI64($l3, $l5);
break 5;
} while (false);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 136, 12);
__storeI32($l6 + 132, 0);
__storeI32($l6 + 128, 270024);
F2081::run($l9, $l1, $l2, $l3, $l7, ($l6 + 128) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(1518815025, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1518815025, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 1;
} while (false);
__storeI328($l0, $l11);
$__bloodpdfEngineG0 = ($l6 + 336) & 0xFFFFFFFF;
}
}
