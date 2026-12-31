<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1847 {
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
$l3 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 136) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l3 + 152);
$l4 = $t0;
__storeI64($l3 + 336, $l4);
$t1 = __loadI64($l3 + 144);
$l5 = $t1;
__storeI64($l3 + 328, $l5);
$t2 = __loadI32($l3 + 140);
__storeI32($l3 + 324, $t2);
$t3 = __loadI32($l3 + 136);
$l6 = $t3;
__storeI32($l3 + 320, $l6);
$t4 = __loadI64($l1 + 8);
$l7 = $t4;
do {
do {
do {
do {
do {
$t5 = __loadI64($l1 + 16);
$l8 = $t5;
$t6 = ($l8 < -6917529027641081856);
if ($t6) { break 1; }
$t7 = __ltu64(4096, $l7);
if ($t7) { break 2; }
} while (false);
$t8 = ($l4 < -6917529027641081856);
if ($t8) { break 2; }
$t9 = __ltu64($l5, 4097);
if ($t9) { break 2; }
} while (false);
$l2 = 0;
$l1 = 309776;
$t10 = ($l4 < 1);
if ($t10) { break 2; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l9 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t11 = ($l9 !== 0);
if ($t11) { break 1; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
} while (false);
$t13 = __loadI64($l1 + 16);
$l5 = $t13;
__storeI64($l3 + 176, $l5);
$t14 = __loadI64($l1 + 8);
__storeI64($l3 + 168, $t14);
$t15 = __loadI64($l1);
__storeI64($l3 + 160, $t15);
do {
do {
$t16 = ($l5 > 0);
if ($t16) { break 1; }
$t17 = ($l5 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F179::run(($l3 + 160) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 176);
$l5 = $t18;
} while (false);
$t19 = __loadI64($l3 + 168);
$l10 = $t19;
$t20 = __loadI32($l3 + 164);
$l2 = $t20;
$t21 = __loadI32($l3 + 160);
$l1 = $t21;
break 3;
} while (false);
__storeI64($l3 + 200, 0);
__storeI64($l3 + 192, 1);
__storeI32($l3 + 188, 0);
__storeI32($l3 + 184, 302832);
do {
do {
$t22 = F210::run(($l3 + 320) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
F59::run(($l3 + 112) & 0xFFFFFFFF, $l1);
$t24 = __loadI64($l3 + 128);
$l11 = $t24;
__storeI64($l3 + 456, $l11);
$t25 = __loadI64($l3 + 120);
$l5 = $t25;
__storeI64($l3 + 448, $l5);
$t26 = __loadI32($l3 + 116);
__storeI32($l3 + 444, $t26);
$t27 = __loadI32($l3 + 112);
$l2 = $t27;
__storeI32($l3 + 440, $l2);
do {
do {
do {
do {
do {
$l10 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l5;
$t28 = ($l10 === 0);
if ($t28) { break 1; }
__storeI64($l3 + 432, 0);
__storeI64($l3 + 424, 2);
__storeI32($l3 + 420, 0);
__storeI32($l3 + 416, 300382);
$t29 = F210::run(($l3 + 440) & 0xFFFFFFFF, ($l3 + 416) & 0xFFFFFFFF);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 2; }
} while (false);
$t31 = ($l11 >= 1);
if ($t31) { break 2; }
break 3;
} while (false);
__storeI64($l3 + 408, 0);
__storeI64($l3 + 400, 4);
__storeI32($l3 + 396, 0);
__storeI32($l3 + 392, 302508);
do {
$t32 = F165::run(($l3 + 440) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
__storeI64($l3 + 384, 0);
__storeI64($l3 + 376, 1);
__storeI32($l3 + 372, 0);
__storeI32($l3 + 368, 302356);
$t34 = F76::run(($l3 + 440) & 0xFFFFFFFF, ($l3 + 368) & 0xFFFFFFFF);
$t35 = (($t34 & 1) === 0);
if ($t35) { break 1; }
$t36 = ($l11 >= 1);
if ($t36) { break 2; }
break 3;
} while (false);
$l12 = (($l11 < -6917529027641081856)) ? (($l3 + 440) & 0xFFFFFFFF) : $l2;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l14 & 255;
$l5 = $l13;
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
$t37 = !__ltu64($l5, $l10);
if ($t37) { break 3; }
$t38 = __loadI328U($l2);
$l18 = $t38;
$t39 = ($l17 === 0);
if ($t39) { break 2; }
$l19 = __add64($l5, 1);
do {
$t40 = ($l18 !== 92);
if ($t40) { break 1; }
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l5 = __add64($l5, 2);
$t41 = __ltu64($l19, $l10);
if ($t41) { continue 2; }
} while (false);
break;
}
$l14 = (($l18 === $l17)) ? 0 : $l14;
$l13 = $l19;
continue 9;
} while (false);
$l5 = __add64($l13, 1);
do {
$t42 = ($l18 !== 92);
if ($t42) { break 1; }
$t43 = !__ltu64($l5, $l10);
if ($t43) { break 1; }
$l13 = __add64($l13, 2);
$l14 = 0;
continue 9;
} while (false);
$l14 = $l18;
$l13 = $l5;
do {
do {
do {
do {
do {
$t44 = ($l18 + 4294967262) & 0xFFFFFFFF;
if ($t44 === 0) { continue 13; } elseif ($t44 === 1) { break 4; } elseif ($t44 === 2) { break 4; } elseif ($t44 === 3) { break 4; } elseif ($t44 === 4) { break 4; } elseif ($t44 === 5) { continue 13; } elseif ($t44 === 6) { break 1; } elseif ($t44 === 7) { break 2; } else { break 3; }
} while (false);
$l2 = ($l16 + 1) & 0xFFFFFFFF;
$t45 = (__s32($l2) < __s32($l16));
if ($t45) { break 6; }
$l14 = 0;
$l16 = $l2;
$l13 = $l5;
continue 12;
} while (false);
$t46 = (__s32($l16) < __s32(1));
if ($t46) { break 3; }
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
break 10;
} while (false);
$t47 = ($l18 === 91);
if ($t47) { break 8; }
} while (false);
$t48 = ($l18 !== 93);
if ($t48) { break 1; }
$t49 = (__s32($l15) > __s32(0));
if ($t49) { break 4; }
} while (false);
$l14 = 0;
$l13 = $l5;
$t50 = $l16 | $l15;
if ($t50) { continue 8; }
do {
$t51 = ($l18 > 32);
if ($t51) { break 1; }
$t52 = (((__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1;
if ($t52) { break 6; }
} while (false);
$l2 = ($l18 + 4294967253) & 0xFFFFFFFF;
$t53 = ($l2 > 19);
if ($t53) { break 4; }
$t54 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 524291) === 0);
if ($t54) { break 4; }
break 5;
} while (false);
$t55 = ($l11 < 1);
if ($t55) { break 9; }
break 8;
} while (false);
F38::run(2077090177, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l13 = $l5;
$t56 = ($l18 !== 126);
if ($t56) { continue 4; }
} while (false);
do {
$t57 = ($l11 < 1);
if ($t57) { break 1; }
F61::run(($l3 + 440) & 0xFFFFFFFF);
} while (false);
do {
$t58 = ($l8 < -6917529027641081856);
if ($t58) { break 1; }
$t59 = !__ltu64(4091, $l7);
if ($t59) { break 1; }
$l2 = 0;
$l1 = 309776;
$t60 = ($l4 < 1);
if ($t60) { break 10; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI64($l3 + 312, 0);
__storeI64($l3 + 304, 4);
__storeI32($l3 + 300, 0);
__storeI32($l3 + 296, 302508);
F300::run($l1, ($l3 + 296) & 0xFFFFFFFF);
$t61 = __loadI64($l3 + 304);
$l5 = $t61;
do {
do {
$t62 = __loadI64($l3 + 312);
$l10 = $t62;
$t63 = ($l10 < 1);
if ($t63) { break 1; }
$t64 = !__ltu64($l5, $l10);
if ($t64) { break 1; }
$t65 = __loadI32($l3 + 296);
__storeI328((($t65 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 41);
$l5 = __add64($l5, 1);
break 2;
} while (false);
__storeI64($l3 + 360, $l10);
__storeI64($l3 + 352, $l5);
$t66 = __loadI64($l3 + 296);
__storeI64($l3 + 344, $t66);
F301::run(($l3 + 88) & 0xFFFFFFFF, (($l3 + 344) & 0xFFFFFFFF), 302356, 1, 944102967);
$t67 = __loadI64($l3 + 104);
__storeI64($l3 + 312, $t67);
$t68 = __loadI64($l3 + 88);
__storeI64($l3 + 296, $t68);
$t69 = __loadI64($l3 + 96);
$l5 = $t69;
} while (false);
__storeI64($l3 + 304, $l5);
$t70 = __loadI64($l3 + 296);
__storeI64($l3 + 208, $t70);
__storeI64($l3 + 216, $l5);
$t71 = __loadI64($l3 + 312);
__storeI64($l3 + 224, $t71);
break 6;
} while (false);
do {
$l2 = ($l15 + 1) & 0xFFFFFFFF;
$t72 = (__s32($l2) < __s32($l15));
if ($t72) { break 1; }
$l14 = 0;
$l15 = $l2;
$l13 = $l5;
continue 3;
} while (false);
F38::run(2077090177, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
$l13 = $l5;
continue 1;
}
} while (false);
F61::run(($l3 + 440) & 0xFFFFFFFF);
} while (false);
$t73 = __loadI64($l1);
__storeI64($l3 + 208, $t73);
$t74 = __loadI64($l1 + 8);
__storeI64($l3 + 216, $t74);
$t75 = __loadI64($l1 + 16);
$l5 = $t75;
__storeI64($l3 + 224, $l5);
do {
$t76 = ($l5 > 0);
if ($t76) { break 1; }
$t77 = ($l5 !== -5764607523034234880);
if ($t77) { break 2; }
} while (false);
F179::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
__storeI64($l3 + 264, 0);
__storeI64($l3 + 272, 0);
__storeI64($l3 + 280, 0);
__storeI64($l3 + 288, 0);
$t78 = __loadI64($l3 + 224);
$l11 = $t78;
$t79 = __loadI64($l3 + 216);
$l13 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t79;
$l6 = (($l4 < -6917529027641081856)) ? (($l3 + 320) & 0xFFFFFFFF) : $l6;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t80 = !__ltu64($l5, $l9);
if ($t80) { break 1; }
$t81 = __loadI328U($l2);
$l18 = $t81;
$t82 = ($l18 === 92);
if ($t82) { break 2; }
$t83 = ($l18 === 38);
if ($t83) { break 4; }
$t84 = __loadI64($l3 + 288);
$l10 = $t84;
break 8;
} while (false);
do {
$t85 = ($l11 < 1);
if ($t85) { break 1; }
F61::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$t86 = (($l17 & 1) === 0);
if ($t86) { break 4; }
do {
$t87 = ($l4 < 1);
if ($t87) { break 1; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
} while (false);
F120::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 264) & 0xFFFFFFFF);
$t88 = __loadI32($l3 + 32);
$t89 = __loadI64($l3 + 40);
F598::run(($l3 + 8) & 0xFFFFFFFF, $t88, $t89);
$t90 = __loadI64($l3 + 24);
$l5 = $t90;
$t91 = __loadI64($l3 + 16);
$l10 = $t91;
$t92 = __loadI32($l3 + 12);
$l2 = $t92;
$t93 = __loadI32($l3 + 8);
$l1 = $t93;
F118::run(($l3 + 264) & 0xFFFFFFFF);
break 13;
} while (false);
$t94 = __loadI64($l3 + 288);
$l10 = $t94;
do {
$t95 = __ltu64((__add64($l5, 1)), $l9);
if ($t95) { break 1; }
$l18 = 92;
break 7;
} while (false);
$l19 = __add64($l10, 2);
$t96 = __ltu64($l19, $l10);
if ($t96) { break 4; }
do {
$t97 = __ltu64($l19, 4097);
if ($t97) { break 1; }
F118::run(($l3 + 264) & 0xFFFFFFFF);
do {
$t98 = ($l11 < 1);
if ($t98) { break 1; }
F61::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$l1 = 309776;
$t99 = ($l4 < 1);
if ($t99) { break 12; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
break 12;
} while (false);
F88::run(($l3 + 264) & 0xFFFFFFFF, 92);
$t100 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
F88::run(($l3 + 264) & 0xFFFFFFFF, $t100);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l5 = __add64($l5, 2);
continue 1;
}
} while (false);
$t101 = __loadI64($l3 + 288);
$l10 = $t101;
$l19 = __add64($l10, $l13);
$t102 = __ltu64($l19, $l10);
if ($t102) { break 3; }
do {
$t103 = !__ltu64(4096, $l19);
if ($t103) { break 1; }
F118::run(($l3 + 264) & 0xFFFFFFFF);
do {
$t104 = ($l11 < 1);
if ($t104) { break 1; }
F61::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$l1 = 309776;
$t105 = ($l4 < 1);
if ($t105) { break 10; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
break 10;
} while (false);
F89::run(($l3 + 264) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$l17 = 1;
break 5;
} while (false);
F118::run(($l3 + 264) & 0xFFFFFFFF);
break 6;
} while (false);
F38::run(472051483, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(472051483, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l10 = __add64($l10, 1);
$t106 = (((int)(($l10 === 0))) === 0);
if ($t106) { break 1; }
F38::run(472051483, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t107 = __ltu64(4096, $l10);
if ($t107) { break 4; }
F88::run(($l3 + 264) & 0xFFFFFFFF, $l18);
} while (false);
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
do {
$t108 = __ltu64((__add64((__add64(((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l7), $l9)), 1)), 4097);
if ($t108) { break 1; }
$l2 = 0;
$l1 = 309776;
$t109 = ($l4 < 1);
if ($t109) { break 3; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
$l5 = 0;
$l10 = 0;
break 4;
} while (false);
__storeI64($l3 + 256, 0);
__storeI64($l3 + 248, 0);
__storeI64($l3 + 240, 0);
__storeI64($l3 + 232, 0);
F89::run(($l3 + 232) & 0xFFFFFFFF, $l1);
F88::run(($l3 + 232) & 0xFFFFFFFF, 32);
F89::run(($l3 + 232) & 0xFFFFFFFF, ($l3 + 320) & 0xFFFFFFFF);
do {
$t110 = ($l4 < 1);
if ($t110) { break 1; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
} while (false);
F120::run(($l3 + 72) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF);
$t111 = __loadI32($l3 + 72);
$t112 = __loadI64($l3 + 80);
F598::run(($l3 + 48) & 0xFFFFFFFF, $t111, $t112);
$t113 = __loadI64($l3 + 64);
$l5 = $t113;
$t114 = __loadI64($l3 + 56);
$l10 = $t114;
$t115 = __loadI32($l3 + 52);
$l2 = $t115;
$t116 = __loadI32($l3 + 48);
$l1 = $t116;
F118::run(($l3 + 232) & 0xFFFFFFFF);
break 3;
} while (false);
F118::run(($l3 + 264) & 0xFFFFFFFF);
do {
$t117 = ($l11 < 1);
if ($t117) { break 1; }
F61::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$l1 = 309776;
$t118 = ($l4 < 1);
if ($t118) { break 1; }
F61::run(($l3 + 320) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l5 = 0;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l10);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l3 + 464) & 0xFFFFFFFF;
}
}
