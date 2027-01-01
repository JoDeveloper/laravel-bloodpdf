<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1058 {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
$t0 = __loadI64($l1 + 5088);
$t1 = __loadI32($l2 + 88);
$l6 = $t1;
$t2 = !__ltu64($l6, $t0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 4376);
$t4 = __loadI32($l2 + 84);
$l7 = $t4;
$t5 = !__ltu64($l7, $t3);
if ($t5) { break 2; }
$l8 = ($l1 + 4952) & 0xFFFFFFFF;
$l9 = ($l1 + 4112) & 0xFFFFFFFF;
$t6 = __loadI32($l1 + 5080);
$l10 = ($t6 + (__mul32($l6, 96))) & 0xFFFFFFFF;
$t7 = __loadF64($l10 + 64);
$l11 = $t7;
$t8 = __loadF64($l10 + 48);
$l12 = $t8;
$t9 = __loadF64($l10 + 80);
$l13 = $t9;
$t10 = __loadF64($l10 + 32);
$l14 = $t10;
$t11 = __loadI32($l1 + 4368);
$l10 = ($t11 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
do {
do {
$l15 = $l4 ^ 1;
$t12 = $l15 & 1;
if ($t12) { break 1; }
$t13 = __loadI32($l1 + 5424);
$l16 = $t13;
$t14 = __loadI64($l1 + 5432);
$l17 = $t14;
$l18 = 0;
break 2;
} while (false);
$t15 = __loadI32($l1 + 5424);
$l16 = $t15;
$t16 = __loadI64($l1 + 5432);
$l17 = $t16;
$t17 = F618::run($l2, $l9, (($l17 === 0)) ? 1298624 : $l16, $l17);
$l18 = $t17;
} while (false);
$l14 = $l11 + $l14;
$l19 = (($l17 === 0)) ? 1298624 : $l16;
$t18 = F408::run($l2, $l9, $l8, $l19, $l17);
$l20 = $t18;
$t19 = __loadI328U($l10 + 3085);
$l16 = $t19;
F413::run(($l5 + 80) & 0xFFFFFFFF, $l2, $l8, $l19, $l17);
$t20 = __loadF64($l2);
$l21 = $t20;
$t21 = __loadF64($l5 + 96);
$l22 = $t21;
$t22 = __loadF64($l5 + 80);
$l23 = $t22;
do {
$l4 = $l4 & 1;
$t23 = $l4;
if ($t23) { break 1; }
do {
$t24 = __loadI328U($l10 + 3082);
$l8 = $t24;
$t25 = F419::run($l8);
$t26 = (($t25 & 1) === 0);
if ($t26) { break 1; }
F571::run($l1, $l8);
} while (false);
$t27 = (((int)(($l14 > (0.0)))) === 0);
if ($t27) { break 1; }
$t28 = F417::run($l1);
$t29 = (((int)(($l14 > $t28))) === 0);
if ($t29) { break 1; }
$t30 = __loadI328U($l1 + 6038);
$t31 = $t30 & 1;
if ($t31) { break 1; }
F420::run($l1);
} while (false);
$t32 = __loadI32($l1 + 5992);
$l8 = $t32;
$t33 = __loadF64($l1 + 5928);
$l24 = $t33;
$t34 = F411::run($l1);
F412::run($l1, $l2, $l8, $l24 + $t34);
do {
do {
$t35 = ($l4 === 0);
if ($t35) { break 1; }
$t36 = __loadF64($l1 + 5968);
$l25 = $t36;
$t37 = __loadF64($l1 + 5960);
$l26 = $t37;
$t38 = __loadI32($l1 + 6000);
$l27 = $t38;
$l28 = 0;
break 2;
} while (false);
do {
do {
do {
$t39 = __loadI328U($l10 + 3036);
$t40 = $t39;
if ($t40) { break 1; }
$t41 = F170::run($l10);
$t42 = $t41 & 1;
if ($t42) { break 1; }
$t43 = __loadI328U($l10 + 3046);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = __loadI328U($l10 + 3047);
$t46 = ($t45 !== 1);
if ($t46) { break 2; }
} while (false);
$l4 = ($l1 + 5968) & 0xFFFFFFFF;
$l19 = ($l1 + 5960) & 0xFFFFFFFF;
$l29 = ($l1 + 6000) & 0xFFFFFFFF;
$t47 = __loadF64($l1 + 5968);
$l25 = $t47;
$t48 = __loadF64($l1 + 5960);
$l26 = $t48;
$t49 = __loadI32($l1 + 6000);
$l27 = $t49;
break 2;
} while (false);
$t50 = __loadF64($l1 + 5968);
$l25 = $t50;
$t51 = __loadF64($l1 + 5960);
$l26 = $t51;
$t52 = __loadI32($l1 + 6000);
$l27 = $t52;
$l28 = 0;
$t53 = __loadI328U($l10 + 3048);
$t54 = ($t53 !== 1);
if ($t54) { break 2; }
$l4 = ($l1 + 5968) & 0xFFFFFFFF;
$l19 = ($l1 + 5960) & 0xFFFFFFFF;
$l29 = ($l1 + 6000) & 0xFFFFFFFF;
} while (false);
__storeI32($l29, $l8);
__storeF64($l19, $l11 + $l24);
$t55 = __loadF64($l2 + 8);
__storeF64($l4, $l11 + $t55);
$l28 = 1;
} while (false);
$t56 = __loadI64($l1 + 5456);
$t57 = !__ltu64($l8, $t56);
if ($t57) { break 3; }
$t58 = __loadI32($l1 + 5448);
$t59 = __loadI64((((($t58 + (__mul32($l8, 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l30 = $t59;
do {
do {
$l4 = $l18 | $l20;
$t60 = (($l4 & 1) === 0);
if ($t60) { break 1; }
F602::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l8);
break 2;
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
} while (false);
$t61 = __loadI32($l1 + 6016);
$l20 = $t61;
$t62 = __loadF64($l1 + 5944);
$l11 = $t62;
$t63 = __loadF64($l1 + 5936);
$l31 = $t63;
$l19 = 0;
do {
$t64 = __loadI328U($l1 + 6043);
$t65 = ((($l4 & $t64) & 1) === 0);
if ($t65) { break 1; }
$t66 = $l20;
if ($t66) { break 1; }
$t67 = __loadI32($l1 + 5424);
$t68 = __loadI64($l1 + 5432);
$l17 = $t68;
$t69 = F619::run($l2, $l9, (($l17 === 0)) ? 1298624 : $t67, $l17);
$l19 = $t69 ^ 1;
} while (false);
do {
$l32 = $l4 & ($l19 ^ 1);
$t70 = (($l32 & 1) === 0);
if ($t70) { break 1; }
$l9 = ($l20 + 1) & 0xFFFFFFFF;
$t71 = ($l9 === 0);
if ($t71) { break 5; }
__storeI32($l1 + 6016, $l9);
} while (false);
$l33 = 0.0;
do {
$t72 = __loadI32($l2 + 92);
$l9 = $t72;
$t73 = ($l9 === 4294967295);
if ($t73) { break 1; }
$t74 = __loadI64($l1 + 5432);
$t75 = !__ltu64($l9, $t74);
if ($t75) { break 1; }
$t76 = __loadI32($l1 + 5424);
$t77 = __loadF64((((($t76 + (__mul32($l9, 696))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF));
$l33 = $t77;
} while (false);
$l12 = $l13 + $l12;
$l18 = $l18 & 1;
$t78 = __loadI328U((($l10 + 1464) & 0xFFFFFFFF));
$l20 = (int)(($t78 === 0));
$t79 = __loadI328U($l2 + 103);
$l29 = $t79;
$t80 = __loadI328U($l2 + 102);
$l34 = $t80;
do {
$t81 = (($l19 & 1) === 0);
if ($t81) { break 1; }
$l10 = 0;
$l35 = 0;
do {
$t82 = __loadI64($l5 + 64);
$l17 = $t82;
$t83 = ($l17 === 0);
if ($t83) { break 1; }
F78::run(($l5 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l17, 0, 3297096485);
$t84 = __loadI32($l5 + 8);
$l10 = $t84;
$t85 = __loadI64($l5 + 24);
$l35 = $t85;
} while (false);
__storeI64($l5 + 48, $l35);
__storeI64($l5 + 40, 0);
__storeI32($l5 + 36, 0);
__storeI32($l5 + 32, $l10);
$t86 = __loadI32($l5 + 56);
$l10 = $t86;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l17 === 0);
if ($t87) { break 2; }
$t88 = __loadI64($l10);
$l35 = $t88;
$t89 = F74::run(($l5 + 32) & 0xFFFFFFFF, 8, 3297096485);
__storeI64($t89, $l35);
$l17 = __add64($l17, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t90 = F283::run(($l1 + 5784) & 0xFFFFFFFF, 240, 3297096485);
$l10 = $t90;
__storeI64($l10 + 32, 0);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 48, 0);
__storeI328($l10 + 103, $l29);
__storeI328($l10 + 102, $l34);
__storeI3216($l10 + 100, 0);
__storeI32($l10 + 96, 0);
__storeI32($l10 + 92, $l9);
__storeI32($l10 + 88, $l6);
__storeI32($l10 + 84, $l7);
__storeI32($l10 + 80, 0);
__storeI64($l10 + 72, -4167731427214848790);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, -4167731427214848790);
$t91 = __loadI64($l2 + 24);
__storeI64($l10 + 24, $t91);
$t92 = __loadI64($l2 + 16);
__storeI64($l10 + 16, $t92);
$t93 = __loadI64($l2 + 8);
__storeI64($l10 + 8, $t93);
$t94 = __loadI64($l2);
__storeI64($l10, $t94);
__storeF64($l10 + 160, $l3);
__storeI32($l10 + 224, $l8);
__storeF64($l10 + 168, $l24);
__storeI64($l10 + 176, $l30);
$t95 = __loadI64($l5 + 104);
__storeI64($l10 + 128, $t95);
$t96 = __loadI64($l5 + 96);
__storeI64($l10 + 120, $t96);
$t97 = __loadI64($l5 + 88);
__storeI64($l10 + 112, $t97);
$t98 = __loadI64($l5 + 80);
__storeI64($l10 + 104, $t98);
$t99 = __loadI64($l5 + 32);
__storeI64($l10 + 136, $t99);
$t100 = __loadI64($l5 + 40);
__storeI64($l10 + 144, $t100);
$t101 = __loadI64($l5 + 48);
__storeI64($l10 + 152, $t101);
__storeI328($l10 + 233, $l16);
__storeI328($l10 + 232, $l18);
__storeF64($l10 + 192, $l12);
__storeF64($l10 + 184, $l14);
__storeF64($l10 + 200, $l33);
__storeI328($l10 + 234, $l20);
__storeF64($l10 + 208, $l31);
__storeF64($l10 + 216, $l11);
__storeI32($l10 + 228, 0);
$t102 = __loadI64($l1 + 5792);
__storeI64($l1 + 5792, __add64($t102, 1));
} while (false);
do {
$t103 = (($l16 & 1) === 0);
if ($t103) { break 1; }
__storeF64($l1 + 5944, $l12 + $l11);
__storeF64($l1 + 5936, $l14 + $l31);
} while (false);
do {
$t104 = ((($l4 | $l15) & 1) === 0);
if ($t104) { break 1; }
$t105 = __loadF64($l1 + 5928);
__storeF64($l1 + 5928, $l14 + $t105);
$t106 = (((int)(($l14 > (0.0)))) === 0);
if ($t106) { break 1; }
__storeI328($l1 + 6038, 0);
} while (false);
do {
$t107 = __loadI3216U($l2 + 100);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F620::run($l1, $l2, $l3, $l24, $l14);
} while (false);
__storeI64($l0 + 128, 0);
__storeI64($l0 + 136, 0);
__storeI64($l0 + 144, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeF64($l0 + 168, $l22);
__storeF64($l0 + 152, $l3);
__storeI328($l0 + 103, $l29);
__storeI328($l0 + 102, $l34);
__storeI3216($l0 + 100, 0);
__storeI32($l0 + 96, 0);
__storeI32($l0 + 92, $l9);
__storeI32($l0 + 88, $l6);
__storeI32($l0 + 84, $l7);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, -4167731427214848790);
$t109 = __loadI64($l2);
__storeI64($l0, $t109);
$t110 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t110);
$t111 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t111);
$t112 = __loadI64($l2 + 24);
__storeI64($l0 + 24, $t112);
$l3 = $l23 - $l21;
__storeF64($l0 + 160, $l3);
$t113 = __loadI328U($l1 + 6036);
__storeI328($l0 + 256, (($l4 | $l16) | ($l15 & $t113)) & 1);
__storeI64($l0 + 184, $l30);
__storeF64($l0 + 176, $l24);
__storeI32($l0 + 248, $l8);
__storeI328($l0 + 258, $l16);
__storeI328($l0 + 257, $l18);
__storeF64($l0 + 200, $l12);
__storeF64($l0 + 192, $l14);
__storeI328($l0 + 259, $l20);
__storeF64($l0 + 208, $l33);
__storeI328($l0 + 263, $l28);
__storeI328($l0 + 262, $l32 & 1);
__storeI328($l0 + 261, $l19 & 1);
__storeF64($l0 + 224, $l11);
__storeF64($l0 + 216, $l31);
__storeI328($l0 + 260, $l4 & 1);
$t114 = __loadI64($l5 + 72);
__storeI64($l0 + 120, $t114);
$t115 = __loadI64($l5 + 64);
__storeI64($l0 + 112, $t115);
$t116 = __loadI64($l5 + 56);
__storeI64($l0 + 104, $t116);
__storeF64($l0 + 232, $l26);
__storeI32($l0 + 252, $l27);
__storeF64($l0 + 240, $l25);
__storeF64($l0 + 264, $l3);
__storeF64($l0 + 272, $l22);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1648548242, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1648548242, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1648548242, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1648548242, 230);
throw new \RuntimeException('wasm trap: unreachable');
}
}
