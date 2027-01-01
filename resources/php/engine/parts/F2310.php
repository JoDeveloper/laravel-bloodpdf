<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2310 {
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
$l3 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 72) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l3 + 88);
$l4 = $t0;
__storeI64($l3 + 256, $l4);
$t1 = __loadI64($l3 + 80);
$l5 = $t1;
__storeI64($l3 + 248, $l5);
$t2 = __loadI32($l3 + 76);
__storeI32($l3 + 244, $t2);
$t3 = __loadI32($l3 + 72);
$l6 = $t3;
__storeI32($l3 + 240, $l6);
$t4 = __loadI64($l1 + 8);
$l7 = $t4;
do {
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
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t10 = ($l4 < 1);
if ($t10) { break 3; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l9 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t11 = ($l9 !== 0);
if ($t11) { break 1; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t13 = __loadI64($l1 + 16);
$l10 = $t13;
__storeI64($l3 + 112, $l10);
$t14 = __loadI64($l1 + 8);
__storeI64($l3 + 104, $t14);
$t15 = __loadI64($l1);
__storeI64($l3 + 96, $t15);
do {
do {
$t16 = ($l10 > 0);
if ($t16) { break 1; }
$t17 = ($l10 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F73::run(($l3 + 96) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 112);
$l10 = $t18;
} while (false);
$t19 = __loadI64($l3 + 104);
$l9 = $t19;
$t20 = __loadI32($l3 + 100);
$l1 = $t20;
$t21 = __loadI32($l3 + 96);
$l2 = $t21;
break 4;
} while (false);
do {
$t22 = F344::run(($l3 + 240) & 0xFFFFFFFF, 1247552);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
F65::run(($l3 + 48) & 0xFFFFFFFF, $l1);
$t24 = __loadI64($l3 + 64);
$l11 = $t24;
__storeI64($l3 + 280, $l11);
$t25 = __loadI64($l3 + 56);
$l10 = $t25;
__storeI64($l3 + 272, $l10);
$t26 = __loadI32($l3 + 52);
__storeI32($l3 + 268, $t26);
$t27 = __loadI32($l3 + 48);
$l2 = $t27;
__storeI32($l3 + 264, $l2);
do {
do {
do {
do {
do {
$l9 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l10;
$t28 = ($l9 === 0);
if ($t28) { break 1; }
$t29 = F344::run(($l3 + 264) & 0xFFFFFFFF, 1233256);
$t30 = (($t29 & 1) === 0);
if ($t30) { break 2; }
} while (false);
$t31 = ($l11 >= 1);
if ($t31) { break 2; }
break 3;
} while (false);
do {
$t32 = F66::run(($l3 + 264) & 0xFFFFFFFF, 1223128);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
$t34 = F830::run(($l3 + 264) & 0xFFFFFFFF, 1244048);
$t35 = (($t34 & 1) === 0);
if ($t35) { break 1; }
$t36 = ($l11 >= 1);
if ($t36) { break 2; }
break 3;
} while (false);
$l12 = (($l11 < -6917529027641081856)) ? (($l3 + 264) & 0xFFFFFFFF) : $l2;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l14 & 255;
$l10 = $l13;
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
$t37 = !__ltu64($l10, $l9);
if ($t37) { break 3; }
$t38 = __loadI328U($l2);
$l18 = $t38;
$t39 = ($l17 === 0);
if ($t39) { break 2; }
$l19 = __add64($l10, 1);
do {
$t40 = ($l18 !== 92);
if ($t40) { break 1; }
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l10 = __add64($l10, 2);
$t41 = __ltu64($l19, $l9);
if ($t41) { continue 2; }
} while (false);
break;
}
$l14 = (($l18 === $l17)) ? 0 : $l14;
$l13 = $l19;
continue 9;
} while (false);
$l10 = __add64($l13, 1);
do {
$t42 = ($l18 !== 92);
if ($t42) { break 1; }
$t43 = !__ltu64($l10, $l9);
if ($t43) { break 1; }
$l13 = __add64($l13, 2);
$l14 = 0;
continue 9;
} while (false);
$l14 = $l18;
$l13 = $l10;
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
$l13 = $l10;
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
$l13 = $l10;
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
F45::run(2077090177, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l13 = $l10;
$t56 = ($l18 !== 126);
if ($t56) { continue 4; }
} while (false);
do {
$t57 = ($l11 < 1);
if ($t57) { break 1; }
F64::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t58 = ($l8 < -6917529027641081856);
if ($t58) { break 1; }
$t59 = !__ltu64(4091, $l7);
if ($t59) { break 1; }
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t60 = ($l4 < 1);
if ($t60) { break 10; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l3 + 232, 0);
__storeI64($l3 + 224, 4);
__storeI32($l3 + 220, 0);
__storeI32($l3 + 216, 1089825);
F193::run($l1, ($l3 + 216) & 0xFFFFFFFF);
F188::run(($l3 + 216) & 0xFFFFFFFF, 1089680, 1, 944102967);
$t61 = __loadI64($l3 + 232);
__storeI64($l3 + 136, $t61);
$t62 = __loadI64($l3 + 224);
__storeI64($l3 + 128, $t62);
$t63 = __loadI64($l3 + 216);
__storeI64($l3 + 120, $t63);
break 6;
} while (false);
do {
$l2 = ($l15 + 1) & 0xFFFFFFFF;
$t64 = (__s32($l2) < __s32($l15));
if ($t64) { break 1; }
$l14 = 0;
$l15 = $l2;
$l13 = $l10;
continue 3;
} while (false);
F45::run(2077090177, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
$l13 = $l10;
continue 1;
}
} while (false);
F64::run(($l3 + 264) & 0xFFFFFFFF);
} while (false);
$t65 = __loadI64($l1);
__storeI64($l3 + 120, $t65);
$t66 = __loadI64($l1 + 8);
__storeI64($l3 + 128, $t66);
$t67 = __loadI64($l1 + 16);
$l10 = $t67;
__storeI64($l3 + 136, $l10);
do {
$t68 = ($l10 > 0);
if ($t68) { break 1; }
$t69 = ($l10 !== -5764607523034234880);
if ($t69) { break 2; }
} while (false);
F73::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
$t70 = __loadI64($l3 + 136);
__storeI64($l3 + 208, $t70);
$t71 = __loadI64($l3 + 128);
__storeI64($l3 + 200, $t71);
$t72 = __loadI64($l3 + 120);
__storeI64($l3 + 192, $t72);
$l19 = 0;
__storeI64($l3 + 168, 0);
__storeI64($l3 + 176, 0);
__storeI64($l3 + 184, 0);
$l2 = (int)(($l4 < -6917529027641081856));
$l9 = ($l2) ? ((__shru64($l4, 56)) & 31) : $l5;
$l16 = ($l2) ? (($l3 + 240) & 0xFFFFFFFF) : $l6;
$l15 = ($l16 + 1) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l19 & 0xFFFFFFFF);
$l2 = ($l16 + $l18) & 0xFFFFFFFF;
$l18 = ($l15 + $l18) & 0xFFFFFFFF;
$l14 = $l12 & 255;
$l10 = $l19;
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
do {
do {
$t73 = !__ltu64($l10, $l9);
if ($t73) { break 1; }
$t74 = __loadI328U($l2);
$l17 = $t74;
$t75 = $l14;
if ($t75) { break 2; }
$t76 = ($l17 + 4294967262) & 0xFFFFFFFF;
if ($t76 === 0) { break 6; } elseif ($t76 === 1) { break 5; } elseif ($t76 === 2) { break 5; } elseif ($t76 === 3) { break 5; } elseif ($t76 === 4) { break 8; } elseif ($t76 === 5) { break 6; } else { break 4; }
} while (false);
do {
$t77 = __loadI64($l3 + 208);
$t78 = ($t77 < 1);
if ($t78) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$t79 = (($l20 & 1) === 0);
if ($t79) { break 8; }
do {
$t80 = ($l4 < 1);
if ($t80) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t81 = __loadI32($l3 + 168);
$l18 = $t81;
$t82 = __loadI64($l3 + 176);
$l10 = $t82;
F641::run($l3, (($l10 === 0)) ? 1298368 : $l18, $l10);
$t83 = __loadI64($l3 + 16);
$l10 = $t83;
$t84 = __loadI64($l3 + 8);
$l9 = $t84;
$t85 = __loadI32($l3 + 4);
$l1 = $t85;
$t86 = __loadI32($l3);
$l2 = $t86;
$t87 = __loadI64($l3 + 184);
$t88 = ($t87 === 0);
if ($t88) { break 17; }
F85::run($l18);
break 17;
} while (false);
do {
$t89 = ($l17 === 92);
if ($t89) { break 1; }
$t90 = __loadI64($l3 + 176);
$l5 = $t90;
break 11;
} while (false);
$t91 = __loadI64($l3 + 176);
$l5 = $t91;
do {
$t92 = __ltu64((__add64($l10, 1)), $l9);
if ($t92) { break 1; }
$l17 = 92;
break 11;
} while (false);
do {
$t93 = __ltu64($l5, 4095);
if ($t93) { break 1; }
do {
$t94 = __loadI64($l3 + 184);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l3 + 168);
F85::run($t96);
} while (false);
do {
$t97 = __loadI64($l3 + 208);
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t99 = ($l4 < 1);
if ($t99) { break 16; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 15;
} while (false);
F99::run(($l3 + 168) & 0xFFFFFFFF, 92);
$t100 = __loadI328U($l18);
F99::run(($l3 + 168) & 0xFFFFFFFF, $t100);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l18 = ($l18 + 2) & 0xFFFFFFFF;
$l10 = __add64($l10, 2);
continue 1;
}
} while (false);
$t101 = ($l17 === 92);
if ($t101) { break 3; }
} while (false);
$t102 = __loadI64($l3 + 176);
$l10 = $t102;
break 6;
} while (false);
do {
$t103 = __loadI64($l3 + 176);
$t104 = __ltu64($t103, 4096);
if ($t104) { break 1; }
do {
$t105 = __loadI64($l3 + 184);
$t106 = ($t105 === 0);
if ($t106) { break 1; }
$t107 = __loadI6432U($l3 + 168);
F85::run($t107);
} while (false);
do {
$t108 = __loadI64($l3 + 208);
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t110 = ($l4 < 1);
if ($t110) { break 12; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 11;
} while (false);
F99::run(($l3 + 168) & 0xFFFFFFFF, $l17);
$l19 = __add64($l19, 1);
$l12 = $l17;
continue 7;
} while (false);
$l17 = 92;
$t111 = __loadI64($l3 + 176);
$l10 = $t111;
$l5 = __add64($l19, 1);
$t112 = !__ltu64($l5, $l9);
if ($t112) { break 4; }
do {
$t113 = __ltu64($l10, 4095);
if ($t113) { break 1; }
do {
$t114 = __loadI64($l3 + 184);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
$t116 = __loadI6432U($l3 + 168);
F85::run($t116);
} while (false);
do {
$t117 = __loadI64($l3 + 208);
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t119 = ($l4 < 1);
if ($t119) { break 11; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 10;
} while (false);
F99::run(($l3 + 168) & 0xFFFFFFFF, 92);
$t120 = __loadI328U((($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F99::run(($l3 + 168) & 0xFFFFFFFF, $t120);
$l19 = __add64($l19, 2);
continue 7;
} while (false);
do {
$l19 = __add64($l19, 1);
$t121 = !__ltu64($l19, $l9);
if ($t121) { break 1; }
$t122 = __loadI328S((($l16 + (($l19 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = $t122;
$t123 = F1786::run($l2);
$l18 = $t123;
do {
$t124 = (__s32($l2) < __s32(0));
if ($t124) { break 1; }
$t125 = ($l2 === 45);
if ($t125) { break 1; }
$t126 = $l18 & 1;
if ($t126) { break 1; }
$t127 = ($l2 !== 95);
if ($t127) { break 2; }
} while (false);
do {
$t128 = __loadI64($l3 + 184);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI6432U($l3 + 168);
F85::run($t130);
} while (false);
do {
$t131 = __loadI64($l3 + 208);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t133 = ($l4 < 1);
if ($t133) { break 10; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 9;
} while (false);
$t134 = __loadI64($l3 + 176);
$l5 = $t134;
$t135 = __loadI64($l3 + 208);
$l10 = $t135;
$t136 = __loadI64($l3 + 200);
$l2 = (int)(($l10 < -6917529027641081856));
$l13 = ($l2) ? ((__shru64($l10, 56)) & 31) : $t136;
$l11 = __add64($l5, $l13);
$t137 = __ltu64($l11, $l5);
if ($t137) { break 2; }
do {
$t138 = __ltu64($l11, 4097);
if ($t138) { break 1; }
do {
$t139 = __loadI64($l3 + 184);
$t140 = ($t139 === 0);
if ($t140) { break 1; }
$t141 = __loadI6432U($l3 + 168);
F85::run($t141);
$t142 = __loadI64($l3 + 208);
$l10 = $t142;
} while (false);
do {
$t143 = ($l10 < 1);
if ($t143) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t144 = ($l4 < 1);
if ($t144) { break 10; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 9;
} while (false);
$t145 = __loadI32($l3 + 192);
F98::run(($l3 + 168) & 0xFFFFFFFF, ($l2) ? (($l3 + 192) & 0xFFFFFFFF) : $t145, $l13);
$l20 = 1;
continue 6;
} while (false);
$t146 = __loadI64($l3 + 184);
$t147 = ($t146 === 0);
if ($t147) { break 6; }
$t148 = __loadI6432U($l3 + 168);
F85::run($t148);
break 6;
} while (false);
F45::run(472051483, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t149 = !__ltu64(4095, $l10);
if ($t149) { break 1; }
do {
$t150 = __loadI64($l3 + 184);
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$t152 = __loadI6432U($l3 + 168);
F85::run($t152);
} while (false);
do {
$t153 = __loadI64($l3 + 208);
$t154 = ($t153 < 1);
if ($t154) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t155 = ($l4 < 1);
if ($t155) { break 7; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 6;
} while (false);
F99::run(($l3 + 168) & 0xFFFFFFFF, $l17);
$l19 = __add64($l19, 1);
continue 3;
} while (false);
do {
$t156 = __ltu64($l5, 4096);
if ($t156) { break 1; }
do {
$t157 = __loadI64($l3 + 184);
$t158 = ($t157 === 0);
if ($t158) { break 1; }
$t159 = __loadI6432U($l3 + 168);
F85::run($t159);
} while (false);
do {
$t160 = __loadI64($l3 + 208);
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t162 = ($l4 < 1);
if ($t162) { break 6; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 5;
} while (false);
F99::run(($l3 + 168) & 0xFFFFFFFF, $l17);
$l12 = (($l17 === $l14)) ? 0 : $l12;
$l19 = __add64($l10, 1);
continue 1;
}
break;
}
} while (false);
do {
$l2 = (int)(($l8 < -6917529027641081856));
$l10 = ($l2) ? ((__shru64($l8, 56)) & 31) : $l7;
$t163 = __ltu64((__add64((__add64($l10, $l9)), 1)), 4097);
if ($t163) { break 1; }
$l9 = 0;
$l1 = 0;
$l2 = 1097374;
$t164 = ($l4 < 1);
if ($t164) { break 3; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 144, 0);
$t165 = __loadI32($l1);
F98::run(($l3 + 144) & 0xFFFFFFFF, ($l2) ? $l1 : $t165, $l10);
F99::run(($l3 + 144) & 0xFFFFFFFF, 32);
F98::run(($l3 + 144) & 0xFFFFFFFF, (($l4 < -6917529027641081856)) ? (($l3 + 240) & 0xFFFFFFFF) : $l6, $l9);
do {
$t166 = ($l4 < 1);
if ($t166) { break 1; }
F64::run(($l3 + 240) & 0xFFFFFFFF);
} while (false);
$t167 = __loadI32($l3 + 144);
$l18 = $t167;
$t168 = __loadI64($l3 + 152);
$l10 = $t168;
F641::run(($l3 + 24) & 0xFFFFFFFF, (($l10 === 0)) ? 1298368 : $l18, $l10);
$t169 = __loadI64($l3 + 40);
$l10 = $t169;
$t170 = __loadI64($l3 + 32);
$l9 = $t170;
$t171 = __loadI32($l3 + 28);
$l1 = $t171;
$t172 = __loadI32($l3 + 24);
$l2 = $t172;
$t173 = __loadI64($l3 + 160);
$t174 = ($t173 === 0);
if ($t174) { break 3; }
F85::run($l18);
break 3;
} while (false);
$l9 = 0;
} while (false);
$l10 = 0;
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l10);
$__bloodpdfEngineG0 = ($l3 + 288) & 0xFFFFFFFF;
}
}
