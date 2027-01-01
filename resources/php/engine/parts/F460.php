<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F460 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l1);
$l3 = $t0;
$t1 = __loadI64($l0 + 216);
$t2 = !__ltu64($l3, $t1);
if ($t2) { break 1; }
do {
do {
do {
do {
do {
do {
$t3 = (((int)(($l3 === 0))) === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 8);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
F1927::run($l0, 1);
$t6 = __loadI64($l0 + 8);
$l4 = $t6;
$t7 = ($l4 === 0);
if ($t7) { break 3; }
$t8 = __loadI32($l0);
$l5 = $t8;
do {
$t9 = __loadI64($l0 + 16);
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$t11 = __loadI32($l2 + 8);
$l5 = $t11;
$t12 = __loadI64($l2 + 16);
$l4 = $t12;
$t13 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$t14 = __loadI64($l5 + 8);
$t15 = ($t14 === 0);
if ($t15) { break 6; }
__storeI64($l5 + 8, 0);
break 6;
} while (false);
$l6 = __add64($l3, -1);
$l4 = __shru64($l6, 9);
F1927::run($l0, __add64($l4, 1));
$t16 = __loadI64($l0 + 8);
$l7 = $t16;
$t17 = !__ltu64($l4, $l7);
if ($t17) { break 3; }
$l6 = __sub64($l3, ($l6 & -512));
$t18 = __ltu64($l3, $l6);
if ($t18) { break 4; }
$t19 = __loadI32($l0);
$l5 = $t19;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t20 = __loadI64($l0 + 16);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$t22 = __loadI32($l2 + 8);
$l5 = $t22;
$t23 = __loadI64($l2 + 16);
$l4 = $t23;
$t24 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t24);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l5 = ((($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t25 = __loadI64($l5);
$t26 = !__ltu64($l6, $t25);
if ($t26) { break 5; }
__storeI64($l5, $l6);
break 5;
} while (false);
F1927::run($l0, 0);
break 4;
} while (false);
F48::run(1724760322, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1724760322, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1724760322, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 216, $l3);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t27 = __loadI64($l1 + 8);
$l3 = $t27;
$t28 = __loadI64($l0 + 224);
$t29 = !__ltu64($l3, $t28);
if ($t29) { break 1; }
do {
do {
$l5 = (int)(($l3 === 0));
$t30 = ($l5 === 0);
if ($t30) { break 1; }
$t31 = __loadI64($l0 + 32);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
F1928::run(($l0 + 24) & 0xFFFFFFFF, 1);
do {
$t33 = __loadI64($l0 + 32);
$l4 = $t33;
$t34 = ($l4 === 0);
if ($t34) { break 1; }
$t35 = __loadI32($l0 + 24);
$l5 = $t35;
do {
$t36 = __loadI64($l0 + 40);
$t37 = ($t36 !== 0);
if ($t37) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1286::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$t38 = __loadI32($l2 + 8);
$l5 = $t38;
$t39 = __loadI64($l2 + 16);
$l4 = $t39;
$t40 = __loadI64($l2 + 24);
__storeI64($l0 + 40, $t40);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l5);
} while (false);
$t41 = __loadI64($l5 + 8);
$t42 = ($t41 === 0);
if ($t42) { break 3; }
__storeI64($l5 + 8, 0);
break 3;
} while (false);
F48::run(1724760322, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l3, -1);
$l4 = __shru64($l6, 13);
F1928::run(($l0 + 24) & 0xFFFFFFFF, ($l5) ? 0 : (__add64($l4, 1)));
$t43 = $l5;
if ($t43) { break 1; }
$t44 = __loadI64($l0 + 32);
$l7 = $t44;
$t45 = !__ltu64($l4, $l7);
if ($t45) { break 3; }
$l6 = __sub64($l3, ($l6 & -8192));
$t46 = __ltu64($l3, $l6);
if ($t46) { break 4; }
$t47 = __loadI32($l0 + 24);
$l5 = $t47;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t48 = __loadI64($l0 + 40);
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1286::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$t50 = __loadI32($l2 + 8);
$l5 = $t50;
$t51 = __loadI64($l2 + 16);
$l4 = $t51;
$t52 = __loadI64($l2 + 24);
__storeI64($l0 + 40, $t52);
__storeI64($l0 + 32, $l4);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l5);
} while (false);
$l5 = ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t53 = __loadI64($l5 + 8);
$t54 = !__ltu64($l6, $t53);
if ($t54) { break 1; }
__storeI64($l5 + 8, $l6);
} while (false);
__storeI64($l0 + 224, $l3);
} while (false);
$t55 = __loadI64($l1 + 16);
$l3 = $t55;
$t56 = __loadI64($l0 + 232);
$t57 = !__ltu64($l3, $t56);
if ($t57) { break 6; }
$l5 = (int)(($l3 === 0));
$t58 = ($l5 === 0);
if ($t58) { break 4; }
$t59 = __loadI64($l0 + 56);
$t60 = ($t59 === 0);
if ($t60) { break 4; }
F1929::run(($l0 + 48) & 0xFFFFFFFF, 1);
$t61 = __loadI64($l0 + 56);
$l4 = $t61;
$t62 = ($l4 === 0);
if ($t62) { break 3; }
$t63 = __loadI32($l0 + 48);
$l5 = $t63;
do {
$t64 = __loadI64($l0 + 64);
$t65 = ($t64 !== 0);
if ($t65) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1307::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$t66 = __loadI32($l2 + 8);
$l5 = $t66;
$t67 = __loadI64($l2 + 16);
$l4 = $t67;
$t68 = __loadI64($l2 + 24);
__storeI64($l0 + 64, $t68);
__storeI64($l0 + 56, $l4);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l5);
} while (false);
$t69 = __loadI64($l5 + 8);
$t70 = ($t69 === 0);
if ($t70) { break 5; }
__storeI64($l5 + 8, 0);
break 5;
} while (false);
F48::run(1724760322, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1724760322, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1724760322, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l3, -1);
$l4 = __shru64($l6, 11);
F1929::run(($l0 + 48) & 0xFFFFFFFF, ($l5) ? 0 : (__add64($l4, 1)));
$t71 = $l5;
if ($t71) { break 1; }
$t72 = __loadI64($l0 + 56);
$l7 = $t72;
$t73 = !__ltu64($l4, $l7);
if ($t73) { break 3; }
$l6 = __sub64($l3, ($l6 & -2048));
$t74 = __ltu64($l3, $l6);
if ($t74) { break 4; }
$t75 = __loadI32($l0 + 48);
$l5 = $t75;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t76 = __loadI64($l0 + 64);
$t77 = ($t76 !== 0);
if ($t77) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l7);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F1307::run(($l2 + 8) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$t78 = __loadI32($l2 + 8);
$l5 = $t78;
$t79 = __loadI64($l2 + 16);
$l4 = $t79;
$t80 = __loadI64($l2 + 24);
__storeI64($l0 + 64, $t80);
__storeI64($l0 + 56, $l4);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l5);
} while (false);
$l5 = ((($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t81 = __loadI64($l5);
$t82 = !__ltu64($l6, $t81);
if ($t82) { break 1; }
__storeI64($l5, $l6);
} while (false);
__storeI64($l0 + 232, $l3);
} while (false);
do {
$t83 = __loadI64($l1 + 24);
$l3 = $t83;
$t84 = __loadI64($l0 + 80);
$t85 = !__ltu64($l3, $t84);
if ($t85) { break 1; }
__storeI64($l0 + 80, $l3);
} while (false);
do {
$t86 = __loadI64($l1 + 32);
$l3 = $t86;
$t87 = __loadI64($l0 + 104);
$t88 = !__ltu64($l3, $t87);
if ($t88) { break 1; }
__storeI64($l0 + 104, $l3);
} while (false);
do {
$t89 = __loadI64($l1 + 40);
$l3 = $t89;
$t90 = __loadI64($l0 + 128);
$t91 = !__ltu64($l3, $t90);
if ($t91) { break 1; }
__storeI64($l0 + 128, $l3);
} while (false);
do {
$t92 = __loadI64($l1 + 48);
$l3 = $t92;
$t93 = __loadI64($l0 + 152);
$t94 = !__ltu64($l3, $t93);
if ($t94) { break 1; }
__storeI64($l0 + 152, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1724760322, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1724760322, 205);
throw new \RuntimeException('wasm trap: unreachable');
}
}
