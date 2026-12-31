<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F351 {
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
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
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
F1751::run($l0, 1);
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
__storeI64($l2 + 120, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 120, $l5);
F226::run(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$t11 = __loadI32($l2 + 120);
$l5 = $t11;
__storeI32($l0, $l5);
$t12 = __loadI64($l2 + 128);
__storeI64($l0 + 8, $t12);
$t13 = __loadI64($l2 + 136);
__storeI64($l0 + 16, $t13);
} while (false);
$t14 = __loadI32($l5);
$t15 = ($t14 === 0);
if ($t15) { break 6; }
$t16 = __loadI64($l5 + 8);
$t17 = ($t16 === 0);
if ($t17) { break 6; }
__storeI64($l5 + 8, 0);
break 6;
} while (false);
$l6 = __add64($l3, -1);
$l4 = __shru64($l6, 9);
F1751::run($l0, __add64($l4, 1));
$t18 = __loadI64($l0 + 8);
$l7 = $t18;
$t19 = !__ltu64($l4, $l7);
if ($t19) { break 3; }
$l6 = __sub64($l3, ($l6 & -512));
$t20 = __ltu64($l3, $l6);
if ($t20) { break 4; }
$t21 = __loadI32($l0);
$l5 = $t21;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t22 = __loadI64($l0 + 16);
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
__storeI64($l2 + 96, 0);
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, $l7);
__storeI32($l2 + 96, $l5);
F226::run(($l2 + 96) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$t24 = __loadI32($l2 + 96);
$l5 = $t24;
__storeI32($l0, $l5);
$t25 = __loadI64($l2 + 104);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l2 + 112);
__storeI64($l0 + 16, $t26);
} while (false);
$l5 = ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t27 = __loadI32($l5);
$t28 = ($t27 === 0);
if ($t28) { break 5; }
$t29 = __loadI64($l5 + 8);
$t30 = !__ltu64($l6, $t29);
if ($t30) { break 5; }
__storeI64($l5 + 8, $l6);
break 5;
} while (false);
F1751::run($l0, 0);
break 4;
} while (false);
F41::run(1724760322, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1724760322, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1724760322, 59);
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
do {
$t31 = __loadI64($l1 + 8);
$l3 = $t31;
$t32 = __loadI64($l0 + 224);
$t33 = !__ltu64($l3, $t32);
if ($t33) { break 1; }
do {
do {
do {
$l5 = (int)(($l3 === 0));
$t34 = ($l5 === 0);
if ($t34) { break 1; }
$t35 = __loadI64($l0 + 32);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$l8 = ($l0 + 24) & 0xFFFFFFFF;
F1752::run($l8, 1);
do {
$t37 = __loadI64($l0 + 32);
$l4 = $t37;
$t38 = ($l4 === 0);
if ($t38) { break 1; }
$t39 = __loadI32($l0 + 24);
$l5 = $t39;
do {
$t40 = __loadI64($l0 + 40);
$t41 = ($t40 !== 0);
if ($t41) { break 1; }
__storeI64($l2 + 72, 0);
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 72, $l5);
F1284::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$t42 = __loadI32($l2 + 72);
$l5 = $t42;
__storeI32($l8, $l5);
$t43 = __loadI64($l2 + 80);
__storeI64($l8 + 8, $t43);
$t44 = __loadI64($l2 + 88);
__storeI64($l8 + 16, $t44);
} while (false);
$t45 = __loadI32($l5);
$t46 = ($t45 === 0);
if ($t46) { break 4; }
$l6 = 0;
$t47 = __loadI64($l5 + 8);
$t48 = ($t47 === 0);
if ($t48) { break 4; }
break 3;
} while (false);
F41::run(1724760322, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 24) & 0xFFFFFFFF;
$l6 = __add64($l3, -1);
$l4 = __shru64($l6, 13);
F1752::run($l9, ($l5) ? 0 : (__add64($l4, 1)));
$t49 = $l5;
if ($t49) { break 2; }
$t50 = __loadI64($l0 + 32);
$l7 = $t50;
$t51 = !__ltu64($l4, $l7);
if ($t51) { break 4; }
$l6 = __sub64($l3, ($l6 & -8192));
$t52 = __ltu64($l3, $l6);
if ($t52) { break 5; }
$t53 = __loadI32($l0 + 24);
$l5 = $t53;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t54 = __loadI64($l0 + 40);
$t55 = ($t54 !== 0);
if ($t55) { break 1; }
__storeI64($l2 + 48, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, $l7);
__storeI32($l2 + 48, $l5);
F1284::run(($l2 + 48) & 0xFFFFFFFF, $l7, $l7, 3449520645);
$t56 = __loadI32($l2 + 48);
$l5 = $t56;
__storeI32($l9, $l5);
$t57 = __loadI64($l2 + 56);
__storeI64($l9 + 8, $t57);
$t58 = __loadI64($l2 + 64);
__storeI64($l9 + 16, $t58);
} while (false);
$l5 = ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t59 = __loadI32($l5);
$t60 = ($t59 === 0);
if ($t60) { break 2; }
$t61 = __loadI64($l5 + 8);
$t62 = !__ltu64($l6, $t61);
if ($t62) { break 2; }
} while (false);
__storeI64($l5 + 8, $l6);
} while (false);
__storeI64($l0 + 224, $l3);
} while (false);
$t63 = __loadI64($l1 + 16);
$l3 = $t63;
$t64 = __loadI64($l0 + 232);
$t65 = !__ltu64($l3, $t64);
if ($t65) { break 7; }
$l5 = (int)(($l3 === 0));
$t66 = ($l5 === 0);
if ($t66) { break 4; }
$t67 = __loadI64($l0 + 56);
$t68 = ($t67 === 0);
if ($t68) { break 4; }
$l8 = ($l0 + 48) & 0xFFFFFFFF;
F1753::run($l8, 1);
$t69 = __loadI64($l0 + 56);
$l4 = $t69;
$t70 = ($l4 === 0);
if ($t70) { break 3; }
$t71 = __loadI32($l0 + 48);
$l5 = $t71;
do {
$t72 = __loadI64($l0 + 64);
$t73 = ($t72 !== 0);
if ($t73) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l4);
__storeI32($l2 + 24, $l5);
F1304::run(($l2 + 24) & 0xFFFFFFFF, $l4, $l4, 3449520645);
$t74 = __loadI32($l2 + 24);
$l5 = $t74;
__storeI32($l8, $l5);
$t75 = __loadI64($l2 + 32);
__storeI64($l8 + 8, $t75);
$t76 = __loadI64($l2 + 40);
__storeI64($l8 + 16, $t76);
} while (false);
$t77 = __loadI32($l5);
$t78 = ($t77 === 0);
if ($t78) { break 6; }
$l6 = 0;
$t79 = __loadI64($l5 + 8);
$t80 = ($t79 === 0);
if ($t80) { break 6; }
break 5;
} while (false);
F41::run(1724760322, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1724760322, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1724760322, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 48) & 0xFFFFFFFF;
$l6 = __add64($l3, -1);
$l4 = __shru64($l6, 11);
F1753::run($l9, ($l5) ? 0 : (__add64($l4, 1)));
$t81 = $l5;
if ($t81) { break 2; }
$t82 = __loadI64($l0 + 56);
$l7 = $t82;
$t83 = !__ltu64($l4, $l7);
if ($t83) { break 4; }
$l6 = __sub64($l3, ($l6 & -2048));
$t84 = __ltu64($l3, $l6);
if ($t84) { break 5; }
$t85 = __loadI32($l0 + 48);
$l5 = $t85;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t86 = __loadI64($l0 + 64);
$t87 = ($t86 !== 0);
if ($t87) { break 1; }
__storeI64($l2, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, $l7);
__storeI32($l2, $l5);
F1304::run($l2, $l7, $l7, 3449520645);
$t88 = __loadI32($l2);
$l5 = $t88;
__storeI32($l9, $l5);
$t89 = __loadI64($l2 + 8);
__storeI64($l9 + 8, $t89);
$t90 = __loadI64($l2 + 16);
__storeI64($l9 + 16, $t90);
} while (false);
$l5 = ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t91 = __loadI32($l5);
$t92 = ($t91 === 0);
if ($t92) { break 2; }
$t93 = __loadI64($l5 + 8);
$t94 = !__ltu64($l6, $t93);
if ($t94) { break 2; }
} while (false);
__storeI64($l5 + 8, $l6);
} while (false);
__storeI64($l0 + 232, $l3);
} while (false);
do {
$t95 = __loadI64($l1 + 24);
$l3 = $t95;
$t96 = __loadI64($l0 + 80);
$t97 = !__ltu64($l3, $t96);
if ($t97) { break 1; }
$t98 = __loadI32($l0 + 72);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$t100 = __loadI64($l0 + 80);
$t101 = !__ltu64($l3, $t100);
if ($t101) { break 1; }
__storeI64($l0 + 80, $l3);
} while (false);
do {
$t102 = __loadI64($l1 + 32);
$l3 = $t102;
$t103 = __loadI64($l0 + 104);
$t104 = !__ltu64($l3, $t103);
if ($t104) { break 1; }
$t105 = __loadI32($l0 + 96);
$t106 = ($t105 === 0);
if ($t106) { break 1; }
$t107 = __loadI64($l0 + 104);
$t108 = !__ltu64($l3, $t107);
if ($t108) { break 1; }
__storeI64($l0 + 104, $l3);
} while (false);
do {
$t109 = __loadI64($l1 + 40);
$l3 = $t109;
$t110 = __loadI64($l0 + 128);
$t111 = !__ltu64($l3, $t110);
if ($t111) { break 1; }
$t112 = __loadI32($l0 + 120);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI64($l0 + 128);
$t115 = !__ltu64($l3, $t114);
if ($t115) { break 1; }
__storeI64($l0 + 128, $l3);
} while (false);
do {
$t116 = __loadI64($l1 + 48);
$l3 = $t116;
$t117 = __loadI64($l0 + 152);
$t118 = !__ltu64($l3, $t117);
if ($t118) { break 1; }
$t119 = __loadI32($l0 + 144);
$t120 = ($t119 === 0);
if ($t120) { break 1; }
$t121 = __loadI64($l0 + 152);
$t122 = !__ltu64($l3, $t121);
if ($t122) { break 1; }
__storeI64($l0 + 152, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1724760322, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1724760322, 205);
throw new \RuntimeException('wasm trap: unreachable');
}
}
