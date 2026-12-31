<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1477 {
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
$l5 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI64($l1 + 16);
$l6 = $t0;
$t1 = __loadI64($l1 + 8);
$l7 = $t1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = $l2 & 255;
if ($t2) { break 1; }
$l8 = (__shru64($l6, 56)) & 31;
break 2;
} while (false);
$l8 = (__shru64($l6, 56)) & 31;
$l9 = (($l6 < -6917529027641081856)) ? $l8 : $l7;
$t3 = ($l9 !== 0);
if ($t3) { break 2; }
} while (false);
do {
$l2 = (int)(($l6 < -6917529027641081856));
$l7 = ($l2) ? $l8 : $l7;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l1);
$l10 = ($l2) ? $l1 : $t5;
$l2 = ((((($l7 & 0xFFFFFFFF)) + $l10) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l6 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l6 === 0);
if ($t6) { break 2; }
$t7 = __loadI328S($l2);
$l3 = $t7;
$t8 = (__s32($l3) < __s32(0));
if ($t8) { break 2; }
do {
$t9 = F1724::run($l3);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
__storeI328($l4, 1);
$t11 = __loadI64($l1);
__storeI64($l5 + 120, $t11);
$t12 = __loadI64($l1 + 8);
__storeI64($l5 + 128, $t12);
$t13 = __loadI64($l1 + 16);
$l6 = $t13;
__storeI64($l5 + 136, $l6);
do {
do {
$t14 = ($l6 > 0);
if ($t14) { break 1; }
$t15 = ($l6 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F179::run(($l5 + 120) & 0xFFFFFFFF);
$t16 = __loadI64($l5 + 136);
$l6 = $t16;
} while (false);
$t17 = __loadI64($l5 + 128);
$l7 = $t17;
$t18 = __loadI32($l5 + 124);
$l2 = $t18;
$t19 = __loadI32($l5 + 120);
$l4 = $t19;
break 8;
} while (false);
$l6 = __add64($l6, -1);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t20 = F1725::run($l3);
$t21 = $t20 & 1;
if ($t21) { continue 1; }
break;
}
__storeI328($l4, 0);
$t22 = __loadI64($l1);
__storeI64($l5 + 96, $t22);
$t23 = __loadI64($l1 + 8);
__storeI64($l5 + 104, $t23);
$t24 = __loadI64($l1 + 16);
$l6 = $t24;
__storeI64($l5 + 112, $l6);
do {
do {
$t25 = ($l6 > 0);
if ($t25) { break 1; }
$t26 = ($l6 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run(($l5 + 96) & 0xFFFFFFFF);
$t27 = __loadI64($l5 + 112);
$l6 = $t27;
} while (false);
$t28 = __loadI64($l5 + 104);
$l7 = $t28;
$t29 = __loadI32($l5 + 100);
$l2 = $t29;
$t30 = __loadI32($l5 + 96);
$l4 = $t30;
break 6;
} while (false);
$t31 = __loadI328S($l10);
$t32 = (__s32($t31) < __s32(4294967232));
if ($t32) { break 3; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l7);
__storeI32($l5 + 248, $l10);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = F112::run(($l5 + 248) & 0xFFFFFFFF);
$l2 = $t33;
$t34 = ($l2 === 1114112);
if ($t34) { break 2; }
$l3 = 1;
do {
$t35 = F1724::run($l2);
$t36 = $t35 & 1;
if ($t36) { break 1; }
$l3 = 0;
$t37 = F1725::run($l2);
$t38 = $t37 & 1;
if ($t38) { continue 2; }
} while (false);
__storeI328($l4, $l3);
continue 1;
}
} while (false);
$t39 = __loadI64($l1 + 16);
$l6 = $t39;
__storeI64($l5 + 88, $l6);
$t40 = __loadI64($l1 + 8);
__storeI64($l5 + 80, $t40);
$t41 = __loadI64($l1);
__storeI64($l5 + 72, $t41);
do {
do {
$t42 = ($l6 > 0);
if ($t42) { break 1; }
$t43 = ($l6 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F179::run(($l5 + 72) & 0xFFFFFFFF);
$t44 = __loadI64($l5 + 88);
$l6 = $t44;
} while (false);
$t45 = __loadI64($l5 + 80);
$l7 = $t45;
$t46 = __loadI32($l5 + 76);
$l2 = $t46;
$t47 = __loadI32($l5 + 72);
$l4 = $t47;
break 4;
} while (false);
F59::run(($l5 + 48) & 0xFFFFFFFF, $l3);
$t48 = __loadI64($l5 + 64);
$l11 = $t48;
__storeI64($l5 + 336, $l11);
$t49 = __loadI64($l5 + 56);
__storeI64($l5 + 328, $t49);
$t50 = __loadI64($l5 + 48);
__storeI64($l5 + 320, $t50);
F60::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 320) & 0xFFFFFFFF);
$t51 = __loadI64($l5 + 40);
$l7 = $t51;
$t52 = __loadI64($l5 + 32);
$l8 = $t52;
$t53 = __loadI32($l5 + 28);
$l10 = $t53;
$t54 = __loadI32($l5 + 24);
$l3 = $t54;
do {
$t55 = ($l11 < 1);
if ($t55) { break 1; }
F61::run(($l5 + 320) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 348, $l10);
__storeI32($l5 + 344, $l3);
__storeI64($l5 + 360, $l7);
__storeI64($l5 + 352, $l8);
do {
do {
$l11 = __shru64($l7, 56);
$t56 = __ltu64(1, ((($l7 < -6917529027641081856)) ? ($l11 & 30) : $l8));
if ($t56) { break 1; }
$l10 = 0;
$t57 = ($l7 < 1);
if ($t57) { break 2; }
F61::run(($l5 + 344) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l5 + 312, 0);
__storeI64($l5 + 304, 2);
__storeI32($l5 + 300, 0);
__storeI32($l5 + 296, 266018);
$t58 = F165::run(($l5 + 344) & 0xFFFFFFFF, ($l5 + 296) & 0xFFFFFFFF);
$l10 = $t58;
__storeI64($l5 + 288, 0);
__storeI64($l5 + 280, 2);
__storeI32($l5 + 276, 0);
__storeI32($l5 + 272, 262891);
$t59 = F165::run(($l5 + 344) & 0xFFFFFFFF, ($l5 + 272) & 0xFFFFFFFF);
$l12 = $t59;
do {
$t60 = $l10 & 1;
if ($t60) { break 1; }
$t61 = $l12 & 1;
if ($t61) { break 1; }
$l10 = 0;
$t62 = ($l7 < 1);
if ($t62) { break 2; }
F61::run(($l5 + 344) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l10 = (int)(($l7 < -6917529027641081856));
$t63 = ((($l10) ? ($l11 & 31) : $l8) !== 2);
if ($t63) { break 1; }
$l10 = 1;
$t64 = ($l7 < 1);
if ($t64) { break 2; }
F61::run(($l5 + 344) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t65 = __loadI328U((((($l10) ? (($l5 + 344) & 0xFFFFFFFF) : $l3) + 2) & 0xFFFFFFFF));
$l3 = $t65;
$t66 = ($l3 !== 45);
if ($t66) { break 1; }
$l10 = 1;
$t67 = ($l7 < 1);
if ($t67) { break 2; }
F61::run(($l5 + 344) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t68 = ($l7 < 1);
if ($t68) { break 1; }
F61::run(($l5 + 344) & 0xFFFFFFFF);
} while (false);
$l10 = (int)(($l3 === 95));
} while (false);
F520::run(($l5 + 216) & 0xFFFFFFFF, $l9);
$t69 = __loadI32($l1);
$l1 = (($l6 < -6917529027641081856)) ? $l1 : $t69;
$t70 = __loadI328S($l1);
$l3 = $t70;
do {
do {
do {
$t71 = (($l2 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t71 === 0) { break 1; } elseif ($t71 === 1) { break 2; } elseif ($t71 === 2) { break 3; } else { break 1; }
} while (false);
$t72 = (__s32($l3) < __s32(4294967232));
if ($t72) { break 8; }
__storeI64($l5 + 208, 0);
__storeI64($l5 + 200, $l9);
__storeI32($l5 + 192, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t73 = F112::run(($l5 + 192) & 0xFFFFFFFF);
$l2 = $t73;
$t74 = ($l2 === 1114112);
if ($t74) { break 5; }
F1726::run(($l5 + 216) & 0xFFFFFFFF, $l2, $l10);
$l3 = 1;
do {
$t75 = F1724::run($l2);
$t76 = $t75 & 1;
if ($t76) { break 1; }
$l3 = 0;
$t77 = F1725::run($l2);
$t78 = $t77 & 1;
if ($t78) { continue 2; }
} while (false);
__storeI328($l4, $l3);
continue 1;
}
} while (false);
$t79 = (__s32($l3) < __s32(4294967232));
if ($t79) { break 6; }
__storeI64($l5 + 184, 0);
__storeI64($l5 + 176, $l9);
__storeI32($l5 + 168, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = F112::run(($l5 + 168) & 0xFFFFFFFF);
$l2 = $t80;
$t81 = ($l2 === 1114112);
if ($t81) { break 4; }
$l3 = 305;
do {
$t82 = $l10 & ((int)(($l2 === 73)));
if ($t82) { break 1; }
do {
do {
$t83 = ((($l2 + 4294967231) & 0xFFFFFFFF) < 26);
if ($t83) { break 1; }
do {
$t84 = ($l2 === 215);
if ($t84) { break 1; }
$t85 = ((($l2 + 4294967104) & 0xFFFFFFFF) < 31);
if ($t85) { break 2; }
} while (false);
$t86 = ((($l2 + 4294966256) & 0xFFFFFFFF) < 32);
if ($t86) { break 1; }
$t87 = ((((int)(($l2 !== 930))) & ((int)(((($l2 + 4294966383) & 0xFFFFFFFF) < 27)))) === 0);
if ($t87) { break 2; }
} while (false);
$l3 = ($l2 + 32) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t88 = ((($l2 + 4294966392) & 0xFFFFFFFF) < 3);
if ($t88) { break 1; }
do {
$t89 = (($l2 & 2097150) !== 910);
if ($t89) { break 1; }
$l3 = ($l2 + 63) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t90 = (($l2 & 2097136) !== 1024);
if ($t90) { break 1; }
$l3 = $l2 | 80;
break 3;
} while (false);
$l3 = 105;
do {
$t91 = ($l2 === 304);
if ($t91) { break 1; }
$l3 = $l2;
$t92 = ($l2 > 65535);
if ($t92) { break 1; }
$l3 = 384186;
$l6 = -2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, 2);
$t93 = !__ltu64(17, $l6);
if ($t93) { break 1; }
$l3 = $l2;
break 3;
} while (false);
$t94 = __loadI3216U($l3);
$l1 = $t94;
$l12 = ($l3 + 4) & 0xFFFFFFFF;
$l3 = $l12;
$t95 = ($l1 !== ($l2 & 65535));
if ($t95) { continue 1; }
break;
}
$t96 = __loadI3216U((($l12 + 4294967290) & 0xFFFFFFFF));
$l3 = $t96;
} while (false);
$t97 = ($l2 < 128);
if ($t97) { break 2; }
$t98 = ($l3 !== $l2);
if ($t98) { break 2; }
do {
$t99 = F1727::run($l2, 0);
$l3 = $t99;
$t100 = ($l3 > 1114111);
if ($t100) { break 1; }
$t101 = ((($l3 + 4294909952) & 0xFFFFFFFF) < 4294965248);
if ($t101) { break 3; }
} while (false);
F45::run(929531700, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l2 + 37) & 0xFFFFFFFF;
} while (false);
F1299::run(($l5 + 216) & 0xFFFFFFFF, $l3);
$l3 = 1;
do {
$t102 = F1724::run($l2);
$t103 = $t102 & 1;
if ($t103) { break 1; }
$l3 = 0;
$t104 = F1725::run($l2);
$t105 = $t104 & 1;
if ($t105) { continue 2; }
} while (false);
__storeI328($l4, $l3);
continue 1;
}
} while (false);
$t106 = (__s32($l3) < __s32(4294967232));
if ($t106) { break 4; }
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, $l9);
__storeI32($l5 + 144, $l1);
$t107 = __loadI328U($l4);
$l3 = $t107;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t108 = F112::run(($l5 + 144) & 0xFFFFFFFF);
$l2 = $t108;
$t109 = ($l2 === 1114112);
if ($t109) { break 3; }
do {
$t110 = F1724::run($l2);
$t111 = (($t110 & 1) === 0);
if ($t111) { break 1; }
F1299::run(($l5 + 216) & 0xFFFFFFFF, $l2);
$l3 = 1;
__storeI328($l4, 1);
continue 2;
} while (false);
do {
$t112 = (($l3 & 1) === 0);
if ($t112) { break 1; }
do {
$t113 = F1725::run($l2);
$t114 = (($t113 & 1) === 0);
if ($t114) { break 1; }
F1299::run(($l5 + 216) & 0xFFFFFFFF, $l2);
$l3 = 1;
continue 3;
} while (false);
do {
do {
$t115 = ($l2 !== 223);
if ($t115) { break 1; }
F88::run(($l5 + 216) & 0xFFFFFFFF, 83);
F88::run(($l5 + 216) & 0xFFFFFFFF, 115);
break 2;
} while (false);
F1726::run(($l5 + 216) & 0xFFFFFFFF, $l2, $l10);
} while (false);
$l3 = 0;
__storeI328($l4, 0);
continue 2;
} while (false);
F1299::run(($l5 + 216) & 0xFFFFFFFF, $l2);
$l3 = 0;
continue 1;
}
} while (false);
F46::run(198566636, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F567::run($l5, ($l5 + 216) & 0xFFFFFFFF);
$t116 = __loadI64($l5 + 16);
$l6 = $t116;
$t117 = __loadI64($l5 + 8);
$l7 = $t117;
$t118 = __loadI32($l5 + 4);
$l2 = $t118;
$t119 = __loadI32($l5);
$l4 = $t119;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l7);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l5 + 368) & 0xFFFFFFFF;
return;
} while (false);
F46::run(198566636, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(198566636, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(198566636, 106);
throw new \RuntimeException('wasm trap: unreachable');
}
}
