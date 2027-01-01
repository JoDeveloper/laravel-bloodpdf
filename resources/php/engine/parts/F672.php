<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F672 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l0 + 200);
$l4 = $t0;
$t1 = __loadI64($l0 + 208);
$l5 = $t1;
$t2 = __loadI32($l1 + 192);
$t3 = __loadI64($l1 + 208);
$l6 = $t3;
$l7 = (int)(($l6 < -6917529027641081856));
$t4 = __loadI64($l1 + 200);
F472::run(($l0 + 192) & 0xFFFFFFFF, ($l7) ? (($l1 + 192) & 0xFFFFFFFF) : $t2, ($l7) ? ((__shru64($l6, 56)) & 31) : $t4, 1002006313);
$l4 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4;
$l7 = 0;
$l5 = 0;
do {
$t5 = __loadI64($l1 + 224);
$l8 = $t5;
$t6 = ($l8 === 0);
if ($t6) { break 1; }
F78::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 1002006313);
$t7 = __loadI32($l3 + 24);
$l7 = $t7;
$t8 = __loadI64($l3 + 40);
$l5 = $t8;
} while (false);
$l9 = ($l4 & 0xFFFFFFFF);
__storeI64($l3 + 288, $l5);
__storeI64($l3 + 280, 0);
__storeI32($l3 + 276, 0);
__storeI32($l3 + 272, $l7);
$l10 = ($l0 + 216) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t9 = ($l5 === $l8);
if ($t9) { break 1; }
$l11 = __add64($l5, 1);
$l12 = ($l5 & 0xFFFFFFFF);
$t10 = __loadI32($l0 + 216);
$l7 = $t10;
$l13 = 0;
$t11 = __loadI64($l0 + 224);
$l14 = $t11;
$l5 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l5 === 0);
if ($t12) { break 2; }
do {
do {
$t13 = __loadI64((($l7 + 16) & 0xFFFFFFFF));
$l4 = $t13;
$t14 = __loadI64((($l7 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l4 < -6917529027641081856));
$l6 = ($l15) ? ((__shru64($l4, 56)) & 31) : $t14;
$t15 = __loadI32($l1 + 216);
$l16 = ($t15 + (__mul32($l12, 24))) & 0xFFFFFFFF;
$t16 = __loadI64($l16 + 16);
$l4 = $t16;
$t17 = __loadI64($l16 + 8);
$l17 = (int)(($l4 < -6917529027641081856));
$t18 = ($l6 !== (($l17) ? ((__shru64($l4, 56)) & 31) : $t17));
if ($t18) { break 1; }
$t19 = ($l6 === 0);
if ($t19) { break 2; }
$t20 = __loadI32($l7);
$t21 = __loadI32($l16);
$t22 = F21::run(($l15) ? $l7 : $t20, ($l17) ? $l16 : $t21, ($l6 & 0xFFFFFFFF));
$t23 = ($t22 === 0);
if ($t23) { break 2; }
} while (false);
$l5 = __add64($l5, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t24 = F74::run(($l3 + 272) & 0xFFFFFFFF, 4, 1002006313);
__storeI32($t24, $l13);
$l5 = $l11;
continue 5;
} while (false);
$t25 = F74::run(($l3 + 272) & 0xFFFFFFFF, 4, 1002006313);
__storeI6432($t25, $l14);
$t26 = __loadI32($l1 + 216);
$l7 = ($t26 + (__mul32($l12, 24))) & 0xFFFFFFFF;
$t27 = __loadI64($l7 + 16);
$l5 = $t27;
__storeI64($l3 + 64, $l5);
$t28 = __loadI64($l7);
__storeI64($l3 + 48, $t28);
$t29 = __loadI64($l7 + 8);
__storeI64($l3 + 56, $t29);
$t30 = ($l5 > 0);
if ($t30) { break 2; }
$t31 = ($l5 === -5764607523034234880);
if ($t31) { break 2; }
break 3;
} while (false);
__storeI64($l3 + 264, 0);
__storeI64($l3 + 256, 0);
__storeI64($l3 + 248, 0);
$t32 = F316::run($l1);
F680::run(($l3 + 224) & 0xFFFFFFFF, $l1, $t32);
$t33 = __loadI64($l3 + 232);
$l5 = $t33;
$t34 = __loadI32($l3 + 224);
$l15 = $t34;
$l7 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l15) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l5 === 0);
if ($t35) { break 2; }
$t36 = __loadI32($l7);
$l16 = $t36;
$t37 = F74::run(($l3 + 248) & 0xFFFFFFFF, 8, 1002006313);
$l13 = $t37;
__storeI32($l13 + 4, $l2);
__storeI32($l13, $l16);
$l5 = __add64($l5, -1);
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t38 = __loadI64($l3 + 240);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
F85::run($l15);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 96) & 0xFFFFFFFF, 0, 128);
$l10 = ($l0 + 168) & 0xFFFFFFFF;
$l18 = ($l0 + 144) & 0xFFFFFFFF;
$t40 = __loadI32($l3 + 272);
$l2 = $t40;
$t41 = __loadI64($l3 + 280);
$l6 = $t41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t42 = __loadI64($l3 + 256);
$l5 = $t42;
$t43 = ($l5 === 0);
if ($t43) { break 1; }
$l5 = __add64($l5, -1);
__storeI64($l3 + 256, $l5);
$t44 = __loadI64($l1 + 152);
$t45 = __loadI32($l3 + 248);
$l13 = ($t45 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t46 = __loadI32($l13);
$l19 = $t46;
$t47 = __ltu64($l19, $t44);
if ($t47) { break 2; }
F48::run(501003156, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F625::run(($l3 + 96) & 0xFFFFFFFF);
do {
$t48 = __loadI64($l3 + 264);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$t50 = __loadI6432U($l3 + 248);
F85::run($t50);
} while (false);
do {
$t51 = __loadI64($l3 + 288);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
F85::run($l2);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t53 = __loadI32($l1 + 144);
$l7 = ($t53 + (__mul32($l19, 28))) & 0xFFFFFFFF;
$t54 = __loadI32($l7 + 12);
$l16 = $t54;
$l20 = ($l16 + $l9) & 0xFFFFFFFF;
$t55 = ($l20 < $l16);
if ($t55) { break 1; }
$t56 = __loadI32($l13 + 4);
$l21 = $t56;
$t57 = __loadI328U($l7 + 27);
$l22 = $t57;
$t58 = __loadI32($l7 + 16);
$l23 = $t58;
$t59 = __loadI3216U($l7 + 24);
$l24 = $t59;
$t60 = __loadI32($l0 + 152);
$l15 = $t60;
do {
$t61 = __loadI328U($l7 + 26);
$l25 = $t61;
$t62 = (($l25 & 255) !== 1);
if ($t62) { break 1; }
$l7 = __mul32($l16, 12);
$l5 = $l23;
$l4 = $l16;
$t63 = __loadI32($l0 + 176);
$l20 = $t63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l5 === 0);
if ($t64) { break 2; }
$t65 = __loadI64($l1 + 176);
$t66 = !__ltu64($l4, $t65);
if ($t66) { break 4; }
$t67 = __loadI32($l1 + 168);
$l16 = ($t67 + $l7) & 0xFFFFFFFF;
$t68 = __loadI32((($l16 + 4) & 0xFFFFFFFF));
$l13 = $t68;
$l17 = ($l13 + $l9) & 0xFFFFFFFF;
$t69 = ($l17 < $l13);
if ($t69) { break 5; }
$t70 = __loadI32($l16);
$l13 = $t70;
$t71 = !__ltu64($l13, $l6);
if ($t71) { break 6; }
$t72 = __loadI32((($l16 + 8) & 0xFFFFFFFF));
$l12 = $t72;
$t73 = __loadI32((($l2 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t73;
$t74 = F74::run($l10, 12, 1002006313);
$l16 = $t74;
__storeI32($l16 + 8, $l12);
__storeI32($l16 + 4, $l17);
__storeI32($l16, $l13);
$l4 = __add64($l4, 1);
$l5 = __add64($l5, -1);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t75 = !__ltu64($l24, $l6);
if ($t75) { break 5; }
$t76 = __loadI32((($l2 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t76;
$t77 = F74::run($l18, 28, 1002006313);
$l7 = $t77;
__storeI328($l7 + 27, $l22 & 1);
__storeI328($l7 + 26, $l25);
__storeI3216($l7 + 24, $l16);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 16, $l23);
__storeI32($l7 + 12, $l20);
__storeI64($l7 + 4, -1);
__storeI32($l7, $l21);
F548::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, $l21);
$t78 = __loadI64($l0 + 152);
$l5 = $t78;
$t79 = __loadI32($l0 + 144);
$l7 = $t79;
do {
$t80 = __loadI64($l3 + 8);
$l4 = $t80;
$t81 = (($l4 & 255) !== 1);
if ($t81) { break 1; }
do {
$l4 = __shru64($l4, 32);
$t82 = __ltu64($l4, $l5);
if ($t82) { break 1; }
F48::run(501003156, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = ($l4 & 0xFFFFFFFF);
do {
$t83 = __loadI64($l0 + 160);
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
__storeI64($l3 + 312, 0);
__storeI64($l3 + 304, $l5);
__storeI32($l3 + 300, 0);
__storeI32($l3 + 296, $l7);
F681::run(($l3 + 296) & 0xFFFFFFFF, $l5, $l5, 1002006313);
$t85 = __loadI32($l3 + 296);
$l7 = $t85;
$t86 = __loadI64($l3 + 304);
$l5 = $t86;
$t87 = __loadI64($l3 + 312);
__storeI64($l0 + 160, $t87);
__storeI64($l0 + 152, $l5);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l7);
} while (false);
__storeI32((((($l7 + (__mul32($l16, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l15);
break 8;
} while (false);
$t88 = __ltu64($l21, $l5);
if ($t88) { break 6; }
F48::run(501003156, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(501003156, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(501003156, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(501003156, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(501003156, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(501003156, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t89 = __loadI64($l0 + 160);
$t90 = ($t89 !== 0);
if ($t90) { break 1; }
__storeI64($l3 + 312, 0);
__storeI64($l3 + 304, $l5);
__storeI32($l3 + 300, 0);
__storeI32($l3 + 296, $l7);
F681::run(($l3 + 296) & 0xFFFFFFFF, $l5, $l5, 1002006313);
$t91 = __loadI32($l3 + 296);
$l7 = $t91;
$t92 = __loadI64($l3 + 304);
$l5 = $t92;
$t93 = __loadI64($l3 + 312);
__storeI64($l0 + 160, $t93);
__storeI64($l0 + 152, $l5);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l7);
} while (false);
__storeI32((((($l7 + (__mul32($l21, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l15);
} while (false);
F294::run(($l3 + 96) & 0xFFFFFFFF, $l21, $l15);
F680::run(($l3 + 72) & 0xFFFFFFFF, $l1, $l19);
$t94 = __loadI32($l3 + 72);
$l17 = $t94;
$t95 = __loadI64($l3 + 80);
$l5 = $t95;
$l7 = ((($l17 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l5 === 0);
if ($t96) { break 2; }
$t97 = __loadI32($l7);
$l16 = $t97;
$t98 = F74::run(($l3 + 248) & 0xFFFFFFFF, 8, 1002006313);
$l13 = $t98;
__storeI32($l13 + 4, $l15);
__storeI32($l13, $l16);
$l5 = __add64($l5, -1);
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t99 = __loadI64($l3 + 88);
$t100 = ($t99 === 0);
if ($t100) { continue 1; }
F85::run($l17);
continue 1;
}
} while (false);
F73::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$t101 = F74::run($l10, 24, 1002006313);
$l7 = $t101;
$t102 = __loadI64($l3 + 64);
__storeI64($l7 + 16, $t102);
$t103 = __loadI64($l3 + 56);
__storeI64($l7 + 8, $t103);
$t104 = __loadI64($l3 + 48);
__storeI64($l7, $t104);
$l5 = $l11;
continue 1;
}
}
}
