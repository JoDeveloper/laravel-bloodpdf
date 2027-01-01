<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1552 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 280);
$l3 = $t0;
$t1 = F2037::run($l0, $l3);
$t2 = (($t1 & 1) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 152);
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 1; }
$t5 = __loadI328U($l1 + 288);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = __loadI328U($l1 + 300);
$t8 = $t7 & 1;
if ($t8) { break 1; }
$t9 = __loadI328U($l1 + 296);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l5 = $l3;
$l6 = __add64($l5, -14);
$t11 = __ltu64($l5, $l6);
if ($t11) { break 2; }
$t12 = __loadI64($l0 + 32);
$l7 = $t12;
$t13 = !__ltu64($l6, $l7);
if ($t13) { break 3; }
$l8 = ($l1 + 293) & 0xFFFFFFFF;
$l9 = ($l1 + 24) & 0xFFFFFFFF;
$t14 = __loadI32($l0 + 24);
$l10 = $t14;
$l11 = ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$t15 = __loadF64($l1 + 216);
$l12 = $t15;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l13 === $l4);
if ($t16) { break 2; }
$t17 = __loadI64($l1 + 152);
$t18 = !__ltu64($l13, $t17);
if ($t18) { break 5; }
$t19 = __loadI64($l11 + 1216);
$t20 = __loadI32($l1 + 144);
$l14 = ($l13 & 0xFFFFFFFF);
$t21 = __loadI3216U((($t20 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t21;
$l16 = $l15;
$t22 = !__ltu64($l16, $t19);
if ($t22) { break 2; }
$t23 = __loadI64($l11 + 1168);
$t24 = !__ltu64($l16, $t23);
if ($t24) { break 6; }
$l17 = __add64($l13, 1);
$t25 = __loadI32($l11 + 1160);
$l18 = ($l15 << (1 & 31)) & 0xFFFFFFFF;
$t26 = __loadI3216U((($t25 + $l18) & 0xFFFFFFFF));
$l19 = $t26;
$t27 = __loadI64($l0 + 56);
$l20 = $t27;
$l3 = 0;
$t28 = __loadI32($l11 + 1208);
$t29 = __loadI32((($t28 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t29;
$l22 = (int)(((($l21 + 4294840320) & 0xFFFFFFFF) < 2816));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l20 === 0);
if ($t30) { break 2; }
$t31 = __loadI32($l0 + 48);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($t31 + $l3) & 0xFFFFFFFF, 56);
$t32 = __loadI64($l2 + 8);
$l5 = $t32;
do {
do {
do {
$t33 = __loadI328U($l1 + 298);
$t34 = $l22 & ($t33 ^ 1);
if ($t34) { break 1; }
$t35 = ($l5 !== $l6);
if ($t35) { break 2; }
} while (false);
$t36 = !__ltu64($l5, $l7);
if ($t36) { break 11; }
$l23 = ($l10 + (__mul32((($l5 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l15 = $l19;
do {
$t37 = ($l5 === $l6);
if ($t37) { break 1; }
$t38 = F79::run($l23, $l21);
$l15 = $t38;
} while (false);
$t39 = (($l15 & 65535) === 0);
if ($t39) { break 1; }
$t40 = __loadF64($l1 + 232);
$l24 = $t40;
$l25 = 0.0;
do {
$t41 = __loadI64($l1 + 200);
$t42 = !__ltu64($l13, $t41);
if ($t42) { break 1; }
$t43 = __loadI32($l1 + 192);
$t44 = __loadF32((($t43 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = __fdiv(($l24 * $t44), (1000.0));
} while (false);
$t45 = __loadF64($l1 + 224);
$t46 = F2038::run($l9, ($l2 + 8) & 0xFFFFFFFF, $l23, $l15, $l12, $t45 - $l25, $l24, $l8);
$t47 = $t46 & 1;
if ($t47) { break 2; }
} while (false);
$l20 = __add64($l20, -1);
$l3 = ($l3 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t48 = __loadI64($l1 + 8);
$l5 = $t48;
$t49 = ($l5 === 0);
if ($t49) { break 1; }
$t50 = __loadI32($l1);
$l3 = $t50;
break 2;
} while (false);
do {
do {
$t51 = __loadI64($l1 + 152);
$l5 = $t51;
$t52 = (((int)(($l5 === 0))) === 0);
if ($t52) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t53 = F270::run($l5, 1, 593243447);
$l3 = ($t53 & 0xFFFFFFFF);
} while (false);
do {
$t54 = __loadI64($l1 + 16);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l1);
F85::run($t56);
} while (false);
__storeI64($l1 + 16, $l5);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
} while (false);
$t57 = !__ltu64($l13, $l5);
if ($t57) { break 9; }
do {
$t58 = __loadI64($l1 + 16);
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l5);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l3);
F1292::run(($l2 + 120) & 0xFFFFFFFF, $l5, $l5, 593243447);
$t60 = __loadI32($l2 + 120);
$l3 = $t60;
$t61 = __loadI64($l2 + 128);
$l5 = $t61;
$t62 = __loadI64($l2 + 136);
__storeI64($l1 + 16, $t62);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l3);
} while (false);
__storeI328((($l3 + $l14) & 0xFFFFFFFF), 1);
} while (false);
$t63 = __loadI64($l11 + 1192);
$t64 = !__ltu64($l16, $t63);
if ($t64) { break 9; }
do {
$t65 = __loadI32($l11 + 1184);
$t66 = __loadI3216U((($t65 + $l18) & 0xFFFFFFFF));
$l3 = $t66;
$t67 = ($l3 !== 65535);
if ($t67) { break 1; }
$t68 = F279::run($l11, $l19);
$l3 = $t68;
} while (false);
$l24 = 0.0;
do {
$t69 = __loadI64($l1 + 176);
$t70 = !__ltu64($l13, $t69);
if ($t70) { break 1; }
$t71 = __loadI32($l1 + 168);
$t72 = __loadF64((($t71 + (($l14 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t72;
} while (false);
$t73 = __loadF64($l1 + 248);
$t74 = __loadF64($l1 + 240);
$t75 = __loadF64($l1 + 232);
$l24 = $l12 + ($t74 + (__fdiv((($l24 + ((float)($l3 & 65535))) * $t75), (1000.0))));
$l12 = (($l21 === 32)) ? ($t73 + $l24) : $l24;
$l13 = $l17;
continue 1;
}
} while (false);
do {
$t76 = __loadI64($l1 + 32);
$t77 = ($t76 !== 0);
if ($t77) { break 1; }
$t78 = __loadI328U($l1 + 303);
$t79 = (($t78 & 1) === 0);
if ($t79) { break 1; }
$t80 = __loadI32($l1 + 280);
$l3 = $t80;
$t81 = ($l3 < 14);
if ($t81) { break 1; }
$t82 = __loadI64($l1 + 152);
$l5 = $t82;
$t83 = ($l5 === 0);
if ($t83) { break 1; }
$t84 = __loadI328U($l1 + 288);
$t85 = $t84 & 255;
if ($t85) { break 1; }
$t86 = __loadI328U($l1 + 296);
$t87 = (($t86 & 255) === 0);
if ($t87) { break 1; }
$t88 = __loadF64($l1 + 272);
$t89 = ((\abs($t88)) > (0.0001));
if ($t89) { break 1; }
$t90 = __loadF64($l1 + 232);
$t91 = ($t90 <= (0.0));
if ($t91) { break 1; }
$l20 = __add64($l3, -14);
$t92 = __loadI64($l0 + 32);
$t93 = !__ltu64($l20, $t92);
if ($t93) { break 1; }
$t94 = __loadI32($l0 + 24);
$l15 = ($t94 + (__mul32((($l20 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$t95 = __loadI3216U($l15 + 768);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 120, 0);
F97::run(($l2 + 96) & 0xFFFFFFFF, $l5);
__storeI64($l2 + 88, 0);
$t97 = __loadI32($l1 + 144);
$l3 = $t97;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t98 = ($l5 === 0);
if ($t98) { break 2; }
do {
$t99 = __loadI6416U($l3);
$t100 = F2039::run($l15, $t99, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l20 = $t100;
$t101 = (($l20 & 255) !== 1);
if ($t101) { break 1; }
F1331::run(($l2 + 96) & 0xFFFFFFFF, ((__shru64($l20, 8)) & 0xFFFFFFFF));
$l5 = __add64($l5, -1);
$l3 = ($l3 + 2) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t102 = __loadI64($l2 + 112);
$t103 = ($t102 === 0);
if ($t103) { break 1; }
$t104 = __loadI6432U($l2 + 96);
F85::run($t104);
} while (false);
$t105 = __loadI32($l2 + 120);
$t106 = __loadI64($l2 + 128);
$t107 = __loadI64($l2 + 136);
F2040::run($t105, $t106, $t107);
break 2;
} while (false);
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
do {
$t108 = __loadI328U($l1 + 300);
$t109 = ($t108 !== 1);
if ($t109) { break 1; }
$t110 = __loadI64($l1 + 200);
$l6 = $t110;
$t111 = ($l6 === 0);
if ($t111) { break 1; }
$t112 = __loadI32($l1 + 192);
$l3 = ($t112 + 8) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t113 = !__ltu64($l5, $l6);
if ($t113) { break 2; }
do {
$t114 = __loadF32($l3);
$l26 = $t114;
$t115 = F2039::run($l15, (($l26 > (0.0))) ? ((__sat_u32($l26))) : 0, ($l2 + 120) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l20 = $t115;
$t116 = (($l20 & 255) !== 1);
if ($t116) { break 1; }
F1331::run(($l2 + 64) & 0xFFFFFFFF, ((__shru64($l20, 8)) & 0xFFFFFFFF));
$l5 = __add64($l5, 3);
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t117 = __loadI64($l2 + 80);
$t118 = ($t117 === 0);
if ($t118) { break 1; }
$t119 = __loadI6432U($l2 + 64);
F85::run($t119);
} while (false);
do {
$t120 = __loadI64($l2 + 112);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$t122 = __loadI6432U($l2 + 96);
F85::run($t122);
} while (false);
$t123 = __loadI32($l2 + 120);
$t124 = __loadI64($l2 + 128);
$t125 = __loadI64($l2 + 136);
F2040::run($t123, $t124, $t125);
break 2;
} while (false);
do {
$t126 = __loadI64($l2 + 128);
$t127 = ($t126 !== 0);
if ($t127) { break 1; }
do {
$t128 = __loadI64($l2 + 80);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI6432U($l2 + 64);
F85::run($t130);
} while (false);
do {
$t131 = __loadI64($l2 + 112);
$t132 = ($t131 === 0);
if ($t132) { break 1; }
$t133 = __loadI6432U($l2 + 96);
F85::run($t133);
} while (false);
$t134 = __loadI32($l2 + 120);
$t135 = __loadI64($l2 + 136);
F2040::run($t134, 0, $t135);
break 2;
} while (false);
$t136 = __loadI32($l1 + 48);
$t137 = __loadI64($l1 + 56);
$t138 = __loadI64($l1 + 64);
F2040::run($t136, $t137, $t138);
$t139 = __loadI64($l2 + 136);
__storeI64($l1 + 64, $t139);
$t140 = __loadI64($l2 + 128);
__storeI64($l1 + 56, $t140);
$t141 = __loadI64($l2 + 120);
__storeI64($l1 + 48, $t141);
$l3 = ($l1 + 72) & 0xFFFFFFFF;
do {
$t142 = __loadI64($l1 + 88);
$t143 = ($t142 === 0);
if ($t143) { break 1; }
$t144 = __loadI6432U($l3);
F85::run($t144);
} while (false);
$t145 = __loadI64($l2 + 112);
__storeI64($l3 + 16, $t145);
$t146 = __loadI64($l2 + 104);
__storeI64($l3 + 8, $t146);
$t147 = __loadI64($l2 + 96);
__storeI64($l3, $t147);
$l3 = ($l1 + 96) & 0xFFFFFFFF;
do {
$t148 = __loadI64($l1 + 112);
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U($l3);
F85::run($t150);
} while (false);
$t151 = __loadI64($l2 + 80);
__storeI64($l3 + 16, $t151);
$t152 = __loadI64($l2 + 72);
__storeI64($l3 + 8, $t152);
$t153 = __loadI64($l2 + 64);
__storeI64($l3, $t153);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
F45::run(296621723, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(296621723, 179);
throw new \RuntimeException('wasm trap: unreachable');
}
}
