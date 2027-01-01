<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1105 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l8 = ($__bloodpdfEngineG0 - 5344) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 7824) & 0xFFFFFFFF;
$t0 = __loadI32($l0 + 8032);
$t1 = __loadI64($l0 + 8040);
$l10 = $t1;
$t2 = __loadF64($l0 + 8208);
$t3 = __loadF64($l0 + 8240);
$t4 = __loadI328U($l0 + 8377);
$t5 = __loadI32($l0 + 8360);
$t6 = __loadF64($l0 + 8296);
$t7 = __loadI64($l0 + 8304);
$t8 = __loadI328U($l0 + 8379);
$t9 = __loadI32($l0 + 7984);
$t10 = __loadI64($l0 + 7992);
$l11 = $t10;
F771::run($l0, $l9, (($l10 === 0)) ? 1298368 : $t0, $l10, $t2, $t3, $l2, $t4, $t5, $t6, $t7, $t8, $l1, (($l11 === 0)) ? 1298368 : $t9, $l11, $l5, $l6, $l7);
$l1 = 0;
$l6 = 0;
do {
$t11 = (($l3 & 255) === 0);
if ($t11) { break 1; }
$l6 = 0;
$t12 = __loadI328U($l0);
$t13 = (($t12 & 255) === 0);
if ($t13) { break 1; }
$t14 = __loadI64($l0 + 8320);
$t15 = F1089::run(($l0 + 8) & 0xFFFFFFFF, $t14, $l4);
$l6 = $t15;
} while (false);
$l5 = ($l0 + 8379) & 0xFFFFFFFF;
$l2 = ($l0 + 8304) & 0xFFFFFFFF;
$l3 = ($l0 + 8296) & 0xFFFFFFFF;
$l12 = ($l0 + 8360) & 0xFFFFFFFF;
do {
$t16 = (($l6 & 1) === 0);
if ($t16) { break 1; }
$t17 = __loadI328U($l0 + 6899);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 1; }
$t19 = __loadI32($l0 + 6872);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = __loadI64($l0 + 6832);
$t22 = __loadI6432U($l0 + 6848);
$t23 = ($t21 !== $t22);
if ($t23) { break 1; }
F460::run(($l0 + 5584) & 0xFFFFFFFF, ($l0 + 7928) & 0xFFFFFFFF);
$t24 = __loadI64($l0 + 8288);
F461::run(($l0 + 6304) & 0xFFFFFFFF, $t24);
$l1 = 1;
} while (false);
$t25 = __loadI32($l0 + 8008);
$t26 = __loadI64($l0 + 8016);
$l7 = $t26;
$t27 = __loadF64($l0 + 8208);
$t28 = __loadF64($l0 + 8240);
$t29 = __loadF64($l0 + 8248);
$t30 = __loadI328U($l0 + 8378);
$t31 = __loadF64($l0 + 8272);
F772::run($l0, $l9, (($l7 === 0)) ? 1298368 : $t25, $l7, $t27, $t28, $t29, $t30, $t31, $l12, $l3, $l2, $l5, ($l0 + 8312) & 0xFFFFFFFF);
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
$t32 = __loadI64($l0 + 6336);
$t33 = __loadI32($l0 + 6848);
$l6 = $t33;
$t34 = !__ltu64($l6, $t32);
if ($t34) { break 1; }
$t35 = __loadI328U($l0 + 6892);
$t36 = $t35;
if ($t36) { break 14; }
$t37 = __loadI32($l0 + 6328);
$t38 = __loadF64((((($t37 + (__mul32($l6, 920))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF));
$l13 = $t38;
$t39 = __loadI328U($l0);
$l6 = $t39;
__storeI328($l0, 0);
$t40 = ($l6 === 0);
if ($t40) { break 14; }
$t41 = __loadI64($l0 + 2576);
$l10 = $t41;
$t42 = __loadI64($l0 + 2568);
$l14 = $t42;
$t43 = __loadI32($l0 + 2564);
$l15 = $t43;
$t44 = __loadI32($l0 + 2560);
$l6 = $t44;
__copy($__bloodpdfEngineM, ($l8 + 2792) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2552);
$l16 = ($l0 + 2584) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 2568) & 0xFFFFFFFF, $l16, 224);
do {
$t45 = __loadI64($l0 + 8320);
$l7 = $t45;
$t46 = !__ltu64($l7, $l14);
if ($t46) { break 1; }
$l17 = ($l7 & 0xFFFFFFFF);
$l5 = ($l6 + (__mul32($l17, 584))) & 0xFFFFFFFF;
$t47 = __loadI328U((($l5 + 574) & 0xFFFFFFFF));
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
$t49 = ($l13 <= (0.5));
if ($t49) { break 1; }
$t50 = __loadF64((($l5 + 496) & 0xFFFFFFFF));
$l18 = $t50;
$t51 = ($l18 <= (0.5));
if ($t51) { break 1; }
$t52 = ((\abs(($l13 - $l18))) <= (0.5));
if ($t52) { break 1; }
$l18 = __fdiv($l13, $l18);
$t53 = __loadI64((($l5 + 136) & 0xFFFFFFFF));
$l11 = $t53;
$l2 = __mul32($l17, 584);
$l5 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l11 === $l7);
if ($t54) { break 2; }
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t55 = __loadI64((($l3 + 136) & 0xFFFFFFFF));
$l4 = $t55;
$t56 = !__ltu64($l7, $l4);
if ($t56) { break 5; }
$t57 = __loadI32((($l3 + 128) & 0xFFFFFFFF));
$l9 = $t57;
$t58 = __loadF64((($l9 + $l5) & 0xFFFFFFFF));
$l19 = $t58;
do {
$t59 = ($l10 !== 0);
if ($t59) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
$l15 = 0;
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F905::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$t60 = __loadI64($l8 + 24);
$l10 = $t60;
$t61 = __loadI64($l8 + 16);
$l14 = $t61;
$t62 = __loadI32($l8 + 8);
$l6 = $t62;
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t63 = __loadI64((($l3 + 136) & 0xFFFFFFFF));
$l4 = $t63;
$t64 = __loadI32((($l3 + 128) & 0xFFFFFFFF));
$l9 = $t64;
} while (false);
$t65 = !__ltu64($l7, $l4);
if ($t65) { break 6; }
$l19 = $l18 * $l19;
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$l12 = ($l3 + 144) & 0xFFFFFFFF;
$t66 = __loadI64($l12);
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l4);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F714::run(($l8 + 8) & 0xFFFFFFFF, $l4, $l4, 1759813029);
$t68 = __loadI32($l8 + 8);
$l9 = $t68;
$t69 = __loadI64($l8 + 16);
$l4 = $t69;
$t70 = __loadI64($l8 + 24);
__storeI64($l12, $t70);
__storeI64((($l3 + 136) & 0xFFFFFFFF), $l4);
__storeI32((($l3 + 132) & 0xFFFFFFFF), 0);
__storeI32((($l3 + 128) & 0xFFFFFFFF), $l9);
} while (false);
__storeF64((($l9 + $l5) & 0xFFFFFFFF), $l19);
do {
$t71 = __loadI64((($l3 + 160) & 0xFFFFFFFF));
$l4 = $t71;
$t72 = !__ltu64($l7, $l4);
if ($t72) { break 1; }
$t73 = __loadI32((($l3 + 152) & 0xFFFFFFFF));
$l3 = $t73;
$t74 = __loadF64((($l3 + $l5) & 0xFFFFFFFF));
$l19 = $t74;
do {
$t75 = ($l10 !== 0);
if ($t75) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
$l15 = 0;
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F905::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$t76 = __loadI64($l8 + 24);
$l10 = $t76;
$t77 = __loadI64($l8 + 16);
$l14 = $t77;
$t78 = __loadI32($l8 + 8);
$l6 = $t78;
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t79 = __loadI64((($l3 + 160) & 0xFFFFFFFF));
$l4 = $t79;
$t80 = __loadI32((($l3 + 152) & 0xFFFFFFFF));
$l3 = $t80;
} while (false);
$t81 = !__ltu64($l7, $l4);
if ($t81) { break 8; }
$l19 = $l18 * $l19;
do {
$l9 = ($l6 + $l2) & 0xFFFFFFFF;
$l12 = ($l9 + 168) & 0xFFFFFFFF;
$t82 = __loadI64($l12);
$t83 = ($t82 !== 0);
if ($t83) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l4);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l3);
F714::run(($l8 + 8) & 0xFFFFFFFF, $l4, $l4, 1759813029);
$t84 = __loadI32($l8 + 8);
$l3 = $t84;
$t85 = __loadI64($l8 + 16);
$l4 = $t85;
$t86 = __loadI64($l8 + 24);
__storeI64($l12, $t86);
__storeI64((($l9 + 160) & 0xFFFFFFFF), $l4);
__storeI32((($l9 + 156) & 0xFFFFFFFF), 0);
__storeI32((($l9 + 152) & 0xFFFFFFFF), $l3);
} while (false);
__storeF64((($l3 + $l5) & 0xFFFFFFFF), $l19);
} while (false);
$l7 = __add64($l7, 1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = __mul32($l17, 584);
$l5 = ($l6 + $l12) & 0xFFFFFFFF;
$t87 = __loadF64($l5 + 552);
$l19 = $t87;
$t88 = __loadF64($l5 + 520);
$l20 = $t88;
do {
do {
do {
$t89 = __loadI328U($l5 + 577);
$t90 = $t89;
if ($t90) { break 1; }
$l4 = 0;
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l11, -1);
$l5 = ($l11 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l2 = ((($l5 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l9;
$l11 = $l7;
$t91 = ($l11 === -1);
if ($t91) { break 4; }
do {
$t92 = ($l10 !== 0);
if ($t92) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
$l15 = 0;
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F905::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$t93 = __loadI64($l8 + 24);
$l10 = $t93;
$t94 = __loadI64($l8 + 16);
$l14 = $t94;
$t95 = __loadI32($l8 + 8);
$l6 = $t95;
} while (false);
$l5 = ($l6 + $l12) & 0xFFFFFFFF;
$l21 = ($l5 + 112) & 0xFFFFFFFF;
$t96 = __loadI64($l21);
$l7 = $t96;
$t97 = !__ltu64($l11, $l7);
if ($t97) { break 10; }
$l22 = ($l5 + 104) & 0xFFFFFFFF;
$t98 = __loadI32($l22);
$l9 = $t98;
do {
$l23 = ($l5 + 120) & 0xFFFFFFFF;
$t99 = __loadI64($l23);
$t100 = ($t99 !== 0);
if ($t100) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l7);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F714::run(($l8 + 8) & 0xFFFFFFFF, $l7, $l7, 1759813029);
$t101 = __loadI32($l8 + 8);
$l9 = $t101;
$t102 = __loadI64($l8 + 16);
$l7 = $t102;
$t103 = __loadI64($l8 + 24);
__storeI64($l23, $t103);
__storeI64($l21, $l7);
__storeI32((($l5 + 108) & 0xFFFFFFFF), 0);
__storeI32($l22, $l9);
} while (false);
__storeF64((($l9 + $l2) & 0xFFFFFFFF), $l19);
do {
$t104 = __loadI64((($l5 + 184) & 0xFFFFFFFF));
$t105 = !__ltu64($l11, $t104);
if ($t105) { break 1; }
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l7 = __add64($l11, -1);
$t106 = __loadI32((($l5 + 176) & 0xFFFFFFFF));
$t107 = __loadI328U((($t106 + $l3) & 0xFFFFFFFF));
$t108 = $t107;
if ($t108) { continue 2; }
} while (false);
break;
}
$t109 = __loadI64((($l5 + 136) & 0xFFFFFFFF));
$t110 = !__ltu64($l11, $t109);
if ($t110) { break 10; }
$t111 = __loadI32((($l5 + 128) & 0xFFFFFFFF));
$t112 = __loadF64((($t111 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $l20 + ($l19 + $t112);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l4 & 0xFFFFFFFF);
$l2 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l9;
$l7 = $l4;
$t113 = ($l11 === $l7);
if ($t113) { break 3; }
do {
$t114 = ($l10 !== 0);
if ($t114) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
$l15 = 0;
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F905::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$t115 = __loadI64($l8 + 24);
$l10 = $t115;
$t116 = __loadI64($l8 + 16);
$l14 = $t116;
$t117 = __loadI32($l8 + 8);
$l6 = $t117;
} while (false);
$l5 = ($l6 + $l12) & 0xFFFFFFFF;
$l21 = ($l5 + 112) & 0xFFFFFFFF;
$t118 = __loadI64($l21);
$l4 = $t118;
$t119 = !__ltu64($l7, $l4);
if ($t119) { break 11; }
$l22 = ($l5 + 104) & 0xFFFFFFFF;
$t120 = __loadI32($l22);
$l9 = $t120;
do {
$l23 = ($l5 + 120) & 0xFFFFFFFF;
$t121 = __loadI64($l23);
$t122 = ($t121 !== 0);
if ($t122) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l4);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F714::run(($l8 + 8) & 0xFFFFFFFF, $l4, $l4, 1759813029);
$t123 = __loadI32($l8 + 8);
$l9 = $t123;
$t124 = __loadI64($l8 + 16);
$l4 = $t124;
$t125 = __loadI64($l8 + 24);
__storeI64($l23, $t125);
__storeI64($l21, $l4);
__storeI32((($l5 + 108) & 0xFFFFFFFF), 0);
__storeI32($l22, $l9);
} while (false);
__storeF64((($l9 + $l2) & 0xFFFFFFFF), $l19);
do {
$t126 = __loadI64((($l5 + 184) & 0xFFFFFFFF));
$t127 = !__ltu64($l7, $t126);
if ($t127) { break 1; }
$l4 = __add64($l7, 1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l9 = ($l3 + 1) & 0xFFFFFFFF;
$t128 = __loadI32((($l5 + 176) & 0xFFFFFFFF));
$t129 = __loadI328U((($t128 + $l3) & 0xFFFFFFFF));
$t130 = $t129;
if ($t130) { continue 2; }
} while (false);
break;
}
$l4 = __add64($l7, 1);
$t131 = __loadI64((($l5 + 136) & 0xFFFFFFFF));
$t132 = !__ltu64($l7, $t131);
if ($t132) { break 11; }
$t133 = __loadI32((($l5 + 128) & 0xFFFFFFFF));
$t134 = __loadF64((($t133 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $l20 + ($l19 + $t134);
continue 1;
}
} while (false);
$l3 = __mul32($l17, 584);
$t135 = __loadF64((((($l6 + $l3) & 0xFFFFFFFF) + 536) & 0xFFFFFFFF));
$l19 = $l18 * $t135;
do {
$t136 = ($l10 !== 0);
if ($t136) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
$l15 = 0;
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F905::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$t137 = __loadI64($l8 + 24);
$l10 = $t137;
$t138 = __loadI64($l8 + 16);
$l14 = $t138;
$t139 = __loadI32($l8 + 8);
$l6 = $t139;
} while (false);
$l5 = ($l6 + $l3) & 0xFFFFFFFF;
__storeF64((($l5 + 496) & 0xFFFFFFFF), $l13);
__storeF64((($l5 + 536) & 0xFFFFFFFF), $l19);
$t140 = __loadI64((($l5 + 328) & 0xFFFFFFFF));
$l4 = $t140;
$l5 = 16;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t141 = ($l4 === $l7);
if ($t141) { break 14; }
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$t142 = __loadI64((($l2 + 328) & 0xFFFFFFFF));
$l11 = $t142;
$t143 = !__ltu64($l7, $l11);
if ($t143) { break 11; }
$t144 = __loadI32((($l2 + 320) & 0xFFFFFFFF));
$l9 = $t144;
$t145 = __loadF64((((($l9 + $l5) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF));
$l19 = $t145;
do {
$t146 = ($l10 !== 0);
if ($t146) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l14);
$l15 = 0;
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l6);
F905::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$t147 = __loadI64($l8 + 24);
$l10 = $t147;
$t148 = __loadI64($l8 + 16);
$l14 = $t148;
$t149 = __loadI32($l8 + 8);
$l6 = $t149;
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$t150 = __loadI64((($l2 + 328) & 0xFFFFFFFF));
$l11 = $t150;
$t151 = __loadI32((($l2 + 320) & 0xFFFFFFFF));
$l9 = $t151;
} while (false);
$t152 = !__ltu64($l7, $l11);
if ($t152) { break 12; }
$l19 = $l18 * $l19;
do {
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$l12 = ($l2 + 336) & 0xFFFFFFFF;
$t153 = __loadI64($l12);
$t154 = ($t153 !== 0);
if ($t154) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l11);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F717::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
$t155 = __loadI32($l8 + 8);
$l9 = $t155;
$t156 = __loadI64($l8 + 16);
$l11 = $t156;
$t157 = __loadI64($l8 + 24);
__storeI64($l12, $t157);
__storeI64((($l2 + 328) & 0xFFFFFFFF), $l11);
__storeI32((($l2 + 324) & 0xFFFFFFFF), 0);
__storeI32((($l2 + 320) & 0xFFFFFFFF), $l9);
} while (false);
__storeF64((((($l9 + $l5) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF), $l19);
$l21 = ($l2 + 328) & 0xFFFFFFFF;
$t158 = __loadI64($l21);
$l11 = $t158;
$t159 = !__ltu64($l7, $l11);
if ($t159) { break 13; }
$l22 = ($l2 + 320) & 0xFFFFFFFF;
$t160 = __loadI32($l22);
$l9 = $t160;
$t161 = __loadF64((($l9 + $l5) & 0xFFFFFFFF));
$l19 = $l18 * $t161;
do {
$t162 = __loadI64($l12);
$t163 = ($t162 !== 0);
if ($t163) { break 1; }
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, $l11);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, $l9);
F717::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
$t164 = __loadI32($l8 + 8);
$l9 = $t164;
$t165 = __loadI64($l8 + 16);
$l11 = $t165;
$t166 = __loadI64($l8 + 24);
__storeI64($l12, $t166);
__storeI64($l21, $l11);
__storeI32((($l2 + 324) & 0xFFFFFFFF), 0);
__storeI32($l22, $l9);
} while (false);
__storeF64((($l9 + $l5) & 0xFFFFFFFF), $l19);
$l7 = __add64($l7, 1);
$l5 = ($l5 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 15) & 0xFFFFFFFF, ($l8 + 2792) & 0xFFFFFFFF, 2552);
break 13;
} while (false);
F48::run(1253297486, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(879906514, 289);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t167 = __loadI328U($l0);
$l5 = $t167;
__copy($__bloodpdfEngineM, ($l8 + 15) & 0xFFFFFFFF, ($l8 + 2792) & 0xFFFFFFFF, 2552);
$t168 = ($l5 !== 1);
if ($t168) { break 1; }
F430::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF, 2559);
__storeI64($l0 + 2576, $l10);
__storeI64($l0 + 2568, $l14);
__storeI32($l0 + 2564, $l15);
__storeI32($l0 + 2560, $l6);
__copy($__bloodpdfEngineM, $l16, ($l8 + 2568) & 0xFFFFFFFF, 224);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 5344) & 0xFFFFFFFF;
return $l1;
}
}
