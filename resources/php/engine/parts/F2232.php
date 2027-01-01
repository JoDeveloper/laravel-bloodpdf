<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2232 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l41 = 0;
$l42 = 0.0;
$l43 = 0;
$l9 = ($__bloodpdfEngineG0 - 1488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
$t0 = __loadI328U($l0 + 866);
$t1 = $t0;
if ($t1) { break 1; }
F2230::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l2, $l3, $l4, $l7, $l8);
F2506::run(($l9 + 632) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 488) & 0xFFFFFFFF, $l1, 144);
F371::run(($l9 + 488) & 0xFFFFFFFF);
$t2 = __loadI64($l0 + 496);
$l3 = $t2;
$t3 = __loadI328U($l0 + 560);
$l10 = $t3;
F65::run(($l9 + 232) & 0xFFFFFFFF, ($l0 + 512) & 0xFFFFFFFF);
$t4 = __loadI64($l9 + 248);
$l8 = $t4;
__storeI64($l9 + 960, $l8);
$t5 = __loadI64($l9 + 240);
$l11 = $t5;
__storeI64($l9 + 952, $l11);
$t6 = __loadI32($l9 + 236);
__storeI32($l9 + 948, $t6);
$t7 = __loadI32($l9 + 232);
$l4 = $t7;
__storeI32($l9 + 944, $l4);
$l1 = (int)((((($l10 + 4294967295) & 0xFFFFFFFF) & 255) < 3));
$l7 = (int)(($l3 === 0));
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t8 = __ltu64(18, (($l2) ? ((__shru64($l8, 56)) & 31) : $l11));
if ($t8) { break 1; }
$l4 = 1061065;
$l3 = 20;
$l12 = 1061086;
$l13 = 0;
$l14 = 17;
$t9 = ($l8 < 1);
if ($t9) { break 2; }
F64::run(($l9 + 944) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t10 = __loadI328U((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l4));
$t11 = (((($t10 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t11) { break 1; }
$l2 = (($l8 < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $l4;
$t12 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t13 = (((($t12 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t13) { break 1; }
$t14 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t15 = (((($t14 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t15) { break 1; }
$l2 = (int)(($l8 < -6917529027641081856));
$t16 = __loadI328U((((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l4) + 3) & 0xFFFFFFFF));
$t17 = (((($t16 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t17) { break 1; }
$t18 = __loadI328U((($l2) ? ((($l9 + 944) & 0xFFFFFFFF) | 4) : (($l4 + 4) & 0xFFFFFFFF)));
$t19 = ($t18 !== 45);
if ($t19) { break 1; }
$l15 = (($l9 + 944) & 0xFFFFFFFF) | 5;
$l2 = (int)(($l8 < -6917529027641081856));
$t20 = __loadI328U((($l2) ? $l15 : (($l4 + 5) & 0xFFFFFFFF)));
$t21 = (((($t20 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t21) { break 1; }
$l16 = (($l9 + 944) & 0xFFFFFFFF) | 6;
$t22 = __loadI328U((($l2) ? $l16 : (($l4 + 6) & 0xFFFFFFFF)));
$t23 = (((($t22 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t23) { break 1; }
$l2 = (int)(($l8 < -6917529027641081856));
$t24 = __loadI328U((((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l4) + 7) & 0xFFFFFFFF));
$t25 = ($t24 !== 45);
if ($t25) { break 1; }
$l17 = ($l9 + 952) & 0xFFFFFFFF;
$t26 = __loadI328U((($l2) ? $l17 : (($l4 + 8) & 0xFFFFFFFF)));
$t27 = (((($t26 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t27) { break 1; }
$l12 = ((($l9 + 944) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l2 = (int)(($l8 < -6917529027641081856));
$t28 = __loadI328U((($l2) ? $l12 : (($l4 + 9) & 0xFFFFFFFF)));
$t29 = (((($t28 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t29) { break 1; }
do {
$t30 = __loadI328U((((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l4) + 10) & 0xFFFFFFFF));
$l2 = $t30;
$t31 = ($l2 === 32);
if ($t31) { break 1; }
$t32 = ($l2 === 116);
if ($t32) { break 1; }
$t33 = ($l2 !== 84);
if ($t33) { break 2; }
} while (false);
$l18 = ((($l9 + 944) & 0xFFFFFFFF) + 11) & 0xFFFFFFFF;
$l2 = (int)(($l8 < -6917529027641081856));
$t34 = __loadI328U((($l2) ? $l18 : (($l4 + 11) & 0xFFFFFFFF)));
$t35 = (((($t34 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t35) { break 1; }
$l19 = ((($l9 + 944) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t36 = __loadI328U((($l2) ? $l19 : (($l4 + 12) & 0xFFFFFFFF)));
$t37 = (((($t36 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t37) { break 1; }
$l2 = (int)(($l8 < -6917529027641081856));
$t38 = __loadI328U((((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l4) + 13) & 0xFFFFFFFF));
$t39 = ($t38 !== 58);
if ($t39) { break 1; }
$l20 = ((($l9 + 944) & 0xFFFFFFFF) + 14) & 0xFFFFFFFF;
$t40 = __loadI328U((($l2) ? $l20 : (($l4 + 14) & 0xFFFFFFFF)));
$t41 = (((($t40 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t41) { break 1; }
$l21 = ((($l9 + 944) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF;
$l2 = (int)(($l8 < -6917529027641081856));
$t42 = __loadI328U((($l2) ? $l21 : (($l4 + 15) & 0xFFFFFFFF)));
$t43 = (((($t42 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t43) { break 1; }
$t44 = __loadI328U((($l2) ? (($l9 + 960) & 0xFFFFFFFF) : (($l4 + 16) & 0xFFFFFFFF)));
$t45 = ($t44 !== 58);
if ($t45) { break 1; }
$l2 = ((($l9 + 944) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l22 = (int)(($l8 < -6917529027641081856));
$t46 = __loadI328U((($l22) ? $l2 : (($l4 + 17) & 0xFFFFFFFF)));
$t47 = (((($t46 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t47) { break 1; }
$l23 = ((($l9 + 944) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF;
$t48 = __loadI328U((($l22) ? $l23 : (($l4 + 18) & 0xFFFFFFFF)));
$t49 = (((($t48 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t49) { break 2; }
} while (false);
$l4 = 1061065;
$l3 = 20;
$l12 = 1061086;
$l13 = 0;
$l14 = 17;
$t50 = ($l8 < 1);
if ($t50) { break 2; }
F64::run(($l9 + 944) & 0xFFFFFFFF);
break 2;
} while (false);
F97::run(($l9 + 752) & 0xFFFFFFFF, 28);
F97::run(($l9 + 728) & 0xFFFFFFFF, 28);
F98::run(($l9 + 728) & 0xFFFFFFFF, 1087418, 2);
$l4 = 0;
$l8 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l8 === 0);
if ($t51) { break 2; }
$t52 = __loadI32($l9 + 944);
$t53 = __loadI64($l9 + 960);
$t54 = __loadI328U(((((($t53 < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t52) + $l4) & 0xFFFFFFFF));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t54);
$t55 = __loadI32($l9 + 944);
$t56 = __loadI64($l9 + 960);
$t57 = __loadI328U(((((($t56 < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t55) + $l4) & 0xFFFFFFFF));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t57);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F99::run(($l9 + 752) & 0xFFFFFFFF, 45);
$t58 = __loadI32($l9 + 944);
$t59 = __loadI64($l9 + 960);
$t60 = __loadI328U(((($t59 < -6917529027641081856)) ? $l15 : (($t58 + 5) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t60);
$t61 = __loadI32($l9 + 944);
$t62 = __loadI64($l9 + 960);
$t63 = __loadI328U(((($t62 < -6917529027641081856)) ? $l16 : (($t61 + 6) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t63);
$t64 = __loadI32($l9 + 944);
$t65 = __loadI64($l9 + 960);
$t66 = __loadI328U(((($t65 < -6917529027641081856)) ? $l15 : (($t64 + 5) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t66);
$t67 = __loadI32($l9 + 944);
$t68 = __loadI64($l9 + 960);
$t69 = __loadI328U(((($t68 < -6917529027641081856)) ? $l16 : (($t67 + 6) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t69);
F99::run(($l9 + 752) & 0xFFFFFFFF, 45);
$t70 = __loadI32($l9 + 944);
$t71 = __loadI64($l9 + 960);
$t72 = __loadI328U(((($t71 < -6917529027641081856)) ? $l17 : (($t70 + 8) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t72);
$t73 = __loadI32($l9 + 944);
$t74 = __loadI64($l9 + 960);
$t75 = __loadI328U(((($t74 < -6917529027641081856)) ? $l12 : (($t73 + 9) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t75);
$t76 = __loadI32($l9 + 944);
$t77 = __loadI64($l9 + 960);
$t78 = __loadI328U(((($t77 < -6917529027641081856)) ? $l17 : (($t76 + 8) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t78);
$t79 = __loadI32($l9 + 944);
$t80 = __loadI64($l9 + 960);
$t81 = __loadI328U(((($t80 < -6917529027641081856)) ? $l12 : (($t79 + 9) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t81);
F99::run(($l9 + 752) & 0xFFFFFFFF, 84);
$t82 = __loadI32($l9 + 944);
$t83 = __loadI64($l9 + 960);
$t84 = __loadI328U(((($t83 < -6917529027641081856)) ? $l18 : (($t82 + 11) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t84);
$t85 = __loadI32($l9 + 944);
$t86 = __loadI64($l9 + 960);
$t87 = __loadI328U(((($t86 < -6917529027641081856)) ? $l19 : (($t85 + 12) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t87);
$t88 = __loadI32($l9 + 944);
$t89 = __loadI64($l9 + 960);
$t90 = __loadI328U(((($t89 < -6917529027641081856)) ? $l18 : (($t88 + 11) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t90);
$t91 = __loadI32($l9 + 944);
$t92 = __loadI64($l9 + 960);
$t93 = __loadI328U(((($t92 < -6917529027641081856)) ? $l19 : (($t91 + 12) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t93);
F99::run(($l9 + 752) & 0xFFFFFFFF, 58);
$t94 = __loadI32($l9 + 944);
$t95 = __loadI64($l9 + 960);
$t96 = __loadI328U(((($t95 < -6917529027641081856)) ? $l20 : (($t94 + 14) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t96);
$t97 = __loadI32($l9 + 944);
$t98 = __loadI64($l9 + 960);
$t99 = __loadI328U(((($t98 < -6917529027641081856)) ? $l21 : (($t97 + 15) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t99);
$t100 = __loadI32($l9 + 944);
$t101 = __loadI64($l9 + 960);
$t102 = __loadI328U(((($t101 < -6917529027641081856)) ? $l20 : (($t100 + 14) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t102);
$t103 = __loadI32($l9 + 944);
$t104 = __loadI64($l9 + 960);
$t105 = __loadI328U(((($t104 < -6917529027641081856)) ? $l21 : (($t103 + 15) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t105);
F99::run(($l9 + 752) & 0xFFFFFFFF, 58);
$t106 = __loadI32($l9 + 944);
$t107 = __loadI64($l9 + 960);
$t108 = __loadI328U(((($t107 < -6917529027641081856)) ? $l2 : (($t106 + 17) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t108);
$t109 = __loadI32($l9 + 944);
$t110 = __loadI64($l9 + 960);
$t111 = __loadI328U(((($t110 < -6917529027641081856)) ? $l23 : (($t109 + 18) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t111);
$t112 = __loadI32($l9 + 944);
$t113 = __loadI64($l9 + 960);
$t114 = __loadI328U(((($t113 < -6917529027641081856)) ? $l2 : (($t112 + 17) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t114);
$t115 = __loadI32($l9 + 944);
$t116 = __loadI64($l9 + 960);
$t117 = __loadI328U(((($t116 < -6917529027641081856)) ? $l23 : (($t115 + 18) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t117);
do {
do {
do {
do {
$t118 = __loadI64($l9 + 960);
$l8 = $t118;
$t119 = __loadI64($l9 + 952);
$l4 = (int)(($l8 < -6917529027641081856));
$t120 = __ltu64(24, (($l4) ? ((__shru64($l8, 56)) & 31) : $t119));
if ($t120) { break 1; }
$t121 = ($l8 >= 1);
if ($t121) { break 2; }
break 3;
} while (false);
do {
do {
$t122 = __loadI32($l9 + 944);
$l2 = $t122;
$t123 = __loadI328U((((($l4) ? (($l9 + 944) & 0xFFFFFFFF) : $l2) + 19) & 0xFFFFFFFF));
$l15 = $t123;
$t124 = ($l15 + 4294967253) & 0xFFFFFFFF;
if ($t124 === 0) { break 1; } elseif ($t124 === 1) { break 2; } elseif ($t124 === 2) { break 1; } else { break 2; }
} while (false);
do {
do {
do {
do {
do {
$l16 = ((($l9 + 944) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l4 = (int)(($l8 < -6917529027641081856));
$t125 = __loadI328U((($l4) ? $l16 : (($l2 + 20) & 0xFFFFFFFF)));
$t126 = (((($t125 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t126) { break 1; }
$l17 = ((($l9 + 944) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF;
$t127 = __loadI328U((($l4) ? $l17 : (($l2 + 21) & 0xFFFFFFFF)));
$t128 = (((($t127 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t128) { break 2; }
$l4 = (int)(($l8 < -6917529027641081856));
$t129 = __loadI328U((((($l4) ? (($l9 + 944) & 0xFFFFFFFF) : $l2) + 22) & 0xFFFFFFFF));
$t130 = ($t129 !== 58);
if ($t130) { break 3; }
$l12 = ((($l9 + 944) & 0xFFFFFFFF) + 23) & 0xFFFFFFFF;
$t131 = __loadI328U((($l4) ? $l12 : (($l2 + 23) & 0xFFFFFFFF)));
$t132 = (((($t131 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t132) { break 4; }
$l18 = ((($l9 + 944) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t133 = __loadI328U(((($l8 < -6917529027641081856)) ? $l18 : (($l2 + 24) & 0xFFFFFFFF)));
$t134 = (((($t133 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t134) { break 5; }
F99::run(($l9 + 752) & 0xFFFFFFFF, $l15);
$t135 = __loadI32($l9 + 944);
$t136 = __loadI64($l9 + 960);
$t137 = __loadI328U(((($t136 < -6917529027641081856)) ? $l16 : (($t135 + 20) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t137);
$t138 = __loadI32($l9 + 944);
$t139 = __loadI64($l9 + 960);
$t140 = __loadI328U(((($t139 < -6917529027641081856)) ? $l17 : (($t138 + 21) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t140);
F99::run(($l9 + 752) & 0xFFFFFFFF, 58);
$t141 = __loadI32($l9 + 944);
$t142 = __loadI64($l9 + 960);
$t143 = __loadI328U(((($t142 < -6917529027641081856)) ? $l12 : (($t141 + 23) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t143);
$t144 = __loadI32($l9 + 944);
$t145 = __loadI64($l9 + 960);
$t146 = __loadI328U(((($t145 < -6917529027641081856)) ? $l18 : (($t144 + 24) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t146);
F99::run(($l9 + 728) & 0xFFFFFFFF, $l15);
$t147 = __loadI32($l9 + 944);
$t148 = __loadI64($l9 + 960);
$t149 = __loadI328U(((($t148 < -6917529027641081856)) ? $l16 : (($t147 + 20) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t149);
$t150 = __loadI32($l9 + 944);
$t151 = __loadI64($l9 + 960);
$t152 = __loadI328U(((($t151 < -6917529027641081856)) ? $l17 : (($t150 + 21) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t152);
$l4 = 39;
F99::run(($l9 + 728) & 0xFFFFFFFF, 39);
$t153 = __loadI32($l9 + 944);
$t154 = __loadI64($l9 + 960);
$t155 = __loadI328U(((($t154 < -6917529027641081856)) ? $l12 : (($t153 + 23) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t155);
$t156 = __loadI32($l9 + 944);
$t157 = __loadI64($l9 + 960);
$l8 = $t157;
$t158 = __loadI328U(((($l8 < -6917529027641081856)) ? $l18 : (($t156 + 24) & 0xFFFFFFFF)));
$l2 = $t158;
do {
$t159 = ($l8 < 1);
if ($t159) { break 1; }
F64::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
F99::run(($l9 + 728) & 0xFFFFFFFF, $l2);
break 9;
} while (false);
$t160 = ($l8 >= 1);
if ($t160) { break 6; }
break 7;
} while (false);
$t161 = ($l8 >= 1);
if ($t161) { break 5; }
break 6;
} while (false);
$t162 = ($l8 >= 1);
if ($t162) { break 4; }
break 5;
} while (false);
$t163 = ($l8 >= 1);
if ($t163) { break 3; }
break 4;
} while (false);
$t164 = ($l8 >= 1);
if ($t164) { break 2; }
break 3;
} while (false);
$t165 = ($l8 < 1);
if ($t165) { break 2; }
} while (false);
F64::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
$l4 = 90;
F99::run(($l9 + 752) & 0xFFFFFFFF, 90);
} while (false);
F99::run(($l9 + 728) & 0xFFFFFFFF, $l4);
F267::run(($l9 + 208) & 0xFFFFFFFF, ($l9 + 752) & 0xFFFFFFFF);
$t166 = __loadI64($l9 + 224);
$l8 = $t166;
$t167 = __loadI64($l9 + 216);
$l3 = $t167;
$t168 = __loadI32($l9 + 208);
$l4 = $t168;
F267::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 728) & 0xFFFFFFFF);
$t169 = __loadI64($l9 + 200);
$l13 = $t169;
$t170 = __loadI64($l9 + 192);
$l14 = $t170;
$t171 = __loadI32($l9 + 184);
$l12 = $t171;
break 2;
} while (false);
$l8 = 0;
} while (false);
$l21 = $l7 | $l1;
__storeI64($l9 + 480, $l8);
__storeI64($l9 + 472, $l3);
$l24 = 0;
__storeI32($l9 + 468, 0);
__storeI32($l9 + 464, $l4);
__storeI64($l9 + 456, $l13);
__storeI64($l9 + 448, $l14);
__storeI32($l9 + 444, 0);
__storeI32($l9 + 440, $l12);
$l23 = 0;
do {
do {
do {
do {
$t172 = (($l10 & 255) === 0);
if ($t172) { break 1; }
do {
do {
$t173 = ($l21 === 0);
if ($t173) { break 1; }
$l25 = 0;
$l15 = 1298368;
break 2;
} while (false);
$t174 = __loadI32($l0 + 488);
$t175 = __loadI64($l0 + 496);
$l25 = $t175;
$l15 = (($l25 === 0)) ? 1298368 : $t174;
} while (false);
$t176 = __loadI328U($l0 + 560);
$l1 = $t176;
__fill($__bloodpdfEngineM, ($l9 + 944) & 0xFFFFFFFF, 0, 56);
do {
do {
$t177 = __loadI64($l9 + 600);
$l8 = $t177;
$t178 = __loadI64($l9 + 592);
$l7 = (int)(($l8 < -6917529027641081856));
$l3 = ($l7) ? ((__shru64($l8, 56)) & 31) : $t178;
$t179 = ($l3 === 0);
if ($t179) { break 1; }
__storeI64($l9 + 1424, $l3);
__storeI32($l9 + 1420, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1432, ($l4) ? 0 : -5764607523034234880);
$t180 = __loadI32($l9 + 584);
__storeI32($l9 + 1416, ($l7) ? (($l9 + 584) & 0xFFFFFFFF) : $t180);
$t181 = $l4;
if ($t181) { break 2; }
F73::run(($l9 + 1416) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1432, 0);
__storeI64($l9 + 1424, 14);
__storeI32($l9 + 1420, 0);
__storeI32($l9 + 1416, 1088481);
} while (false);
$t182 = __loadI64($l9 + 1432);
$l3 = $t182;
do {
do {
$t183 = __loadI64($l9 + 624);
$l8 = $t183;
$t184 = __loadI64($l9 + 616);
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? ((__shru64($l8, 56)) & 31) : $t184;
$t185 = ($l11 === 0);
if ($t185) { break 1; }
__storeI64($l9 + 1400, $l11);
__storeI32($l9 + 1396, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1408, ($l4) ? 0 : -5764607523034234880);
$t186 = __loadI32($l9 + 608);
__storeI32($l9 + 1392, ($l7) ? (($l9 + 608) & 0xFFFFFFFF) : $t186);
$t187 = $l4;
if ($t187) { break 2; }
F73::run(($l9 + 1392) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1408, 0);
__storeI64($l9 + 1400, 27);
__storeI32($l9 + 1396, 0);
__storeI32($l9 + 1392, 1089248);
} while (false);
$t188 = __loadI64($l9 + 1408);
$l8 = $t188;
F97::run(($l9 + 1440) & 0xFFFFFFFF, 2048);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1090581, 17);
F99::run(($l9 + 1440) & 0xFFFFFFFF, 239);
F99::run(($l9 + 1440) & 0xFFFFFFFF, 187);
F99::run(($l9 + 1440) & 0xFFFFFFFF, 191);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096753, 34);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096831, 37);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096933, 67);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097300, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097148, 47);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097196, 44);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1091158, 43);
do {
do {
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t189 = (($l7 & 255) > 5);
if ($t189) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1091107, 50);
break 2;
} while (false);
$t190 = (($l1 & 255) !== 7);
if ($t190) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1091054, 52);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097067, 2);
do {
$t191 = __loadI64($l9 + 504);
$l11 = $t191;
$t192 = __loadI64($l9 + 496);
$t193 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t192) === 0);
if ($t193) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068221, 51);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 488) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096483, 31);
} while (false);
do {
$t194 = __loadI64($l9 + 528);
$l11 = $t194;
$t195 = __loadI64($l9 + 520);
$t196 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t195) === 0);
if ($t196) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067606, 32);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 512) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095296, 33);
} while (false);
do {
$t197 = __loadI64($l9 + 552);
$l11 = $t197;
$t198 = __loadI64($l9 + 544);
$t199 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t198) === 0);
if ($t199) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068163, 57);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 536) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095872, 37);
} while (false);
do {
$t200 = __loadI64($l9 + 576);
$l11 = $t200;
$t201 = __loadI64($l9 + 568);
$t202 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t201) === 0);
if ($t202) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067467, 17);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 560) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095222, 16);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067503, 17);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
do {
$t203 = ($l8 < 1);
if ($t203) { break 1; }
F64::run(($l9 + 1392) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095330, 16);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067535, 20);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1416) & 0xFFFFFFFF);
do {
$t204 = ($l3 < 1);
if ($t204) { break 1; }
F64::run(($l9 + 1416) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095965, 19);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067680, 19);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096078, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067660, 19);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096059, 18);
do {
do {
$l7 = $l7 & 255;
$t205 = ($l7 > 5);
if ($t205) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067367, 16);
F665::run(($l9 + 1440) & 0xFFFFFFFF, (($l7 < 3)) ? 2 : (((((($l1 + 4294967292) & 0xFFFFFFFF) & 255) < 3)) ? 3 : 0));
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095206, 15);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067766, 23);
$t206 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1218408);
F98::run(($l9 + 1440) & 0xFFFFFFFF, $t206, 1);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096515, 22);
break 2;
} while (false);
$t207 = (($l1 & 255) !== 7);
if ($t207) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095171, 34);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095910, 21);
do {
$t208 = (((($l1 + 4294967292) & 0xFFFFFFFF) & 255) > 2);
if ($t208) { break 1; }
$l26 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t209 = ($l26 !== $l25);
if ($t209) { break 1; }
$l7 = 0;
break 6;
} while (false);
$l4 = ($l15 + (__mul32((($l26 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t210 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t210;
$t211 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l8 < -6917529027641081856));
$l11 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t211;
$l8 = 0;
$t212 = __loadI32($l4);
$l2 = ($l1) ? $l4 : $t212;
$l1 = $l2;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t213 = ($l11 === $l8);
if ($t213) { break 2; }
$l8 = __add64($l8, 1);
$t214 = __loadI328U($l1);
$l7 = $t214;
$l3 = (($l7 === 92)) ? $l8 : ((($l7 === 47)) ? $l8 : $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = __sub64($l11, $l3);
$t215 = __ltu64($l11, $l8);
if ($t215) { break 2; }
$l26 = __add64($l26, 1);
F97::run(($l9 + 920) & 0xFFFFFFFF, $l8);
$l8 = (__ltu64($l11, $l8)) ? 0 : $l8;
$l1 = ($l2 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t216 = ($l8 === 0);
if ($t216) { break 2; }
$t217 = __loadI328U($l1);
$l7 = $t217;
F99::run(($l9 + 920) & 0xFFFFFFFF, ((((($l7 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l7 | 32) : $l7);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F267::run(($l9 + 160) & 0xFFFFFFFF, ($l9 + 920) & 0xFFFFFFFF);
$l1 = 0;
__storeI32($l9 + 1116, 0);
$t218 = __loadI64($l9 + 176);
$l8 = $t218;
__storeI64($l9 + 1128, $l8);
$t219 = __loadI64($l9 + 168);
$l3 = $t219;
__storeI64($l9 + 1120, $l3);
$t220 = __loadI32($l9 + 160);
$l7 = $t220;
__storeI32($l9 + 1112, $l7);
do {
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$l3 = ($l2) ? ((__shru64($l8, 56)) & 31) : $l3;
$l27 = __add64($l3, -12);
$t221 = !__ltu64(1, $l27);
if ($t221) { break 1; }
$t222 = ($l3 !== 19);
if ($t222) { break 2; }
$t223 = F21::run(($l2) ? (($l9 + 1112) & 0xFFFFFFFF) : $l7, 1055605, 19);
$t224 = $t223;
if ($t224) { break 2; }
$l1 = 1;
$t225 = ($l8 >= 1);
if ($t225) { break 3; }
break 4;
} while (false);
do {
do {
$t226 = ($l27 & 0xFFFFFFFF);
if ($t226 === 0) { break 1; } elseif ($t226 === 1) { break 2; } else { break 1; }
} while (false);
$t227 = F21::run(($l2) ? (($l9 + 1112) & 0xFFFFFFFF) : $l7, 1055578, 12);
$t228 = $t227;
if ($t228) { break 2; }
$l1 = 1;
$t229 = ($l8 >= 1);
if ($t229) { break 3; }
break 4;
} while (false);
$t230 = F21::run(($l2) ? (($l9 + 1112) & 0xFFFFFFFF) : $l7, 1055591, 13);
$l1 = (int)(($t230 === 0));
} while (false);
$t231 = ($l8 < 1);
if ($t231) { break 2; }
} while (false);
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
$t232 = __loadI32($l4 + 72);
$t233 = __loadI64($l4 + 80);
$l8 = $t233;
$l2 = (($l8 === 0)) ? 1298368 : $t232;
$t234 = F1904::run($l2, $l8, 1218384);
$l7 = $t234;
do {
$t235 = $l1;
if ($t235) { break 1; }
$t236 = (($l7 & 1) === 0);
if ($t236) { continue 2; }
} while (false);
break;
}
do {
$t237 = (((int)(($l11 === 0))) === 0);
if ($t237) { break 1; }
__storeI64($l9 + 1272, 0);
__storeI64($l9 + 1264, 12);
__storeI32($l9 + 1260, 0);
__storeI32($l9 + 1256, 1055578);
break 4;
} while (false);
$t238 = __loadI64($l4 + 16);
$l3 = $t238;
__storeI64($l9 + 1272, $l3);
$t239 = __loadI64($l4 + 8);
__storeI64($l9 + 1264, $t239);
$t240 = __loadI64($l4);
__storeI64($l9 + 1256, $t240);
$t241 = ($l3 > 0);
if ($t241) { break 2; }
$t242 = ($l3 === -5764607523034234880);
if ($t242) { break 2; }
break 3;
} while (false);
F45::run(375335545, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l9 + 1256) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
F1756::run(($l9 + 144) & 0xFFFFFFFF, $l2, $l8, 1223008, 0);
$l11 = $l8;
do {
$t243 = __loadI64($l9 + 144);
$t244 = ($t243 !== 1);
if ($t244) { break 1; }
$t245 = __loadI64($l9 + 152);
$l3 = $t245;
$l11 = __add64($l3, 42);
$t246 = __ltu64($l11, $l3);
if ($t246) { break 6; }
F1756::run(($l9 + 128) & 0xFFFFFFFF, $l2, $l8, 1223032, $l11);
$t247 = __loadI64($l9 + 136);
$t248 = __loadI64($l9 + 128);
$l11 = (($t248 === 1)) ? $t247 : $l8;
} while (false);
$t249 = __ltu64($l8, $l11);
if ($t249) { break 4; }
$t250 = __ltu64($l11, $l3);
if ($t250) { break 4; }
$l7 = 1;
do {
do {
$l4 = ($l2 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = __sub64($l11, $l3);
$t251 = F1904::run($l4, $l3, 1223104);
$t252 = (($t251 & 1) === 0);
if ($t252) { break 1; }
$l8 = 9;
$l1 = 1061458;
break 2;
} while (false);
do {
$t253 = F1904::run($l4, $l3, 1223152);
$t254 = (($t253 & 1) === 0);
if ($t254) { break 1; }
$l8 = 7;
$l1 = 1061166;
break 2;
} while (false);
$l8 = 8;
do {
$t255 = F1904::run($l4, $l3, 1222984);
$t256 = (($t255 & 1) === 0);
if ($t256) { break 1; }
$l1 = 1061185;
break 2;
} while (false);
do {
$t257 = F1904::run($l4, $l3, 1223080);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
$l8 = 5;
$l1 = 1061554;
break 2;
} while (false);
do {
$t259 = F1904::run($l4, $l3, 1223056);
$t260 = (($t259 & 1) === 0);
if ($t260) { break 1; }
$l1 = 1061523;
break 2;
} while (false);
$l1 = 1088341;
$t261 = F1904::run($l4, $l3, 1223176);
$t262 = $t261 & 1;
if ($t262) { break 1; }
$t263 = F1904::run($l4, $l3, 1222960);
} while (false);
$t264 = __loadI64($l9 + 1272);
__storeI64($l9 + 1207, $t264);
$t265 = __loadI64($l9 + 1264);
__storeI64($l9 + 1199, $t265);
$t266 = __loadI64($l9 + 1256);
__storeI64($l9 + 1191, $t266);
} while (false);
__storeI328($l9 + 944, $l7);
$t267 = __loadI64($l9 + 1184);
__storeI64($l9 + 945, $t267);
$t268 = __loadI64($l9 + 1192);
__storeI64($l9 + 953, $t268);
$t269 = __loadI64($l9 + 1200);
__storeI64($l9 + 961, $t269);
$t270 = __loadI64($l9 + 1207);
__storeI64($l9 + 968, $t270);
__storeI64($l9 + 992, 0);
__storeI64($l9 + 984, $l8);
__storeI32($l9 + 980, 0);
__storeI32($l9 + 976, $l1);
__copy($__bloodpdfEngineM, ($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF, 56);
F2507::run(($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF);
$t271 = __loadI328U($l9 + 1184);
$t272 = ($t271 === 0);
if ($t272) { break 1; }
$l1 = ($l9 + 976) & 0xFFFFFFFF;
$t273 = __loadI64($l1);
$l8 = $t273;
__storeI64($l1, 0);
$t274 = __loadI64($l1 + 8);
$l3 = $t274;
__storeI64($l1 + 8, 0);
$t275 = __loadI64($l1 + 16);
$l11 = $t275;
__storeI64($l1 + 16, 0);
$t276 = __loadI64($l9 + 968);
__storeI64($l9 + 1128, $t276);
$t277 = __loadI64($l9 + 960);
__storeI64($l9 + 1120, $t277);
$t278 = __loadI64($l9 + 952);
__storeI64($l9 + 1112, $t278);
__storeI64($l9 + 952, 0);
__storeI64($l9 + 960, 0);
__storeI64($l9 + 968, 0);
__storeI64($l9 + 1256, $l8);
__storeI64($l9 + 1264, $l3);
__storeI64($l9 + 1272, $l11);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097300, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097083, 64);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097241, 58);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096869, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095239, 27);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096028, 14);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096791, 39);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096552, 76);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096629, 110);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095122, 48);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1094997, 28);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095347, 17);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096788, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096393, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096144, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095056, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095634, 100);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096009, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096788, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096331, 61);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096144, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095056, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095735, 136);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096009, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096788, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096208, 56);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096144, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095056, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095384, 135);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096009, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096788, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096265, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096144, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095056, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095520, 113);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096009, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095365, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095026, 29);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096012, 15);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096043, 15);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095267, 28);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095910, 21);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097300, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097001, 68);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096097, 46);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067700, 24);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096459, 23);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095932, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067581, 24);
F953::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095985, 23);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095910, 21);
do {
$t279 = __loadI64($l9 + 1272);
$t280 = ($t279 < 1);
if ($t280) { break 1; }
F64::run(($l9 + 1256) & 0xFFFFFFFF);
} while (false);
$t281 = __loadI64($l9 + 1128);
$t282 = ($t281 < 1);
if ($t282) { break 1; }
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
$l7 = ($l0 + 280) & 0xFFFFFFFF;
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096740, 12);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096538, 13);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067794, 19);
$t283 = __loadI64($l9 + 1456);
$l3 = $t283;
$t284 = __loadI64($l9 + 1448);
$l8 = $t284;
$t285 = __loadI32($l9 + 1440);
$l1 = $t285;
do {
$t286 = __loadI328U($l9 + 944);
$t287 = ($t286 !== 1);
if ($t287) { break 1; }
F2508::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
F977::run(($l9 + 944) & 0xFFFFFFFF, 1246760);
$t288 = __loadI32($l9 + 944);
$l4 = $t288;
$t289 = __loadI64($l9 + 952);
$l11 = $t289;
$t290 = F1077::run($l7, (($l11 === 0)) ? 1298368 : $l4, $l11, (($l8 === 0)) ? 1298368 : $l1, $l8, 0);
$l23 = $t290;
do {
$t291 = __loadI64($l9 + 960);
$t292 = ($t291 === 0);
if ($t292) { break 1; }
F85::run($l4);
} while (false);
$t293 = ($l3 === 0);
if ($t293) { break 1; }
F85::run($l1);
} while (false);
$t294 = __loadI328U($l0 + 560);
$t295 = (((($t294 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t295) { break 3; }
$t296 = __loadI328U($l0 + 865);
$l2 = $t296;
F2125::run(($l9 + 1440) & 0xFFFFFFFF, 1218192);
F1753::run(($l9 + 1416) & 0xFFFFFFFF, 1245176);
F825::run(($l9 + 1392) & 0xFFFFFFFF, 62289, 65536, 71372);
F825::run(($l9 + 1368) & 0xFFFFFFFF, 28578, 14581, 912);
F825::run(($l9 + 1344) & 0xFFFFFFFF, 25241, 46981, 6362);
F825::run(($l9 + 1320) & 0xFFFFFFFF, 9376, 3972, 46799);
F97::run(($l9 + 944) & 0xFFFFFFFF, 16);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1050483, 4);
F655::run(($l9 + 944) & 0xFFFFFFFF, 0);
F655::run(($l9 + 944) & 0xFFFFFFFF, 16777216);
F657::run(($l9 + 944) & 0xFFFFFFFF, 13058);
$t297 = __loadI64($l9 + 960);
$l26 = $t297;
$t298 = __loadI64($l9 + 944);
$l27 = $t298;
$t299 = __loadI64($l9 + 1448);
$l25 = $t299;
$l28 = __add64(((__add64($l25, 3)) & 562949953421308), 240);
$t300 = __loadI64($l9 + 1424);
$l29 = $t300;
$l30 = __add64($l28, ((__add64($l29, 3)) & 562949953421308));
$t301 = __loadI64($l9 + 1400);
$l31 = $t301;
$l32 = __add64($l30, ((__add64($l31, 3)) & 562949953421308));
$t302 = __loadI64($l9 + 1376);
$l33 = $t302;
$l34 = __add64($l32, ((__add64($l33, 3)) & 562949953421308));
$t303 = __loadI64($l9 + 1352);
$l35 = $t303;
$l36 = __add64($l34, ((__add64($l35, 3)) & 562949953421308));
$t304 = __loadI64($l9 + 1328);
$l37 = $t304;
$l11 = __add64($l36, ((__add64($l37, 3)) & 562949953421308));
$t305 = __loadI64($l9 + 952);
$l3 = $t305;
$l8 = __add64($l11, ((__add64($l3, 3)) & 562949953421308));
F97::run(($l9 + 1296) & 0xFFFFFFFF, $l8);
F260::run(($l9 + 1296) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 4098);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1053242, 4);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1093516, 4);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1093113, 4);
F657::run(($l9 + 1296) & 0xFFFFFFFF, 58375);
F657::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F657::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F657::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F657::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F657::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1054136, 4);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 3606446080);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 768802816);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = 44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = ($l8 === 0);
if ($t306) { break 2; }
F99::run(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = __add64($l8, -1);
continue 1;
}
} while (false);
F655::run(($l9 + 1296) & 0xFFFFFFFF, 150994944);
__storeI32($l9 + 1288, 1649693251);
__storeI64($l9 + 1280, 7445666533584687683);
__storeI64($l9 + 1272, 7086512258483247450);
__storeI64($l9 + 1264, 8239433763360370804);
__storeI64($l9 + 1256, 7165352851372602211);
__storeI64($l9 + 1248, $l11);
__storeI64($l9 + 1240, $l11);
__storeI64($l9 + 1232, $l11);
__storeI64($l9 + 1224, $l36);
__storeI64($l9 + 1216, $l34);
__storeI64($l9 + 1208, $l32);
__storeI64($l9 + 1200, $l30);
__storeI64($l9 + 1192, $l28);
__storeI64($l9 + 1184, 240);
__storeI64($l9 + 1176, $l3);
__storeI64($l9 + 1168, $l3);
__storeI64($l9 + 1160, $l3);
__storeI64($l9 + 1152, $l37);
__storeI64($l9 + 1144, $l35);
__storeI64($l9 + 1136, $l33);
__storeI64($l9 + 1128, $l31);
__storeI64($l9 + 1120, $l29);
__storeI64($l9 + 1112, $l25);
$l1 = ($l9 + 1112) & 0xFFFFFFFF;
$l7 = ($l9 + 1184) & 0xFFFFFFFF;
$l4 = ($l9 + 1256) & 0xFFFFFFFF;
$l8 = 9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t307 = ($l8 === 0);
if ($t307) { break 2; }
$t308 = __loadI32($l4);
F260::run(($l9 + 1296) & 0xFFFFFFFF, $t308);
$t309 = __loadI32($l7);
F260::run(($l9 + 1296) & 0xFFFFFFFF, $t309);
$t310 = __loadI32($l1);
F260::run(($l9 + 1296) & 0xFFFFFFFF, $t310);
$l8 = __add64($l8, -1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t311 = __loadI64($l9 + 1456);
__storeI64($l9 + 960, $t311);
$t312 = __loadI64($l9 + 1448);
__storeI64($l9 + 952, $t312);
$t313 = __loadI64($l9 + 1440);
__storeI64($l9 + 944, $t313);
$t314 = __loadI64($l9 + 1416);
__storeI64($l9 + 968, $t314);
$t315 = __loadI64($l9 + 1424);
__storeI64($l9 + 976, $t315);
$t316 = __loadI64($l9 + 1432);
__storeI64($l9 + 984, $t316);
$t317 = __loadI64($l9 + 1392);
__storeI64($l9 + 992, $t317);
$t318 = __loadI64($l9 + 1400);
__storeI64($l9 + 1000, $t318);
$t319 = __loadI64($l9 + 1408);
__storeI64($l9 + 1008, $t319);
$t320 = __loadI64($l9 + 1384);
__storeI64($l9 + 1032, $t320);
$t321 = __loadI64($l9 + 1376);
__storeI64($l9 + 1024, $t321);
$t322 = __loadI64($l9 + 1368);
__storeI64($l9 + 1016, $t322);
$t323 = __loadI64($l9 + 1360);
__storeI64($l9 + 1056, $t323);
$t324 = __loadI64($l9 + 1352);
__storeI64($l9 + 1048, $t324);
$t325 = __loadI64($l9 + 1344);
__storeI64($l9 + 1040, $t325);
$t326 = __loadI64($l9 + 1336);
__storeI64($l9 + 1080, $t326);
$t327 = __loadI64($l9 + 1328);
__storeI64($l9 + 1072, $t327);
$t328 = __loadI64($l9 + 1320);
__storeI64($l9 + 1064, $t328);
__storeI64($l9 + 1104, $l26);
__storeI64($l9 + 1096, $l3);
__storeI64($l9 + 1088, $l27);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t329 = ($l8 === 7);
if ($t329) { break 1; }
$l1 = ((($l9 + 944) & 0xFFFFFFFF) + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t330 = __loadI32($l1);
$t331 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = $t331;
F214::run(($l9 + 1296) & 0xFFFFFFFF, (($l3 === 0)) ? 1298368 : $t330, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t332 = __loadI328U($l9 + 1304);
$t333 = (($t332 & 3) === 0);
if ($t333) { break 3; }
F99::run(($l9 + 1296) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
F2509::run(($l9 + 944) & 0xFFFFFFFF);
$t334 = __loadI64($l9 + 1312);
$l3 = $t334;
$t335 = __loadI32($l9 + 1296);
$l1 = $t335;
$t336 = __loadI64($l9 + 1304);
$l8 = $t336;
F977::run(($l9 + 944) & 0xFFFFFFFF, 1244384);
$t337 = __loadI32($l9 + 944);
$l7 = $t337;
$t338 = __loadI64($l9 + 952);
$l11 = $t338;
$t339 = F1077::run(($l0 + 280) & 0xFFFFFFFF, (($l11 === 0)) ? 1298368 : $l7, $l11, (($l8 === 0)) ? 1298368 : $l1, $l8, $l2);
$l24 = $t339;
do {
$t340 = __loadI64($l9 + 960);
$t341 = ($t340 === 0);
if ($t341) { break 1; }
F85::run($l7);
} while (false);
$t342 = ($l3 === 0);
if ($t342) { break 5; }
F85::run($l1);
break 5;
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F48::run(787336019, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(787336019, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t343 = $l21;
if ($t343) { break 1; }
$t344 = __loadI64($l0 + 496);
$l3 = $t344;
$l1 = (int)(($l3 === 0));
$t345 = $l1;
if ($t345) { break 1; }
$t346 = __loadI32($l0 + 488);
$l17 = ($l1) ? 1298368 : $t346;
$l18 = ($l0 + 280) & 0xFFFFFFFF;
$t347 = __loadI328U($l0 + 865);
$l19 = $t347;
$l8 = 0;
F78::run(($l9 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l3, 0, 1940359667);
__storeI64($l9 + 952, 0);
__storeI32($l9 + 948, 0);
$t348 = __loadI64($l9 + 120);
__storeI64($l9 + 960, $t348);
$t349 = __loadI64($l9 + 104);
__storeI6432($l9 + 944, $t349);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t350 = ($l3 === $l8);
if ($t350) { break 2; }
$t351 = F74::run(($l9 + 944) & 0xFFFFFFFF, 8, 1940359667);
__storeI64($t351, $l8);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t352 = __loadI64($l9 + 952);
$l29 = $t352;
$l31 = (__ltu64(1, $l29)) ? $l29 : 1;
$t353 = __loadI32($l9 + 944);
$l16 = $t353;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t354 = ($l28 === $l31);
if ($t354) { break 1; }
$t355 = __loadI64((($l16 + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t355;
$l15 = ($l17 + (__mul32((($l30 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l3 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t356 = (((int)(($l3 === 0))) === 0);
if ($t356) { break 1; }
$l3 = 0;
break 4;
} while (false);
$t357 = __loadI64($l15 + 16);
$l8 = $t357;
$t358 = __loadI64($l15 + 8);
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? ((__shru64($l8, 56)) & 31) : $t358;
$l27 = __add64($l3, -1);
$t359 = __loadI64((($l16 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t359;
$l1 = ($l17 + (__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t360 = __loadI64($l1 + 16);
$l8 = $t360;
$t361 = __loadI64($l1 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
$l26 = ($l4) ? ((__shru64($l8, 56)) & 31) : $t361;
$l8 = (__ltu64($l11, $l26)) ? $l11 : $l26;
$t362 = __loadI32($l1);
$l1 = ($l4) ? $l1 : $t362;
$t363 = __loadI32($l15);
$l7 = ($l7) ? $l15 : $t363;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t364 = ($l8 === 0);
if ($t364) { break 2; }
$l8 = __add64($l8, -1);
$t365 = __loadI328U($l1);
$l4 = $t365;
$t366 = __loadI328U($l7);
$l2 = $t366;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t367 = ($l2 === $l4);
if ($t367) { continue 1; }
break;
}
$t368 = ($l2 >= $l4);
if ($t368) { break 5; }
break 2;
} while (false);
$t369 = !__ltu64($l11, $l26);
if ($t369) { break 4; }
} while (false);
__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
$l3 = $l27;
continue 1;
}
} while (false);
$l38 = 0;
do {
$l39 = (int)(($l29 === 0));
$t370 = $l39;
if ($t370) { break 1; }
F78::run(($l9 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, $l29, 0, 1940359667);
$t371 = __loadI32($l9 + 80);
$l38 = $t371;
} while (false);
F97::run(($l9 + 800) & 0xFFFFFFFF, __add64((__mul64($l29, 48)), 64));
F98::run(($l9 + 800) & 0xFFFFFFFF, 1060755, 29);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t372 = ($l3 === $l29);
if ($t372) { break 1; }
$l2 = ($l3 & 0xFFFFFFFF);
$t373 = __loadI32((($l16 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = ($l17 + (__mul32($t373, 104))) & 0xFFFFFFFF;
$t374 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t374;
$t375 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l8 < -6917529027641081856));
$l11 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t375;
$t376 = (((int)(($l11 === 0))) === 0);
if ($t376) { break 2; }
__storeI64($l9 + 1432, 0);
__storeI64($l9 + 1424, 14);
__storeI32($l9 + 1420, 0);
__storeI32($l9 + 1416, 1054756);
break 3;
} while (false);
do {
$t377 = __loadI64($l9 + 960);
$t378 = ($t377 === 0);
if ($t378) { break 1; }
F85::run($l16);
} while (false);
F98::run(($l9 + 800) & 0xFFFFFFFF, 1067988, 8);
$t379 = F847::run($l18, ($l9 + 800) & 0xFFFFFFFF);
$l30 = ($t379 << (32 & 63)) | 1;
break 7;
} while (false);
__storeI64($l9 + 1424, $l11);
__storeI32($l9 + 1420, 0);
__storeI64($l9 + 1432, (($l8 === 0)) ? 0 : -5764607523034234880);
$t380 = __loadI32($l4);
__storeI32($l9 + 1416, ($l1) ? $l4 : $t380);
$t381 = ($l8 === 0);
if ($t381) { break 1; }
F73::run(($l9 + 1416) & 0xFFFFFFFF);
} while (false);
$l3 = __add64($l3, 1);
$t382 = __loadI64($l9 + 1432);
$l8 = $t382;
__storeI64($l9 + 1200, $l8);
$t383 = __loadI64($l9 + 1416);
__storeI64($l9 + 1184, $t383);
$t384 = __loadI64($l9 + 1424);
$l11 = $t384;
__storeI64($l9 + 1192, $l11);
$l1 = (int)(($l8 < -6917529027641081856));
$l8 = ($l1) ? ((__shru64($l8, 56)) & 31) : $l11;
F97::run(($l9 + 1464) & 0xFFFFFFFF, $l8);
$t385 = __loadI32($l9 + 1184);
$l1 = ($l1) ? (($l9 + 1184) & 0xFFFFFFFF) : $t385;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t386 = ($l8 === 0);
if ($t386) { break 2; }
$t387 = __loadI328U($l1);
$l7 = $t387;
F99::run(($l9 + 1464) & 0xFFFFFFFF, ((((($l7 + 4294967264) & 0xFFFFFFFF) & 255) < 95)) ? $l7 : 95);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t388 = __loadI64($l9 + 1472);
$t389 = ($t388 !== 0);
if ($t389) { break 1; }
$l11 = 0;
$l8 = 14;
$l1 = 1054756;
$t390 = __loadI64($l9 + 1480);
$t391 = ($t390 === 0);
if ($t391) { break 2; }
$t392 = __loadI6432U($l9 + 1464);
F85::run($t392);
break 2;
} while (false);
F267::run(($l9 + 56) & 0xFFFFFFFF, ($l9 + 1464) & 0xFFFFFFFF);
$t393 = __loadI64($l9 + 72);
$l11 = $t393;
$t394 = __loadI64($l9 + 64);
$l8 = $t394;
$t395 = __loadI32($l9 + 56);
$l1 = $t395;
} while (false);
__storeI32($l9 + 1116, 0);
__storeI32($l9 + 1112, $l1);
__storeI64($l9 + 1120, $l8);
__storeI64($l9 + 1128, $l11);
do {
do {
$t396 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l8 = $t396;
$t397 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
$l1 = (int)(($l8 < -6917529027641081856));
$l26 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t397;
$t398 = (((int)(($l26 === 0))) === 0);
if ($t398) { break 1; }
$l26 = 0;
__storeI64($l9 + 1408, 0);
__storeI64($l9 + 1400, 24);
__storeI32($l9 + 1396, 0);
__storeI32($l9 + 1392, 1055310);
break 2;
} while (false);
__storeI64($l9 + 1400, $l26);
__storeI32($l9 + 1396, 0);
$l26 = (($l8 === 0)) ? 0 : -5764607523034234880;
__storeI64($l9 + 1408, $l26);
$t399 = __loadI32($l4 + 24);
__storeI32($l9 + 1392, ($l1) ? (($l4 + 24) & 0xFFFFFFFF) : $t399);
$t400 = ($l8 === 0);
if ($t400) { break 1; }
F73::run(($l9 + 1392) & 0xFFFFFFFF);
$t401 = __loadI64($l9 + 1408);
$l26 = $t401;
} while (false);
do {
do {
do {
$t402 = __loadI64((($l4 + 64) & 0xFFFFFFFF));
$l8 = $t402;
$t403 = __loadI64((($l4 + 56) & 0xFFFFFFFF));
$l1 = (int)(($l8 < -6917529027641081856));
$l27 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t403;
$t404 = ($l27 !== 0);
if ($t404) { break 1; }
__storeI32($l9 + 1372, 0);
$t405 = __loadI64($l9 + 1200);
$l8 = $t405;
$l1 = (int)(($l8 === 0));
__storeI64($l9 + 1384, ($l1) ? 0 : -5764607523034234880);
$t406 = __loadI32($l9 + 1184);
$l7 = (int)(($l8 < -6917529027641081856));
__storeI32($l9 + 1368, ($l7) ? (($l9 + 1184) & 0xFFFFFFFF) : $t406);
$t407 = __loadI64($l9 + 1192);
__storeI64($l9 + 1376, ($l7) ? ((__shru64($l8, 56)) & 31) : $t407);
$t408 = ($l1 === 0);
if ($t408) { break 2; }
break 3;
} while (false);
__storeI64($l9 + 1376, $l27);
__storeI32($l9 + 1372, 0);
$l7 = (int)(($l8 === 0));
__storeI64($l9 + 1384, ($l7) ? 0 : -5764607523034234880);
$t409 = __loadI32($l4 + 48);
__storeI32($l9 + 1368, ($l1) ? (($l4 + 48) & 0xFFFFFFFF) : $t409);
$t410 = $l7;
if ($t410) { break 2; }
} while (false);
F73::run(($l9 + 1368) & 0xFFFFFFFF);
} while (false);
$t411 = __loadI64($l9 + 1384);
__storeI64($l9 + 1272, $t411);
$t412 = __loadI64($l9 + 1376);
__storeI64($l9 + 1264, $t412);
$t413 = __loadI64($l9 + 1368);
__storeI64($l9 + 1256, $t413);
$t414 = __loadI32($l4 + 72);
$t415 = __loadI64($l4 + 80);
$l8 = $t415;
$l1 = (($l8 === 0)) ? 1298368 : $t414;
F1688::run(($l9 + 40) & 0xFFFFFFFF, $l1, $l8);
$t416 = __loadI64($l9 + 48);
__storeI64($l9 + 1352, $t416);
$t417 = __loadI64($l9 + 40);
__storeI64($l9 + 1344, $t417);
F97::run(($l9 + 1440) & 0xFFFFFFFF, 192);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092563, 29);
F1754::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
do {
$t418 = ($l26 < 1);
if ($t418) { break 1; }
F64::run(($l9 + 1392) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092490, 18);
F665::run(($l9 + 1440) & 0xFFFFFFFF, $l8);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092536, 15);
F1738::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092552, 10);
F1738::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068442, 12);
F2410::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068003, 4);
$t419 = __loadI32($l9 + 1440);
$l7 = $t419;
$t420 = __loadI64($l9 + 1448);
$l26 = $t420;
$t421 = F1077::run($l18, (($l26 === 0)) ? 1298368 : $l7, $l26, $l1, $l8, $l19);
$l1 = $t421;
do {
$t422 = __loadI64($l9 + 1456);
$t423 = ($t422 === 0);
if ($t423) { break 1; }
F85::run($l7);
} while (false);
F97::run(($l9 + 776) & 0xFFFFFFFF, 256);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093426, 22);
F1738::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
do {
$t424 = ($l11 < 1);
if ($t424) { break 1; }
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093420, 5);
F1737::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093065, 7);
F1736::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
do {
$t425 = __loadI64($l9 + 1272);
$t426 = ($t425 < 1);
if ($t426) { break 1; }
F64::run(($l9 + 1256) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1088587, 18);
$t427 = __loadI328U($l4 + 96);
$l7 = $t427;
$t428 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1228376);
$t429 = __loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1228336);
F98::run(($l9 + 776) & 0xFFFFFFFF, $t428, $t429);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093449, 11);
$l8 = $l1;
F665::run(($l9 + 776) & 0xFFFFFFFF, $l8);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093416, 9);
F665::run(($l9 + 776) & 0xFFFFFFFF, $l8);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1067997, 10);
$t430 = F847::run($l18, ($l9 + 776) & 0xFFFFFFFF);
$l1 = $t430;
__storeI32((($l38 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
F99::run(($l9 + 800) & 0xFFFFFFFF, 32);
F1736::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
do {
$t431 = __loadI64($l9 + 1200);
$t432 = ($t431 < 1);
if ($t432) { break 1; }
F64::run(($l9 + 1184) & 0xFFFFFFFF);
} while (false);
F99::run(($l9 + 800) & 0xFFFFFFFF, 32);
F665::run(($l9 + 800) & 0xFFFFFFFF, $l1);
F98::run(($l9 + 800) & 0xFFFFFFFF, 1061120, 4);
continue 1;
}
} while (false);
__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l30);
$l28 = __add64($l28, 1);
continue 1;
}
} while (false);
$l39 = 1;
$l29 = 0;
$l38 = 0;
$l30 = 0;
} while (false);
do {
$t433 = $l10 & 255;
if ($t433) { break 1; }
$l14 = 0;
$l12 = 1097374;
do {
$t434 = ($l13 < 1);
if ($t434) { break 1; }
F64::run(($l9 + 440) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
} while (false);
__storeI64($l9 + 432, $l13);
__storeI64($l9 + 424, $l14);
__storeI32($l9 + 420, 0);
__storeI32($l9 + 416, $l12);
$t435 = __loadI32($l0 + 848);
$l1 = $t435;
__storeI64($l9 + 944, 0);
__storeI64($l9 + 952, 0);
__storeI64($l9 + 960, 0);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068439, 2);
F2343::run(($l9 + 944) & 0xFFFFFFFF, 1244360, ($l9 + 488) & 0xFFFFFFFF);
$l40 = ($l9 + 512) & 0xFFFFFFFF;
F2343::run(($l9 + 944) & 0xFFFFFFFF, 1245824, $l40);
$l41 = ($l9 + 536) & 0xFFFFFFFF;
F2343::run(($l9 + 944) & 0xFFFFFFFF, 1244192, $l41);
F2343::run(($l9 + 944) & 0xFFFFFFFF, 1244336, ($l9 + 560) & 0xFFFFFFFF);
do {
do {
$t436 = __loadI64($l9 + 600);
$l8 = $t436;
$t437 = __loadI64($l9 + 592);
$l7 = (int)(($l8 < -6917529027641081856));
$l3 = ($l7) ? ((__shru64($l8, 56)) & 31) : $t437;
$t438 = ($l3 === 0);
if ($t438) { break 1; }
__storeI64($l9 + 1264, $l3);
__storeI32($l9 + 1260, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1272, ($l4) ? 0 : -5764607523034234880);
$t439 = __loadI32($l9 + 584);
__storeI32($l9 + 1256, ($l7) ? (($l9 + 584) & 0xFFFFFFFF) : $t439);
$t440 = $l4;
if ($t440) { break 2; }
F73::run(($l9 + 1256) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1272, 0);
__storeI64($l9 + 1264, 14);
__storeI32($l9 + 1260, 0);
__storeI32($l9 + 1256, 1088481);
} while (false);
$t441 = __loadI64($l9 + 1272);
__storeI64($l9 + 1200, $t441);
$t442 = __loadI64($l9 + 1264);
__storeI64($l9 + 1192, $t442);
$t443 = __loadI64($l9 + 1256);
__storeI64($l9 + 1184, $t443);
do {
do {
$t444 = __loadI64($l9 + 624);
$l8 = $t444;
$t445 = __loadI64($l9 + 616);
$l7 = (int)(($l8 < -6917529027641081856));
$l3 = ($l7) ? ((__shru64($l8, 56)) & 31) : $t445;
$t446 = ($l3 === 0);
if ($t446) { break 1; }
__storeI64($l9 + 1448, $l3);
__storeI32($l9 + 1444, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1456, ($l4) ? 0 : -5764607523034234880);
$t447 = __loadI32($l9 + 608);
__storeI32($l9 + 1440, ($l7) ? (($l9 + 608) & 0xFFFFFFFF) : $t447);
$t448 = $l4;
if ($t448) { break 2; }
F73::run(($l9 + 1440) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1456, 0);
__storeI64($l9 + 1448, 27);
__storeI32($l9 + 1444, 0);
__storeI32($l9 + 1440, 1089248);
} while (false);
$t449 = __loadI64($l9 + 1456);
__storeI64($l9 + 1128, $t449);
$t450 = __loadI64($l9 + 1448);
__storeI64($l9 + 1120, $t450);
$t451 = __loadI64($l9 + 1440);
__storeI64($l9 + 1112, $t451);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092022, 10);
F1736::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
do {
$t452 = __loadI64($l9 + 1200);
$t453 = ($t452 < 1);
if ($t453) { break 1; }
F64::run(($l9 + 1184) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092119, 11);
F1736::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
do {
$t454 = __loadI64($l9 + 1128);
$t455 = ($t454 < 1);
if ($t455) { break 1; }
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
do {
$t456 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14) === 0);
if ($t456) { break 1; }
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092536, 15);
F1738::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092552, 10);
F1738::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068089, 3);
$t457 = __loadI64($l9 + 960);
__storeI64($l9 + 320, $t457);
$t458 = __loadI64($l9 + 952);
__storeI64($l9 + 312, $t458);
$t459 = __loadI64($l9 + 944);
__storeI64($l9 + 304, $t459);
do {
$t460 = ($l13 < 1);
if ($t460) { break 1; }
F64::run(($l9 + 416) & 0xFFFFFFFF);
} while (false);
$l12 = ($l0 + 280) & 0xFFFFFFFF;
F1893::run($l12, $l1, ($l9 + 304) & 0xFFFFFFFF);
$t461 = __loadI32($l0 + 844);
$l1 = $t461;
$t462 = __loadI32($l0 + 736);
$l7 = $t462;
$t463 = __loadI64($l0 + 744);
$l8 = $t463;
F97::run(($l9 + 944) & 0xFFFFFFFF, __add64((__mul64($l8, 10)), 64));
F845::run(($l9 + 944) & 0xFFFFFFFF, 1246592, (($l8 === 0)) ? 1298368 : $l7, $l8);
F1382::run(($l9 + 944) & 0xFFFFFFFF, 1246544, $l8);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068089, 3);
$t464 = __loadI64($l9 + 960);
__storeI64($l9 + 296, $t464);
$t465 = __loadI64($l9 + 952);
__storeI64($l9 + 288, $t465);
$t466 = __loadI64($l9 + 944);
__storeI64($l9 + 280, $t466);
F1893::run($l12, $l1, ($l9 + 280) & 0xFFFFFFFF);
$l28 = 0;
do {
$t467 = ($l6 === 0);
if ($t467) { break 1; }
$t468 = __loadI64($l0 + 744);
$l26 = $t468;
$t469 = ($l26 === 0);
if ($t469) { break 1; }
$t470 = __loadI32($l0 + 760);
$l19 = $t470;
$t471 = __loadI64($l0 + 768);
$l27 = $t471;
$t472 = __loadI32($l0 + 736);
$l20 = $t472;
$l2 = ($l9 + 968) & 0xFFFFFFFF;
$t473 = F100::run($l12);
$l18 = $t473;
__storeI64($l9 + 1200, 0);
__storeI64($l9 + 1192, 0);
__storeI64($l9 + 1184, 0);
__storeI64($l9 + 1112, 0);
__storeI64($l9 + 1120, 0);
__storeI64($l9 + 1128, 0);
__storeI64($l9 + 1256, 0);
__storeI64($l9 + 1264, 0);
__storeI64($l9 + 1272, 0);
__storeI64($l9 + 1440, 0);
__storeI64($l9 + 1448, 0);
__storeI64($l9 + 1456, 0);
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t474 = ($l11 !== $l6);
if ($t474) { break 1; }
do {
$t475 = __loadI64($l9 + 1456);
$t476 = ($t475 === 0);
if ($t476) { break 1; }
$t477 = __loadI6432U($l9 + 1440);
F85::run($t477);
} while (false);
do {
$t478 = __loadI64($l9 + 1272);
$t479 = ($t478 === 0);
if ($t479) { break 1; }
$t480 = __loadI6432U($l9 + 1256);
F85::run($t480);
} while (false);
$t481 = __loadI32($l9 + 1112);
$l19 = $t481;
$t482 = __loadI64($l9 + 1120);
$l6 = $t482;
$l5 = (($l6 === 0)) ? 1298368 : $l19;
$t483 = __loadI32($l9 + 1184);
$l4 = $t483;
$t484 = __loadI64($l9 + 1192);
$l27 = $t484;
$l11 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t485 = ($l11 !== $l27);
if ($t485) { break 1; }
$l3 = 0;
$l8 = $l6;
$l1 = $l19;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t486 = ($l8 === 0);
if ($t486) { break 2; }
$t487 = __loadI32($l1);
$l7 = $t487;
$l11 = $l7;
$t488 = !__ltu64($l11, $l27);
if ($t488) { break 3; }
do {
do {
$t489 = __loadI328U((((($l4 + (__mul32($l7, 72))) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF));
$t490 = ($t489 === 0);
if ($t490) { break 1; }
$l7 = 0;
$l11 = 1;
break 2;
} while (false);
$t491 = F1987::run($l4, $l27, $l11);
$l11 = __add64($t491, 1);
$l7 = (int)(($l11 === 0));
} while (false);
$t492 = $l7 & 1;
if ($t492) { break 4; }
$l11 = __add64($l3, $l11);
$t493 = __ltu64($l11, $l3);
if ($t493) { break 5; }
$l8 = __add64($l8, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = $l11;
continue 1;
}
} while (false);
__storeI64($l9 + 840, 0);
__storeI64($l9 + 832, 0);
__storeI64($l9 + 824, 0);
$t494 = ($l6 === 0);
if ($t494) { break 4; }
$t495 = __loadI32($l19);
$l1 = $t495;
$t496 = !__ltu64($l1, $l27);
if ($t496) { break 5; }
$t497 = __loadI32((((($l4 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
F848::run(($l9 + 824) & 0xFFFFFFFF, 1246208, $t497);
$t498 = __loadI32((((($l19 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t498;
do {
$t499 = __loadI64($l9 + 1128);
$t500 = ($t499 === 0);
if ($t500) { break 1; }
F85::run($l19);
} while (false);
$t501 = !__ltu64($l1, $l27);
if ($t501) { break 6; }
$t502 = __loadI32((((($l4 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l1 = $t502;
$t503 = __loadI64($l9 + 1200);
F2510::run($l4, $l27, $t503);
F848::run(($l9 + 824) & 0xFFFFFFFF, 1244888, $l1);
F1382::run(($l9 + 824) & 0xFFFFFFFF, 1246544, $l3);
F98::run(($l9 + 824) & 0xFFFFFFFF, 1068089, 3);
F1893::run($l12, $l18, ($l9 + 824) & 0xFFFFFFFF);
$l28 = ($l18 << (32 & 63)) | 1;
break 15;
} while (false);
F48::run(960905934, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960905934, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960905934, 358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l18;
$l2 = $l5;
$l26 = $l6;
do {
$l7 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$t504 = __loadI32($l7 + 64);
$l1 = $t504;
$t505 = (__s32($l1) < __s32(0));
if ($t505) { break 1; }
$t506 = !__ltu64($l1, $l27);
if ($t506) { break 6; }
$l1 = ($l4 + (__mul32($l1, 72))) & 0xFFFFFFFF;
$t507 = __loadI32((($l1 + 24) & 0xFFFFFFFF));
$t508 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l26 = $t508;
$l2 = (($l26 === 0)) ? 1298368 : $t507;
$t509 = __loadI32((($l1 + 56) & 0xFFFFFFFF));
$l15 = $t509;
} while (false);
$l25 = __add64($l11, 1);
$l1 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l8 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l3 = $l8;
$t510 = ($l26 !== $l3);
if ($t510) { break 1; }
$l16 = 0;
$l2 = 0;
$l1 = 0;
$l17 = 0;
break 3;
} while (false);
$l8 = __add64($l3, 1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t511 = __loadI6432U($l1);
$t512 = ($l11 !== $t511);
if ($t512) { continue 1; }
break;
}
$l16 = 0;
do {
do {
$t513 = (((int)(($l3 === 0))) === 0);
if ($t513) { break 1; }
$l1 = 0;
$l17 = 0;
break 2;
} while (false);
$t514 = __loadI32((($l1 + 4294967292) & 0xFFFFFFFF));
$l1 = $t514;
$t515 = !__ltu64($l1, $l27);
if ($t515) { break 3; }
$t516 = __loadI32((((($l4 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l17 = $t516;
$l1 = 1;
} while (false);
do {
$t517 = __ltu64($l8, $l26);
if ($t517) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t518 = __loadI32((($l2 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t518;
$t519 = !__ltu64($l2, $l27);
if ($t519) { break 4; }
$t520 = __loadI32((((($l4 + (__mul32($l2, 72))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l2 = $t520;
$l16 = 1;
} while (false);
__storeI64($l9 + 864, 0);
__storeI64($l9 + 856, 0);
__storeI64($l9 + 848, 0);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1092646, 10);
F1736::run(($l9 + 848) & 0xFFFFFFFF, $l7);
F848::run(($l9 + 848) & 0xFFFFFFFF, 1245584, $l15);
do {
$t521 = ($l1 === 0);
if ($t521) { break 1; }
F848::run(($l9 + 848) & 0xFFFFFFFF, 1244624, $l17);
} while (false);
do {
$t522 = ($l16 === 0);
if ($t522) { break 1; }
F848::run(($l9 + 848) & 0xFFFFFFFF, 1246448, $l2);
} while (false);
do {
$t523 = __loadI64((($l7 + 32) & 0xFFFFFFFF));
$l8 = $t523;
$t524 = ($l8 === 0);
if ($t524) { break 1; }
$t525 = __loadI32($l7 + 24);
$l1 = $t525;
$t526 = __loadI32($l1);
$l2 = $t526;
$t527 = !__ltu64($l2, $l27);
if ($t527) { break 5; }
$t528 = __loadI32((((($l1 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t528;
$t529 = !__ltu64($l1, $l27);
if ($t529) { break 6; }
$t530 = __loadI32((((($l4 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l1 = $t530;
$t531 = __loadI32((((($l4 + (__mul32($l2, 72))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l2 = $t531;
$t532 = F1987::run($l4, $l27, $l11);
$l8 = $t532;
F848::run(($l9 + 848) & 0xFFFFFFFF, 1245440, $l2);
F848::run(($l9 + 848) & 0xFFFFFFFF, 1244888, $l1);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1091400, 8);
do {
$t533 = __loadI328U($l7 + 68);
$t534 = ($t533 !== 1);
if ($t534) { break 1; }
F98::run(($l9 + 848) & 0xFFFFFFFF, 1088732, 1);
} while (false);
F665::run(($l9 + 848) & 0xFFFFFFFF, $l8);
} while (false);
$t535 = __loadI32($l7 + 60);
F848::run(($l9 + 848) & 0xFFFFFFFF, 1245272, $t535);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1092229, 11);
$t536 = __loadF64($l7 + 48);
F668::run(($l9 + 848) & 0xFFFFFFFF, $t536);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1067889, 9);
$t537 = __loadI32($l7 + 56);
F1893::run($l12, $t537, ($l9 + 848) & 0xFFFFFFFF);
$l11 = $l25;
continue 2;
} while (false);
break;
}
F48::run(960905934, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(960905934, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l4 = ($l5 + (__mul32((($l11 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t538 = __loadI6432U($l4 + 32);
$l8 = $t538;
$l8 = (__ltu64($l8, $l26)) ? $l8 : 0;
$t539 = !__ltu64($l8, $l27);
if ($t539) { break 1; }
$l15 = ($l8 & 0xFFFFFFFF);
$t540 = __loadI32((($l20 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t540;
$l11 = __add64($l11, 1);
$t541 = __loadI328U($l4 + 37);
$l1 = $t541;
$l7 = (($l1 > 1)) ? $l1 : 1;
$t542 = __loadI32($l9 + 1440);
$t543 = __loadI64($l9 + 1448);
$l3 = $t543;
$l1 = ((($t542 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t544 = __loadF64((($l19 + (($l15 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t545 = __loadF64($l4 + 24);
$l42 = $t544 - $t545;
$t546 = __loadI64($l9 + 1264);
$l8 = $t546;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t547 = (((int)(($l3 === 0))) === 0);
if ($t547) { break 1; }
$l3 = 0;
break 4;
} while (false);
$t548 = __loadI328U($l1);
$t549 = ($t548 < $l7);
if ($t549) { break 3; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = __add64($l3, -1);
$l8 = __sub64($l8, (((int)(($l8 !== 0)))));
continue 1;
}
} while (false);
F48::run(960905934, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 1448, $l3);
__storeI64($l9 + 1264, $l8);
$t550 = __loadI32($l9 + 1192);
$l15 = $t550;
$t551 = F100::run($l12);
$l17 = $t551;
do {
do {
$t552 = (((int)(($l8 === 0))) === 0);
if ($t552) { break 1; }
$l1 = 4294967295;
break 2;
} while (false);
$t553 = __loadI32($l9 + 1256);
$t554 = __loadI32((((($t553 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t554;
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$t555 = __loadI64($l4);
__storeI64($l9 + 944, $t555);
$t556 = __loadI64($l4 + 8);
__storeI64($l9 + 952, $t556);
$t557 = __loadI64($l4 + 16);
$l8 = $t557;
__storeI64($l9 + 960, $l8);
do {
do {
$t558 = ($l8 > 0);
if ($t558) { break 1; }
$t559 = ($l8 !== -5764607523034234880);
if ($t559) { break 2; }
} while (false);
F73::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
__storeI32($l9 + 1004, $l16);
__storeI32($l9 + 1000, $l17);
__storeF64($l9 + 992, $l42);
$t560 = __loadI328U($l4 + 36);
__storeI328($l9 + 1012, $t560);
__storeI32($l9 + 1008, $l1);
$t561 = F74::run(($l9 + 1184) & 0xFFFFFFFF, 72, 1921811869);
__copy($__bloodpdfEngineM, $t561, ($l9 + 944) & 0xFFFFFFFF, 72);
do {
do {
do {
$t562 = (__s32($l1) >= __s32(0));
if ($t562) { break 1; }
$t563 = F74::run(($l9 + 1112) & 0xFFFFFFFF, 4, 1921811869);
__storeI32($t563, $l15);
break 2;
} while (false);
$t564 = __loadI64($l9 + 1192);
$t565 = !__ltu64($l1, $t564);
if ($t565) { break 2; }
$t566 = __loadI32($l9 + 1184);
F870::run(((($t566 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF, $l15);
} while (false);
$t567 = F74::run(($l9 + 1256) & 0xFFFFFFFF, 4, 1921811869);
__storeI32($t567, $l15);
$t568 = F74::run(($l9 + 1440) & 0xFFFFFFFF, 1, 1921811869);
__storeI328($t568, $l7);
continue 2;
} while (false);
break;
}
F48::run(960905934, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = 0;
do {
$t569 = __loadI64($l0 + 576);
$l25 = $t569;
$t570 = __ltu64($l25, 2);
if ($t570) { break 1; }
$t571 = F270::run($l25, 4, 1989836307);
$l14 = $t571;
__storeI64($l9 + 1128, 0);
__storeI64($l9 + 1120, 0);
__storeI64($l9 + 1112, 0);
$l1 = ($l9 + 1256) & 0xFFFFFFFF;
$l8 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$t572 = ($l8 === 0);
if ($t572) { break 2; }
$t573 = F74::run(($l9 + 1112) & 0xFFFFFFFF, 24, 1989836307);
$l1 = $t573;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l8 = __add64($l8, -1);
$t574 = F74::run(($l9 + 1256) & 0xFFFFFFFF, 24, 1989836307);
$l1 = $t574;
continue 1;
}
} while (false);
$t575 = __loadI64($l0 + 368);
$l13 = $t575;
$l15 = ($l14 & 0xFFFFFFFF);
$l11 = 0;
$t576 = __loadI32($l9 + 1256);
$l2 = $t576;
$t577 = __loadI64($l9 + 1264);
$l27 = $t577;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t578 = ($l11 === $l13);
if ($t578) { break 2; }
$t579 = __loadI64($l0 + 368);
$t580 = !__ltu64($l11, $t579);
if ($t580) { break 6; }
$l6 = __add64($l11, 1);
$t581 = __loadI32($l0 + 360);
$l4 = __mul32((($l11 & 0xFFFFFFFF)), 40);
$t582 = __loadI64((((($t581 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l26 = $t582;
$l8 = 0;
$l1 = 0;
$l3 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t583 = ($l26 !== $l8);
if ($t583) { break 1; }
$l11 = $l6;
continue 3;
} while (false);
$t584 = __loadI64($l0 + 368);
$t585 = !__ltu64($l11, $t584);
if ($t585) { break 6; }
$t586 = __loadI32($l0 + 360);
$l7 = ($t586 + $l4) & 0xFFFFFFFF;
$t587 = __loadI64($l7 + 8);
$t588 = !__ltu64($l8, $t587);
if ($t588) { break 5; }
$t589 = __loadI32($l7);
$t590 = __loadI32((($t589 + $l1) & 0xFFFFFFFF));
$l7 = $t590;
$t591 = !__ltu64($l7, $l27);
if ($t591) { break 4; }
$t592 = F74::run(($l2 + (__mul32($l7, 24))) & 0xFFFFFFFF, 8, 2263002861);
__storeI64($t592, $l3);
$l8 = __add64($l8, 1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = __add64($l3, 4294967296);
continue 1;
}
break;
}
} while (false);
$t593 = F100::run($l12);
$l22 = $t593;
__storeI32($l15, $l22);
$l8 = __add64($l25, -1);
$l7 = ($l25 & 0xFFFFFFFF);
$l1 = ((__mul32($l7, 112)) + 4294967184) & 0xFFFFFFFF;
$l16 = ((((__mul32($l7, 24)) + $l2) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l7 = ((((($l7 << (2 & 31)) & 0xFFFFFFFF) + $l15) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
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
$l11 = __add64($l8, 1);
$t594 = __ltu64(1, $l11);
if ($t594) { break 1; }
$l1 = ($l15 + 4) & 0xFFFFFFFF;
$t595 = __loadI32($l9 + 1112);
$l5 = $t595;
$t596 = __loadI64($l9 + 1120);
$l13 = $t596;
$l7 = 112;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t597 = ($l25 === $l8);
if ($t597) { break 4; }
$t598 = __loadI64($l0 + 576);
$t599 = !__ltu64($l8, $t598);
if ($t599) { break 7; }
$t600 = __loadI32($l0 + 568);
$l4 = ($t600 + $l7) & 0xFFFFFFFF;
do {
do {
$t601 = __loadI32($l1);
$l16 = $t601;
$t602 = $l16;
if ($t602) { break 1; }
$t603 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l3 = $t603;
$t604 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l3 < -6917529027641081856));
$t605 = ((($l16) ? ((__shru64($l3, 56)) & 31) : $t604) !== 2);
if ($t605) { break 2; }
$t606 = __loadI32($l4);
$t607 = __loadI3216U((($l16) ? $l4 : $t606));
$t608 = ($t607 !== 17492);
if ($t608) { break 2; }
$t609 = __loadI32((($l4 + 96) & 0xFFFFFFFF));
$l16 = $t609;
$t610 = !__ltu64($l16, $l25);
if ($t610) { break 8; }
$t611 = __loadI32((($l15 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t612 = ($t611 === 0);
if ($t612) { break 2; }
$t613 = F100::run($l12);
$l16 = $t613;
__storeI32($l1, $l16);
} while (false);
$t614 = __loadI32((($l4 + 96) & 0xFFFFFFFF));
$l4 = $t614;
$t615 = !__ltu64($l4, $l13);
if ($t615) { break 6; }
F870::run(($l5 + (__mul32($l4, 24))) & 0xFFFFFFFF, $l16);
} while (false);
$l8 = __add64($l8, 1);
$l7 = ($l7 + 112) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t616 = __loadI64($l0 + 576);
$t617 = !__ltu64($l8, $t616);
if ($t617) { break 9; }
$l17 = 0;
do {
do {
do {
$t618 = __loadI32($l0 + 568);
$l4 = ($t618 + $l1) & 0xFFFFFFFF;
$t619 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l3 = $t619;
$t620 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l3 < -6917529027641081856));
$t621 = ((($l18) ? ((__shru64($l3, 56)) & 31) : $t620) !== 2);
if ($t621) { break 1; }
$t622 = __loadI32($l4);
$l18 = ($l18) ? $l4 : $t622;
$t623 = __loadI3216U($l18);
$t624 = ($t623 === 18516);
if ($t624) { break 2; }
$t625 = __loadI3216U($l18);
$t626 = ($t625 !== 17492);
if ($t626) { break 1; }
$t627 = __loadI328U((($l4 + 108) & 0xFFFFFFFF));
$l17 = $t627 ^ 1;
} while (false);
$t628 = ($l8 === 1);
if ($t628) { break 1; }
$t629 = $l17 & 1;
if ($t629) { break 1; }
$t630 = !__ltu64($l8, $l27);
if ($t630) { break 10; }
$t631 = __loadI64($l16);
$t632 = ($t631 !== 0);
if ($t632) { break 1; }
$t633 = __loadI32($l7);
$t634 = ($t633 === 0);
if ($t634) { break 2; }
} while (false);
$t635 = F100::run($l12);
__storeI32($l7, $t635);
$t636 = ($l11 < 3);
if ($t636) { break 1; }
$t637 = __loadI64($l0 + 576);
$t638 = !__ltu64($l8, $t637);
if ($t638) { break 8; }
$t639 = __loadI32($l0 + 568);
$t640 = __loadI32((((($t639 + $l1) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF));
$l4 = $t640;
$t641 = !__ltu64($l4, $l25);
if ($t641) { break 7; }
__storeI32((($l15 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
} while (false);
$l16 = ($l16 + 4294967272) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
$l8 = __add64($l8, -1);
continue 1;
}
} while (false);
do {
$t642 = __loadI328U($l0 + 865);
$t643 = ($t642 !== 1);
if ($t643) { break 1; }
F1078::run($l0);
do {
do {
$t644 = __loadI6432U($l0 + 480);
$l8 = $t644;
$t645 = (((int)(($l8 === 0))) === 0);
if ($t645) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t646 = F270::run($l8, 8, 1989836307);
$l1 = ($t646 & 0xFFFFFFFF);
} while (false);
do {
$t647 = __loadI64($l0 + 656);
$t648 = ($t647 === 0);
if ($t648) { break 1; }
$t649 = __loadI6432U($l0 + 640);
F85::run($t649);
} while (false);
__storeI64($l0 + 656, $l8);
__storeI64($l0 + 648, $l8);
__storeI32($l0 + 644, 0);
__storeI32($l0 + 640, $l1);
} while (false);
$l20 = (($l9 + 1184) & 0xFFFFFFFF) | 4;
$t650 = __loadI328U($l0 + 560);
$l43 = (200 >> ($t650 & 31)) & 1;
$l6 = 1;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$l26 = $l6;
$t651 = ($l26 === $l25);
if ($t651) { break 1; }
$l6 = __add64($l26, 1);
$l7 = ($l26 & 0xFFFFFFFF);
$l18 = ($l15 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t652 = __loadI32($l18);
$t653 = ($t652 === 0);
if ($t653) { continue 7; }
$t654 = __loadI64($l0 + 576);
$t655 = !__ltu64($l26, $t654);
if ($t655) { break 2; }
$t656 = __loadI32($l0 + 568);
$l1 = ($t656 + (__mul32($l7, 112))) & 0xFFFFFFFF;
$t657 = __loadI32($l1 + 96);
$l4 = $t657;
$t658 = !__ltu64($l4, $l25);
if ($t658) { break 3; }
__storeI64($l9 + 896, 0);
__storeI64($l9 + 904, 0);
__storeI64($l9 + 912, 0);
$t659 = __loadI32((($l15 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t659;
F98::run(($l9 + 896) & 0xFFFFFFFF, 1088616, 25);
$t660 = __loadI32($l1);
$t661 = __loadI64($l1 + 16);
$l8 = $t661;
$l16 = (int)(($l8 < -6917529027641081856));
$t662 = __loadI64($l1 + 8);
F98::run(($l9 + 896) & 0xFFFFFFFF, ($l16) ? $l1 : $t660, ($l16) ? ((__shru64($l8, 56)) & 31) : $t662);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1093127, 4);
F1947::run(($l9 + 896) & 0xFFFFFFFF, $l4);
do {
$t663 = __loadI64($l1 + 16);
$l8 = $t663;
$t664 = __loadI64($l1 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
$t665 = ((($l4) ? ((__shru64($l8, 56)) & 31) : $t664) !== 4);
if ($t665) { break 1; }
$t666 = __loadI32($l1);
$t667 = __loadI32((($l4) ? $l1 : $t666));
$t668 = ($t667 !== 1702129486);
if ($t668) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1088707, 11);
F665::run(($l9 + 896) & 0xFFFFFFFF, $l26);
F99::run(($l9 + 896) & 0xFFFFFFFF, 41);
} while (false);
do {
$t669 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t669;
$t670 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$t671 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t670) === 0);
if ($t671) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1091645, 6);
F1736::run(($l9 + 896) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t672 = __loadI64((($l1 + 64) & 0xFFFFFFFF));
$l8 = $t672;
$t673 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$t674 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t673) === 0);
if ($t674) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092446, 7);
F1736::run(($l9 + 896) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t675 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$l8 = $t675;
$t676 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l8, 56)) & 31) : $t676;
$t677 = ($l3 === 0);
if ($t677) { break 1; }
__storeI64($l9 + 1192, $l3);
__storeI32($l9 + 1188, 0);
$l16 = (int)(($l8 === 0));
__storeI64($l9 + 1200, ($l16) ? 0 : -5764607523034234880);
$t678 = __loadI32($l1 + 72);
__storeI32($l9 + 1184, ($l4) ? (($l1 + 72) & 0xFFFFFFFF) : $t678);
$t679 = $l16;
if ($t679) { break 7; }
F73::run(($l9 + 1184) & 0xFFFFFFFF);
break 7;
} while (false);
$t680 = ($l43 === 0);
if ($t680) { break 5; }
$t681 = __loadI64($l1 + 16);
$l8 = $t681;
$t682 = __loadI64($l1 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
$t683 = ((($l4) ? ((__shru64($l8, 56)) & 31) : $t682) !== 2);
if ($t683) { break 5; }
$t684 = __loadI32($l1);
$t685 = __loadI3216U((($l4) ? $l1 : $t684));
$t686 = ($t685 !== 18516);
if ($t686) { break 5; }
__storeI64($l9 + 1200, 0);
__storeI64($l9 + 1192, 6);
__storeI32($l9 + 1188, 0);
__storeI32($l9 + 1184, 1054669);
break 6;
} while (false);
$t687 = __loadI64($l9 + 1272);
F2511::run($l2, $l27, $t687);
$t688 = __loadI64($l9 + 1128);
F2512::run($l5, $l13, $t688);
$l3 = 0;
__storeI64($l9 + 888, 0);
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, 0);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1060975, 29);
$t689 = __loadI32((($l15 + 4) & 0xFFFFFFFF));
F1947::run(($l9 + 872) & 0xFFFFFFFF, $t689);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1060719, 24);
$t690 = __loadI64($l0 + 368);
$l11 = $t690;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t691 = ($l3 === $l11);
if ($t691) { break 1; }
$t692 = __loadI64($l0 + 368);
$t693 = __ltu64($l3, $t692);
if ($t693) { break 2; }
F48::run(994918153, 404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l14 & 4294967295);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1091232, 25);
$t694 = __loadI64($l0 + 368);
F665::run(($l9 + 872) & 0xFFFFFFFF, $t694);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1068089, 3);
F1893::run($l12, $l22, ($l9 + 872) & 0xFFFFFFFF);
$t695 = __loadI328U($l0 + 865);
$t696 = ($t695 === 0);
if ($t696) { break 24; }
F2448::run($l0);
break 24;
} while (false);
$t697 = __loadI32($l0 + 360);
$l1 = $t697;
F99::run(($l9 + 872) & 0xFFFFFFFF, 32);
F665::run(($l9 + 872) & 0xFFFFFFFF, $l3);
do {
$l4 = ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t698 = __loadI328U($l4 + 32);
$t699 = $t698;
if ($t699) { break 1; }
F98::run(($l9 + 872) & 0xFFFFFFFF, 1061062, 2);
} while (false);
$l3 = __add64($l3, 1);
$t700 = __loadI64($l4 + 8);
$l8 = $t700;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t701 = ($l8 === 0);
if ($t701) { break 2; }
F99::run(($l9 + 872) & 0xFFFFFFFF, 32);
$t702 = __loadI32($l4);
$t703 = __loadI32((($t702 + $l1) & 0xFFFFFFFF));
$l7 = $t703;
$t704 = !__ltu64($l7, $l25);
if ($t704) { break 6; }
$t705 = __loadI32((($l15 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1947::run(($l9 + 872) & 0xFFFFFFFF, $t705);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t706 = __loadI328U($l4 + 32);
$t707 = $t706;
if ($t707) { continue 1; }
F99::run(($l9 + 872) & 0xFFFFFFFF, 93);
continue 1;
}
} while (false);
F48::run(994918153, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 435);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI32($l20 + 16, 0);
__storeI32($l9 + 1184, 1097374);
} while (false);
$t708 = __loadI64($l9 + 1200);
__storeI64($l9 + 960, $t708);
$t709 = __loadI64($l9 + 1192);
__storeI64($l9 + 952, $t709);
$t710 = __loadI64($l9 + 1184);
__storeI64($l9 + 944, $t710);
do {
do {
$t711 = __loadI32($l1 + 100);
$l4 = $t711;
$t712 = ($l4 > 1);
if ($t712) { break 1; }
$t713 = __loadI32($l1 + 104);
$t714 = ($t713 > 1);
if ($t714) { break 1; }
$t715 = __loadI64($l9 + 1200);
$l8 = $t715;
$t716 = __loadI64($l9 + 1192);
$t717 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t716) !== 0);
if ($t717) { break 1; }
$t718 = __loadI64($l9 + 960);
$t719 = ($t718 < 1);
if ($t719) { break 2; }
F64::run(($l9 + 944) & 0xFFFFFFFF);
break 2;
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1058755, 16);
do {
$t720 = ($l4 < 2);
if ($t720) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092196, 10);
F665::run(($l9 + 896) & 0xFFFFFFFF, $l4);
} while (false);
do {
$t721 = __loadI32($l1 + 104);
$l1 = $t721;
$t722 = ($l1 < 2);
if ($t722) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092207, 10);
F665::run(($l9 + 896) & 0xFFFFFFFF, $l1);
} while (false);
do {
do {
do {
$t723 = __loadI64($l9 + 1200);
$l8 = $t723;
$t724 = __loadI64($l9 + 1192);
$t725 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t724) === 0);
if ($t725) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1088606, 9);
$t726 = __loadI32($l9 + 944);
$t727 = __loadI64($l9 + 960);
$l8 = $t727;
$l1 = (int)(($l8 < -6917529027641081856));
$t728 = __loadI64($l9 + 952);
F98::run(($l9 + 896) & 0xFFFFFFFF, ($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $t726, ($l1) ? ((__shru64($l8, 56)) & 31) : $t728);
$t729 = ($l8 >= 1);
if ($t729) { break 2; }
break 3;
} while (false);
$t730 = __loadI64($l9 + 960);
$t731 = ($t730 < 1);
if ($t731) { break 2; }
} while (false);
F64::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1068089, 3);
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1060999, 5);
do {
$t732 = !__ltu64($l26, $l27);
if ($t732) { break 1; }
$l19 = __mul32($l7, 24);
$l17 = ($l2 + $l19) & 0xFFFFFFFF;
$l16 = ($l17 + 8) & 0xFFFFFFFF;
$t733 = __loadI64($l16);
$l3 = $t733;
$l8 = 0;
$l1 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t734 = ($l3 === $l8);
if ($t734) { break 2; }
$t735 = __loadI64($l16);
$t736 = !__ltu64($l8, $t735);
if ($t736) { break 5; }
$t737 = __loadI64($l0 + 368);
$t738 = __loadI32($l17);
$l4 = ($t738 + $l1) & 0xFFFFFFFF;
$t739 = __loadI32((($l4 + 4294967292) & 0xFFFFFFFF));
$l7 = $t739;
$t740 = !__ltu64($l7, $t737);
if ($t740) { break 6; }
do {
do {
do {
$t741 = __loadI32($l0 + 360);
$l7 = ($t741 + (__mul32($l7, 40))) & 0xFFFFFFFF;
$t742 = __loadI328U($l7 + 32);
$t743 = ($t742 !== 1);
if ($t743) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092297, 21);
$t744 = __loadI32($l7 + 28);
$l4 = $t744;
break 2;
} while (false);
$t745 = __loadI6432U($l4);
$l11 = $t745;
F98::run(($l9 + 896) & 0xFFFFFFFF, 1093461, 21);
F665::run(($l9 + 896) & 0xFFFFFFFF, $l11);
$t746 = __loadI32($l7 + 28);
$l4 = $t746;
$t747 = ($l4 === 0);
if ($t747) { break 2; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092218, 6);
} while (false);
F1947::run(($l9 + 896) & 0xFFFFFFFF, $l4);
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092454, 5);
$t748 = __loadI32($l7 + 24);
F1947::run(($l9 + 896) & 0xFFFFFFFF, $t748);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1068089, 3);
$l8 = __add64($l8, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t749 = !__ltu64($l26, $l13);
if ($t749) { break 5; }
$l4 = ($l5 + $l19) & 0xFFFFFFFF;
$l7 = ($l4 + 8) & 0xFFFFFFFF;
$t750 = __loadI64($l7);
$l3 = $t750;
$l8 = 0;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t751 = ($l3 === $l8);
if ($t751) { break 2; }
F99::run(($l9 + 896) & 0xFFFFFFFF, 32);
$t752 = __loadI64($l7);
$t753 = !__ltu64($l8, $t752);
if ($t753) { break 8; }
$t754 = __loadI32($l4);
$t755 = __loadI32((($t754 + $l1) & 0xFFFFFFFF));
F1947::run(($l9 + 896) & 0xFFFFFFFF, $t755);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1067923, 5);
$t756 = __loadI32($l18);
F1893::run($l12, $t756, ($l9 + 896) & 0xFFFFFFFF);
$t757 = __loadI64($l0 + 464);
$t758 = __ltu64($t757, 128);
if ($t758) { continue 2; }
F2448::run($l0);
continue 2;
} while (false);
break;
}
F48::run(994918153, 326);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 347);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(994918153, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t759 = __loadI64($l0 + 552);
$l8 = $t759;
$t760 = __loadI64($l0 + 544);
$t761 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t760) === 0);
if ($t761) { break 1; }
$t762 = __loadI64($l0 + 552);
$l8 = $t762;
__storeI64($l9 + 344, $l8);
$t763 = __loadI64($l0 + 544);
__storeI64($l9 + 336, $t763);
$t764 = __loadI64($l0 + 536);
__storeI64($l9 + 328, $t764);
do {
$t765 = ($l8 > 0);
if ($t765) { break 1; }
$t766 = ($l8 !== -5764607523034234880);
if ($t766) { break 3; }
} while (false);
F73::run(($l9 + 328) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t767 = __loadI64($l0 + 608);
$l8 = $t767;
$t768 = __loadI64($l0 + 600);
$t769 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t768) === 0);
if ($t769) { break 1; }
$t770 = __loadI64($l0 + 608);
$l8 = $t770;
__storeI64($l9 + 344, $l8);
$t771 = __loadI64($l0 + 600);
__storeI64($l9 + 336, $t771);
$t772 = __loadI64($l0 + 592);
__storeI64($l9 + 328, $t772);
do {
$t773 = ($l8 > 0);
if ($t773) { break 1; }
$t774 = ($l8 !== -5764607523034234880);
if ($t774) { break 3; }
} while (false);
F73::run(($l9 + 328) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 332, 0);
__storeI32($l9 + 328, 1097374);
__storeI64($l9 + 340, 0);
__storeI32($l9 + 348, 0);
} while (false);
$t775 = __loadI64($l9 + 344);
__storeI64($l9 + 408, $t775);
$t776 = __loadI64($l9 + 336);
__storeI64($l9 + 400, $t776);
$t777 = __loadI64($l9 + 328);
__storeI64($l9 + 392, $t777);
$t778 = __loadI32($l0 + 840);
$l7 = $t778;
$t779 = __loadI32($l0 + 844);
$l1 = $t779;
__storeI64($l9 + 960, 0);
__storeI64($l9 + 952, 0);
__storeI64($l9 + 944, 0);
F848::run(($l9 + 944) & 0xFFFFFFFF, 1246520, $l1);
do {
$t780 = (($l28 & 255) !== 1);
if ($t780) { break 1; }
F848::run(($l9 + 944) & 0xFFFFFFFF, 1246160, ((__shru64($l28, 32)) & 0xFFFFFFFF));
} while (false);
do {
$t781 = ($l23 === 0);
if ($t781) { break 1; }
F848::run(($l9 + 944) & 0xFFFFFFFF, 1246736, $l23);
} while (false);
do {
$t782 = ($l24 === 0);
if ($t782) { break 1; }
F848::run(($l9 + 944) & 0xFFFFFFFF, 1244264, $l24);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1060378, 4);
} while (false);
$l1 = (int)(($l29 === 0));
do {
$t783 = (($l30 & 255) !== 1);
if ($t783) { break 1; }
F848::run(($l9 + 944) & 0xFFFFFFFF, 1246496, ((__shru64($l30, 32)) & 0xFFFFFFFF));
} while (false);
do {
$t784 = $l1;
if ($t784) { break 1; }
F845::run(($l9 + 944) & 0xFFFFFFFF, 1246976, ($l1) ? 1298368 : $l38, $l29);
} while (false);
do {
$t785 = ($l22 === 0);
if ($t785) { break 1; }
F98::run(($l9 + 944) & 0xFFFFFFFF, 1091340, 46);
F1947::run(($l9 + 944) & 0xFFFFFFFF, $l22);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1067841, 47);
} while (false);
F2343::run(($l9 + 944) & 0xFFFFFFFF, 1244912, ($l9 + 392) & 0xFFFFFFFF);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068089, 3);
$t786 = __loadI64($l9 + 960);
__storeI64($l9 + 272, $t786);
$t787 = __loadI64($l9 + 952);
__storeI64($l9 + 264, $t787);
$t788 = __loadI64($l9 + 944);
__storeI64($l9 + 256, $t788);
do {
$t789 = __loadI64($l9 + 408);
$t790 = ($t789 < 1);
if ($t790) { break 1; }
F64::run(($l9 + 392) & 0xFFFFFFFF);
} while (false);
do {
$t791 = $l39;
if ($t791) { break 1; }
F85::run($l38);
} while (false);
F1893::run($l12, $l7, ($l9 + 256) & 0xFFFFFFFF);
F1078::run($l0);
do {
do {
$t792 = ((int)((($l10 & 255) === 0))) & $l21;
if ($t792) { break 1; }
$t793 = __loadI32($l0 + 712);
$l1 = $t793;
$t794 = __loadI6432U($l0 + 480);
$l3 = $t794;
$t795 = __loadI64($l0 + 744);
$l11 = $t795;
$t796 = __loadI64($l0 + 720);
$l8 = $t796;
F97::run(($l9 + 944) & 0xFFFFFFFF, __add64(($l8 << (3 & 63)), 256));
F98::run(($l9 + 944) & 0xFFFFFFFF, 1049796, 15);
$t797 = __loadI32($l9 + 488);
$t798 = __loadI64($l9 + 504);
$l26 = $t798;
$l7 = (int)(($l26 < -6917529027641081856));
$t799 = __loadI64($l9 + 496);
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? (($l9 + 488) & 0xFFFFFFFF) : $t797, ($l7) ? ((__shru64($l26, 56)) & 31) : $t799);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
$t800 = __loadI32($l9 + 512);
$t801 = __loadI64($l9 + 528);
$l26 = $t801;
$l7 = (int)(($l26 < -6917529027641081856));
$t802 = __loadI64($l9 + 520);
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? $l40 : $t800, ($l7) ? ((__shru64($l26, 56)) & 31) : $t802);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
$t803 = __loadI32($l9 + 536);
$t804 = __loadI64($l9 + 552);
$l26 = $t804;
$l7 = (int)(($l26 < -6917529027641081856));
$t805 = __loadI64($l9 + 544);
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? $l41 : $t803, ($l7) ? ((__shru64($l26, 56)) & 31) : $t805);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
$t806 = __loadI32($l9 + 464);
$t807 = __loadI64($l9 + 480);
$l26 = $t807;
$l7 = (int)(($l26 < -6917529027641081856));
$t808 = __loadI64($l9 + 472);
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? (($l9 + 464) & 0xFFFFFFFF) : $t806, ($l7) ? ((__shru64($l26, 56)) & 31) : $t808);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
$t809 = __loadI648U($l0 + 560);
F665::run(($l9 + 944) & 0xFFFFFFFF, $t809);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
F665::run(($l9 + 944) & 0xFFFFFFFF, $l11);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
F665::run(($l9 + 944) & 0xFFFFFFFF, $l3);
$l1 = (($l8 === 0)) ? 1298368 : $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t810 = ($l8 === 0);
if ($t810) { break 2; }
$t811 = __loadI64($l1);
F2513::run(($l9 + 944) & 0xFFFFFFFF, $t811);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t812 = __loadI32($l0 + 488);
$l1 = $t812;
$t813 = __loadI64($l0 + 496);
$l8 = $t813;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t814 = ($l8 === 0);
if ($t814) { break 2; }
$t815 = __loadI32($l1);
$t816 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l3 = $t816;
$l7 = (int)(($l3 < -6917529027641081856));
$t817 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? $l1 : $t815, ($l7) ? ((__shru64($l3, 56)) & 31) : $t817);
$t818 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
F2513::run(($l9 + 944) & 0xFFFFFFFF, $t818);
$l8 = __add64($l8, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t819 = __loadI32($l9 + 944);
$l1 = $t819;
$t820 = __loadI64($l9 + 952);
$l8 = $t820;
F1688::run(($l9 + 24) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $l1, $l8);
$t821 = __loadI64($l9 + 32);
$l8 = $t821;
$t822 = __loadI64($l9 + 24);
$l3 = $t822;
do {
$t823 = __loadI64($l9 + 960);
$t824 = ($t823 === 0);
if ($t824) { break 1; }
F85::run($l1);
} while (false);
__storeI64($l9 + 376, $l3);
__storeI64($l9 + 384, $l8);
do {
$t825 = __loadI64($l9 + 480);
$t826 = ($t825 < 1);
if ($t826) { break 1; }
F64::run(($l9 + 464) & 0xFFFFFFFF);
} while (false);
F2249::run(($l9 + 488) & 0xFFFFFFFF);
F97::run(($l9 + 352) & 0xFFFFFFFF, 32);
F2410::run(($l9 + 352) & 0xFFFFFFFF, ($l9 + 376) & 0xFFFFFFFF);
F267::run($l9, ($l9 + 352) & 0xFFFFFFFF);
$t827 = __loadI64($l9 + 16);
$l8 = $t827;
$t828 = __loadI64($l9 + 8);
$l3 = $t828;
$t829 = __loadI32($l9);
$l1 = $t829;
do {
$t830 = __loadI64($l0 + 632);
$t831 = ($t830 < 1);
if ($t831) { break 1; }
F64::run(($l0 + 616) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 632, $l8);
__storeI64($l0 + 624, $l3);
__storeI32($l0 + 620, 0);
__storeI32($l0 + 616, $l1);
break 2;
} while (false);
do {
$t832 = __loadI64($l9 + 480);
$t833 = ($t832 < 1);
if ($t833) { break 1; }
F64::run(($l9 + 464) & 0xFFFFFFFF);
} while (false);
F2249::run(($l9 + 488) & 0xFFFFFFFF);
} while (false);
do {
do {
$t834 = __loadI64($l0 + 648);
$t835 = ($t834 === 0);
if ($t835) { break 1; }
$t836 = F100::run($l12);
$l2 = $t836;
do {
$t837 = __loadI64($l0 + 832);
$l8 = $t837;
$t838 = __loadI64($l0 + 696);
$l26 = __add64($l8, $t838);
$t839 = __ltu64($l26, $l8);
if ($t839) { break 1; }
$l4 = ($l0 + 712) & 0xFFFFFFFF;
$l8 = $l2;
F2063::run($l4, $l8);
do {
$t840 = __loadI64($l0 + 720);
$l3 = $t840;
$t841 = !__ltu64($l8, $l3);
if ($t841) { break 1; }
$t842 = __loadI32($l0 + 712);
$l1 = $t842;
do {
$t843 = __loadI64($l0 + 728);
$t844 = ($t843 !== 0);
if ($t844) { break 1; }
__storeI64($l9 + 960, 0);
__storeI64($l9 + 952, $l3);
__storeI32($l9 + 948, 0);
__storeI32($l9 + 944, $l1);
F536::run(($l9 + 944) & 0xFFFFFFFF, $l3, $l3, 2601612005);
$t845 = __loadI32($l9 + 944);
$l1 = $t845;
$t846 = __loadI64($l9 + 952);
$l8 = $t846;
$t847 = __loadI64($l9 + 960);
__storeI64($l0 + 728, $t847);
__storeI64($l0 + 720, $l8);
__storeI32($l0 + 716, 0);
__storeI32($l0 + 712, $l1);
} while (false);
$l15 = ($l0 + 688) & 0xFFFFFFFF;
__storeI64((($l1 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l26);
$t848 = __loadI6432U($l0 + 480);
$l11 = $t848;
F97::run(($l9 + 944) & 0xFFFFFFFF, __mul64($l11, 11));
F99::run(($l9 + 944) & 0xFFFFFFFF, 0);
F1588::run(($l9 + 944) & 0xFFFFFFFF, 0);
F657::run(($l9 + 944) & 0xFFFFFFFF, 65535);
$l3 = (__ltu64(1, $l11)) ? $l11 : 1;
$l1 = 8;
$l8 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t849 = ($l3 === $l8);
if ($t849) { break 1; }
$t850 = __loadI64($l0 + 648);
$t851 = !__ltu64($l8, $t850);
if ($t851) { break 4; }
$t852 = __loadI32($l0 + 640);
$t853 = __loadI32((($t852 + $l1) & 0xFFFFFFFF));
$t854 = ($t853 === 0);
if ($t854) { break 4; }
F99::run(($l9 + 944) & 0xFFFFFFFF, 2);
$t855 = __loadI64($l0 + 648);
$t856 = !__ltu64($l8, $t855);
if ($t856) { break 2; }
$t857 = __loadI32($l0 + 640);
$t858 = __loadI6432U((($t857 + $l1) & 0xFFFFFFFF));
F2513::run(($l9 + 944) & 0xFFFFFFFF, $t858);
$t859 = __loadI64($l0 + 648);
$t860 = !__ltu64($l8, $t859);
if ($t860) { break 3; }
$t861 = __loadI32($l0 + 640);
$t862 = __loadI3216U((((($t861 + $l1) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l7 = $t862;
break 5;
} while (false);
__storeI64($l9 + 1200, 0);
__storeI64($l9 + 1192, 0);
__storeI64($l9 + 1184, 0);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1092460, 29);
F665::run(($l9 + 1184) & 0xFFFFFFFF, $l11);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1091387, 7);
$t863 = __loadI32($l0 + 840);
F1947::run(($l9 + 1184) & 0xFFFFFFFF, $t863);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1092169, 7);
$t864 = __loadI32($l0 + 848);
F1947::run(($l9 + 1184) & 0xFFFFFFFF, $t864);
do {
$t865 = __loadI64($l0 + 632);
$l8 = $t865;
$t866 = __loadI64($l0 + 624);
$t867 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t866) === 0);
if ($t867) { break 1; }
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1068320, 7);
$l1 = ($l0 + 616) & 0xFFFFFFFF;
$t868 = __loadI32($l0 + 616);
$t869 = __loadI64($l0 + 632);
$l8 = $t869;
$l7 = (int)(($l8 < -6917529027641081856));
$t870 = __loadI64($l0 + 624);
F98::run(($l9 + 1184) & 0xFFFFFFFF, ($l7) ? $l1 : $t868, ($l7) ? ((__shru64($l8, 56)) & 31) : $t870);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1068455, 3);
$t871 = __loadI32($l0 + 616);
$t872 = __loadI64($l0 + 632);
$l8 = $t872;
$l7 = (int)(($l8 < -6917529027641081856));
$t873 = __loadI64($l0 + 624);
F98::run(($l9 + 1184) & 0xFFFFFFFF, ($l7) ? $l1 : $t871, ($l7) ? ((__shru64($l8, 56)) & 31) : $t873);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1060380, 2);
} while (false);
$t874 = __loadI32($l9 + 1184);
$l1 = $t874;
$t875 = __loadI64($l9 + 1192);
$l8 = $t875;
$t876 = __loadI32($l9 + 944);
$l7 = $t876;
$t877 = __loadI64($l9 + 952);
$l3 = $t877;
F1877::run(($l9 + 1112) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $l1, $l8, (($l3 === 0)) ? 1298368 : $l7, $l3, 1, $l12);
do {
$t878 = __loadI64($l9 + 1200);
$t879 = ($t878 === 0);
if ($t879) { break 1; }
F85::run($l1);
} while (false);
do {
$t880 = __loadI64($l9 + 960);
$t881 = ($t880 === 0);
if ($t881) { break 1; }
F85::run($l7);
} while (false);
F1893::run($l12, $l2, ($l9 + 1112) & 0xFFFFFFFF);
F1078::run($l0);
F98::run($l15, 1094181, 10);
F665::run($l15, $l26);
F98::run($l15, 1094926, 7);
break 10;
} while (false);
F48::run(1300806002, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1300806002, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run(($l9 + 944) & 0xFFFFFFFF, 1);
$t882 = __loadI64($l0 + 720);
$t883 = !__ltu64($l8, $t882);
if ($t883) { break 3; }
$t884 = __loadI32($l4);
$t885 = __loadI64((($t884 + $l1) & 0xFFFFFFFF));
F2513::run(($l9 + 944) & 0xFFFFFFFF, $t885);
$l7 = 0;
} while (false);
F261::run(($l9 + 944) & 0xFFFFFFFF, $l7);
$l8 = __add64($l8, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1300806002, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1300806002, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1300806002, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t886 = __loadI6432U($l0 + 480);
$l27 = $t886;
$l3 = __add64($l27, -1);
$t887 = __ltu64($l27, $l3);
if ($t887) { break 1; }
$t888 = __loadI32($l0 + 848);
$l15 = $t888;
$t889 = __loadI32($l0 + 840);
$l16 = $t889;
$t890 = __loadI64($l0 + 832);
$l8 = $t890;
$l4 = ($l0 + 712) & 0xFFFFFFFF;
F2063::run($l4, $l3);
$t891 = __loadI64($l0 + 696);
$l25 = __add64($l8, $t891);
$t892 = __ltu64($l25, $l8);
if ($t892) { break 2; }
$l17 = ($l0 + 616) & 0xFFFFFFFF;
$l7 = ($l0 + 688) & 0xFFFFFFFF;
F1382::run($l7, 1244408, $l27);
F98::run($l7, 1097344, 21);
$l2 = ($l9 + 953) & 0xFFFFFFFF;
$l26 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t893 = ($l26 === $l27);
if ($t893) { break 2; }
$t894 = __loadI64($l0 + 720);
$t895 = !__ltu64($l26, $t894);
if ($t895) { break 5; }
$t896 = __loadI32($l4);
$t897 = __loadI64((($t896 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t897;
__storeI3216($l9 + 952, 12336);
__storeI64($l9 + 944, 3472328296227680304);
$l8 = -10;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t898 = ($l8 === 0);
if ($t898) { break 2; }
$l11 = __divu64($l3, 10);
__storeI328($l1, (((__add64((__mul64($l11, 246)), $l3)) & 0xFFFFFFFF)) | 48);
$l8 = __add64($l8, 1);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = $l11;
continue 1;
}
} while (false);
F214::run($l7, ($l9 + 944) & 0xFFFFFFFF, 10);
F98::run($l7, 1097333, 10);
$l26 = __add64($l26, 1);
continue 1;
}
} while (false);
F1382::run($l7, 1244792, $l27);
F848::run($l7, 1244840, $l16);
F848::run($l7, 1245416, $l15);
do {
$t899 = __loadI64($l0 + 632);
$l8 = $t899;
$t900 = __loadI64($l0 + 624);
$t901 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t900) === 0);
if ($t901) { break 1; }
F98::run($l7, 1068320, 7);
$t902 = __loadI32($l0 + 616);
$t903 = __loadI64($l0 + 632);
$l8 = $t903;
$l1 = (int)(($l8 < -6917529027641081856));
$l4 = ($l1) ? $l17 : $t902;
$t904 = __loadI64($l0 + 624);
$l8 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t904;
F98::run($l7, $l4, $l8);
F98::run($l7, 1068455, 3);
F98::run($l7, $l4, $l8);
F98::run($l7, 1060380, 2);
} while (false);
F1382::run($l7, 1247120, $l25);
F98::run($l7, 1094926, 7);
break 4;
} while (false);
F45::run(836587223, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(836587223, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(836587223, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1488) & 0xFFFFFFFF;
}
}
