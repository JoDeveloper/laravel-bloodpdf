<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1566 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
do {
$t0 = __ltu64(128, $l4);
if ($t0) { break 1; }
$t1 = __loadI32($l5);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 152);
$t4 = !__ltu64($l2, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 144);
$l8 = ($t5 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t6 = __loadI328U((($l8 + 26) & 0xFFFFFFFF));
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
do {
$t8 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l9 = $t8;
$t9 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$t10 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t9) === 0);
if ($t10) { break 1; }
$t11 = F1567::run($l0, $l2, $l3);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 2; }
} while (false);
$l10 = ($l0 + 192) & 0xFFFFFFFF;
$t13 = __loadI64($l3 + 32);
$l11 = $t13;
$l7 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l11 === 0);
if ($t14) { break 2; }
$t15 = __loadI32($l3 + 24);
$l12 = $t15;
$t16 = __loadI32($l1 + 216);
F1568::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t16);
$t17 = __loadI328U($l6 + 216);
$t18 = ($t17 !== 1);
if ($t18) { break 6; }
do {
$t19 = __loadI64($l6 + 232);
$l9 = $t19;
$t20 = __loadI64($l6 + 224);
$l13 = $t20;
$t21 = __ltu64($l9, $l13);
if ($t21) { break 1; }
$t22 = __loadI64($l0 + 208);
$l14 = $t22;
$t23 = __loadI64($l0 + 200);
$l15 = (int)(($l14 < -6917529027641081856));
$l14 = ($l15) ? ((__shru64($l14, 56)) & 31) : $t23;
$t24 = __ltu64($l14, $l9);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 192);
$l15 = ($l15) ? $l10 : $t25;
do {
$t26 = ($l13 === $l14);
if ($t26) { break 1; }
$t27 = __loadI328S((($l15 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t28 = (__s32($t27) <= __s32(4294967231));
if ($t28) { break 6; }
} while (false);
do {
$t29 = ($l9 === $l14);
if ($t29) { break 1; }
$t30 = __loadI328S((($l15 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (__s32($t30) <= __s32(4294967231));
if ($t31) { break 5; }
} while (false);
$l16 = __sub64($l9, $l13);
$l12 = ($l12 + $l7) & 0xFFFFFFFF;
$t32 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l14 = $t32;
$t33 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l14 < -6917529027641081856));
$t34 = ($l16 !== (($l17) ? ((__shru64($l14, 56)) & 31) : $t33));
if ($t34) { break 7; }
do {
$t35 = ($l9 === $l13);
if ($t35) { break 1; }
$t36 = __loadI32($l12);
$t37 = F21::run(($l15 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l17) ? $l12 : $t36, ($l16 & 0xFFFFFFFF));
$t38 = $t37;
if ($t38) { break 8; }
} while (false);
$l11 = __add64($l11, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = __loadI64($l3 + 56);
$l18 = $t39;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l19 === $l18);
if ($t40) { break 4; }
$t41 = __loadI32($l3 + 48);
$l7 = $t41;
$t42 = __loadI32($l1 + 220);
F1568::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t42);
$t43 = __loadI328U($l6 + 216);
$t44 = ($t43 !== 1);
if ($t44) { break 5; }
$t45 = __loadI64($l6 + 224);
$l13 = $t45;
$t46 = __loadI64($l6 + 232);
$l9 = $t46;
$t47 = __ltu64($l9, $l13);
if ($t47) { break 7; }
$t48 = __loadI64($l0 + 208);
$l11 = $t48;
$t49 = __loadI64($l0 + 200);
$t50 = __ltu64(((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t49), $l9);
if ($t50) { break 7; }
F524::run(($l6 + 72) & 0xFFFFFFFF, $l10, $l13, $l9, 0, 2008008859);
$t51 = __loadI64($l6 + 88);
$l20 = $t51;
__storeI64($l6 + 208, $l20);
$t52 = __loadI64($l6 + 80);
$l9 = $t52;
__storeI64($l6 + 200, $l9);
$t53 = __loadI32($l6 + 76);
__storeI32($l6 + 196, $t53);
$t54 = __loadI32($l6 + 72);
$l12 = $t54;
__storeI32($l6 + 192, $l12);
$l7 = ($l7 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t55 = __loadI64($l7 + 16);
$l13 = $t55;
$t56 = __loadI64($l7 + 8);
$l15 = (int)(($l13 < -6917529027641081856));
$l21 = ($l15) ? ((__shru64($l13, 56)) & 31) : $t56;
$l17 = (int)(($l20 < -6917529027641081856));
$l14 = ($l17) ? ((__shru64($l20, 56)) & 31) : $l9;
$t57 = __loadI32($l7);
$l22 = ($l15) ? $l7 : $t57;
$l12 = ($l17) ? (($l6 + 192) & 0xFFFFFFFF) : $l12;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l17 = (int)(!__ltu64($l9, $l14));
$t58 = $l17;
if ($t58) { break 1; }
$l7 = ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t59 = ($l14 !== $l9);
if ($t59) { break 1; }
$l16 = $l14;
break 5;
} while (false);
$t60 = __loadI648U($l7);
$l13 = $t60;
$t61 = __ltu64(32, $l13);
if ($t61) { break 3; }
$t62 = (((((__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1) === 0);
if ($t62) { break 3; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t63 = ($l20 < 1);
if ($t63) { break 10; }
break 4;
} while (false);
$l16 = $l9;
} while (false);
$l9 = (__ltu64($l16, $l14)) ? $l14 : $l16;
$l15 = ($l16 & 0xFFFFFFFF);
$l7 = ($l12 + $l15) & 0xFFFFFFFF;
$l13 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t64 = ($l9 === $l13);
if ($t64) { break 1; }
$t65 = __loadI648U($l7);
$l11 = $t65;
$t66 = __ltu64(32, $l11);
if ($t66) { break 2; }
$t67 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t67) { break 2; }
$l9 = $l13;
} while (false);
$t68 = !__ltu64($l16, $l9);
if ($t68) { continue 3; }
$t69 = ((__sub64($l9, $l16)) !== $l21);
if ($t69) { continue 3; }
$t70 = F809::run(($l12 + $l15) & 0xFFFFFFFF, $l21, $l22, $l21);
$t71 = (($t70 & 1) === 0);
if ($t71) { continue 3; }
$t72 = ($l20 > 0);
if ($t72) { break 4; }
break 5;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
break;
}
} while (false);
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t73 = $l17;
if ($t73) { break 6; }
} while (false);
$l19 = __add64($l19, 1);
continue 1;
}
} while (false);
F52::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = __loadI64($l3 + 80);
$l21 = $t74;
$l22 = ($l8 + 26) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t75 = ($l16 === $l21);
if ($t75) { break 1; }
$t76 = __loadI328U($l22);
$t77 = ($t76 !== 1);
if ($t77) { break 7; }
$t78 = __loadI32($l8 + 16);
$l12 = $t78;
$t79 = ($l12 === 0);
if ($t79) { break 7; }
$t80 = __loadI32($l3 + 72);
$l17 = ($t80 + (__mul32((($l16 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t81 = __loadI328U($l8 + 27);
$l23 = $t81;
$t82 = __loadI32($l8 + 12);
$l15 = $t82;
$l7 = __mul32($l15, 12);
$l9 = $l12;
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l9 === 0);
if ($t83) { break 8; }
$t84 = __loadI64($l0 + 176);
$t85 = !__ltu64($l13, $t84);
if ($t85) { break 8; }
do {
do {
$t86 = __loadI64($l0 + 224);
$t87 = __loadI32($l0 + 168);
$l12 = ($t87 + $l7) & 0xFFFFFFFF;
$t88 = __loadI32($l12);
$l15 = $t88;
$t89 = !__ltu64($l15, $t86);
if ($t89) { break 1; }
$t90 = __loadI6432U((($l12 + 4) & 0xFFFFFFFF));
$l11 = $t90;
$t91 = __loadI6432U((($l12 + 8) & 0xFFFFFFFF));
$l14 = $t91;
$t92 = __loadI32($l0 + 216);
$t93 = F302::run(($t92 + (__mul32($l15, 24))) & 0xFFFFFFFF, $l17);
$t94 = $t93 & 1;
if ($t94) { break 2; }
} while (false);
$l9 = __add64($l9, -1);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 2;
} while (false);
break;
}
$t95 = __loadI328U($l17 + 48);
$l24 = $t95;
$t96 = ($l24 === 0);
if ($t96) { break 5; }
$l9 = __add64($l11, $l14);
$t97 = __loadI64($l0 + 208);
$l13 = $t97;
$t98 = __loadI64($l0 + 200);
$l12 = (int)(($l13 < -6917529027641081856));
$l20 = ($l12) ? ((__shru64($l13, 56)) & 31) : $t98;
$l7 = (int)(__ltu64($l20, $l9));
$l13 = ($l7) ? 0 : $l9;
$l9 = ($l7) ? 0 : $l11;
$l15 = 1;
$t99 = __loadI328U($l17 + 49);
$t100 = ($t99 + 4294967295) & 0xFFFFFFFF;
if ($t100 === 0) { break 4; } elseif ($t100 === 1) { break 3; } else { break 2; }
} while (false);
do {
$t101 = __loadI64((($l3 + 104) & 0xFFFFFFFF));
$l9 = $t101;
$t102 = (((int)(($l9 === 0))) === 0);
if ($t102) { break 1; }
$l7 = 1;
break 8;
} while (false);
$t103 = __loadI32($l3 + 96);
$t104 = F1569::run($l0, $l1, $l2, $t103, $l9, $l4, $l5);
$l7 = $t104;
break 7;
} while (false);
$t105 = $l23 & 1;
if ($t105) { break 1; }
__storeI64($l6 + 112, 0);
__storeI64($l6 + 104, 335);
__storeI32($l6 + 100, 0);
__storeI32($l6 + 96, 1079266);
$t106 = F386::run(($l6 + 96) & 0xFFFFFFFF, $l17);
$l15 = $t106;
break 2;
} while (false);
$l15 = 0;
} while (false);
do {
do {
do {
do {
do {
$t107 = __ltu64($l13, $l9);
if ($t107) { break 1; }
$t108 = __loadI32($l10);
$l12 = ($l12) ? $l10 : $t108;
do {
$t109 = ($l9 === $l20);
if ($t109) { break 1; }
$t110 = __loadI328S((($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t111 = (__s32($t110) <= __s32(4294967231));
if ($t111) { break 3; }
} while (false);
do {
$t112 = ($l13 === $l20);
if ($t112) { break 1; }
$t113 = __loadI328S((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t114 = (__s32($t113) <= __s32(4294967231));
if ($t114) { break 4; }
} while (false);
F645::run(($l6 + 48) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l7) ? 0 : $l14, 1722439437);
$t115 = __loadI64($l6 + 64);
$l9 = $t115;
__storeI64($l6 + 232, $l9);
$t116 = __loadI64($l6 + 56);
$l13 = $t116;
__storeI64($l6 + 224, $l13);
$t117 = __loadI32($l6 + 52);
$l7 = $t117;
__storeI32($l6 + 220, $l7);
$t118 = __loadI32($l6 + 48);
$l12 = $t118;
__storeI32($l6 + 216, $l12);
do {
$l15 = $l15 & 1;
$t119 = ($l15 === 0);
if ($t119) { break 1; }
$l23 = (int)(($l9 < 1));
F831::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
$t120 = __loadI64($l6 + 40);
$l9 = $t120;
$t121 = __loadI64($l6 + 32);
$l13 = $t121;
$t122 = __loadI32($l6 + 28);
$l7 = $t122;
$t123 = __loadI32($l6 + 24);
$l12 = $t123;
$t124 = $l23;
if ($t124) { break 1; }
F64::run(($l6 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 208, $l9);
__storeI64($l6 + 200, $l13);
__storeI32($l6 + 196, $l7);
__storeI32($l6 + 192, $l12);
$l7 = ($l17 + 24) & 0xFFFFFFFF;
do {
$t125 = ($l15 === 0);
if ($t125) { break 1; }
F831::run($l6, $l7);
$t126 = __loadI64($l6 + 16);
__storeI64($l6 + 136, $t126);
$t127 = __loadI64($l6 + 8);
__storeI64($l6 + 128, $t127);
$t128 = __loadI64($l6);
__storeI64($l6 + 120, $t128);
break 6;
} while (false);
$t129 = __loadI64($l7 + 16);
$l9 = $t129;
__storeI64($l6 + 136, $l9);
$t130 = __loadI64($l7 + 8);
__storeI64($l6 + 128, $t130);
$t131 = __loadI64($l7);
__storeI64($l6 + 120, $t131);
$t132 = ($l9 > 0);
if ($t132) { break 4; }
$t133 = ($l9 === -5764607523034234880);
if ($t133) { break 4; }
break 5;
} while (false);
F48::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t134 = __loadI64($l6 + 136);
__storeI64($l6 + 184, $t134);
$t135 = __loadI64($l6 + 128);
__storeI64($l6 + 176, $t135);
$t136 = __loadI64($l6 + 120);
__storeI64($l6 + 168, $t136);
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
$t137 = ($l24 + 4294967295) & 0xFFFFFFFF;
if ($t137 === 0) { break 6; } elseif ($t137 === 1) { break 1; } elseif ($t137 === 2) { break 2; } elseif ($t137 === 3) { break 3; } elseif ($t137 === 4) { break 4; } elseif ($t137 === 5) { break 5; } else { break 6; }
} while (false);
$t138 = __loadI64($l6 + 136);
$l9 = $t138;
$t139 = __loadI64($l6 + 128);
$t140 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t139) === 0);
if ($t140) { break 8; }
F880::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF);
do {
$t141 = __loadI64($l6 + 208);
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
} while (false);
$t143 = __loadI32($l6 + 144);
$l12 = $t143;
$t144 = __loadI64($l6 + 152);
$l9 = $t144;
$t145 = F1570::run($l12, $l9, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t145;
$t146 = __loadI64($l6 + 160);
F347::run($l12, $l9, $t146);
$t147 = __loadI64($l6 + 184);
$t148 = ($t147 < 1);
if ($t148) { break 12; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t149 = $l7 & 1;
if ($t149) { break 13; }
break 15;
} while (false);
$t150 = __loadI32($l6 + 192);
$t151 = __loadI64($l6 + 208);
$l9 = $t151;
$l7 = (int)(($l9 < -6917529027641081856));
$l12 = ($l7) ? (($l6 + 192) & 0xFFFFFFFF) : $t150;
$t152 = __loadI64($l6 + 200);
$l11 = ($l7) ? ((__shru64($l9, 56)) & 31) : $t152;
$t153 = __loadI64($l6 + 184);
$l13 = $t153;
$t154 = __loadI64($l6 + 176);
$l7 = (int)(($l13 < -6917529027641081856));
$l14 = ($l7) ? ((__shru64($l13, 56)) & 31) : $t154;
$t155 = ($l11 === $l14);
if ($t155) { break 5; }
break 6;
} while (false);
do {
$t156 = __loadI64($l6 + 136);
$l9 = $t156;
$t157 = __loadI64($l6 + 128);
$t158 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t157) === 0);
if ($t158) { break 1; }
$t159 = F66::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t159;
do {
$t160 = __loadI64($l6 + 184);
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t162 = __loadI64($l6 + 208);
$t163 = ($t162 < 1);
if ($t163) { break 11; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t164 = $l7 & 1;
if ($t164) { break 12; }
break 14;
} while (false);
do {
$t165 = __loadI64($l6 + 184);
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t167 = __loadI64($l6 + 208);
$t168 = ($t167 >= 1);
if ($t168) { break 7; }
break 13;
} while (false);
do {
$t169 = __loadI64($l6 + 136);
$l9 = $t169;
$t170 = __loadI64($l6 + 128);
$t171 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t170) === 0);
if ($t171) { break 1; }
$t172 = F832::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t172;
do {
$t173 = __loadI64($l6 + 184);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t175 = __loadI64($l6 + 208);
$t176 = ($t175 < 1);
if ($t176) { break 10; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t177 = (($l7 & 1) === 0);
if ($t177) { break 13; }
break 11;
} while (false);
do {
$t178 = __loadI64($l6 + 184);
$t179 = ($t178 < 1);
if ($t179) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t180 = __loadI64($l6 + 208);
$t181 = ($t180 < 1);
if ($t181) { break 12; }
break 6;
} while (false);
do {
$t182 = __loadI64($l6 + 136);
$l9 = $t182;
$t183 = __loadI64($l6 + 128);
$t184 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t183) === 0);
if ($t184) { break 1; }
$t185 = F344::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t185;
do {
$t186 = __loadI64($l6 + 184);
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t188 = __loadI64($l6 + 208);
$t189 = ($t188 < 1);
if ($t189) { break 9; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t190 = $l7 & 1;
if ($t190) { break 10; }
break 12;
} while (false);
do {
$t191 = __loadI64($l6 + 184);
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t193 = __loadI64($l6 + 208);
$t194 = ($t193 >= 1);
if ($t194) { break 5; }
break 11;
} while (false);
$t195 = __loadI64($l6 + 208);
$l9 = $t195;
$t196 = __loadI64($l6 + 200);
$l12 = (int)(($l9 < -6917529027641081856));
$l11 = ($l12) ? ((__shru64($l9, 56)) & 31) : $t196;
$t197 = __loadI64($l6 + 184);
$l13 = $t197;
$t198 = __loadI64($l6 + 176);
$l7 = (int)(($l13 < -6917529027641081856));
$t199 = ($l11 === (($l7) ? ((__shru64($l13, 56)) & 31) : $t198));
if ($t199) { break 5; }
$l7 = 0;
break 6;
} while (false);
do {
$t200 = ($l11 === 0);
if ($t200) { break 1; }
$t201 = __loadI32($l6 + 168);
$t202 = F21::run($l12, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t201, ($l11 & 0xFFFFFFFF));
$t203 = $t202;
if ($t203) { break 2; }
} while (false);
do {
$t204 = ($l13 < 1);
if ($t204) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t205 = __loadI64($l6 + 208);
$l9 = $t205;
} while (false);
$t206 = ($l9 < 1);
if ($t206) { break 7; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t207 = F66::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$t208 = (($t207 & 1) === 0);
if ($t208) { break 1; }
$t209 = !__ltu64($l14, $l11);
if ($t209) { break 2; }
do {
$t210 = ($l13 < 1);
if ($t210) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t211 = __loadI64($l6 + 208);
$l9 = $t211;
} while (false);
$t212 = __loadI328U((($l12 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t212;
do {
$t213 = ($l9 < 1);
if ($t213) { break 1; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
} while (false);
$t214 = (($l7 & 255) === 45);
if ($t214) { break 8; }
break 10;
} while (false);
do {
$t215 = ($l13 < 1);
if ($t215) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t216 = __loadI64($l6 + 208);
$l9 = $t216;
} while (false);
$t217 = ($l9 >= 1);
if ($t217) { break 3; }
break 9;
} while (false);
do {
$t218 = ($l13 < 1);
if ($t218) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t219 = __loadI64($l6 + 208);
$l9 = $t219;
} while (false);
$t220 = ($l9 >= 1);
if ($t220) { break 2; }
break 8;
} while (false);
do {
$t221 = __loadI64($l6 + 184);
$t222 = ($t221 < 1);
if ($t222) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
$t223 = __loadI64($l6 + 208);
$t224 = ($t223 < 1);
if ($t224) { break 7; }
} while (false);
F64::run(($l6 + 192) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t225 = (((int)(($l11 === 0))) === 0);
if ($t225) { break 1; }
$l7 = 1;
break 2;
} while (false);
$t226 = __loadI32($l6 + 192);
$t227 = __loadI32($l6 + 168);
$t228 = F21::run(($l12) ? (($l6 + 192) & 0xFFFFFFFF) : $t226, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t227, ($l11 & 0xFFFFFFFF));
$l7 = (int)(($t228 === 0));
} while (false);
do {
$t229 = ($l13 < 1);
if ($t229) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t230 = __loadI64($l6 + 208);
$l9 = $t230;
} while (false);
$t231 = ($l9 < 1);
if ($t231) { break 1; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t232 = $l7;
if ($t232) { break 2; }
break 4;
} while (false);
$t233 = (($l7 & 1) === 0);
if ($t233) { break 3; }
} while (false);
$l16 = __add64($l16, 1);
continue 1;
}
} while (false);
$l7 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(1004004429, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
