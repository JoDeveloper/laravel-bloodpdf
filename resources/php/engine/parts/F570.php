<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F570 {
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
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l3 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l0 + 208);
$l4 = $t0;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = (__shru64($l4, 56)) & 31;
$t1 = __loadI64($l0 + 200);
$l7 = $t1;
do {
$t2 = __loadI64($l1 + 208);
$l8 = $t2;
$t3 = __loadI64($l1 + 200);
$l9 = (int)(($l8 < -6917529027641081856));
$l8 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t3;
$t4 = ($l8 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 192);
$l10 = ($l9) ? (($l1 + 192) & 0xFFFFFFFF) : $t5;
$t6 = __loadI32($l0 + 192);
$l9 = $t6;
do {
$t7 = __ltu64($l4, $l7);
if ($t7) { break 1; }
$t8 = __ltu64((__sub64($l4, $l7)), $l8);
if ($t8) { break 1; }
$t9 = ($l4 < 1);
if ($t9) { break 1; }
$t10 = ($l9 === 0);
if ($t10) { break 1; }
do {
$l11 = ($l8 & 0xFFFFFFFF);
$t11 = ($l11 === 0);
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l10, $l11);
} while (false);
__storeI64($l0 + 200, __add64($l8, $l7));
break 2;
} while (false);
__storeI64($l3 + 440, $l4);
__storeI64($l3 + 432, $l7);
__storeI32($l3 + 424, $l9);
$t12 = __loadI32($l0 + 196);
__storeI32($l3 + 428, $t12);
F265::run(($l3 + 152) & 0xFFFFFFFF, (($l3 + 424) & 0xFFFFFFFF), $l10, $l8, 1002006313);
$t13 = __loadI32($l3 + 152);
$l9 = $t13;
$t14 = __loadI32($l3 + 156);
$l10 = $t14;
$t15 = __loadI64($l3 + 160);
$l4 = $t15;
$t16 = __loadI64($l3 + 168);
__storeI64($l0 + 208, $t16);
__storeI64($l0 + 200, $l4);
__storeI32($l0 + 196, $l10);
__storeI32($l0 + 192, $l9);
} while (false);
$l7 = ($l5) ? $l6 : $l7;
$l12 = 0;
$l13 = 0;
do {
$t17 = __loadI64($l1 + 224);
$l14 = $t17;
$t18 = ($l14 === 0);
if ($t18) { break 1; }
F138::run(($l3 + 128) & 0xFFFFFFFF, 0, 0, 0, 4, $l14, 0, 1002006313);
$t19 = __loadI32($l3 + 128);
$l12 = $t19;
$t20 = __loadI64($l3 + 144);
$l13 = $t20;
} while (false);
$l15 = ($l7 & 0xFFFFFFFF);
$t21 = __loadI32($l0 + 216);
$l16 = $t21;
$t22 = __loadI64($l0 + 232);
$l17 = $t22;
$t23 = __loadI64($l0 + 224);
$l18 = $t23;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l6 === $l14);
if ($t24) { break 2; }
$l19 = __add64($l6, 1);
$l20 = ($l6 & 0xFFFFFFFF);
$l10 = 0;
$l7 = $l18;
$l5 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l7 === 0);
if ($t25) { break 2; }
do {
do {
$t26 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l4 = $t26;
$t27 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l4 < -6917529027641081856));
$l8 = ($l11) ? ((__shru64($l4, 56)) & 31) : $t27;
$t28 = __loadI32($l1 + 216);
$l9 = ($t28 + (__mul32($l20, 24))) & 0xFFFFFFFF;
$t29 = __loadI64($l9 + 16);
$l4 = $t29;
$t30 = __loadI64($l9 + 8);
$l21 = (int)(($l4 < -6917529027641081856));
$t31 = ($l8 !== (($l21) ? ((__shru64($l4, 56)) & 31) : $t30));
if ($t31) { break 1; }
$t32 = ($l8 === 0);
if ($t32) { break 2; }
$t33 = __loadI32($l5);
$t34 = __loadI32($l9);
$t35 = F20::run(($l11) ? $l5 : $t33, ($l21) ? $l9 : $t34, ($l8 & 0xFFFFFFFF));
$t36 = ($t35 === 0);
if ($t36) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t37 = __ltu64($l6, $l13);
if ($t37) { break 1; }
F68::run(($l3 + 112) & 0xFFFFFFFF, $l12, $l6, $l13, 4, 1002006313);
$t38 = __loadI32($l3 + 112);
$l12 = $t38;
$t39 = __loadI64($l3 + 120);
$l13 = $t39;
} while (false);
__storeI32((($l12 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l6 = $l19;
continue 2;
} while (false);
do {
$t40 = __ltu64($l6, $l13);
if ($t40) { break 1; }
F68::run(($l3 + 96) & 0xFFFFFFFF, $l12, $l6, $l13, 4, 1002006313);
$t41 = __loadI32($l3 + 96);
$l12 = $t41;
$t42 = __loadI64($l3 + 104);
$l13 = $t42;
} while (false);
$l9 = ($l18 & 0xFFFFFFFF);
__storeI32((($l12 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$t43 = __loadI32($l1 + 216);
$l5 = ($t43 + (__mul32($l20, 24))) & 0xFFFFFFFF;
$t44 = __loadI64($l5);
__storeI64($l3 + 176, $t44);
$t45 = __loadI64($l5 + 8);
__storeI64($l3 + 184, $t45);
$t46 = __loadI64($l5 + 16);
$l7 = $t46;
__storeI64($l3 + 192, $l7);
do {
do {
$t47 = ($l7 > 0);
if ($t47) { break 1; }
$t48 = ($l7 !== -5764607523034234880);
if ($t48) { break 2; }
} while (false);
F179::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t49 = __ltu64($l18, $l17);
if ($t49) { break 1; }
F68::run(($l3 + 80) & 0xFFFFFFFF, $l16, $l18, $l17, 24, 1002006313);
$t50 = __loadI32($l3 + 80);
$l16 = $t50;
$t51 = __loadI64($l3 + 88);
$l17 = $t51;
__storeI64($l0 + 216, 0);
__storeI64($l0 + 232, $l17);
__storeI32($l0 + 216, $l16);
} while (false);
$l5 = ($l16 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t52 = __loadI64($l3 + 192);
__storeI64($l5 + 16, $t52);
$t53 = __loadI64($l3 + 184);
__storeI64($l5 + 8, $t53);
$t54 = __loadI64($l3 + 176);
__storeI64($l5, $t54);
$l18 = __add64($l18, 1);
__storeI64($l0 + 224, $l18);
$l6 = $l19;
continue 1;
}
} while (false);
$t55 = F581::run($l1);
F565::run(($l3 + 352) & 0xFFFFFFFF, $l1, $t55);
$t56 = __loadI64($l3 + 360);
$l17 = $t56;
$t57 = __loadI32($l3 + 352);
$l21 = $t57;
$l5 = ((((((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l21) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l18 = 0;
$l20 = 0;
$l9 = 4;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l17 === $l7);
if ($t58) { break 2; }
$t59 = __loadI32($l5);
$l10 = $t59;
do {
$t60 = __ltu64($l7, $l18);
if ($t60) { break 1; }
F68::run(($l3 + 64) & 0xFFFFFFFF, $l20, $l7, $l18, 8, 1002006313);
$t61 = __loadI32($l3 + 64);
$l20 = $t61;
$t62 = __loadI64($l3 + 72);
$l18 = $t62;
} while (false);
$l11 = ($l20 + $l9) & 0xFFFFFFFF;
__storeI32($l11, $l2);
__storeI32((($l11 + 4294967292) & 0xFFFFFFFF), $l10);
$l7 = __add64($l7, 1);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t63 = __loadI64($l3 + 368);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
F70::run($l21);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 224) & 0xFFFFFFFF, 0, 128);
$t65 = __loadI64($l0 + 184);
$l19 = $t65;
$t66 = __loadI64($l0 + 176);
$l8 = $t66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t67 = ($l17 === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l1 + 152);
$l7 = __add64($l17, -1);
$l10 = ($l20 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t69 = __loadI32($l10);
$l22 = $t69;
$t70 = __ltu64($l22, $t68);
if ($t70) { break 2; }
F41::run(501003156, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F451::run(($l3 + 224) & 0xFFFFFFFF);
do {
$t71 = ($l18 === 0);
if ($t71) { break 1; }
F70::run($l20);
} while (false);
do {
$t72 = ($l13 === 0);
if ($t72) { break 1; }
F70::run($l12);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 448) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t73 = __loadI32($l1 + 144);
$l5 = ($t73 + (__mul32($l22, 28))) & 0xFFFFFFFF;
$t74 = __loadI32($l5 + 12);
$l9 = $t74;
$l23 = ($l9 + $l15) & 0xFFFFFFFF;
$t75 = ($l23 < $l9);
if ($t75) { break 1; }
$t76 = __loadI32($l10 + 4);
$l24 = $t76;
$t77 = __loadI328U($l5 + 27);
$l25 = $t77;
$t78 = __loadI32($l5 + 16);
$l26 = $t78;
$t79 = __loadI3216U($l5 + 24);
$l27 = $t79;
$t80 = __loadI64($l0 + 152);
$l28 = $t80;
do {
$t81 = __loadI328U($l5 + 26);
$l29 = $t81;
$t82 = (($l29 & 255) !== 1);
if ($t82) { break 1; }
$l16 = __mul32($l9, 12);
$l23 = ($l8 & 0xFFFFFFFF);
$l2 = __mul32($l23, 12);
$l4 = $l26;
$l6 = $l9;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l4 === 0);
if ($t83) { break 2; }
$t84 = __loadI64($l1 + 176);
$t85 = !__ltu64($l6, $t84);
if ($t85) { break 4; }
$t86 = __loadI32($l1 + 168);
$l9 = ((($t86 + $l16) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF;
$t87 = __loadI32((($l9 + 4) & 0xFFFFFFFF));
$l10 = $t87;
$l11 = ($l10 + $l15) & 0xFFFFFFFF;
$t88 = ($l11 < $l10);
if ($t88) { break 5; }
$t89 = __loadI32($l9);
$l10 = $t89;
$t90 = !__ltu64($l10, $l14);
if ($t90) { break 6; }
$t91 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$l21 = $t91;
$t92 = __loadI32((($l12 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t92;
$t93 = __loadI32($l0 + 168);
$l9 = $t93;
do {
$t94 = __ltu64($l8, $l19);
if ($t94) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l9, $l8, $l19, 12, 1002006313);
$t95 = __loadI32($l3 + 48);
$l9 = $t95;
$t96 = __loadI64($l3 + 56);
$l19 = $t96;
__storeI64($l0 + 168, 0);
__storeI64($l0 + 184, $l19);
__storeI32($l0 + 168, $l9);
} while (false);
$l8 = __add64($l8, 1);
__storeI64($l0 + 176, $l8);
$l9 = ((($l9 + $l2) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF;
__storeI32($l9, $l10);
__storeI32((($l9 + 8) & 0xFFFFFFFF), $l21);
__storeI32((($l9 + 4) & 0xFFFFFFFF), $l11);
$l6 = __add64($l6, 1);
$l4 = __add64($l4, -1);
$l5 = ($l5 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t97 = !__ltu64($l27, $l14);
if ($t97) { break 5; }
$l21 = ($l28 & 0xFFFFFFFF);
$l10 = $l25 & 1;
$t98 = __loadI32((($l12 + (($l27 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t98;
$t99 = __loadI32($l0 + 144);
$l9 = $t99;
$l16 = 0;
do {
$t100 = __loadI64($l0 + 160);
$l4 = $t100;
$t101 = __ltu64($l28, $l4);
if ($t101) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l9, $l28, $l4, 28, 1002006313);
$t102 = __loadI32($l3 + 32);
$l9 = $t102;
$t103 = __loadI64($l3 + 40);
$l4 = $t103;
__storeI64($l0 + 144, 0);
__storeI64($l0 + 160, $l4);
__storeI32($l0 + 144, $l9);
$l16 = (int)(($l4 === 0));
} while (false);
$l6 = __add64($l28, 1);
__storeI64($l0 + 152, $l6);
$l5 = ($l9 + (__mul32($l21, 28))) & 0xFFFFFFFF;
__storeI328($l5 + 27, $l10);
__storeI328($l5 + 26, $l29);
__storeI3216($l5 + 24, $l11);
__storeI32($l5 + 20, 0);
__storeI32($l5 + 16, $l26);
__storeI32($l5 + 12, $l23);
__storeI64($l5 + 4, -1);
__storeI32($l5, $l24);
F582::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 224) & 0xFFFFFFFF, $l24);
do {
$t104 = __loadI64($l3 + 16);
$l4 = $t104;
$t105 = (($l4 & 255) !== 1);
if ($t105) { break 1; }
do {
$l4 = __shru64($l4, 32);
$t106 = !__ltu64($l28, $l4);
if ($t106) { break 1; }
F41::run(501003156, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l4 & 0xFFFFFFFF);
do {
$t107 = ($l16 === 0);
if ($t107) { break 1; }
__storeI64($l3 + 376, 0);
__storeI64($l3 + 392, 0);
__storeI64($l3 + 384, $l6);
__storeI32($l3 + 376, $l9);
F583::run(($l3 + 376) & 0xFFFFFFFF, $l6, $l6, 1002006313);
$t108 = __loadI32($l3 + 376);
$l9 = $t108;
__storeI32($l0 + 144, $l9);
$t109 = __loadI64($l3 + 384);
__storeI64($l0 + 152, $t109);
$t110 = __loadI64($l3 + 392);
__storeI64($l0 + 160, $t110);
} while (false);
__storeI32((($l9 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 8, $l21);
break 8;
} while (false);
$t111 = !__ltu64($l28, $l24);
if ($t111) { break 6; }
F41::run(501003156, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(501003156, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(501003156, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(501003156, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(501003156, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(501003156, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t112 = ($l16 === 0);
if ($t112) { break 1; }
__storeI64($l3 + 400, 0);
__storeI64($l3 + 416, 0);
__storeI64($l3 + 408, $l6);
__storeI32($l3 + 400, $l9);
F583::run(($l3 + 400) & 0xFFFFFFFF, $l6, $l6, 1002006313);
$t113 = __loadI32($l3 + 400);
$l9 = $t113;
__storeI32($l0 + 144, $l9);
$t114 = __loadI64($l3 + 408);
__storeI64($l0 + 152, $t114);
$t115 = __loadI64($l3 + 416);
__storeI64($l0 + 160, $t115);
} while (false);
__storeI32((($l9 + (__mul32($l24, 28))) & 0xFFFFFFFF) + 4, $l21);
} while (false);
F584::run(($l3 + 224) & 0xFFFFFFFF, $l24, $l21);
F565::run(($l3 + 200) & 0xFFFFFFFF, $l1, $l22);
$l5 = ((((($l17 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t116 = __loadI32($l3 + 200);
$l16 = $t116;
$t117 = __loadI64($l3 + 208);
$l4 = $t117;
$l9 = ((($l16 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t118 = ($l4 === 0);
if ($t118) { break 2; }
$t119 = __loadI32($l9);
$l10 = $t119;
do {
$t120 = __ltu64($l7, $l18);
if ($t120) { break 1; }
F68::run($l3, $l20, $l7, $l18, 8, 1002006313);
$t121 = __loadI32($l3);
$l20 = $t121;
$t122 = __loadI64($l3 + 8);
$l18 = $t122;
} while (false);
$l11 = ($l20 + $l5) & 0xFFFFFFFF;
__storeI32($l11, $l21);
__storeI32((($l11 + 4294967292) & 0xFFFFFFFF), $l10);
$l4 = __add64($l4, -1);
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l17 = $l7;
$t123 = __loadI64($l3 + 216);
$t124 = ($t123 === 0);
if ($t124) { continue 1; }
F70::run($l16);
$l17 = $l7;
continue 1;
}
}
}
