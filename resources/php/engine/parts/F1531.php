<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1531 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = $l3 & 1;
if ($t1) { break 1; }
$t2 = F721::run($l2, 1, 1695933443);
$l5 = ($t2 & 0xFFFFFFFF);
break 2;
} while (false);
$t3 = F720::run($l2, 1, 1695933443);
$l5 = ($t3 & 0xFFFFFFFF);
$l6 = ($l2 & 0xFFFFFFFF);
$t4 = ($l6 === 0);
if ($t4) { break 1; }
__fill($__bloodpdfEngineM, $l5, 1, $l6);
} while (false);
$l7 = $l3 & 1;
$t5 = F721::run($l2, 1, 1695933443);
$l8 = $t5;
$l9 = ($l8 & 0xFFFFFFFF);
$t6 = F721::run($l2, 1, 1695933443);
$l10 = $t6;
$l11 = ($l10 & 0xFFFFFFFF);
$l12 = 0;
$l13 = $l2;
$l14 = $l1;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l13 === 0);
if ($t7) { break 2; }
$t8 = __loadI32($l14);
$t9 = F1529::run($t8);
$l15 = $t9 & 255;
__storeI328((($l9 + $l6) & 0xFFFFFFFF), $l15);
__storeI328((($l11 + $l6) & 0xFFFFFFFF), $l15);
$l12 = (((int)(($l15 === 10))) | ((int)(((($l15 + 4294967284) & 0xFFFFFFFF) < 9)))) | $l12;
$l13 = __add64($l13, -1);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t10 = $l12 & 1;
if ($t10) { break 2; }
$l6 = 0;
$l13 = 0;
F138::run(($l4 + 176) & 0xFFFFFFFF, 0, 0, 0, 4, $l2, 0, 1695933443);
$t11 = __loadI32($l4 + 176);
$l14 = $t11;
$t12 = __loadI64($l4 + 192);
$l16 = $t12;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l2 === $l13);
if ($t13) { break 2; }
do {
$t14 = __ltu64($l13, $l16);
if ($t14) { break 1; }
F68::run(($l4 + 160) & 0xFFFFFFFF, $l14, $l13, $l16, 4, 1695933443);
$t15 = __loadI32($l4 + 160);
$l14 = $t15;
$t16 = __loadI64($l4 + 168);
$l16 = $t16;
} while (false);
__storeI32((($l14 + $l6) & 0xFFFFFFFF), $l15);
$l13 = __add64($l13, 1);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = ($l3 & 1) ? 2 : 1;
F1819::run($l1, $l2, $l9, $l2, $l14, $l2, $l7, $l6, $l6, $l11, $l2, $l5, $l2);
$t17 = ($l16 === 0);
if ($t17) { break 4; }
$l13 = $l14;
break 3;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
F68::run(($l4 + 144) & 0xFFFFFFFF, 0, 0, 0, 4, 1695933443);
$t18 = __loadI64($l4 + 152);
$l17 = $t18;
$t19 = __loadI32($l4 + 144);
$l18 = $t19;
__storeI32($l18, $l3 & 1);
$l3 = ($l2 & 0xFFFFFFFF);
$t20 = F720::run($l2, 4, 1695933443);
$l19 = $t20;
$l20 = ($l19 & 0xFFFFFFFF);
$l6 = $l20;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI32($l6, $l3);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$t21 = ($l13 !== 0);
if ($t21) { continue 1; }
break;
}
$t22 = F721::run($l2, 1, 1695933443);
$l21 = $t22;
$l22 = ($l21 & 0xFFFFFFFF);
$l23 = 0;
$l24 = 0;
$l16 = 1;
$l25 = 0;
$l26 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t23 = ($l13 === $l2);
if ($t23) { break 1; }
$l29 = __add64($l16, -1);
$t24 = !__ltu64($l16, $l29);
if ($t24) { break 2; }
F38::run(847966721, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t25 = ($l25 === 0);
if ($t25) { break 1; }
F70::run($l23);
} while (false);
do {
$t26 = ($l17 === 0);
if ($t26) { break 1; }
F70::run($l18);
} while (false);
$l26 = 0;
F138::run(($l4 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l2, 0, 1695933443);
$t27 = __loadI32($l4 + 72);
$l18 = $t27;
$t28 = __loadI64($l4 + 88);
$l30 = $t28;
$l13 = 0;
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
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l13 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l2 === $l13);
if ($t29) { break 2; }
do {
$t30 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$l15 = $t30;
$t31 = ($l15 > 16);
if ($t31) { break 1; }
$t32 = ((((1 << ($l15 & 31)) & 0xFFFFFFFF) & 128000) === 0);
if ($t32) { break 1; }
$l13 = __add64($l13, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t33 = __ltu64($l26, $l30);
if ($t33) { break 1; }
$t34 = ($l26 === -1);
if ($t34) { break 4; }
F68::run(($l4 + 56) & 0xFFFFFFFF, $l18, $l26, $l30, 4, 1695933443);
$t35 = __loadI32($l4 + 56);
$l18 = $t35;
$t36 = __loadI64($l4 + 64);
$l30 = $t36;
} while (false);
$l13 = __add64($l13, 1);
__storeI32((($l18 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$l26 = __add64($l26, 1);
continue 2;
} while (false);
break;
}
$t37 = F720::run($l2, 4, 1695933443);
$l31 = $t37;
$l28 = ($l31 & 0xFFFFFFFF);
$l6 = $l28;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI32($l6, $l3);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$t38 = ($l13 !== 0);
if ($t38) { continue 1; }
break;
}
$l23 = 0;
$l16 = 0;
$l17 = 0;
$l32 = 0;
$l27 = 0;
$l33 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = !__ltu64($l16, $l26);
if ($t39) { break 2; }
$l34 = ($l16 & 0xFFFFFFFF);
$l15 = ($l18 + (($l34 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t40 = __loadI32($l15);
$l6 = $t40;
$t41 = ($l6 >= $l3);
if ($t41) { break 4; }
$l14 = ($l17 & 0xFFFFFFFF);
$t42 = __loadI328U((($l5 + $l6) & 0xFFFFFFFF));
$l12 = $t42 & 255;
$l13 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t43 = ($l26 !== $l13);
if ($t43) { break 1; }
$l13 = $l26;
break 3;
} while (false);
$t44 = __loadI32($l15);
$l6 = $t44;
$t45 = ($l6 >= $l3);
if ($t45) { break 7; }
$t46 = __loadI328U((($l5 + $l6) & 0xFFFFFFFF));
$t47 = ($t46 !== $l12);
if ($t47) { break 2; }
do {
$t48 = !__ltu64($l16, $l13);
if ($t48) { break 1; }
$t49 = __loadI328U((($l22 + $l6) & 0xFFFFFFFF));
$t50 = $t49;
if ($t50) { break 3; }
} while (false);
$l6 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l28 + $l6) & 0xFFFFFFFF), $l14);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t51 = __loadI32((($l20 + $l6) & 0xFFFFFFFF));
$t52 = ($t51 >= $l3);
if ($t52) { continue 1; }
break;
}
} while (false);
do {
$t53 = __ltu64($l17, $l33);
if ($t53) { break 1; }
$t54 = ($l17 === -1);
if ($t54) { break 7; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l27, $l17, $l33, 4, 1695933443);
$t55 = __loadI32($l4 + 24);
$l27 = $t55;
$t56 = __loadI64($l4 + 32);
$l33 = $t56;
} while (false);
$l6 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l27 + $l6) & 0xFFFFFFFF), $l34);
$l15 = ($l13 & 0xFFFFFFFF);
do {
$t57 = __ltu64($l17, $l32);
if ($t57) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l23, $l17, $l32, 4, 1695933443);
$t58 = __loadI32($l4 + 8);
$l23 = $t58;
$t59 = __loadI64($l4 + 16);
$l32 = $t59;
} while (false);
$l17 = __add64($l17, 1);
__storeI32((($l23 + $l6) & 0xFFFFFFFF), $l15);
$l16 = $l13;
continue 1;
}
} while (false);
__storeI64($l4 + 216, $l2);
__storeI64($l4 + 208, $l2);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, $l5);
F663::run(($l4 + 200) & 0xFFFFFFFF);
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l16 = $l35;
$t60 = ($l16 === $l17);
if ($t60) { break 1; }
$l15 = ((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l36 = ($l27 + $l15) & 0xFFFFFFFF;
$t61 = __loadI32($l36);
$l6 = $t61;
$t62 = __ltu64($l6, $l26);
if ($t62) { break 2; }
F41::run(847966721, 666);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t63 = __loadI64($l4 + 216);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$t65 = __loadI6432U($l4 + 200);
F70::run($t65);
} while (false);
F70::run($l31 & 4294967295);
do {
$t66 = ($l32 === 0);
if ($t66) { break 1; }
F70::run($l23);
} while (false);
do {
$t67 = ($l33 === 0);
if ($t67) { break 1; }
F70::run($l27);
} while (false);
do {
$t68 = ($l30 === 0);
if ($t68) { break 1; }
F70::run($l18);
} while (false);
F70::run($l21 & 4294967295);
$l13 = $l19 & 4294967295;
break 23;
} while (false);
$t69 = __loadI32((($l18 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l37 = $t69;
$l38 = $l37;
$t70 = !__ltu64($l38, $l2);
if ($t70) { break 6; }
$l35 = __add64($l16, 1);
$t71 = __loadI328U((($l22 + $l37) & 0xFFFFFFFF));
$t72 = $t71;
if ($t72) { continue 1; }
$t73 = __loadI32((($l23 + $l15) & 0xFFFFFFFF));
$t74 = ($t73 === 0);
if ($t74) { break 7; }
$l12 = 0;
$l13 = 0;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t75 = !__ltu64($l16, $l17);
if ($t75) { break 9; }
$l6 = ((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t76 = __loadI32((($l27 + $l6) & 0xFFFFFFFF));
$l15 = $t76;
$l24 = $l15;
$l16 = __sub64($l26, $l24);
$l39 = (__ltu64($l26, $l16)) ? 0 : $l16;
$l34 = ($l23 + $l6) & 0xFFFFFFFF;
$t77 = __loadI32($l34);
$l6 = $t77;
$l25 = ((($l15 > $l6)) ? $l15 : $l6);
$l16 = __sub64($l25, $l24);
$l24 = __sub64((__add64($l13, $l25)), $l24);
$l6 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = ($l18 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l16 === 0);
if ($t78) { break 2; }
$t79 = ($l39 === 0);
if ($t79) { break 12; }
$t80 = __loadI32($l15);
$l14 = $t80;
do {
$t81 = __ltu64($l13, $l29);
if ($t81) { break 1; }
$t82 = ($l13 === -1);
if ($t82) { break 14; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l12, $l13, $l29, 4, 1695933443);
$t83 = __loadI32($l4 + 40);
$l12 = $t83;
$t84 = __loadI64($l4 + 48);
$l29 = $t84;
} while (false);
__storeI32((($l12 + $l6) & 0xFFFFFFFF), $l14);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l16 = __add64($l16, -1);
$l39 = __add64($l39, -1);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t85 = __loadI6432U($l34);
$l13 = $t85;
$l39 = __add64($l13, -1);
$t86 = __ltu64($l13, $l39);
if ($t86) { break 12; }
$t87 = !__ltu64($l39, $l26);
if ($t87) { break 13; }
$l14 = ($l18 + (((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t88 = __loadI32($l14);
$l6 = $t88;
$t89 = ($l6 >= $l3);
if ($t89) { break 14; }
do {
$t90 = __loadI32((($l20 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t90;
$t91 = ($l15 >= $l3);
if ($t91) { break 1; }
$l13 = $l24;
$t92 = __loadI6432U((($l28 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t92;
$t93 = __ltu64($l16, $l17);
if ($t93) { continue 2; }
} while (false);
break;
}
$t94 = __loadI64($l4 + 208);
$l13 = $t94;
$t95 = !__ltu64($l38, $l13);
if ($t95) { break 14; }
$t96 = __loadI32($l4 + 200);
$l40 = $t96;
$t97 = __loadI328U((($l40 + $l37) & 0xFFFFFFFF));
$l34 = $t97;
$l37 = $l7;
do {
$t98 = __loadI32($l36);
$l15 = $t98;
$t99 = ($l15 === 0);
if ($t99) { break 1; }
$l16 = __add64($l15, -1);
$t100 = !__ltu64($l16, $l26);
if ($t100) { break 16; }
$t101 = __loadI32((($l18 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t101;
$t102 = !__ltu64($l15, $l13);
if ($t102) { break 17; }
$t103 = __loadI328U((($l40 + $l15) & 0xFFFFFFFF));
$l37 = $t103;
} while (false);
$l15 = $l7;
do {
$t104 = __loadI328U((($l9 + $l6) & 0xFFFFFFFF));
$t105 = (((($t104 + 4294967279) & 0xFFFFFFFF) & 255) < 3);
if ($t105) { break 1; }
$l15 = $l7;
$t106 = !__ltu64((__add64($l39, 1)), $l26);
if ($t106) { break 1; }
$t107 = __loadI32((($l14 + 4) & 0xFFFFFFFF));
$l6 = $t107;
$t108 = !__ltu64($l6, $l13);
if ($t108) { break 18; }
$t109 = __loadI328U((($l40 + $l6) & 0xFFFFFFFF));
$l15 = $t109;
} while (false);
$l14 = $l37 & 255;
$l6 = $l34 & 255;
$l15 = $l15 & 255;
F1819::run($l1, $l2, $l9, $l2, (($l24 === 0)) ? 437376 : $l12, $l24, $l34, ((((($l14 > $l6)) ? $l14 : $l6) & 1) + 1) & 0xFFFFFFFF, ((((($l15 > $l6)) ? $l15 : $l6) & 1) + 1) & 0xFFFFFFFF, $l11, $l2, $l5, $l2);
$t110 = ($l29 === 0);
if ($t110) { continue 1; }
F70::run($l12);
continue 1;
}
} while (false);
F44::run(847966721, 552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 577);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(847966721, 643);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 674);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(847966721, 702);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 709);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 717);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 747);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = __add64($l13, 1);
$t111 = __loadI32((($l18 + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t111;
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
do {
do {
do {
do {
do {
do {
$l14 = ($l13 & 0xFFFFFFFF);
$t112 = __loadI328U((($l9 + $l14) & 0xFFFFFFFF));
$l6 = $t112;
$t113 = ($l6 > 16);
if ($t113) { break 1; }
$t114 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 110592;
if ($t114) { break 2; }
} while (false);
$l34 = ($l15 >> (8 & 31)) & 3;
$t115 = (((($l6 + 4294967279) & 0xFFFFFFFF) & 255) >= 3);
if ($t115) { break 2; }
__storeI328((($l5 + $l14) & 0xFFFFFFFF), $l15);
do {
$t116 = ($l34 === 0);
if ($t116) { break 1; }
__storeI328((($l11 + $l14) & 0xFFFFFFFF), $l34);
} while (false);
$t117 = ($l6 + 4294967278) & 0xFFFFFFFF;
if ($t117 === 0) { break 14; } elseif ($t117 === 1) { break 3; } else { break 4; }
} while (false);
__storeI328((($l5 + $l14) & 0xFFFFFFFF), $l15);
do {
do {
$t118 = ($l6 + 4294967283) & 0xFFFFFFFF;
if ($t118 === 0) { break 2; } elseif ($t118 === 1) { break 1; } elseif ($t118 === 2) { break 1; } elseif ($t118 === 3) { break 2; } else { break 1; }
} while (false);
$l15 = (($l15 & 255) + 2) & 0xFFFFFFFF;
$t119 = (($l15 & 255) === $l15);
if ($t119) { break 21; }
F38::run(847966721, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = (($l15 & 255) + 1) & 0xFFFFFFFF;
$t120 = (($l15 & 255) !== $l15);
if ($t120) { break 7; }
$l15 = $l15 | 1;
break 21;
} while (false);
$t121 = ($l6 + 4294967276) & 0xFFFFFFFF;
if ($t121 === 0) { break 3; } elseif ($t121 === 1) { break 5; } else { break 4; }
} while (false);
$t122 = F1801::run(($l1 + (((($l39 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l2, $l39), 1);
$t123 = (($t122 & 255) === 1);
if ($t123) { break 11; }
} while (false);
$l6 = (($l15 & 255) + 2) & 0xFFFFFFFF;
$t124 = (($l6 & 255) !== $l6);
if ($t124) { break 5; }
$l6 = $l6 & 510;
break 11;
} while (false);
do {
do {
$t125 = ($l12 === 0);
if ($t125) { break 1; }
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
$t126 = $l27;
if ($t126) { break 1; }
$l27 = 0;
break 2;
} while (false);
$l6 = ((($l18 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t127 = !__ltu64($l16, 2);
if ($t127) { break 1; }
$l16 = 1;
break 3;
} while (false);
$l16 = __add64($l16, -1);
$t128 = __loadI328U($l6 + 1);
$l15 = $t128;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t129 = (($l15 & 4) === 0);
if ($t129) { continue 1; }
break;
}
} while (false);
$l27 = ($l27 + 4294967295) & 0xFFFFFFFF;
$l28 = 0;
do {
$t130 = (((int)(($l24 === 0))) === 0);
if ($t130) { break 1; }
$l24 = 0;
break 2;
} while (false);
$l24 = __add64($l26, -1);
$t131 = __ltu64($l26, $l24);
if ($t131) { break 7; }
$t132 = __loadI32((($l23 + (((($l24 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t132;
$t133 = ($l6 >= $l3);
if ($t133) { break 8; }
__storeI32((($l20 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
__storeI328((($l22 + $l14) & 0xFFFFFFFF), 1);
$l26 = $l24;
} while (false);
$l12 = 0;
} while (false);
$l13 = __add64($l16, -1);
$t134 = __ltu64($l16, $l13);
if ($t134) { break 7; }
$t135 = __loadI32((($l18 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t135;
__storeI328((($l5 + $l14) & 0xFFFFFFFF), $l6);
$l13 = $l39;
$l6 = ($l6 >> (8 & 31)) & 3;
$t136 = ($l6 === 0);
if ($t136) { continue 21; }
__storeI328((($l11 + $l14) & 0xFFFFFFFF), $l6);
break 11;
} while (false);
$t137 = ($l6 === 14);
if ($t137) { break 7; }
__storeI328((($l5 + $l14) & 0xFFFFFFFF), $l15);
$l13 = $l39;
$t138 = ($l6 === 10);
if ($t138) { continue 20; }
$l13 = $l39;
$t139 = ($l34 === 0);
if ($t139) { continue 20; }
__storeI328((($l11 + $l14) & 0xFFFFFFFF), $l34);
break 10;
} while (false);
__storeI328((($l5 + $l14) & 0xFFFFFFFF), $l7);
$l24 = ($l23) ? ((($l26 === 0)) ? $l24 : 0) : $l24;
$l16 = 1;
$l26 = ($l23) ? 0 : $l26;
$l13 = $l39;
continue 21;
} while (false);
F38::run(847966721, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(847966721, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328((($l5 + $l14) & 0xFFFFFFFF), $l15);
$l13 = $l39;
$t140 = $l12;
if ($t140) { continue 13; }
do {
$t141 = ($l28 === 0);
if ($t141) { break 1; }
$l28 = ($l28 + 4294967295) & 0xFFFFFFFF;
break 13;
} while (false);
$l16 = ($l15 & 1024) ? $l16 : ((__ltu64(1, $l16)) ? ((__ltu64($l29, $l16)) ? $l29 : $l16) : $l16);
break 10;
} while (false);
$l6 = (($l15 & 255) + 1) & 0xFFFFFFFF;
$t142 = (($l6 & 255) !== $l6);
if ($t142) { break 4; }
$l6 = $l6 | 1;
} while (false);
do {
$l6 = $l6 & 255;
$t143 = ($l6 > 125);
if ($t143) { break 1; }
$t144 = $l12;
if ($t144) { break 1; }
$t145 = ($l28 === 0);
if ($t145) { break 3; }
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t146 = ($l12 === 0);
if ($t146) { break 4; }
} while (false);
$l13 = $l39;
continue 10;
} while (false);
$l27 = ($l27 + 1) & 0xFFFFFFFF;
$t147 = ($l27 === 0);
if ($t147) { break 3; }
$l6 = $l6 | 1024;
do {
$t148 = __ltu64($l16, $l17);
if ($t148) { break 1; }
F68::run(($l4 + 112) & 0xFFFFFFFF, $l18, $l16, $l17, 4, 1695933443);
$t149 = __loadI32($l4 + 112);
$l18 = $t149;
$t150 = __loadI64($l4 + 120);
$l17 = $t150;
} while (false);
__storeI32((($l18 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
do {
$t151 = __ltu64($l26, $l25);
if ($t151) { break 1; }
F68::run(($l4 + 96) & 0xFFFFFFFF, $l23, $l26, $l25, 4, 1695933443);
$t152 = __loadI32($l4 + 96);
$l23 = $t152;
$t153 = __loadI64($l4 + 104);
$l25 = $t153;
} while (false);
$l16 = __add64($l16, 1);
__storeI32((($l23 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l24 = __add64($l26, 1);
$l26 = $l24;
break 6;
} while (false);
F38::run(847966721, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(847966721, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l15 & 510;
} while (false);
do {
do {
$l15 = $l15 & 255;
$t154 = ($l15 > 125);
if ($t154) { break 1; }
$t155 = ($l12 === 0);
if ($t155) { break 2; }
} while (false);
$l13 = $l39;
$t156 = $l12;
if ($t156) { continue 5; }
break 3;
} while (false);
$t157 = $l28;
if ($t157) { break 2; }
$l6 = ((($l6 === 15)) ? 256 : ((($l6 === 16)) ? 512 : 0)) | $l15;
do {
$t158 = __ltu64($l16, $l17);
if ($t158) { break 1; }
F68::run(($l4 + 128) & 0xFFFFFFFF, $l18, $l16, $l17, 4, 1695933443);
$t159 = __loadI32($l4 + 128);
$l18 = $t159;
$t160 = __loadI64($l4 + 136);
$l17 = $t160;
} while (false);
__storeI32((($l18 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$l16 = __add64($l16, 1);
} while (false);
$l13 = $l39;
continue 4;
} while (false);
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$t161 = $l28;
if ($t161) { break 1; }
F38::run(847966721, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l39;
$l12 = 0;
continue 1;
}
break;
}
break;
}
} while (false);
F70::run($l13);
} while (false);
F70::run($l10 & 4294967295);
$l14 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l26 = __add64($l2, 1);
$l29 = 0;
$l16 = -1;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t162 = ($l39 === $l26);
if ($t162) { break 1; }
do {
$t163 = ($l39 === $l2);
if ($t163) { break 1; }
$t164 = __loadI328U((($l9 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t165 = (((($t164 + 4294967275) & 0xFFFFFFFF) & 255) > 1);
if ($t165) { break 3; }
} while (false);
do {
$t166 = !__ltu64($l39, $l2);
if ($t166) { break 1; }
__storeI328((($l5 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
} while (false);
$l13 = $l29;
$l6 = $l14;
$l15 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t167 = ($l13 === 0);
if ($t167) { break 3; }
$t168 = __loadI328U($l6);
$t169 = (((($t168 + 4294967286) & 0xFFFFFFFF) & 255) > 10);
if ($t169) { break 3; }
do {
$t170 = !__ltu64($l16, $l2);
if ($t170) { break 1; }
__storeI328($l15, $l7);
$l13 = __add64($l13, 1);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(847966721, 901);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l8 & 4294967295);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
break 3;
} while (false);
$l39 = __add64($l39, 1);
$l29 = __add64($l29, -1);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
