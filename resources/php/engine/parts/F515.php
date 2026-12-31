<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F515 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l41 = 0;
$l42 = 0;
$l43 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = __loadI328U($l0 + 498);
$t1 = $t0;
if ($t1) { break 1; }
F510::run(($l8 + 784) & 0xFFFFFFFF, $l0, $l2, $l3, $l4, $l5);
F1879::run(($l8 + 784) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 640) & 0xFFFFFFFF, $l1, 144);
F595::run(($l8 + 640) & 0xFFFFFFFF);
$t2 = __loadI64($l0 + 120);
$l3 = $t2;
$t3 = __loadI328U($l0 + 184);
$l9 = $t3;
F59::run(($l8 + 448) & 0xFFFFFFFF, ($l0 + 136) & 0xFFFFFFFF);
$t4 = __loadI64($l8 + 464);
$l5 = $t4;
__storeI64($l8 + 2552, $l5);
$t5 = __loadI64($l8 + 456);
$l10 = $t5;
__storeI64($l8 + 2544, $l10);
$t6 = __loadI32($l8 + 452);
__storeI32($l8 + 2540, $t6);
$t7 = __loadI32($l8 + 448);
$l2 = $t7;
__storeI32($l8 + 2536, $l2);
$l1 = (int)((((($l9 + 4294967295) & 0xFFFFFFFF) & 255) < 3));
$l4 = (int)(($l3 === 0));
do {
do {
do {
$l11 = (int)(($l5 < -6917529027641081856));
$t8 = __ltu64(18, (($l11) ? ((__shru64($l5, 56)) & 31) : $l10));
if ($t8) { break 1; }
$l12 = 17;
$l13 = 273368;
$l14 = 0;
$l3 = 20;
$l2 = 273347;
$t9 = ($l5 < 1);
if ($t9) { break 2; }
F61::run(($l8 + 2536) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t10 = __loadI328U((($l11) ? (($l8 + 2536) & 0xFFFFFFFF) : $l2));
$t11 = (((($t10 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t11) { break 1; }
$l11 = (($l5 < -6917529027641081856)) ? (($l8 + 2536) & 0xFFFFFFFF) : $l2;
$t12 = __loadI328U((($l11 + 1) & 0xFFFFFFFF));
$t13 = (((($t12 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t13) { break 1; }
$t14 = __loadI328U((($l11 + 2) & 0xFFFFFFFF));
$t15 = (((($t14 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t15) { break 1; }
$l11 = (int)(($l5 < -6917529027641081856));
$t16 = __loadI328U((((($l11) ? (($l8 + 2536) & 0xFFFFFFFF) : $l2) + 3) & 0xFFFFFFFF));
$t17 = (((($t16 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t17) { break 1; }
$t18 = __loadI328U((($l11) ? ((($l8 + 2536) & 0xFFFFFFFF) | 4) : (($l2 + 4) & 0xFFFFFFFF)));
$t19 = ($t18 !== 45);
if ($t19) { break 1; }
$l15 = (($l8 + 2536) & 0xFFFFFFFF) | 5;
$l11 = (int)(($l5 < -6917529027641081856));
$t20 = __loadI328U((($l11) ? $l15 : (($l2 + 5) & 0xFFFFFFFF)));
$t21 = (((($t20 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t21) { break 1; }
$l16 = (($l8 + 2536) & 0xFFFFFFFF) | 6;
$t22 = __loadI328U((($l11) ? $l16 : (($l2 + 6) & 0xFFFFFFFF)));
$t23 = (((($t22 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t23) { break 1; }
$l11 = (int)(($l5 < -6917529027641081856));
$t24 = __loadI328U((((($l11) ? (($l8 + 2536) & 0xFFFFFFFF) : $l2) + 7) & 0xFFFFFFFF));
$t25 = ($t24 !== 45);
if ($t25) { break 1; }
$l17 = ($l8 + 2544) & 0xFFFFFFFF;
$t26 = __loadI328U((($l11) ? $l17 : (($l2 + 8) & 0xFFFFFFFF)));
$t27 = (((($t26 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t27) { break 1; }
$l13 = ((($l8 + 2536) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l11 = (int)(($l5 < -6917529027641081856));
$t28 = __loadI328U((($l11) ? $l13 : (($l2 + 9) & 0xFFFFFFFF)));
$t29 = (((($t28 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t29) { break 1; }
do {
$t30 = __loadI328U((((($l11) ? (($l8 + 2536) & 0xFFFFFFFF) : $l2) + 10) & 0xFFFFFFFF));
$l11 = $t30;
$t31 = ($l11 === 32);
if ($t31) { break 1; }
$t32 = ($l11 === 116);
if ($t32) { break 1; }
$t33 = ($l11 !== 84);
if ($t33) { break 2; }
} while (false);
$l18 = ((($l8 + 2536) & 0xFFFFFFFF) + 11) & 0xFFFFFFFF;
$l11 = (int)(($l5 < -6917529027641081856));
$t34 = __loadI328U((($l11) ? $l18 : (($l2 + 11) & 0xFFFFFFFF)));
$t35 = (((($t34 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t35) { break 1; }
$l19 = ((($l8 + 2536) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t36 = __loadI328U((($l11) ? $l19 : (($l2 + 12) & 0xFFFFFFFF)));
$t37 = (((($t36 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t37) { break 1; }
$l11 = (int)(($l5 < -6917529027641081856));
$t38 = __loadI328U((((($l11) ? (($l8 + 2536) & 0xFFFFFFFF) : $l2) + 13) & 0xFFFFFFFF));
$t39 = ($t38 !== 58);
if ($t39) { break 1; }
$l20 = ((($l8 + 2536) & 0xFFFFFFFF) + 14) & 0xFFFFFFFF;
$t40 = __loadI328U((($l11) ? $l20 : (($l2 + 14) & 0xFFFFFFFF)));
$t41 = (((($t40 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t41) { break 1; }
$l21 = ((($l8 + 2536) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF;
$l11 = (int)(($l5 < -6917529027641081856));
$t42 = __loadI328U((($l11) ? $l21 : (($l2 + 15) & 0xFFFFFFFF)));
$t43 = (((($t42 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t43) { break 1; }
$t44 = __loadI328U((($l11) ? (($l8 + 2552) & 0xFFFFFFFF) : (($l2 + 16) & 0xFFFFFFFF)));
$t45 = ($t44 !== 58);
if ($t45) { break 1; }
$l11 = ((($l8 + 2536) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l22 = (int)(($l5 < -6917529027641081856));
$t46 = __loadI328U((($l22) ? $l11 : (($l2 + 17) & 0xFFFFFFFF)));
$t47 = (((($t46 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t47) { break 1; }
$l23 = ((($l8 + 2536) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF;
$t48 = __loadI328U((($l22) ? $l23 : (($l2 + 18) & 0xFFFFFFFF)));
$t49 = (((($t48 + 4294967238) & 0xFFFFFFFF) & 255) > 245);
if ($t49) { break 2; }
} while (false);
$l12 = 17;
$l13 = 273368;
$l14 = 0;
$l3 = 20;
$l2 = 273347;
$t50 = ($l5 < 1);
if ($t50) { break 2; }
F61::run(($l8 + 2536) & 0xFFFFFFFF);
break 2;
} while (false);
F520::run(($l8 + 912) & 0xFFFFFFFF, 28);
F520::run(($l8 + 880) & 0xFFFFFFFF, 28);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 2);
$l2 = 0;
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 300379);
F89::run(($l8 + 880) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$l5 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l5 === 0);
if ($t51) { break 2; }
$t52 = __loadI32($l8 + 2536);
$t53 = __loadI64($l8 + 2552);
$t54 = __loadI328U(((((($t53 < -6917529027641081856)) ? (($l8 + 2536) & 0xFFFFFFFF) : $t52) + $l2) & 0xFFFFFFFF));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t54);
$t55 = __loadI32($l8 + 2536);
$t56 = __loadI64($l8 + 2552);
$t57 = __loadI328U(((((($t56 < -6917529027641081856)) ? (($l8 + 2536) & 0xFFFFFFFF) : $t55) + $l2) & 0xFFFFFFFF));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t57);
$l5 = __add64($l5, -1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F88::run(($l8 + 912) & 0xFFFFFFFF, 45);
$t58 = __loadI32($l8 + 2536);
$t59 = __loadI64($l8 + 2552);
$t60 = __loadI328U(((($t59 < -6917529027641081856)) ? $l15 : (($t58 + 5) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t60);
$t61 = __loadI32($l8 + 2536);
$t62 = __loadI64($l8 + 2552);
$t63 = __loadI328U(((($t62 < -6917529027641081856)) ? $l16 : (($t61 + 6) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t63);
$t64 = __loadI32($l8 + 2536);
$t65 = __loadI64($l8 + 2552);
$t66 = __loadI328U(((($t65 < -6917529027641081856)) ? $l15 : (($t64 + 5) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t66);
$t67 = __loadI32($l8 + 2536);
$t68 = __loadI64($l8 + 2552);
$t69 = __loadI328U(((($t68 < -6917529027641081856)) ? $l16 : (($t67 + 6) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t69);
F88::run(($l8 + 912) & 0xFFFFFFFF, 45);
$t70 = __loadI32($l8 + 2536);
$t71 = __loadI64($l8 + 2552);
$t72 = __loadI328U(((($t71 < -6917529027641081856)) ? $l17 : (($t70 + 8) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t72);
$t73 = __loadI32($l8 + 2536);
$t74 = __loadI64($l8 + 2552);
$t75 = __loadI328U(((($t74 < -6917529027641081856)) ? $l13 : (($t73 + 9) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t75);
$t76 = __loadI32($l8 + 2536);
$t77 = __loadI64($l8 + 2552);
$t78 = __loadI328U(((($t77 < -6917529027641081856)) ? $l17 : (($t76 + 8) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t78);
$t79 = __loadI32($l8 + 2536);
$t80 = __loadI64($l8 + 2552);
$t81 = __loadI328U(((($t80 < -6917529027641081856)) ? $l13 : (($t79 + 9) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t81);
F88::run(($l8 + 912) & 0xFFFFFFFF, 84);
$t82 = __loadI32($l8 + 2536);
$t83 = __loadI64($l8 + 2552);
$t84 = __loadI328U(((($t83 < -6917529027641081856)) ? $l18 : (($t82 + 11) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t84);
$t85 = __loadI32($l8 + 2536);
$t86 = __loadI64($l8 + 2552);
$t87 = __loadI328U(((($t86 < -6917529027641081856)) ? $l19 : (($t85 + 12) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t87);
$t88 = __loadI32($l8 + 2536);
$t89 = __loadI64($l8 + 2552);
$t90 = __loadI328U(((($t89 < -6917529027641081856)) ? $l18 : (($t88 + 11) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t90);
$t91 = __loadI32($l8 + 2536);
$t92 = __loadI64($l8 + 2552);
$t93 = __loadI328U(((($t92 < -6917529027641081856)) ? $l19 : (($t91 + 12) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t93);
F88::run(($l8 + 912) & 0xFFFFFFFF, 58);
$t94 = __loadI32($l8 + 2536);
$t95 = __loadI64($l8 + 2552);
$t96 = __loadI328U(((($t95 < -6917529027641081856)) ? $l20 : (($t94 + 14) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t96);
$t97 = __loadI32($l8 + 2536);
$t98 = __loadI64($l8 + 2552);
$t99 = __loadI328U(((($t98 < -6917529027641081856)) ? $l21 : (($t97 + 15) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t99);
$t100 = __loadI32($l8 + 2536);
$t101 = __loadI64($l8 + 2552);
$t102 = __loadI328U(((($t101 < -6917529027641081856)) ? $l20 : (($t100 + 14) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t102);
$t103 = __loadI32($l8 + 2536);
$t104 = __loadI64($l8 + 2552);
$t105 = __loadI328U(((($t104 < -6917529027641081856)) ? $l21 : (($t103 + 15) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t105);
F88::run(($l8 + 912) & 0xFFFFFFFF, 58);
$t106 = __loadI32($l8 + 2536);
$t107 = __loadI64($l8 + 2552);
$t108 = __loadI328U(((($t107 < -6917529027641081856)) ? $l11 : (($t106 + 17) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t108);
$t109 = __loadI32($l8 + 2536);
$t110 = __loadI64($l8 + 2552);
$t111 = __loadI328U(((($t110 < -6917529027641081856)) ? $l23 : (($t109 + 18) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t111);
$t112 = __loadI32($l8 + 2536);
$t113 = __loadI64($l8 + 2552);
$t114 = __loadI328U(((($t113 < -6917529027641081856)) ? $l11 : (($t112 + 17) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t114);
$t115 = __loadI32($l8 + 2536);
$t116 = __loadI64($l8 + 2552);
$t117 = __loadI328U(((($t116 < -6917529027641081856)) ? $l23 : (($t115 + 18) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t117);
do {
do {
do {
do {
$t118 = __loadI64($l8 + 2552);
$l5 = $t118;
$t119 = __loadI64($l8 + 2544);
$l2 = (int)(($l5 < -6917529027641081856));
$t120 = __ltu64(24, (($l2) ? ((__shru64($l5, 56)) & 31) : $t119));
if ($t120) { break 1; }
$t121 = ($l5 >= 1);
if ($t121) { break 2; }
break 3;
} while (false);
do {
do {
$t122 = __loadI32($l8 + 2536);
$l11 = $t122;
$t123 = __loadI328U((((($l2) ? (($l8 + 2536) & 0xFFFFFFFF) : $l11) + 19) & 0xFFFFFFFF));
$l15 = $t123;
$t124 = ($l15 + 4294967253) & 0xFFFFFFFF;
if ($t124 === 0) { break 1; } elseif ($t124 === 1) { break 2; } elseif ($t124 === 2) { break 1; } else { break 2; }
} while (false);
do {
do {
do {
do {
do {
$l16 = ((($l8 + 2536) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l2 = (int)(($l5 < -6917529027641081856));
$t125 = __loadI328U((($l2) ? $l16 : (($l11 + 20) & 0xFFFFFFFF)));
$t126 = (((($t125 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t126) { break 1; }
$l17 = ((($l8 + 2536) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF;
$t127 = __loadI328U((($l2) ? $l17 : (($l11 + 21) & 0xFFFFFFFF)));
$t128 = (((($t127 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t128) { break 2; }
$l2 = (int)(($l5 < -6917529027641081856));
$t129 = __loadI328U((((($l2) ? (($l8 + 2536) & 0xFFFFFFFF) : $l11) + 22) & 0xFFFFFFFF));
$t130 = ($t129 !== 58);
if ($t130) { break 3; }
$l13 = ((($l8 + 2536) & 0xFFFFFFFF) + 23) & 0xFFFFFFFF;
$t131 = __loadI328U((($l2) ? $l13 : (($l11 + 23) & 0xFFFFFFFF)));
$t132 = (((($t131 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t132) { break 4; }
$l18 = ((($l8 + 2536) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t133 = __loadI328U(((($l5 < -6917529027641081856)) ? $l18 : (($l11 + 24) & 0xFFFFFFFF)));
$t134 = (((($t133 + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t134) { break 5; }
F88::run(($l8 + 912) & 0xFFFFFFFF, $l15);
$t135 = __loadI32($l8 + 2536);
$t136 = __loadI64($l8 + 2552);
$t137 = __loadI328U(((($t136 < -6917529027641081856)) ? $l16 : (($t135 + 20) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t137);
$t138 = __loadI32($l8 + 2536);
$t139 = __loadI64($l8 + 2552);
$t140 = __loadI328U(((($t139 < -6917529027641081856)) ? $l17 : (($t138 + 21) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t140);
F88::run(($l8 + 912) & 0xFFFFFFFF, 58);
$t141 = __loadI32($l8 + 2536);
$t142 = __loadI64($l8 + 2552);
$t143 = __loadI328U(((($t142 < -6917529027641081856)) ? $l13 : (($t141 + 23) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t143);
$t144 = __loadI32($l8 + 2536);
$t145 = __loadI64($l8 + 2552);
$t146 = __loadI328U(((($t145 < -6917529027641081856)) ? $l18 : (($t144 + 24) & 0xFFFFFFFF)));
F88::run(($l8 + 912) & 0xFFFFFFFF, $t146);
F88::run(($l8 + 880) & 0xFFFFFFFF, $l15);
$t147 = __loadI32($l8 + 2536);
$t148 = __loadI64($l8 + 2552);
$t149 = __loadI328U(((($t148 < -6917529027641081856)) ? $l16 : (($t147 + 20) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t149);
$t150 = __loadI32($l8 + 2536);
$t151 = __loadI64($l8 + 2552);
$t152 = __loadI328U(((($t151 < -6917529027641081856)) ? $l17 : (($t150 + 21) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t152);
$l2 = 39;
F88::run(($l8 + 880) & 0xFFFFFFFF, 39);
$t153 = __loadI32($l8 + 2536);
$t154 = __loadI64($l8 + 2552);
$t155 = __loadI328U(((($t154 < -6917529027641081856)) ? $l13 : (($t153 + 23) & 0xFFFFFFFF)));
F88::run(($l8 + 880) & 0xFFFFFFFF, $t155);
$t156 = __loadI32($l8 + 2536);
$t157 = __loadI64($l8 + 2552);
$l5 = $t157;
$t158 = __loadI328U(((($l5 < -6917529027641081856)) ? $l18 : (($t156 + 24) & 0xFFFFFFFF)));
$l11 = $t158;
do {
$t159 = ($l5 < 1);
if ($t159) { break 1; }
F61::run(($l8 + 2536) & 0xFFFFFFFF);
} while (false);
F88::run(($l8 + 880) & 0xFFFFFFFF, $l11);
break 9;
} while (false);
$t160 = ($l5 >= 1);
if ($t160) { break 6; }
break 7;
} while (false);
$t161 = ($l5 >= 1);
if ($t161) { break 5; }
break 6;
} while (false);
$t162 = ($l5 >= 1);
if ($t162) { break 4; }
break 5;
} while (false);
$t163 = ($l5 >= 1);
if ($t163) { break 3; }
break 4;
} while (false);
$t164 = ($l5 >= 1);
if ($t164) { break 2; }
break 3;
} while (false);
$t165 = ($l5 < 1);
if ($t165) { break 2; }
} while (false);
F61::run(($l8 + 2536) & 0xFFFFFFFF);
} while (false);
$l2 = 90;
F88::run(($l8 + 912) & 0xFFFFFFFF, 90);
} while (false);
F88::run(($l8 + 880) & 0xFFFFFFFF, $l2);
F567::run(($l8 + 424) & 0xFFFFFFFF, ($l8 + 912) & 0xFFFFFFFF);
$t166 = __loadI64($l8 + 440);
$l14 = $t166;
$t167 = __loadI64($l8 + 432);
$l3 = $t167;
$t168 = __loadI32($l8 + 424);
$l2 = $t168;
F567::run(($l8 + 400) & 0xFFFFFFFF, ($l8 + 880) & 0xFFFFFFFF);
$t169 = __loadI64($l8 + 416);
$l24 = $t169;
$t170 = __loadI64($l8 + 408);
$l12 = $t170;
$t171 = __loadI32($l8 + 400);
$l13 = $t171;
break 2;
} while (false);
$l24 = 0;
} while (false);
$l25 = $l4 | $l1;
__storeI64($l8 + 632, $l14);
__storeI64($l8 + 624, $l3);
$l26 = 0;
__storeI32($l8 + 620, 0);
__storeI32($l8 + 616, $l2);
__storeI64($l8 + 608, $l24);
__storeI64($l8 + 600, $l12);
__storeI32($l8 + 596, 0);
__storeI32($l8 + 592, $l13);
$l27 = 0;
do {
do {
do {
do {
$t172 = (($l9 & 255) === 0);
if ($t172) { break 1; }
do {
do {
$t173 = ($l25 === 0);
if ($t173) { break 1; }
$l28 = 0;
$l15 = 437376;
break 2;
} while (false);
$t174 = __loadI32($l0 + 112);
$t175 = __loadI64($l0 + 120);
$l28 = $t175;
$l15 = (($l28 === 0)) ? 437376 : $t174;
} while (false);
$t176 = __loadI328U($l0 + 184);
$l1 = $t176;
__fill($__bloodpdfEngineM, ($l8 + 2536) & 0xFFFFFFFF, 0, 56);
do {
do {
$t177 = __loadI64($l8 + 752);
$l5 = $t177;
$t178 = __loadI64($l8 + 744);
$l4 = (int)(($l5 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l5, 56)) & 31) : $t178;
$t179 = ($l3 === 0);
if ($t179) { break 1; }
__storeI64($l8 + 1744, $l3);
__storeI32($l8 + 1740, 0);
$l2 = (int)(($l5 === 0));
__storeI64($l8 + 1752, ($l2) ? 0 : -5764607523034234880);
$t180 = __loadI32($l8 + 736);
__storeI32($l8 + 1736, ($l4) ? (($l8 + 736) & 0xFFFFFFFF) : $t180);
$t181 = $l2;
if ($t181) { break 2; }
F179::run(($l8 + 1736) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 1752, 0);
__storeI64($l8 + 1744, 14);
__storeI32($l8 + 1740, 0);
__storeI32($l8 + 1736, 301353);
} while (false);
$t182 = __loadI64($l8 + 1752);
__storeI64($l8 + 1848, $t182);
$t183 = __loadI64($l8 + 1744);
__storeI64($l8 + 1840, $t183);
$t184 = __loadI64($l8 + 1736);
__storeI64($l8 + 1832, $t184);
do {
do {
$t185 = __loadI64($l8 + 776);
$l5 = $t185;
$t186 = __loadI64($l8 + 768);
$l4 = (int)(($l5 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l5, 56)) & 31) : $t186;
$t187 = ($l3 === 0);
if ($t187) { break 1; }
__storeI64($l8 + 1720, $l3);
__storeI32($l8 + 1716, 0);
$l2 = (int)(($l5 === 0));
__storeI64($l8 + 1728, ($l2) ? 0 : -5764607523034234880);
$t188 = __loadI32($l8 + 760);
__storeI32($l8 + 1712, ($l4) ? (($l8 + 760) & 0xFFFFFFFF) : $t188);
$t189 = $l2;
if ($t189) { break 2; }
F179::run(($l8 + 1712) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 1728, 0);
__storeI64($l8 + 1720, 27);
__storeI32($l8 + 1716, 0);
__storeI32($l8 + 1712, 302012);
} while (false);
$t190 = __loadI64($l8 + 1728);
__storeI64($l8 + 1824, $t190);
$t191 = __loadI64($l8 + 1720);
__storeI64($l8 + 1816, $t191);
$t192 = __loadI64($l8 + 1712);
__storeI64($l8 + 1808, $t192);
F520::run(($l8 + 2704) & 0xFFFFFFFF, 2048);
__storeI64($l8 + 1704, 0);
__storeI64($l8 + 1696, 17);
__storeI32($l8 + 1692, 0);
__storeI32($l8 + 1688, 303316);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1688) & 0xFFFFFFFF);
F88::run(($l8 + 2704) & 0xFFFFFFFF, 239);
F88::run(($l8 + 2704) & 0xFFFFFFFF, 187);
F88::run(($l8 + 2704) & 0xFFFFFFFF, 191);
__storeI64($l8 + 1680, 0);
__storeI64($l8 + 1672, 34);
__storeI32($l8 + 1668, 0);
__storeI32($l8 + 1664, 309161);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1664) & 0xFFFFFFFF);
__storeI64($l8 + 1656, 0);
__storeI64($l8 + 1648, 37);
__storeI32($l8 + 1644, 0);
__storeI32($l8 + 1640, 309239);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1640) & 0xFFFFFFFF);
__storeI64($l8 + 1632, 0);
__storeI64($l8 + 1624, 67);
__storeI32($l8 + 1620, 0);
__storeI32($l8 + 1616, 309341);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1616) & 0xFFFFFFFF);
__storeI64($l8 + 1608, 0);
__storeI64($l8 + 1600, 32);
__storeI32($l8 + 1596, 0);
__storeI32($l8 + 1592, 309703);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1592) & 0xFFFFFFFF);
__storeI64($l8 + 1584, 0);
__storeI64($l8 + 1576, 47);
__storeI32($l8 + 1572, 0);
__storeI32($l8 + 1568, 309551);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1568) & 0xFFFFFFFF);
__storeI64($l8 + 1560, 0);
__storeI64($l8 + 1552, 44);
__storeI32($l8 + 1548, 0);
__storeI32($l8 + 1544, 309599);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1544) & 0xFFFFFFFF);
__storeI64($l8 + 1536, 0);
__storeI64($l8 + 1528, 43);
__storeI32($l8 + 1524, 0);
__storeI32($l8 + 1520, 303893);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1520) & 0xFFFFFFFF);
do {
do {
do {
$l2 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t193 = (($l2 & 255) > 5);
if ($t193) { break 1; }
__storeI32($l8 + 1496, 303842);
$l5 = 50;
$l4 = ($l8 + 1496) & 0xFFFFFFFF;
break 2;
} while (false);
$t194 = (($l1 & 255) !== 7);
if ($t194) { break 2; }
__storeI32($l8 + 1496, 303789);
$l5 = 52;
$l4 = ($l8 + 1496) & 0xFFFFFFFF;
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l5);
__storeI32($l4 + 4, 0);
F89::run(($l8 + 2704) & 0xFFFFFFFF, $l4);
} while (false);
__storeI64($l8 + 1488, 0);
__storeI64($l8 + 1480, 2);
__storeI32($l8 + 1476, 0);
__storeI32($l8 + 1472, 309475);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1472) & 0xFFFFFFFF);
do {
$t195 = __loadI64($l8 + 656);
$l5 = $t195;
$t196 = __loadI64($l8 + 648);
$t197 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t196) === 0);
if ($t197) { break 1; }
__storeI64($l8 + 1464, 0);
__storeI64($l8 + 1456, 51);
__storeI32($l8 + 1452, 0);
__storeI32($l8 + 1448, 278664);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1448) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 640) & 0xFFFFFFFF);
__storeI64($l8 + 1440, 0);
__storeI64($l8 + 1432, 31);
__storeI32($l8 + 1428, 0);
__storeI32($l8 + 1424, 308891);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1424) & 0xFFFFFFFF);
} while (false);
do {
$t198 = __loadI64($l8 + 680);
$l5 = $t198;
$t199 = __loadI64($l8 + 672);
$t200 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t199) === 0);
if ($t200) { break 1; }
__storeI64($l8 + 1416, 0);
__storeI64($l8 + 1408, 32);
__storeI32($l8 + 1404, 0);
__storeI32($l8 + 1400, 278035);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1400) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 664) & 0xFFFFFFFF);
__storeI64($l8 + 1392, 0);
__storeI64($l8 + 1384, 33);
__storeI32($l8 + 1380, 0);
__storeI32($l8 + 1376, 307704);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1376) & 0xFFFFFFFF);
} while (false);
do {
$t201 = __loadI64($l8 + 704);
$l5 = $t201;
$t202 = __loadI64($l8 + 696);
$t203 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t202) === 0);
if ($t203) { break 1; }
__storeI64($l8 + 1368, 0);
__storeI64($l8 + 1360, 57);
__storeI32($l8 + 1356, 0);
__storeI32($l8 + 1352, 278606);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1352) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 688) & 0xFFFFFFFF);
__storeI64($l8 + 1344, 0);
__storeI64($l8 + 1336, 37);
__storeI32($l8 + 1332, 0);
__storeI32($l8 + 1328, 308280);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1328) & 0xFFFFFFFF);
} while (false);
do {
$t204 = __loadI64($l8 + 728);
$l5 = $t204;
$t205 = __loadI64($l8 + 720);
$t206 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t205) === 0);
if ($t206) { break 1; }
__storeI64($l8 + 1320, 0);
__storeI64($l8 + 1312, 17);
__storeI32($l8 + 1308, 0);
__storeI32($l8 + 1304, 277896);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1304) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 712) & 0xFFFFFFFF);
__storeI64($l8 + 1296, 0);
__storeI64($l8 + 1288, 16);
__storeI32($l8 + 1284, 0);
__storeI32($l8 + 1280, 307630);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 1272, 0);
__storeI64($l8 + 1264, 17);
__storeI32($l8 + 1260, 0);
__storeI32($l8 + 1256, 277932);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1256) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1808) & 0xFFFFFFFF);
do {
$t207 = __loadI64($l8 + 1824);
$t208 = ($t207 < 1);
if ($t208) { break 1; }
F61::run(($l8 + 1808) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 1248, 0);
__storeI64($l8 + 1240, 16);
__storeI32($l8 + 1236, 0);
__storeI32($l8 + 1232, 307738);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1232) & 0xFFFFFFFF);
__storeI64($l8 + 1224, 0);
__storeI64($l8 + 1216, 20);
__storeI32($l8 + 1212, 0);
__storeI32($l8 + 1208, 277964);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1208) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1832) & 0xFFFFFFFF);
do {
$t209 = __loadI64($l8 + 1848);
$t210 = ($t209 < 1);
if ($t210) { break 1; }
F61::run(($l8 + 1832) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 1200, 0);
__storeI64($l8 + 1192, 19);
__storeI32($l8 + 1188, 0);
__storeI32($l8 + 1184, 308373);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1184) & 0xFFFFFFFF);
__storeI64($l8 + 1176, 0);
__storeI64($l8 + 1168, 19);
__storeI32($l8 + 1164, 0);
__storeI32($l8 + 1160, 278100);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1160) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 616) & 0xFFFFFFFF);
__storeI64($l8 + 1152, 0);
__storeI64($l8 + 1144, 18);
__storeI32($l8 + 1140, 0);
__storeI32($l8 + 1136, 308486);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1136) & 0xFFFFFFFF);
__storeI64($l8 + 1128, 0);
__storeI64($l8 + 1120, 19);
__storeI32($l8 + 1116, 0);
__storeI32($l8 + 1112, 278080);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1112) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 616) & 0xFFFFFFFF);
__storeI64($l8 + 1104, 0);
__storeI64($l8 + 1096, 18);
__storeI32($l8 + 1092, 0);
__storeI32($l8 + 1088, 308467);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1088) & 0xFFFFFFFF);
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
$t211 = (($l2 & 255) > 2);
if ($t211) { break 1; }
$l4 = $l1 | 4294967292;
break 2;
} while (false);
$l4 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t212 = (($l4 & 255) > 2);
if ($t212) { break 2; }
} while (false);
__storeI64($l8 + 1080, 0);
__storeI64($l8 + 1072, 16);
__storeI32($l8 + 1068, 0);
__storeI32($l8 + 1064, 277796);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1064) & 0xFFFFFFFF);
$l1 = $l2 & 255;
F93::run(($l8 + 2704) & 0xFFFFFFFF, (($l1 < 3)) ? 2 : (((($l4 & 255) < 3)) ? 3 : 0));
__storeI64($l8 + 1056, 0);
__storeI64($l8 + 1048, 15);
__storeI32($l8 + 1044, 0);
__storeI32($l8 + 1040, 307614);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1040) & 0xFFFFFFFF);
__storeI64($l8 + 1032, 0);
__storeI64($l8 + 1024, 23);
__storeI32($l8 + 1020, 0);
__storeI32($l8 + 1016, 278186);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1016) & 0xFFFFFFFF);
__storeI64($l8 + 1008, 0);
__storeI64($l8 + 1000, 1);
__storeI32($l8 + 996, 0);
$t213 = __loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 381432);
__storeI32($l8 + 992, $t213);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 992) & 0xFFFFFFFF);
__storeI32($l8 + 968, 308923);
$l5 = 22;
$l1 = ($l8 + 968) & 0xFFFFFFFF;
break 2;
} while (false);
$t214 = (($l1 & 255) !== 7);
if ($t214) { break 2; }
__storeI32($l8 + 1064, 307579);
$l5 = 34;
$l1 = ($l8 + 1064) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, $l5);
__storeI32($l1 + 4, 0);
F89::run(($l8 + 2704) & 0xFFFFFFFF, $l1);
__storeI64($l8 + 960, 0);
__storeI64($l8 + 952, 21);
__storeI32($l8 + 948, 0);
__storeI32($l8 + 944, 308318);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 944) & 0xFFFFFFFF);
$t215 = (($l4 & 255) > 2);
if ($t215) { break 6; }
$l16 = ((($l8 + 2536) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t216 = ($l29 !== $l28);
if ($t216) { break 1; }
$l1 = 0;
break 7;
} while (false);
$l2 = ($l15 + (__mul32((($l29 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t217 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l5 = $t217;
$t218 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l5 < -6917529027641081856));
$l10 = ($l1) ? ((__shru64($l5, 56)) & 31) : $t218;
$l5 = 0;
$t219 = __loadI32($l2);
$l11 = ($l1) ? $l2 : $t219;
$l1 = $l11;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t220 = ($l10 === $l5);
if ($t220) { break 2; }
$l5 = __add64($l5, 1);
$t221 = __loadI328U($l1);
$l4 = $t221;
$l3 = (($l4 === 92)) ? $l5 : ((($l4 === 47)) ? $l5 : $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = __sub64($l10, $l3);
$t222 = __ltu64($l10, $l5);
if ($t222) { break 3; }
$l29 = __add64($l29, 1);
F520::run(($l8 + 1856) & 0xFFFFFFFF, $l5);
$l5 = (__ltu64($l10, $l5)) ? 0 : $l5;
$l1 = ($l11 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t223 = ($l5 === 0);
if ($t223) { break 2; }
$t224 = __loadI328U($l1);
$l4 = $t224;
F88::run(($l8 + 1856) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F567::run(($l8 + 376) & 0xFFFFFFFF, ($l8 + 1856) & 0xFFFFFFFF);
$l1 = 0;
__storeI32($l8 + 3324, 0);
$t225 = __loadI64($l8 + 392);
$l5 = $t225;
__storeI64($l8 + 3336, $l5);
$t226 = __loadI64($l8 + 384);
$l3 = $t226;
__storeI64($l8 + 3328, $l3);
$t227 = __loadI32($l8 + 376);
$l4 = $t227;
__storeI32($l8 + 3320, $l4);
do {
do {
do {
do {
$l11 = (int)(($l5 < -6917529027641081856));
$l3 = ($l11) ? ((__shru64($l5, 56)) & 31) : $l3;
$l30 = __add64($l3, -12);
$t228 = !__ltu64(1, $l30);
if ($t228) { break 1; }
$t229 = ($l3 !== 19);
if ($t229) { break 2; }
$t230 = F20::run(($l11) ? (($l8 + 3320) & 0xFFFFFFFF) : $l4, 268245, 19);
$t231 = $t230;
if ($t231) { break 2; }
$l1 = 1;
$t232 = ($l5 >= 1);
if ($t232) { break 3; }
break 4;
} while (false);
do {
do {
$t233 = ($l30 & 0xFFFFFFFF);
if ($t233 === 0) { break 1; } elseif ($t233 === 1) { break 2; } else { break 1; }
} while (false);
$t234 = F20::run(($l11) ? (($l8 + 3320) & 0xFFFFFFFF) : $l4, 268218, 12);
$t235 = $t234;
if ($t235) { break 2; }
$l1 = 1;
$t236 = ($l5 >= 1);
if ($t236) { break 3; }
break 4;
} while (false);
$t237 = F20::run(($l11) ? (($l8 + 3320) & 0xFFFFFFFF) : $l4, 268231, 13);
$l1 = (int)(($t237 === 0));
} while (false);
$t238 = ($l5 < 1);
if ($t238) { break 2; }
} while (false);
F61::run(($l8 + 3320) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 20);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 271455);
$t239 = __loadI32($l2 + 72);
$t240 = __loadI64($l2 + 80);
$l5 = $t240;
$l11 = (($l5 === 0)) ? 437376 : $t239;
$t241 = F1880::run($l11, $l5, ($l8 + 3272) & 0xFFFFFFFF);
$l4 = $t241;
do {
$t242 = $l1;
if ($t242) { break 1; }
$t243 = (($l4 & 1) === 0);
if ($t243) { continue 2; }
} while (false);
break;
}
do {
$t244 = (((int)(($l10 === 0))) === 0);
if ($t244) { break 1; }
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 12);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 268218);
break 5;
} while (false);
$t245 = __loadI64($l2 + 16);
$l3 = $t245;
__storeI64($l8 + 3312, $l3);
$t246 = __loadI64($l2 + 8);
__storeI64($l8 + 3304, $t246);
$t247 = __loadI64($l2);
__storeI64($l8 + 3296, $t247);
$t248 = ($l3 > 0);
if ($t248) { break 3; }
$t249 = ($l3 === -5764607523034234880);
if ($t249) { break 3; }
break 4;
} while (false);
__storeI64($l8 + 960, 0);
__storeI64($l8 + 952, 21);
__storeI32($l8 + 948, 0);
__storeI32($l8 + 944, 308318);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 944) & 0xFFFFFFFF);
break 5;
} while (false);
F38::run(375335545, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l8 + 3296) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 42);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 266354);
F1404::run(($l8 + 360) & 0xFFFFFFFF, $l11, $l5, ($l8 + 2776) & 0xFFFFFFFF, 0);
$l10 = $l5;
do {
$t250 = __loadI64($l8 + 360);
$t251 = ($t250 !== 1);
if ($t251) { break 1; }
$t252 = __loadI64($l8 + 368);
$l3 = $t252;
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 43);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 266353);
$l10 = __add64($l3, 42);
$t253 = __ltu64($l10, $l3);
if ($t253) { break 6; }
F1404::run(($l8 + 344) & 0xFFFFFFFF, $l11, $l5, ($l8 + 2848) & 0xFFFFFFFF, $l10);
$t254 = __loadI64($l8 + 352);
$t255 = __loadI64($l8 + 344);
$l10 = (($t255 === 1)) ? $t254 : $l5;
} while (false);
$t256 = __ltu64($l5, $l10);
if ($t256) { break 4; }
$t257 = __ltu64($l10, $l3);
if ($t257) { break 4; }
__storeI64($l8 + 2912, 0);
$l5 = 9;
__storeI64($l8 + 2904, 9);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 269333);
$l1 = 1;
do {
do {
$l2 = ($l11 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = __sub64($l10, $l3);
$t258 = F1880::run($l2, $l3, ($l8 + 2896) & 0xFFFFFFFF);
$t259 = (($t258 & 1) === 0);
if ($t259) { break 1; }
$l4 = 273743;
break 2;
} while (false);
__storeI64($l8 + 3480, 0);
$l5 = 8;
__storeI64($l8 + 3472, 8);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 267719);
do {
$t260 = F1880::run($l2, $l3, ($l8 + 3464) & 0xFFFFFFFF);
$t261 = (($t260 & 1) === 0);
if ($t261) { break 1; }
$l5 = 7;
$l4 = 273445;
break 2;
} while (false);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 8);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 268019);
do {
$t262 = F1880::run($l2, $l3, ($l8 + 3440) & 0xFFFFFFFF);
$t263 = (($t262 & 1) === 0);
if ($t263) { break 1; }
$l4 = 273470;
break 2;
} while (false);
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 6);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 272245);
do {
$t264 = F1880::run($l2, $l3, ($l8 + 3416) & 0xFFFFFFFF);
$t265 = (($t264 & 1) === 0);
if ($t265) { break 1; }
$l5 = 5;
$l4 = 273845;
break 2;
} while (false);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 9);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 272162);
do {
$t266 = F1880::run($l2, $l3, ($l8 + 3392) & 0xFFFFFFFF);
$t267 = (($t266 & 1) === 0);
if ($t267) { break 1; }
$l4 = 273808;
break 2;
} while (false);
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 7);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 301239);
$l4 = 301247;
$t268 = F1880::run($l2, $l3, ($l8 + 3368) & 0xFFFFFFFF);
$t269 = $t268 & 1;
if ($t269) { break 1; }
__storeI64($l8 + 3360, 0);
$l5 = 8;
__storeI64($l8 + 3352, 8);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 263670);
$t270 = F1880::run($l2, $l3, ($l8 + 3344) & 0xFFFFFFFF);
} while (false);
$t271 = __loadI64($l8 + 3312);
__storeI64($l16 + 16, $t271);
$t272 = __loadI64($l8 + 3304);
__storeI64($l16 + 8, $t272);
$t273 = __loadI64($l8 + 3296);
__storeI64($l16, $t273);
__storeI64($l8 + 2584, 0);
__storeI64($l8 + 2576, $l5);
__storeI32($l8 + 2572, 0);
__storeI32($l8 + 2568, $l4);
} while (false);
__storeI328($l8 + 2536, $l1);
__copy($__bloodpdfEngineM, ($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2536) & 0xFFFFFFFF, 56);
F1881::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2536) & 0xFFFFFFFF);
$t274 = __loadI328U($l8 + 2776);
$t275 = ($t274 === 0);
if ($t275) { break 1; }
$t276 = __loadI64($l16);
$l5 = $t276;
__storeI64($l16, 0);
$t277 = __loadI64($l16 + 8);
$l3 = $t277;
__storeI64($l16 + 8, 0);
$t278 = __loadI64($l16 + 16);
$l10 = $t278;
__storeI64($l16 + 16, 0);
$t279 = __loadI64($l8 + 2568);
$l29 = $t279;
__storeI64($l8 + 2568, 0);
__storeI64($l8 + 1760, $l29);
$t280 = __loadI64($l8 + 2576);
$l29 = $t280;
__storeI64($l8 + 2576, 0);
__storeI64($l8 + 1768, $l29);
$t281 = __loadI64($l8 + 2584);
$l29 = $t281;
__storeI64($l8 + 2584, 0);
__storeI64($l8 + 1776, $l29);
__storeI64($l8 + 1800, $l10);
__storeI64($l8 + 1792, $l3);
__storeI64($l8 + 1784, $l5);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 32);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 309703);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 64);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 309486);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 58);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 309644);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 63);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 309277);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 27);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 307647);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3416) & 0xFFFFFFFF);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 14);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 308436);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3392) & 0xFFFFFFFF);
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 39);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 309199);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 76);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 308960);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 110);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 309037);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 48);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 307530);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 28);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 307405);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 17);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 307755);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
__storeI64($l8 + 3240, 0);
__storeI64($l8 + 3232, 42);
__storeI32($l8 + 3228, 0);
__storeI32($l8 + 3224, 309196);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 65);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 308801);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
__storeI64($l8 + 3160, 0);
__storeI64($l8 + 3152, 63);
__storeI32($l8 + 3148, 0);
__storeI32($l8 + 3144, 308552);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3144) & 0xFFFFFFFF);
__storeI64($l8 + 3136, 0);
__storeI64($l8 + 3128, 65);
__storeI32($l8 + 3124, 0);
__storeI32($l8 + 3120, 307464);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3120) & 0xFFFFFFFF);
__storeI64($l8 + 3112, 0);
__storeI64($l8 + 3104, 100);
__storeI32($l8 + 3100, 0);
__storeI32($l8 + 3096, 308042);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3096) & 0xFFFFFFFF);
__storeI64($l8 + 3088, 0);
__storeI64($l8 + 3080, 18);
__storeI32($l8 + 3076, 0);
__storeI32($l8 + 3072, 308417);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3072) & 0xFFFFFFFF);
__storeI64($l8 + 3064, 0);
__storeI64($l8 + 3056, 42);
__storeI32($l8 + 3052, 0);
__storeI32($l8 + 3048, 309196);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3048) & 0xFFFFFFFF);
__storeI64($l8 + 3040, 0);
__storeI64($l8 + 3032, 61);
__storeI32($l8 + 3028, 0);
__storeI32($l8 + 3024, 308739);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3024) & 0xFFFFFFFF);
__storeI64($l8 + 3016, 0);
__storeI64($l8 + 3008, 63);
__storeI32($l8 + 3004, 0);
__storeI32($l8 + 3000, 308552);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3000) & 0xFFFFFFFF);
__storeI64($l8 + 2992, 0);
__storeI64($l8 + 2984, 65);
__storeI32($l8 + 2980, 0);
__storeI32($l8 + 2976, 307464);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2976) & 0xFFFFFFFF);
__storeI64($l8 + 2968, 0);
__storeI64($l8 + 2960, 136);
__storeI32($l8 + 2956, 0);
__storeI32($l8 + 2952, 308143);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2952) & 0xFFFFFFFF);
__storeI64($l8 + 2944, 0);
__storeI64($l8 + 2936, 18);
__storeI32($l8 + 2932, 0);
__storeI32($l8 + 2928, 308417);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2928) & 0xFFFFFFFF);
__storeI64($l8 + 2528, 0);
__storeI64($l8 + 2520, 42);
__storeI32($l8 + 2516, 0);
__storeI32($l8 + 2512, 309196);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2512) & 0xFFFFFFFF);
__storeI64($l8 + 2504, 0);
__storeI64($l8 + 2496, 56);
__storeI32($l8 + 2492, 0);
__storeI32($l8 + 2488, 308616);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2488) & 0xFFFFFFFF);
__storeI64($l8 + 2480, 0);
__storeI64($l8 + 2472, 63);
__storeI32($l8 + 2468, 0);
__storeI32($l8 + 2464, 308552);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2464) & 0xFFFFFFFF);
__storeI64($l8 + 2456, 0);
__storeI64($l8 + 2448, 65);
__storeI32($l8 + 2444, 0);
__storeI32($l8 + 2440, 307464);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2440) & 0xFFFFFFFF);
__storeI64($l8 + 2432, 0);
__storeI64($l8 + 2424, 135);
__storeI32($l8 + 2420, 0);
__storeI32($l8 + 2416, 307792);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2416) & 0xFFFFFFFF);
__storeI64($l8 + 2408, 0);
__storeI64($l8 + 2400, 18);
__storeI32($l8 + 2396, 0);
__storeI32($l8 + 2392, 308417);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2392) & 0xFFFFFFFF);
__storeI64($l8 + 2384, 0);
__storeI64($l8 + 2376, 42);
__storeI32($l8 + 2372, 0);
__storeI32($l8 + 2368, 309196);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2368) & 0xFFFFFFFF);
__storeI64($l8 + 2360, 0);
__storeI64($l8 + 2352, 65);
__storeI32($l8 + 2348, 0);
__storeI32($l8 + 2344, 308673);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2344) & 0xFFFFFFFF);
__storeI64($l8 + 2336, 0);
__storeI64($l8 + 2328, 63);
__storeI32($l8 + 2324, 0);
__storeI32($l8 + 2320, 308552);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2320) & 0xFFFFFFFF);
__storeI64($l8 + 2312, 0);
__storeI64($l8 + 2304, 65);
__storeI32($l8 + 2300, 0);
__storeI32($l8 + 2296, 307464);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2296) & 0xFFFFFFFF);
__storeI64($l8 + 2288, 0);
__storeI64($l8 + 2280, 113);
__storeI32($l8 + 2276, 0);
__storeI32($l8 + 2272, 307928);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2272) & 0xFFFFFFFF);
__storeI64($l8 + 2264, 0);
__storeI64($l8 + 2256, 18);
__storeI32($l8 + 2252, 0);
__storeI32($l8 + 2248, 308417);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2248) & 0xFFFFFFFF);
__storeI64($l8 + 2240, 0);
__storeI64($l8 + 2232, 18);
__storeI32($l8 + 2228, 0);
__storeI32($l8 + 2224, 307773);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2224) & 0xFFFFFFFF);
__storeI64($l8 + 2216, 0);
__storeI64($l8 + 2208, 29);
__storeI32($l8 + 2204, 0);
__storeI32($l8 + 2200, 307434);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2200) & 0xFFFFFFFF);
__storeI64($l8 + 2192, 0);
__storeI64($l8 + 2184, 15);
__storeI32($l8 + 2180, 0);
__storeI32($l8 + 2176, 308420);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2176) & 0xFFFFFFFF);
__storeI64($l8 + 2168, 0);
__storeI64($l8 + 2160, 15);
__storeI32($l8 + 2156, 0);
__storeI32($l8 + 2152, 308451);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2152) & 0xFFFFFFFF);
__storeI64($l8 + 2144, 0);
__storeI64($l8 + 2136, 28);
__storeI32($l8 + 2132, 0);
__storeI32($l8 + 2128, 307675);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2128) & 0xFFFFFFFF);
__storeI64($l8 + 2120, 0);
__storeI64($l8 + 2112, 21);
__storeI32($l8 + 2108, 0);
__storeI32($l8 + 2104, 308318);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2104) & 0xFFFFFFFF);
__storeI64($l8 + 2096, 0);
__storeI64($l8 + 2088, 32);
__storeI32($l8 + 2084, 0);
__storeI32($l8 + 2080, 309703);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2080) & 0xFFFFFFFF);
__storeI64($l8 + 2072, 0);
__storeI64($l8 + 2064, 68);
__storeI32($l8 + 2060, 0);
__storeI32($l8 + 2056, 309409);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2056) & 0xFFFFFFFF);
__storeI64($l8 + 2048, 0);
__storeI64($l8 + 2040, 46);
__storeI32($l8 + 2036, 0);
__storeI32($l8 + 2032, 308505);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2032) & 0xFFFFFFFF);
__storeI64($l8 + 2024, 0);
__storeI64($l8 + 2016, 24);
__storeI32($l8 + 2012, 0);
__storeI32($l8 + 2008, 278120);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2008) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1784) & 0xFFFFFFFF);
__storeI64($l8 + 2000, 0);
__storeI64($l8 + 1992, 23);
__storeI32($l8 + 1988, 0);
__storeI32($l8 + 1984, 308867);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF);
__storeI64($l8 + 1976, 0);
__storeI64($l8 + 1968, 32);
__storeI32($l8 + 1964, 0);
__storeI32($l8 + 1960, 308340);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1960) & 0xFFFFFFFF);
__storeI64($l8 + 1952, 0);
__storeI64($l8 + 1944, 24);
__storeI32($l8 + 1940, 0);
__storeI32($l8 + 1936, 278010);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1936) & 0xFFFFFFFF);
F1803::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1760) & 0xFFFFFFFF);
__storeI64($l8 + 1928, 0);
__storeI64($l8 + 1920, 23);
__storeI32($l8 + 1916, 0);
__storeI32($l8 + 1912, 308393);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1912) & 0xFFFFFFFF);
__storeI64($l8 + 1904, 0);
__storeI64($l8 + 1896, 21);
__storeI32($l8 + 1892, 0);
__storeI32($l8 + 1888, 308318);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 1888) & 0xFFFFFFFF);
do {
$t282 = __loadI64($l8 + 1776);
$t283 = ($t282 < 1);
if ($t283) { break 1; }
F61::run(($l8 + 1760) & 0xFFFFFFFF);
} while (false);
$t284 = __loadI64($l8 + 1800);
$t285 = ($t284 < 1);
if ($t285) { break 1; }
F61::run(($l8 + 1784) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 12);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 309148);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 13);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 308946);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 19);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 278214);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
$t286 = __loadI64($l8 + 2728);
$l3 = $t286;
$t287 = __loadI64($l8 + 2712);
$l5 = $t287;
$t288 = __loadI32($l8 + 2704);
$l1 = $t288;
$l5 = ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5;
$t289 = __loadI64($l8 + 2720);
$l3 = $t289;
do {
$t290 = __loadI328U($l8 + 2536);
$t291 = ($t290 !== 1);
if ($t291) { break 1; }
F1882::run(($l8 + 2536) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 29);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 273479);
F648::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$t292 = __loadI32($l8 + 2536);
$l4 = $t292;
$t293 = __loadI64($l8 + 2544);
$l10 = $t293;
$t294 = F523::run($l0, (($l10 === 0)) ? 437376 : $l4, $l10, (($l5 === 0)) ? 437376 : $l1, $l5, 0);
$l27 = $t294;
do {
$t295 = __loadI64($l8 + 2552);
$t296 = ($t295 === 0);
if ($t296) { break 1; }
F70::run($l4);
} while (false);
$t297 = ($l3 === 0);
if ($t297) { break 1; }
F70::run($l1);
} while (false);
$t298 = __loadI328U($l0 + 184);
$t299 = (((($t298 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t299) { break 3; }
$t300 = __loadI328U($l0 + 497);
$l11 = $t300;
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 17);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 301256);
F651::run(($l8 + 3464) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 13);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 267451);
F652::run(($l8 + 3440) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
F653::run(($l8 + 3416) & 0xFFFFFFFF, 62289, 65536, 71372);
F653::run(($l8 + 3392) & 0xFFFFFFFF, 28578, 14581, 912);
F653::run(($l8 + 3368) & 0xFFFFFFFF, 25241, 46981, 6362);
F653::run(($l8 + 3344) & 0xFFFFFFFF, 9376, 3972, 46799);
F520::run(($l8 + 2536) & 0xFFFFFFFF, 16);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 4);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 263421);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
F122::run(($l8 + 2536) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2536) & 0xFFFFFFFF, 16777216);
F658::run(($l8 + 2536) & 0xFFFFFFFF, 13058);
$t301 = __loadI64($l8 + 2552);
$l29 = $t301;
$t302 = __loadI64($l8 + 3472);
$l30 = $t302;
$l28 = __add64(((__add64($l30, 3)) & 562949953421308), 240);
$t303 = __loadI64($l8 + 3448);
$l31 = $t303;
$l32 = __add64($l28, ((__add64($l31, 3)) & 562949953421308));
$t304 = __loadI64($l8 + 3424);
$l33 = $t304;
$l34 = __add64($l32, ((__add64($l33, 3)) & 562949953421308));
$t305 = __loadI64($l8 + 3400);
$l35 = $t305;
$l36 = __add64($l34, ((__add64($l35, 3)) & 562949953421308));
$t306 = __loadI64($l8 + 3376);
$l37 = $t306;
$l38 = __add64($l36, ((__add64($l37, 3)) & 562949953421308));
$t307 = __loadI64($l8 + 3352);
$l39 = $t307;
$l10 = __add64($l38, ((__add64($l39, 3)) & 562949953421308));
$t308 = __loadI64($l8 + 2560);
$l3 = $t308;
$t309 = __loadI64($l8 + 2544);
$l5 = $t309;
$t310 = __loadI32($l8 + 2536);
$l15 = $t310;
$l3 = ($l15) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5;
$l5 = __add64($l10, ((__add64($l3, 3)) & 562949953421308));
F520::run(($l8 + 2896) & 0xFFFFFFFF, $l5);
F657::run(($l8 + 2896) & 0xFFFFFFFF, ($l5 & 0xFFFFFFFF));
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 4098);
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 4);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 266012);
F89::run(($l8 + 2896) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 4);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 306233);
F89::run(($l8 + 2896) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
__storeI64($l8 + 3240, 0);
__storeI64($l8 + 3232, 4);
__storeI32($l8 + 3228, 0);
__storeI32($l8 + 3224, 305851);
F89::run(($l8 + 2896) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
F658::run(($l8 + 2896) & 0xFFFFFFFF, 58375);
F658::run(($l8 + 2896) & 0xFFFFFFFF, 256);
F658::run(($l8 + 2896) & 0xFFFFFFFF, 256);
F658::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F658::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F658::run(($l8 + 2896) & 0xFFFFFFFF, 0);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 4);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 266896);
F89::run(($l8 + 2896) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 3606446080);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 256);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 768802816);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 0);
$l5 = 44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t311 = ($l5 === 0);
if ($t311) { break 2; }
F88::run(($l8 + 2896) & 0xFFFFFFFF, 0);
$l5 = __add64($l5, -1);
continue 1;
}
} while (false);
F122::run(($l8 + 2896) & 0xFFFFFFFF, 150994944);
__storeI64($l8 + 2872, 7445666533584687683);
__storeI64($l8 + 2864, 7086512258483247450);
__storeI64($l8 + 2856, 8239433763360370804);
__storeI64($l8 + 2848, 7165352851372602211);
__storeI32($l8 + 2880, 1649693251);
__storeI64($l8 + 2840, $l10);
__storeI64($l8 + 2832, $l10);
__storeI64($l8 + 2824, $l10);
__storeI64($l8 + 2816, $l38);
__storeI64($l8 + 2808, $l36);
__storeI64($l8 + 2800, $l34);
__storeI64($l8 + 2792, $l32);
__storeI64($l8 + 2784, $l28);
__storeI64($l8 + 2776, 240);
__storeI64($l8 + 2768, $l3);
__storeI64($l8 + 2760, $l3);
__storeI64($l8 + 2752, $l3);
__storeI64($l8 + 2744, $l39);
__storeI64($l8 + 2736, $l37);
__storeI64($l8 + 2728, $l35);
__storeI64($l8 + 2720, $l33);
__storeI64($l8 + 2712, $l31);
__storeI64($l8 + 2704, $l30);
$l1 = ($l8 + 2704) & 0xFFFFFFFF;
$l4 = ($l8 + 2776) & 0xFFFFFFFF;
$l2 = ($l8 + 2848) & 0xFFFFFFFF;
$l5 = 9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t312 = ($l5 === 0);
if ($t312) { break 2; }
$t313 = __loadI32($l2);
F657::run(($l8 + 2896) & 0xFFFFFFFF, $t313);
$t314 = __loadI32($l4);
F657::run(($l8 + 2896) & 0xFFFFFFFF, $t314);
$t315 = __loadI32($l1);
F657::run(($l8 + 2896) & 0xFFFFFFFF, $t315);
$l5 = __add64($l5, -1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t316 = __loadI64($l8 + 3480);
__storeI64($l8 + 2552, $t316);
$t317 = __loadI64($l8 + 3472);
__storeI64($l8 + 2544, $t317);
$t318 = __loadI64($l8 + 3464);
__storeI64($l8 + 2536, $t318);
$t319 = __loadI64($l8 + 3440);
__storeI64($l8 + 2560, $t319);
$t320 = __loadI64($l8 + 3448);
__storeI64($l8 + 2568, $t320);
$t321 = __loadI64($l8 + 3456);
__storeI64($l8 + 2576, $t321);
$t322 = __loadI64($l8 + 3416);
__storeI64($l8 + 2584, $t322);
$t323 = __loadI64($l8 + 3424);
__storeI64($l8 + 2592, $t323);
$t324 = __loadI64($l8 + 3432);
__storeI64($l8 + 2600, $t324);
$t325 = __loadI64($l8 + 3408);
__storeI64($l8 + 2624, $t325);
$t326 = __loadI64($l8 + 3400);
__storeI64($l8 + 2616, $t326);
$t327 = __loadI64($l8 + 3392);
__storeI64($l8 + 2608, $t327);
$t328 = __loadI64($l8 + 3384);
__storeI64($l8 + 2648, $t328);
$t329 = __loadI64($l8 + 3376);
__storeI64($l8 + 2640, $t329);
$t330 = __loadI64($l8 + 3368);
__storeI64($l8 + 2632, $t330);
$t331 = __loadI64($l8 + 3360);
__storeI64($l8 + 2672, $t331);
$t332 = __loadI64($l8 + 3352);
__storeI64($l8 + 2664, $t332);
$t333 = __loadI64($l8 + 3344);
__storeI64($l8 + 2656, $t333);
__storeI64($l8 + 2696, $l29);
__storeI64($l8 + 2688, $l3);
__storeI32($l8 + 2680, $l15);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t334 = ($l5 === 7);
if ($t334) { break 1; }
$l1 = ((($l8 + 2536) & 0xFFFFFFFF) + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t335 = __loadI32($l1);
$t336 = __loadI64($l1 + 8);
$l3 = $t336;
F90::run(($l8 + 2896) & 0xFFFFFFFF, (($l3 === 0)) ? 437376 : $t335, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t337 = __loadI328U($l8 + 2920);
$t338 = (($t337 & 3) === 0);
if ($t338) { break 3; }
F88::run(($l8 + 2896) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
F1883::run(($l8 + 2536) & 0xFFFFFFFF);
$t339 = __loadI64($l8 + 2912);
$l10 = $t339;
$t340 = __loadI32($l8 + 2896);
$l1 = $t340;
$t341 = __loadI64($l8 + 2920);
$l3 = $t341;
$t342 = __loadI64($l8 + 2904);
$l5 = $t342;
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 4);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 301088);
F648::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$t343 = __loadI32($l8 + 2536);
$l4 = $t343;
$t344 = __loadI64($l8 + 2544);
$l29 = $t344;
$l5 = ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5;
$t345 = F523::run($l0, (($l29 === 0)) ? 437376 : $l4, $l29, (($l5 === 0)) ? 437376 : $l1, $l5, $l11);
$l26 = $t345;
do {
$t346 = __loadI64($l8 + 2552);
$t347 = ($t346 === 0);
if ($t347) { break 1; }
F70::run($l4);
} while (false);
$t348 = ($l10 === 0);
if ($t348) { break 5; }
F70::run($l1);
break 5;
} while (false);
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F41::run(787336019, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(787336019, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t349 = ($l25 === 0);
if ($t349) { break 1; }
$l40 = 0;
$l32 = 0;
$l41 = 1;
break 2;
} while (false);
do {
$t350 = __loadI64($l0 + 120);
$l32 = $t350;
$l1 = (int)(($l32 === 0));
$t351 = ($l1 === 0);
if ($t351) { break 1; }
$l41 = 1;
$l32 = 0;
$l40 = 0;
break 2;
} while (false);
$t352 = __loadI32($l0 + 112);
$l17 = ($l1) ? 437376 : $t352;
$t353 = __loadI328U($l0 + 497);
$l18 = $t353;
$l1 = 0;
$l5 = 0;
F138::run(($l8 + 320) & 0xFFFFFFFF, 0, 0, 0, 8, $l32, 0, 1940359667);
$t354 = __loadI32($l8 + 320);
$l16 = $t354;
$t355 = __loadI64($l8 + 336);
$l34 = $t355;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t356 = ($l32 !== $l5);
if ($t356) { break 1; }
$l31 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t357 = ($l31 === $l32);
if ($t357) { break 1; }
$t358 = __loadI64((($l16 + (((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t358;
$l15 = ($l17 + (__mul32((($l33 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l3 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t359 = (((int)(($l3 === 0))) === 0);
if ($t359) { break 1; }
$l3 = 0;
break 4;
} while (false);
$t360 = __loadI64($l15 + 16);
$l5 = $t360;
$t361 = __loadI64($l15 + 8);
$l4 = (int)(($l5 < -6917529027641081856));
$l10 = ($l4) ? ((__shru64($l5, 56)) & 31) : $t361;
$l30 = __add64($l3, -1);
$t362 = __loadI64((($l16 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l28 = $t362;
$l1 = ($l17 + (__mul32((($l28 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t363 = __loadI64($l1 + 16);
$l5 = $t363;
$t364 = __loadI64($l1 + 8);
$l2 = (int)(($l5 < -6917529027641081856));
$l29 = ($l2) ? ((__shru64($l5, 56)) & 31) : $t364;
$l5 = (__ltu64($l10, $l29)) ? $l10 : $l29;
$t365 = __loadI32($l1);
$l1 = ($l2) ? $l1 : $t365;
$t366 = __loadI32($l15);
$l4 = ($l4) ? $l15 : $t366;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t367 = ($l5 === 0);
if ($t367) { break 2; }
$l5 = __add64($l5, -1);
$t368 = __loadI328U($l1);
$l2 = $t368;
$t369 = __loadI328U($l4);
$l11 = $t369;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t370 = ($l11 === $l2);
if ($t370) { continue 1; }
break;
}
$t371 = ($l11 >= $l2);
if ($t371) { break 5; }
break 2;
} while (false);
$t372 = !__ltu64($l10, $l29);
if ($t372) { break 4; }
} while (false);
__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l28);
$l3 = $l30;
continue 1;
}
} while (false);
F138::run(($l8 + 280) & 0xFFFFFFFF, 0, 0, 0, 4, $l32, 0, 1940359667);
$t373 = __loadI64($l8 + 296);
$l31 = $t373;
$t374 = __loadI32($l8 + 280);
$l40 = $t374;
F520::run(($l8 + 2536) & 0xFFFFFFFF, __add64((__mul64($l32, 48)), 64));
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 29);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 273027);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t375 = ($l3 === $l32);
if ($t375) { break 1; }
$l11 = ($l3 & 0xFFFFFFFF);
$t376 = __loadI32((($l16 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = ($l17 + (__mul32($t376, 104))) & 0xFFFFFFFF;
$t377 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l5 = $t377;
$t378 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l5 < -6917529027641081856));
$l10 = ($l1) ? ((__shru64($l5, 56)) & 31) : $t378;
$t379 = (((int)(($l10 === 0))) === 0);
if ($t379) { break 2; }
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 14);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 267436);
break 3;
} while (false);
do {
$t380 = ($l34 === 0);
if ($t380) { break 1; }
F70::run($l16);
} while (false);
__storeI64($l8 + 2968, 0);
__storeI64($l8 + 2960, 8);
__storeI32($l8 + 2956, 0);
__storeI32($l8 + 2952, 278420);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2952) & 0xFFFFFFFF);
$t381 = __loadI64($l8 + 2560);
$l3 = $t381;
$t382 = __loadI64($l8 + 2544);
$l5 = $t382;
$t383 = __loadI32($l8 + 2536);
$l1 = $t383;
$t384 = __loadI64($l8 + 2552);
__storeI64($l8 + 2944, $t384);
__storeI32($l8 + 2928, $l1);
__storeI64($l8 + 2936, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
$t385 = F95::run($l0, ($l8 + 2928) & 0xFFFFFFFF);
$l36 = ($t385 << (32 & 63)) | 1;
$l41 = (int)(($l31 === 0));
break 9;
} while (false);
__storeI64($l8 + 3448, $l10);
__storeI32($l8 + 3444, 0);
__storeI64($l8 + 3456, (($l5 === 0)) ? 0 : -5764607523034234880);
$t386 = __loadI32($l2);
__storeI32($l8 + 3440, ($l1) ? $l2 : $t386);
$t387 = ($l5 === 0);
if ($t387) { break 1; }
F179::run(($l8 + 3440) & 0xFFFFFFFF);
} while (false);
$l30 = __add64($l3, 1);
$t388 = __loadI64($l8 + 3456);
$l5 = $t388;
__storeI64($l8 + 2864, $l5);
$t389 = __loadI64($l8 + 3440);
__storeI64($l8 + 2848, $t389);
$t390 = __loadI64($l8 + 3448);
$l10 = $t390;
__storeI64($l8 + 2856, $l10);
$l1 = (int)(($l5 < -6917529027641081856));
$l5 = ($l1) ? ((__shru64($l5, 56)) & 31) : $l10;
F520::run(($l8 + 3168) & 0xFFFFFFFF, $l5);
$t391 = __loadI32($l8 + 2848);
$l1 = ($l1) ? (($l8 + 2848) & 0xFFFFFFFF) : $t391;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t392 = ($l5 === 0);
if ($t392) { break 2; }
$t393 = __loadI328U($l1);
$l4 = $t393;
F88::run(($l8 + 3168) & 0xFFFFFFFF, ((((($l4 + 4294967264) & 0xFFFFFFFF) & 255) < 95)) ? $l4 : 95);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t394 = __loadI64($l8 + 3192);
$t395 = ($t394 !== 0);
if ($t395) { break 1; }
F118::run(($l8 + 3168) & 0xFFFFFFFF);
$l10 = 0;
$l5 = 14;
$l1 = 267436;
break 2;
} while (false);
F567::run(($l8 + 256) & 0xFFFFFFFF, ($l8 + 3168) & 0xFFFFFFFF);
$t396 = __loadI64($l8 + 272);
$l10 = $t396;
$t397 = __loadI64($l8 + 264);
$l5 = $t397;
$t398 = __loadI32($l8 + 256);
$l1 = $t398;
} while (false);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, $l1);
__storeI64($l8 + 2904, $l5);
__storeI64($l8 + 2912, $l10);
do {
do {
$t399 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$l5 = $t399;
$t400 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$l1 = (int)(($l5 < -6917529027641081856));
$l29 = ($l1) ? ((__shru64($l5, 56)) & 31) : $t400;
$t401 = (((int)(($l29 === 0))) === 0);
if ($t401) { break 1; }
$l29 = 0;
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 24);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 267943);
break 2;
} while (false);
__storeI64($l8 + 3424, $l29);
__storeI32($l8 + 3420, 0);
$l29 = (($l5 === 0)) ? 0 : -5764607523034234880;
__storeI64($l8 + 3432, $l29);
$t402 = __loadI32($l2 + 24);
__storeI32($l8 + 3416, ($l1) ? (($l2 + 24) & 0xFFFFFFFF) : $t402);
$t403 = ($l5 === 0);
if ($t403) { break 1; }
F179::run(($l8 + 3416) & 0xFFFFFFFF);
$t404 = __loadI64($l8 + 3432);
$l29 = $t404;
} while (false);
do {
do {
do {
$t405 = __loadI64((($l2 + 64) & 0xFFFFFFFF));
$l5 = $t405;
$t406 = __loadI64((($l2 + 56) & 0xFFFFFFFF));
$l1 = (int)(($l5 < -6917529027641081856));
$l28 = ($l1) ? ((__shru64($l5, 56)) & 31) : $t406;
$t407 = ($l28 !== 0);
if ($t407) { break 1; }
__storeI32($l8 + 3396, 0);
$t408 = __loadI64($l8 + 2864);
$l5 = $t408;
$l1 = (int)(($l5 === 0));
__storeI64($l8 + 3408, ($l1) ? 0 : -5764607523034234880);
$t409 = __loadI32($l8 + 2848);
$l4 = (int)(($l5 < -6917529027641081856));
__storeI32($l8 + 3392, ($l4) ? (($l8 + 2848) & 0xFFFFFFFF) : $t409);
$t410 = __loadI64($l8 + 2856);
__storeI64($l8 + 3400, ($l4) ? ((__shru64($l5, 56)) & 31) : $t410);
$t411 = ($l1 === 0);
if ($t411) { break 2; }
break 3;
} while (false);
__storeI64($l8 + 3400, $l28);
__storeI32($l8 + 3396, 0);
$l4 = (int)(($l5 === 0));
__storeI64($l8 + 3408, ($l4) ? 0 : -5764607523034234880);
$t412 = __loadI32($l2 + 48);
__storeI32($l8 + 3392, ($l1) ? (($l2 + 48) & 0xFFFFFFFF) : $t412);
$t413 = $l4;
if ($t413) { break 2; }
} while (false);
F179::run(($l8 + 3392) & 0xFFFFFFFF);
} while (false);
$t414 = __loadI64($l8 + 3408);
__storeI64($l8 + 3480, $t414);
$t415 = __loadI64($l8 + 3400);
__storeI64($l8 + 3472, $t415);
$t416 = __loadI64($l8 + 3392);
__storeI64($l8 + 3464, $t416);
$t417 = __loadI32($l2 + 72);
$t418 = __loadI64($l2 + 80);
$l5 = $t418;
$l1 = (($l5 === 0)) ? 437376 : $t417;
F1593::run(($l8 + 240) & 0xFFFFFFFF, $l1, $l5);
$t419 = __loadI64($l8 + 248);
__storeI64($l8 + 2520, $t419);
$t420 = __loadI64($l8 + 240);
__storeI64($l8 + 2512, $t420);
F520::run(($l8 + 2776) & 0xFFFFFFFF, 192);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 29);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 305303);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
F645::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3416) & 0xFFFFFFFF);
do {
$t421 = ($l29 < 1);
if ($t421) { break 1; }
F61::run(($l8 + 3416) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 18);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 305230);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l5);
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 15);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 305276);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
F1365::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 592) & 0xFFFFFFFF);
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 10);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 305292);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
F1365::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 592) & 0xFFFFFFFF);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 12);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 278844);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
F1594::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2512) & 0xFFFFFFFF);
__storeI64($l8 + 3240, 0);
__storeI64($l8 + 3232, 4);
__storeI32($l8 + 3228, 0);
__storeI32($l8 + 3224, 278435);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
F120::run(($l8 + 224) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$t422 = __loadI32($l8 + 224);
$t423 = __loadI64($l8 + 232);
$t424 = F523::run($l0, $t422, $t423, $l1, $l5, $l18);
$l1 = $t424;
F118::run(($l8 + 2776) & 0xFFFFFFFF);
F520::run(($l8 + 2704) & 0xFFFFFFFF, 256);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 22);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 306143);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
F1365::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
do {
$t425 = ($l10 < 1);
if ($t425) { break 1; }
F61::run(($l8 + 2896) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3160, 0);
__storeI64($l8 + 3152, 5);
__storeI32($l8 + 3148, 0);
__storeI32($l8 + 3144, 306137);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3144) & 0xFFFFFFFF);
F102::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
__storeI64($l8 + 3136, 0);
__storeI64($l8 + 3128, 7);
__storeI32($l8 + 3124, 0);
__storeI32($l8 + 3120, 305803);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3120) & 0xFFFFFFFF);
F1364::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
do {
$t426 = __loadI64($l8 + 3480);
$t427 = ($t426 < 1);
if ($t427) { break 1; }
F61::run(($l8 + 3464) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3112, 0);
__storeI64($l8 + 3104, 18);
__storeI32($l8 + 3100, 0);
__storeI32($l8 + 3096, 301465);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3096) & 0xFFFFFFFF);
__storeI64($l8 + 3088, 0);
__storeI32($l8 + 3076, 0);
$t428 = __loadI328U($l2 + 96);
$l4 = $t428;
$t429 = __loadI648U($l4 + 381968);
__storeI64($l8 + 3080, $t429);
$t430 = __loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 381976);
__storeI32($l8 + 3072, $t430);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3072) & 0xFFFFFFFF);
__storeI64($l8 + 3064, 0);
__storeI64($l8 + 3056, 11);
__storeI32($l8 + 3052, 0);
__storeI32($l8 + 3048, 306166);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3048) & 0xFFFFFFFF);
$l5 = $l1;
F93::run(($l8 + 2704) & 0xFFFFFFFF, $l5);
__storeI64($l8 + 3040, 0);
__storeI64($l8 + 3032, 9);
__storeI32($l8 + 3028, 0);
__storeI32($l8 + 3024, 306133);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3024) & 0xFFFFFFFF);
F93::run(($l8 + 2704) & 0xFFFFFFFF, $l5);
__storeI64($l8 + 3016, 0);
__storeI64($l8 + 3008, 10);
__storeI32($l8 + 3004, 0);
__storeI32($l8 + 3000, 278429);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3000) & 0xFFFFFFFF);
$t431 = __loadI64($l8 + 2728);
$l10 = $t431;
$t432 = __loadI64($l8 + 2712);
$l5 = $t432;
$t433 = __loadI32($l8 + 2704);
$l1 = $t433;
$t434 = __loadI64($l8 + 2720);
__storeI64($l8 + 2968, $t434);
__storeI32($l8 + 2952, $l1);
__storeI64($l8 + 2960, ($l1) ? ((__ltu64($l10, $l5)) ? $l10 : $l5) : $l5);
$t435 = F95::run($l0, ($l8 + 2952) & 0xFFFFFFFF);
$l1 = $t435;
do {
$t436 = __ltu64($l3, $l31);
if ($t436) { break 1; }
F68::run(($l8 + 208) & 0xFFFFFFFF, $l40, $l3, $l31, 4, 1940359667);
$t437 = __loadI32($l8 + 208);
$l40 = $t437;
$t438 = __loadI64($l8 + 216);
$l31 = $t438;
} while (false);
__storeI32((($l40 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 32);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
do {
$t439 = __loadI64($l8 + 2864);
$t440 = ($t439 < 1);
if ($t440) { break 1; }
F61::run(($l8 + 2848) & 0xFFFFFFFF);
} while (false);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 32);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l1);
__storeI64($l8 + 2992, 0);
__storeI64($l8 + 2984, 4);
__storeI32($l8 + 2980, 0);
__storeI32($l8 + 2976, 273414);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2976) & 0xFFFFFFFF);
$l3 = $l30;
continue 1;
}
} while (false);
__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l33);
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
do {
$t441 = __ltu64($l5, $l34);
if ($t441) { break 1; }
F68::run(($l8 + 304) & 0xFFFFFFFF, $l16, $l5, $l34, 8, 1940359667);
$t442 = __loadI32($l8 + 304);
$l16 = $t442;
$t443 = __loadI64($l8 + 312);
$l34 = $t443;
} while (false);
__storeI64((($l16 + $l1) & 0xFFFFFFFF), $l5);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l36 = 0;
} while (false);
do {
$t444 = $l9 & 255;
if ($t444) { break 1; }
$l12 = 0;
$l13 = 309776;
do {
$t445 = ($l24 < 1);
if ($t445) { break 1; }
F61::run(($l8 + 592) & 0xFFFFFFFF);
} while (false);
$l24 = 0;
} while (false);
__storeI64($l8 + 584, $l24);
__storeI64($l8 + 576, $l12);
__storeI32($l8 + 572, 0);
__storeI32($l8 + 568, $l13);
$t446 = __loadI32($l0 + 480);
$l1 = $t446;
__storeI64($l8 + 2536, 0);
__storeI64($l8 + 2544, 0);
__storeI64($l8 + 2552, 0);
__storeI64($l8 + 2560, 0);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 2);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 278841);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
do {
$t447 = __loadI64($l8 + 656);
$l5 = $t447;
$t448 = __loadI64($l8 + 648);
$t449 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t448) === 0);
if ($t449) { break 1; }
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 8);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 305388);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 640) & 0xFFFFFFFF);
} while (false);
do {
$t450 = __loadI64($l8 + 680);
$l5 = $t450;
$t451 = __loadI64($l8 + 672);
$t452 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t451) === 0);
if ($t452) { break 1; }
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 9);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 304817);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3416) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t453 = __loadI64($l8 + 704);
$l5 = $t453;
$t454 = __loadI64($l8 + 696);
$t455 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t454) === 0);
if ($t455) { break 1; }
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 10);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 304435);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3392) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 688) & 0xFFFFFFFF);
} while (false);
do {
$t456 = __loadI64($l8 + 728);
$l5 = $t456;
$t457 = __loadI64($l8 + 720);
$t458 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t457) === 0);
if ($t458) { break 1; }
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 11);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 304776);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 712) & 0xFFFFFFFF);
} while (false);
do {
do {
$t459 = __loadI64($l8 + 752);
$l5 = $t459;
$t460 = __loadI64($l8 + 744);
$l4 = (int)(($l5 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l5, 56)) & 31) : $t460;
$t461 = ($l3 === 0);
if ($t461) { break 1; }
__storeI64($l8 + 2856, $l3);
__storeI32($l8 + 2852, 0);
$l2 = (int)(($l5 === 0));
__storeI64($l8 + 2864, ($l2) ? 0 : -5764607523034234880);
$t462 = __loadI32($l8 + 736);
__storeI32($l8 + 2848, ($l4) ? (($l8 + 736) & 0xFFFFFFFF) : $t462);
$t463 = $l2;
if ($t463) { break 2; }
F179::run(($l8 + 2848) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 14);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 301353);
} while (false);
$t464 = __loadI64($l8 + 2864);
__storeI64($l8 + 2792, $t464);
$t465 = __loadI64($l8 + 2856);
__storeI64($l8 + 2784, $t465);
$t466 = __loadI64($l8 + 2848);
__storeI64($l8 + 2776, $t466);
do {
do {
$t467 = __loadI64($l8 + 776);
$l5 = $t467;
$t468 = __loadI64($l8 + 768);
$l4 = (int)(($l5 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l5, 56)) & 31) : $t468;
$t469 = ($l3 === 0);
if ($t469) { break 1; }
__storeI64($l8 + 2904, $l3);
__storeI32($l8 + 2900, 0);
$l2 = (int)(($l5 === 0));
__storeI64($l8 + 2912, ($l2) ? 0 : -5764607523034234880);
$t470 = __loadI32($l8 + 760);
__storeI32($l8 + 2896, ($l4) ? (($l8 + 760) & 0xFFFFFFFF) : $t470);
$t471 = $l2;
if ($t471) { break 2; }
F179::run(($l8 + 2896) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 27);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 302012);
} while (false);
$t472 = __loadI64($l8 + 2912);
__storeI64($l8 + 2720, $t472);
$t473 = __loadI64($l8 + 2904);
__storeI64($l8 + 2712, $t473);
$t474 = __loadI64($l8 + 2896);
__storeI64($l8 + 2704, $t474);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 10);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 304806);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
do {
$t475 = __loadI64($l8 + 2792);
$t476 = ($t475 < 1);
if ($t476) { break 1; }
F61::run(($l8 + 2776) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 11);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 304903);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2704) & 0xFFFFFFFF);
do {
$t477 = __loadI64($l8 + 2720);
$t478 = ($t477 < 1);
if ($t478) { break 1; }
F61::run(($l8 + 2704) & 0xFFFFFFFF);
} while (false);
do {
$t479 = (((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $l12) === 0);
if ($t479) { break 1; }
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 15);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 305276);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
F1365::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 568) & 0xFFFFFFFF);
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 10);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 305292);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
F1365::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 568) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 3);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 278521);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
$t480 = __loadI64($l8 + 2552);
__storeI64($l8 + 3240, $t480);
$t481 = __loadI32($l8 + 2536);
$l4 = $t481;
__storeI32($l8 + 3224, $l4);
$t482 = __loadI64($l8 + 2560);
$l3 = $t482;
$t483 = __loadI64($l8 + 2544);
$l5 = $t483;
__storeI64($l8 + 3232, ($l4) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
do {
$t484 = ($l24 < 1);
if ($t484) { break 1; }
F61::run(($l8 + 568) & 0xFFFFFFFF);
} while (false);
$l37 = __shru64($l36, 32);
F526::run($l0, $l1, ($l8 + 3224) & 0xFFFFFFFF);
$t485 = __loadI32($l0 + 476);
$l4 = $t485;
$t486 = __loadI32($l0 + 368);
$l1 = $t486;
$t487 = __loadI64($l0 + 376);
$l3 = $t487;
F520::run(($l8 + 2536) & 0xFFFFFFFF, __add64((__mul64($l3, 10)), 64));
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 23);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 273138);
$l1 = (($l3 === 0)) ? 437376 : $l1;
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t488 = ($l3 === $l5);
if ($t488) { break 2; }
do {
$t489 = ($l5 === 0);
if ($t489) { break 1; }
F88::run(($l8 + 2536) & 0xFFFFFFFF, 32);
} while (false);
$t490 = __loadI6432U($l1);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $t490);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 4);
__storeI32($l8 + 2708, 0);
__storeI32($l8 + 2704, 273414);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2704) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l12 = 0;
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 9);
$l42 = 0;
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 304139);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l3);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 3);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 278521);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
$t491 = __loadI64($l8 + 2552);
__storeI64($l8 + 3480, $t491);
$t492 = __loadI32($l8 + 2536);
$l1 = $t492;
__storeI32($l8 + 3464, $l1);
$t493 = __loadI64($l8 + 2560);
$l3 = $t493;
$t494 = __loadI64($l8 + 2544);
$l5 = $t494;
__storeI64($l8 + 3472, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
F526::run($l0, $l4, ($l8 + 3464) & 0xFFFFFFFF);
do {
$t495 = ($l7 === 0);
if ($t495) { break 1; }
$t496 = __loadI64($l0 + 376);
$l24 = $t496;
$t497 = ($l24 === 0);
if ($t497) { break 1; }
$t498 = __loadI32($l0 + 392);
$l21 = $t498;
$t499 = __loadI64($l0 + 400);
$l12 = $t499;
$t500 = __loadI32($l0 + 368);
$l22 = $t500;
$l16 = ($l8 + 2560) & 0xFFFFFFFF;
$t501 = F511::run($l0);
$l20 = $t501;
$l31 = 0;
$l3 = 0;
$l19 = 0;
$l34 = 0;
$l10 = 0;
$l2 = 0;
$l17 = 0;
$l33 = 0;
$l5 = 0;
$l23 = 0;
$l30 = 0;
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t502 = ($l10 !== $l7);
if ($t502) { break 1; }
do {
$t503 = ($l33 === 0);
if ($t503) { break 1; }
F70::run($l17);
} while (false);
do {
$t504 = ($l31 === 0);
if ($t504) { break 1; }
F70::run($l19);
} while (false);
$l13 = (($l30 === 0)) ? 437376 : $l23;
$l17 = ($l7 & 0xFFFFFFFF);
$l10 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t505 = ($l10 !== $l7);
if ($t505) { break 1; }
$l3 = 0;
$l5 = $l30;
$l1 = $l23;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t506 = ($l5 === 0);
if ($t506) { break 2; }
$t507 = __loadI32($l1);
$l4 = $t507;
$l10 = $l4;
$t508 = !__ltu64($l10, $l7);
if ($t508) { break 3; }
do {
do {
$t509 = __loadI328U((($l2 + (__mul32($l4, 72))) & 0xFFFFFFFF) + 68);
$t510 = ($t509 === 0);
if ($t510) { break 1; }
$l4 = 0;
$l10 = 1;
break 2;
} while (false);
$t511 = F1884::run($l2, $l7, $l10);
$l10 = __add64($t511, 1);
$l4 = (int)(($l10 === 0));
} while (false);
$t512 = $l4 & 1;
if ($t512) { break 4; }
$l10 = __add64($l3, $l10);
$t513 = __ltu64($l10, $l3);
if ($t513) { break 5; }
$l5 = __add64($l5, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = $l10;
continue 1;
}
} while (false);
__storeI64($l8 + 2728, 0);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 0);
__storeI64($l8 + 2704, 0);
__storeI64($l8 + 3160, 0);
__storeI64($l8 + 3152, 26);
__storeI32($l8 + 3148, 0);
__storeI32($l8 + 3144, 304031);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3144) & 0xFFFFFFFF);
$t514 = ($l30 === 0);
if ($t514) { break 4; }
$t515 = __loadI32($l23);
$l1 = $t515;
$t516 = !__ltu64($l1, $l7);
if ($t516) { break 5; }
$t517 = __loadI6432U((($l2 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56);
F93::run(($l8 + 2704) & 0xFFFFFFFF, $t517);
__storeI64($l8 + 3136, 0);
__storeI64($l8 + 3128, 11);
__storeI32($l8 + 3124, 0);
__storeI32($l8 + 3120, 304067);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3120) & 0xFFFFFFFF);
$t518 = __loadI32((((($l23 + (((($l30 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t518;
do {
$t519 = ($l35 === 0);
if ($t519) { break 1; }
F70::run($l23);
} while (false);
$t520 = !__ltu64($l1, $l7);
if ($t520) { break 6; }
$t521 = __loadI6432U((($l2 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56);
$l5 = $t521;
F1885::run($l2, $l7, $l34);
F93::run(($l8 + 2704) & 0xFFFFFFFF, $l5);
__storeI64($l8 + 3112, 0);
__storeI64($l8 + 3104, 12);
__storeI32($l8 + 3100, 0);
__storeI32($l8 + 3096, 304149);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3096) & 0xFFFFFFFF);
F93::run(($l8 + 2704) & 0xFFFFFFFF, $l3);
__storeI64($l8 + 3088, 0);
__storeI64($l8 + 3080, 3);
__storeI32($l8 + 3076, 0);
__storeI32($l8 + 3072, 278521);
F89::run(($l8 + 2704) & 0xFFFFFFFF, ($l8 + 3072) & 0xFFFFFFFF);
$t522 = __loadI64($l8 + 2728);
$l3 = $t522;
$t523 = __loadI64($l8 + 2712);
$l5 = $t523;
$t524 = __loadI32($l8 + 2704);
$l1 = $t524;
$t525 = __loadI64($l8 + 2720);
__storeI64($l8 + 3064, $t525);
__storeI32($l8 + 3048, $l1);
__storeI64($l8 + 3056, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
F526::run($l0, $l20, ($l8 + 3048) & 0xFFFFFFFF);
$l12 = ($l20 << (32 & 63)) | 1;
break 16;
} while (false);
F41::run(960905934, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960905934, 389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960905934, 387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 423);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l20;
$l15 = $l13;
$l29 = $l30;
do {
$l11 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$t526 = __loadI32($l11 + 64);
$l1 = $t526;
$t527 = (__s32($l1) < __s32(0));
if ($t527) { break 1; }
$t528 = ($l1 >= $l17);
if ($t528) { break 6; }
$l1 = ($l2 + (__mul32($l1, 72))) & 0xFFFFFFFF;
$t529 = __loadI32($l1 + 24);
$t530 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l29 = $t530;
$l15 = (($l29 === 0)) ? 437376 : $t529;
$t531 = __loadI32($l1 + 56);
$l16 = $t531;
} while (false);
$l31 = __add64($l10, 1);
$l1 = ($l15 + 4294967292) & 0xFFFFFFFF;
$l28 = 0;
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = 0;
do {
$l3 = $l5;
$t532 = ($l29 !== $l3);
if ($t532) { break 1; }
$l1 = 0;
$l33 = 0;
break 3;
} while (false);
$l5 = __add64($l3, 1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t533 = __loadI6432U($l1);
$t534 = ($l10 !== $t533);
if ($t534) { continue 1; }
break;
}
$l28 = 0;
$l33 = 0;
do {
$t535 = ($l3 === 0);
if ($t535) { break 1; }
$t536 = __loadI32((($l1 + 4294967292) & 0xFFFFFFFF));
$l1 = $t536;
$t537 = ($l1 >= $l17);
if ($t537) { break 3; }
$t538 = __loadI6432U((($l2 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56);
$l33 = $t538;
} while (false);
$l1 = (int)(($l3 !== 0));
$t539 = !__ltu64($l5, $l29);
if ($t539) { break 1; }
$t540 = __loadI32((($l15 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t540;
$t541 = ($l4 >= $l17);
if ($t541) { break 4; }
$t542 = __loadI6432U((($l2 + (__mul32($l4, 72))) & 0xFFFFFFFF) + 56);
$l28 = $t542;
$l4 = 1;
} while (false);
__storeI64($l8 + 2800, 0);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 0);
__storeI64($l8 + 2776, 0);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 10);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 305386);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
F1364::run(($l8 + 2776) & 0xFFFFFFFF, $l11);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 9);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 304354);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l16);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 4);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 273414);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
do {
$t543 = ($l1 === 0);
if ($t543) { break 1; }
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 7);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 303993);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l33);
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 4);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 273414);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3416) & 0xFFFFFFFF);
} while (false);
do {
$t544 = ($l4 === 0);
if ($t544) { break 1; }
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 7);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 304023);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3392) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l28);
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 4);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 273414);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
} while (false);
do {
$t545 = __loadI64((($l11 + 32) & 0xFFFFFFFF));
$l5 = $t545;
$t546 = ($l5 === 0);
if ($t546) { break 1; }
$t547 = __loadI32($l11 + 24);
$l1 = $t547;
$t548 = __loadI32($l1);
$l4 = $t548;
$t549 = ($l4 >= $l17);
if ($t549) { break 5; }
$t550 = __loadI32((((($l1 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t550;
$t551 = ($l1 >= $l17);
if ($t551) { break 6; }
$t552 = __loadI6432U((($l2 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 56);
$l5 = $t552;
$t553 = __loadI6432U((($l2 + (__mul32($l4, 72))) & 0xFFFFFFFF) + 56);
$l3 = $t553;
$t554 = F1884::run($l2, $l7, $l10);
$l10 = $t554;
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 8);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 304049);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l3);
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 11);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 304067);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l5);
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 12);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 304149);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
do {
$t555 = __loadI328U($l11 + 68);
$t556 = ($t555 !== 1);
if ($t556) { break 1; }
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 1);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 301597);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
} while (false);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l10);
} while (false);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 8);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 272841);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
$t557 = __loadI6432U($l11 + 60);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $t557);
__storeI64($l8 + 3240, 0);
__storeI64($l8 + 3232, 15);
__storeI32($l8 + 3228, 0);
__storeI32($l8 + 3224, 304991);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3224) & 0xFFFFFFFF);
$t558 = __loadF64($l11 + 48);
F94::run(($l8 + 2776) & 0xFFFFFFFF, $t558);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 9);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 278309);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
$t559 = __loadI32($l11 + 56);
$l4 = $t559;
$t560 = __loadI64($l8 + 2800);
$l3 = $t560;
$t561 = __loadI64($l8 + 2784);
$l5 = $t561;
$t562 = __loadI32($l8 + 2776);
$l1 = $t562;
$t563 = __loadI64($l8 + 2792);
__storeI64($l8 + 2720, $t563);
__storeI32($l8 + 2704, $l1);
__storeI64($l8 + 2712, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
F526::run($l0, $l4, ($l8 + 2704) & 0xFFFFFFFF);
$l10 = $l31;
continue 2;
} while (false);
break;
}
F41::run(960905934, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l15 = ($l10 & 0xFFFFFFFF);
$l11 = ($l6 + (__mul32($l15, 40))) & 0xFFFFFFFF;
$t564 = __loadI6432U($l11 + 32);
$l29 = $t564;
$l29 = (__ltu64($l29, $l24)) ? $l29 : 0;
$t565 = !__ltu64($l29, $l12);
if ($t565) { break 1; }
$l13 = ($l29 & 0xFFFFFFFF);
$t566 = __loadI32((($l22 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t566;
$l28 = __add64($l10, 1);
$t567 = __loadI328U($l11 + 37);
$l1 = $t567;
$l4 = (($l1 > 1)) ? $l1 : 1;
$l1 = ((($l17 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t568 = __loadF64((($l21 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t569 = __loadF64($l11 + 24);
$l43 = $t568 - $t569;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t570 = (((int)(($l5 === 0))) === 0);
if ($t570) { break 1; }
$l5 = 0;
break 4;
} while (false);
$t571 = __loadI328U($l1);
$t572 = ($t571 < $l4);
if ($t572) { break 3; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l5 = __add64($l5, -1);
$l3 = __sub64($l3, (((int)(($l3 !== 0)))));
continue 1;
}
} while (false);
F41::run(960905934, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t573 = F511::run($l0);
$l13 = $t573;
do {
do {
$t574 = (((int)(($l3 === 0))) === 0);
if ($t574) { break 1; }
$l1 = 4294967295;
break 2;
} while (false);
$t575 = __loadI32((((($l19 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t575;
} while (false);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
$t576 = __loadI64($l11);
__storeI64($l8 + 2536, $t576);
$t577 = __loadI64($l11 + 8);
__storeI64($l8 + 2544, $t577);
$t578 = __loadI64($l11 + 16);
$l29 = $t578;
__storeI64($l8 + 2552, $l29);
do {
do {
$t579 = ($l29 > 0);
if ($t579) { break 1; }
$t580 = ($l29 !== -5764607523034234880);
if ($t580) { break 2; }
} while (false);
F179::run(($l8 + 2536) & 0xFFFFFFFF);
} while (false);
__storeI32($l8 + 2596, $l18);
__storeI32($l8 + 2592, $l13);
__storeI32($l8 + 2600, $l1);
__storeF64($l8 + 2584, $l43);
$t581 = __loadI328U($l11 + 36);
__storeI328($l8 + 2604, $t581);
do {
$t582 = __ltu64($l10, $l34);
if ($t582) { break 1; }
F68::run(($l8 + 192) & 0xFFFFFFFF, $l2, $l10, $l34, 72, 1921811869);
$t583 = __loadI32($l8 + 192);
$l2 = $t583;
$t584 = __loadI64($l8 + 200);
$l34 = $t584;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32($l15, 72))) & 0xFFFFFFFF, ($l8 + 2536) & 0xFFFFFFFF, 72);
do {
do {
do {
$t585 = (__s32($l1) >= __s32(0));
if ($t585) { break 1; }
do {
$t586 = __ltu64($l30, $l35);
if ($t586) { break 1; }
$t587 = ($l30 === -1);
if ($t587) { break 4; }
F68::run(($l8 + 176) & 0xFFFFFFFF, $l23, $l30, $l35, 4, 1921811869);
$t588 = __loadI32($l8 + 176);
$l23 = $t588;
$t589 = __loadI64($l8 + 184);
$l35 = $t589;
} while (false);
__storeI32((($l23 + (((($l30 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$l30 = __add64($l30, 1);
break 2;
} while (false);
$t590 = __ltu64($l10, $l1);
if ($t590) { break 4; }
F688::run(((($l2 + (__mul32($l1, 72))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF, $l15);
} while (false);
do {
$t591 = __ltu64($l3, $l31);
if ($t591) { break 1; }
F68::run(($l8 + 160) & 0xFFFFFFFF, $l19, $l3, $l31, 4, 1921811869);
$t592 = __loadI32($l8 + 160);
$l19 = $t592;
$t593 = __loadI64($l8 + 168);
$l31 = $t593;
} while (false);
__storeI32((($l19 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t594 = __ltu64($l5, $l33);
if ($t594) { break 1; }
F68::run(($l8 + 144) & 0xFFFFFFFF, $l17, $l5, $l33, 1, 1921811869);
$t595 = __loadI32($l8 + 144);
$l17 = $t595;
$t596 = __loadI64($l8 + 152);
$l33 = $t596;
} while (false);
$l3 = __add64($l3, 1);
__storeI328((($l17 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
$l5 = __add64($l5, 1);
$l10 = $l28;
continue 2;
} while (false);
break;
}
F44::run(960905934, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(960905934, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t597 = __loadI64($l0 + 200);
$l29 = $t597;
$t598 = __ltu64($l29, 2);
if ($t598) { break 1; }
$l1 = ($l8 + 3416) & 0xFFFFFFFF;
$l13 = 0;
$t599 = F721::run($l29, 4, 1989836307);
$l24 = $t599;
$l4 = 0;
$l15 = 0;
$l3 = 0;
$l5 = 0;
$l34 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$t600 = ($l29 === $l5);
if ($t600) { break 2; }
do {
$t601 = __ltu64($l5, $l34);
if ($t601) { break 1; }
F68::run(($l8 + 128) & 0xFFFFFFFF, $l13, $l5, $l34, 24, 1989836307);
$t602 = __loadI32($l8 + 128);
$l13 = $t602;
$t603 = __loadI64($l8 + 136);
$l34 = $t603;
} while (false);
$l1 = ($l13 + $l4) & 0xFFFFFFFF;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$t604 = __loadI32($l8 + 3416);
$l15 = $t604;
do {
$t605 = __ltu64($l5, $l3);
if ($t605) { break 1; }
F68::run(($l8 + 112) & 0xFFFFFFFF, $l15, $l5, $l3, 24, 1989836307);
__storeI64($l8 + 3416, 0);
$t606 = __loadI32($l8 + 112);
$l15 = $t606;
__storeI32($l8 + 3416, $l15);
$t607 = __loadI64($l8 + 120);
$l3 = $t607;
} while (false);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l1 = ($l15 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
__storeI64($l8 + 3432, $l3);
__storeI64($l8 + 3424, $l29);
$t608 = __loadI64($l0 + 64);
$l7 = $t608;
$l17 = ($l24 & 0xFFFFFFFF);
$l30 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t609 = ($l30 === $l7);
if ($t609) { break 2; }
$l16 = (int)(__ltu64($l30, $l7));
$t610 = ($l16 === 0);
if ($t610) { break 6; }
$l33 = __add64($l30, 1);
$t611 = __loadI32($l0 + 56);
$l2 = ($t611 + (__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t612 = __loadI64($l2 + 8);
$l28 = $t612;
$l3 = 0;
$l4 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t613 = ($l28 !== $l5);
if ($t613) { break 1; }
$l30 = $l33;
continue 3;
} while (false);
$t614 = ($l16 === 0);
if ($t614) { break 6; }
$t615 = __loadI64($l2 + 8);
$t616 = !__ltu64($l5, $t615);
if ($t616) { break 5; }
$t617 = __loadI32($l2);
$t618 = __loadI32((($t617 + $l4) & 0xFFFFFFFF));
$l1 = $t618;
$t619 = !__ltu64($l1, $l29);
if ($t619) { break 4; }
$l1 = ($l15 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t620 = __loadI32($l1);
$l11 = $t620;
do {
$t621 = __loadI64($l1 + 8);
$l10 = $t621;
$t622 = __loadI64($l1 + 16);
$l31 = $t622;
$t623 = __ltu64($l10, $l31);
if ($t623) { break 1; }
F68::run(($l8 + 96) & 0xFFFFFFFF, $l11, $l10, $l31, 8, 965956741);
$t624 = __loadI32($l8 + 96);
$l11 = $t624;
$t625 = __loadI64($l8 + 104);
$l31 = $t625;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l31);
__storeI32($l1, $l11);
} while (false);
__storeI64($l1 + 8, __add64($l10, 1));
__storeI64((($l11 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3 | $l30);
$l5 = __add64($l5, 1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l3 = __add64($l3, 4294967296);
continue 1;
}
break;
}
} while (false);
$t626 = F511::run($l0);
$l42 = $t626;
__storeI32($l17, $l42);
$l5 = __add64($l29, -1);
$l18 = ($l29 & 0xFFFFFFFF);
$l1 = ((__mul32($l18, 112)) + 4294967184) & 0xFFFFFFFF;
$t627 = __loadI32($l8 + 3416);
$l19 = $t627;
$l11 = ((((__mul32($l18, 24)) + $l19) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l4 = ((((($l18 << (2 & 31)) & 0xFFFFFFFF) + $l17) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t628 = __loadI64($l8 + 3424);
$l31 = $t628;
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
$t629 = __ltu64(1, (__add64($l5, 1)));
if ($t629) { break 1; }
$l1 = ($l17 + 4) & 0xFFFFFFFF;
$l4 = 112;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t630 = ($l29 === $l5);
if ($t630) { break 4; }
$t631 = __loadI64($l0 + 200);
$t632 = !__ltu64($l5, $t631);
if ($t632) { break 7; }
$t633 = __loadI32($l0 + 192);
$l2 = ($t633 + $l4) & 0xFFFFFFFF;
do {
do {
$t634 = __loadI32($l1);
$l11 = $t634;
$t635 = $l11;
if ($t635) { break 1; }
$t636 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l3 = $t636;
$t637 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$t638 = ((($l11) ? ((__shru64($l3, 56)) & 31) : $t637) !== 2);
if ($t638) { break 2; }
$t639 = __loadI32($l2);
$t640 = __loadI3216U((($l11) ? $l2 : $t639));
$t641 = ($t640 !== 17492);
if ($t641) { break 2; }
$t642 = __loadI32((($l2 + 96) & 0xFFFFFFFF));
$l11 = $t642;
$t643 = !__ltu64($l11, $l29);
if ($t643) { break 8; }
$t644 = __loadI32((($l17 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t645 = ($t644 === 0);
if ($t645) { break 2; }
$t646 = F511::run($l0);
$l11 = $t646;
__storeI32($l1, $l11);
} while (false);
$t647 = __loadI32((($l2 + 96) & 0xFFFFFFFF));
$l2 = $t647;
$t648 = ($l2 >= $l18);
if ($t648) { break 6; }
F688::run(($l13 + (__mul32($l2, 24))) & 0xFFFFFFFF, $l11);
} while (false);
$l5 = __add64($l5, 1);
$l4 = ($l4 + 112) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t649 = __loadI64($l0 + 200);
$t650 = !__ltu64($l5, $t649);
if ($t650) { break 9; }
$l15 = 0;
do {
do {
do {
$t651 = __loadI32($l0 + 192);
$l2 = ($t651 + $l1) & 0xFFFFFFFF;
$t652 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l3 = $t652;
$t653 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l3 < -6917529027641081856));
$t654 = ((($l16) ? ((__shru64($l3, 56)) & 31) : $t653) !== 2);
if ($t654) { break 1; }
$t655 = __loadI32($l2);
$l16 = ($l16) ? $l2 : $t655;
$t656 = __loadI3216U($l16);
$t657 = ($t656 === 18516);
if ($t657) { break 2; }
$t658 = __loadI3216U($l16);
$t659 = ($t658 !== 17492);
if ($t659) { break 1; }
$t660 = __loadI328U((($l2 + 108) & 0xFFFFFFFF));
$l15 = $t660 ^ 1;
} while (false);
$t661 = ($l5 === 1);
if ($t661) { break 1; }
$t662 = $l15 & 1;
if ($t662) { break 1; }
$t663 = !__ltu64($l5, $l31);
if ($t663) { break 10; }
$t664 = __loadI64($l11);
$t665 = ($t664 !== 0);
if ($t665) { break 1; }
$t666 = __loadI32($l4);
$t667 = ($t666 === 0);
if ($t667) { break 2; }
} while (false);
$t668 = F511::run($l0);
__storeI32($l4, $t668);
$t669 = ($l5 === 1);
if ($t669) { break 1; }
$t670 = __loadI64($l0 + 200);
$t671 = !__ltu64($l5, $t670);
if ($t671) { break 8; }
$t672 = __loadI32($l0 + 192);
$t673 = __loadI32((((($t672 + $l1) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF));
$l2 = $t673;
$t674 = !__ltu64($l2, $l29);
if ($t674) { break 7; }
__storeI32((($l17 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
} while (false);
$l11 = ($l11 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
$l5 = __add64($l5, -1);
continue 1;
}
} while (false);
do {
$t675 = __loadI328U($l0 + 497);
$t676 = ($t675 !== 1);
if ($t676) { break 1; }
F519::run($l0);
do {
do {
$t677 = __loadI6432U($l0 + 104);
$l5 = $t677;
$t678 = (((int)(($l5 === 0))) === 0);
if ($t678) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t679 = F721::run($l5, 8, 1989836307);
$l1 = ($t679 & 0xFFFFFFFF);
} while (false);
do {
$t680 = __loadI64($l0 + 312);
$t681 = ($t680 === 0);
if ($t681) { break 1; }
$t682 = __loadI6432U($l0 + 296);
F70::run($t682);
} while (false);
__storeI64($l0 + 312, $l5);
__storeI64($l0 + 304, $l5);
__storeI32($l0 + 300, 0);
__storeI32($l0 + 296, $l1);
} while (false);
$l18 = (($l8 + 2776) & 0xFFFFFFFF) | 4;
$t683 = __loadI328U($l0 + 184);
$l20 = (200 >> ($t683 & 31)) & 1;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$l30 = $l28;
$t684 = ($l30 === $l29);
if ($t684) { break 1; }
$l28 = __add64($l30, 1);
$l4 = ($l30 & 0xFFFFFFFF);
$l15 = ($l17 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t685 = __loadI32($l15);
$t686 = ($t685 === 0);
if ($t686) { continue 7; }
$t687 = __loadI64($l0 + 200);
$t688 = !__ltu64($l30, $t687);
if ($t688) { break 2; }
$t689 = __loadI32($l0 + 192);
$l1 = ($t689 + (__mul32($l4, 112))) & 0xFFFFFFFF;
$t690 = __loadI32($l1 + 96);
$l2 = $t690;
$t691 = !__ltu64($l2, $l29);
if ($t691) { break 3; }
__storeI64($l8 + 2536, 0);
__storeI64($l8 + 2544, 0);
__storeI64($l8 + 2552, 0);
__storeI64($l8 + 2560, 0);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 25);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 301494);
$t692 = __loadI32((($l17 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t692;
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3392) & 0xFFFFFFFF);
F89::run(($l8 + 2536) & 0xFFFFFFFF, $l1);
__storeI64($l8 + 3384, 0);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 305871);
__storeI64($l8 + 3376, 4);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
F1833::run(($l8 + 2536) & 0xFFFFFFFF, $l2);
do {
$t693 = __loadI64($l1 + 16);
$l5 = $t693;
$t694 = __loadI64($l1 + 8);
$l2 = (int)(($l5 < -6917529027641081856));
$t695 = ((($l2) ? ((__shru64($l5, 56)) & 31) : $t694) !== 4);
if ($t695) { break 1; }
$t696 = __loadI32($l1);
$t697 = __loadI32((($l2) ? $l1 : $t696));
$t698 = ($t697 !== 1702129486);
if ($t698) { break 1; }
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 11);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 301572);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l30);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 41);
} while (false);
do {
$t699 = __loadI64($l1 + 40);
$l5 = $t699;
$t700 = __loadI64($l1 + 32);
$t701 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t700) === 0);
if ($t701) { break 1; }
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 6);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 304405);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t702 = __loadI64($l1 + 64);
$l5 = $t702;
$t703 = __loadI64($l1 + 56);
$t704 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t703) === 0);
if ($t704) { break 1; }
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 7);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 305186);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t705 = __loadI64($l1 + 88);
$l5 = $t705;
$t706 = __loadI64($l1 + 80);
$l2 = (int)(($l5 < -6917529027641081856));
$l3 = ($l2) ? ((__shru64($l5, 56)) & 31) : $t706;
$t707 = ($l3 === 0);
if ($t707) { break 1; }
__storeI64($l8 + 2784, $l3);
__storeI32($l8 + 2780, 0);
$l11 = (int)(($l5 === 0));
$l5 = ($l11) ? 0 : -5764607523034234880;
__storeI64($l8 + 2792, $l5);
$t708 = __loadI32($l1 + 72);
__storeI32($l8 + 2776, ($l2) ? (($l1 + 72) & 0xFFFFFFFF) : $t708);
$t709 = $l11;
if ($t709) { break 7; }
F179::run(($l8 + 2776) & 0xFFFFFFFF);
$t710 = __loadI64($l8 + 2792);
$l5 = $t710;
break 7;
} while (false);
$t711 = ($l20 === 0);
if ($t711) { break 5; }
$t712 = __loadI64($l1 + 16);
$l5 = $t712;
$t713 = __loadI64($l1 + 8);
$l2 = (int)(($l5 < -6917529027641081856));
$t714 = ((($l2) ? ((__shru64($l5, 56)) & 31) : $t713) !== 2);
if ($t714) { break 5; }
$t715 = __loadI32($l1);
$t716 = __loadI3216U((($l2) ? $l1 : $t715));
$t717 = ($t716 !== 18516);
if ($t717) { break 5; }
$l5 = 0;
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 6);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 267360);
break 6;
} while (false);
$t718 = __loadI32($l8 + 3416);
$t719 = __loadI64($l8 + 3424);
$t720 = __loadI64($l8 + 3432);
F1886::run($t718, $t719, $t720);
F1887::run($l13, $l29, $l34);
__storeI64($l8 + 2800, 0);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 0);
__storeI64($l8 + 2776, 0);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 29);
__storeI32($l8 + 2708, 0);
__storeI32($l8 + 2704, 273248);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2704) & 0xFFFFFFFF);
$t721 = __loadI32((($l17 + 4) & 0xFFFFFFFF));
F1833::run(($l8 + 2776) & 0xFFFFFFFF, $t721);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 24);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 273002);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
$t722 = __loadI64($l0 + 64);
$l10 = $t722;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t723 = ($l3 === $l10);
if ($t723) { break 2; }
$t724 = __loadI32($l0 + 56);
$l1 = $t724;
F88::run(($l8 + 2776) & 0xFFFFFFFF, 32);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l3);
do {
$l2 = ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t725 = __loadI328U($l2 + 32);
$t726 = $t725;
if ($t726) { break 1; }
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 2);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 273335);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
} while (false);
$l3 = __add64($l3, 1);
$t727 = __loadI64($l2 + 8);
$l5 = $t727;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t728 = ($l5 === 0);
if ($t728) { break 2; }
F88::run(($l8 + 2776) & 0xFFFFFFFF, 32);
$t729 = __loadI32($l2);
$t730 = __loadI32((($t729 + $l1) & 0xFFFFFFFF));
$l4 = $t730;
$t731 = !__ltu64($l4, $l29);
if ($t731) { break 7; }
$t732 = __loadI32((($l17 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1833::run(($l8 + 2776) & 0xFFFFFFFF, $t732);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t733 = __loadI328U($l2 + 32);
$t734 = $t733;
if ($t734) { continue 1; }
F88::run(($l8 + 2776) & 0xFFFFFFFF, 93);
continue 1;
}
} while (false);
F70::run($l24 & 4294967295);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 25);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 303967);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l10);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 3);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 278521);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
$t735 = __loadI64($l8 + 2800);
$l3 = $t735;
$t736 = __loadI64($l8 + 2784);
$l5 = $t736;
$t737 = __loadI32($l8 + 2776);
$l1 = $t737;
$t738 = __loadI64($l8 + 2792);
__storeI64($l8 + 3240, $t738);
__storeI32($l8 + 3224, $l1);
__storeI64($l8 + 3232, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
F526::run($l0, $l42, ($l8 + 3224) & 0xFFFFFFFF);
$t739 = __loadI328U($l0 + 497);
$t740 = ($t739 !== 1);
if ($t740) { break 18; }
F1834::run($l0);
break 18;
} while (false);
F41::run(994918153, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 435);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI32($l18 + 16, 0);
__storeI32($l8 + 2776, 309776);
} while (false);
$t741 = __loadI64($l8 + 2784);
$l3 = $t741;
do {
do {
$t742 = __loadI32($l1 + 100);
$l2 = $t742;
$t743 = ($l2 > 1);
if ($t743) { break 1; }
$t744 = __loadI32($l1 + 104);
$t745 = ($t744 > 1);
if ($t745) { break 1; }
$t746 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l3) !== 0);
if ($t746) { break 1; }
$t747 = ($l5 < 1);
if ($t747) { break 2; }
F61::run(($l8 + 2776) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 16);
__storeI32($l8 + 2708, 0);
__storeI32($l8 + 2704, 271149);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2704) & 0xFFFFFFFF);
do {
$t748 = ($l2 < 2);
if ($t748) { break 1; }
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 10);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 304958);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l2);
} while (false);
do {
$t749 = __loadI32($l1 + 104);
$l1 = $t749;
$t750 = ($l1 < 2);
if ($t750) { break 1; }
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 10);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 304969);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l1);
} while (false);
do {
do {
do {
$t751 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l3) === 0);
if ($t751) { break 1; }
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 9);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 301484);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$t752 = ($l5 >= 1);
if ($t752) { break 2; }
break 3;
} while (false);
$t753 = ($l5 < 1);
if ($t753) { break 2; }
} while (false);
F61::run(($l8 + 2776) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 3);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 278521);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 5);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 273272);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
do {
$t754 = !__ltu64($l30, $l31);
if ($t754) { break 1; }
$l16 = __mul32($l4, 24);
$l2 = ($l19 + $l16) & 0xFFFFFFFF;
$t755 = __loadI64($l2 + 8);
$l3 = $t755;
$l5 = 0;
$l1 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t756 = ($l3 === $l5);
if ($t756) { break 1; }
$t757 = __loadI64($l2 + 8);
$t758 = !__ltu64($l5, $t757);
if ($t758) { break 2; }
$t759 = __loadI64($l0 + 64);
$t760 = __loadI32($l2);
$l11 = ($t760 + $l1) & 0xFFFFFFFF;
$t761 = __loadI32((($l11 + 4294967292) & 0xFFFFFFFF));
$l4 = $t761;
$t762 = !__ltu64($l4, $t759);
if ($t762) { break 3; }
$t763 = __loadI32($l0 + 56);
$l4 = ($t763 + (__mul32($l4, 40))) & 0xFFFFFFFF;
$t764 = __loadI328U($l4 + 32);
$t765 = $t764;
if ($t765) { break 4; }
$t766 = __loadI6432U($l11);
$l10 = $t766;
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 21);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 306178);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l10);
$t767 = __loadI32($l4 + 28);
$l11 = $t767;
$t768 = ($l11 === 0);
if ($t768) { break 8; }
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 6);
__storeI32($l8 + 2708, 0);
__storeI32($l8 + 2704, 304980);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2704) & 0xFFFFFFFF);
break 7;
} while (false);
$t769 = !__ltu64($l30, $l29);
if ($t769) { break 4; }
$l4 = ($l13 + $l16) & 0xFFFFFFFF;
$t770 = __loadI64($l4 + 8);
$l3 = $t770;
$l5 = 0;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t771 = ($l3 === $l5);
if ($t771) { break 2; }
F88::run(($l8 + 2536) & 0xFFFFFFFF, 32);
$t772 = __loadI64($l4 + 8);
$t773 = !__ltu64($l5, $t772);
if ($t773) { break 7; }
$t774 = __loadI32($l4);
$t775 = __loadI32((($t774 + $l1) & 0xFFFFFFFF));
F1833::run(($l8 + 2536) & 0xFFFFFFFF, $t775);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 5);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 278347);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
$t776 = __loadI32($l15);
$l4 = $t776;
$t777 = __loadI64($l8 + 2560);
$l3 = $t777;
$t778 = __loadI64($l8 + 2544);
$l5 = $t778;
$t779 = __loadI32($l8 + 2536);
$l1 = $t779;
$t780 = __loadI64($l8 + 2552);
__storeI64($l8 + 2792, $t780);
__storeI32($l8 + 2776, $l1);
__storeI64($l8 + 2784, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
F526::run($l0, $l4, ($l8 + 2776) & 0xFFFFFFFF);
$t781 = __loadI64($l0 + 88);
$t782 = __ltu64($t781, 128);
if ($t782) { continue 10; }
F1834::run($l0);
continue 10;
} while (false);
F41::run(994918153, 331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 21);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 305020);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$t783 = __loadI32($l4 + 28);
$l11 = $t783;
break 3;
} while (false);
F41::run(994918153, 347);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 357);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1833::run(($l8 + 2536) & 0xFFFFFFFF, $l11);
} while (false);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 5);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 305194);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
$t784 = __loadI32($l4 + 24);
F1833::run(($l8 + 2536) & 0xFFFFFFFF, $t784);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 3);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 278521);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
continue 1;
}
} while (false);
break;
}
F41::run(994918153, 326);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(994918153, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t785 = __loadI64($l0 + 176);
$l5 = $t785;
$t786 = __loadI64($l0 + 168);
$t787 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t786) === 0);
if ($t787) { break 1; }
$t788 = __loadI64($l0 + 176);
$l5 = $t788;
__storeI64($l8 + 488, $l5);
$t789 = __loadI64($l0 + 168);
__storeI64($l8 + 480, $t789);
$t790 = __loadI64($l0 + 160);
__storeI64($l8 + 472, $t790);
do {
$t791 = ($l5 > 0);
if ($t791) { break 1; }
$t792 = ($l5 !== -5764607523034234880);
if ($t792) { break 3; }
} while (false);
F179::run(($l8 + 472) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t793 = __loadI64($l0 + 232);
$l5 = $t793;
$t794 = __loadI64($l0 + 224);
$t795 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t794) === 0);
if ($t795) { break 1; }
$t796 = __loadI64($l0 + 232);
$l5 = $t796;
__storeI64($l8 + 488, $l5);
$t797 = __loadI64($l0 + 224);
__storeI64($l8 + 480, $t797);
$t798 = __loadI64($l0 + 216);
__storeI64($l8 + 472, $t798);
do {
$t799 = ($l5 > 0);
if ($t799) { break 1; }
$t800 = ($l5 !== -5764607523034234880);
if ($t800) { break 3; }
} while (false);
F179::run(($l8 + 472) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l8 + 476, 0);
__storeI32($l8 + 472, 309776);
__storeI64($l8 + 484, 0);
__storeI32($l8 + 492, 0);
} while (false);
$t801 = __loadI64($l8 + 488);
__storeI64($l8 + 560, $t801);
$t802 = __loadI64($l8 + 480);
__storeI64($l8 + 552, $t802);
$t803 = __loadI64($l8 + 472);
__storeI64($l8 + 544, $t803);
$t804 = __loadI32($l0 + 472);
$l4 = $t804;
$t805 = __loadI6432U($l0 + 476);
$l5 = $t805;
__storeI64($l8 + 2536, 0);
__storeI64($l8 + 2544, 0);
__storeI64($l8 + 2552, 0);
__storeI64($l8 + 2560, 0);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 25);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 304596);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l5);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 4);
__storeI32($l8 + 2708, 0);
__storeI32($l8 + 2704, 273414);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2704) & 0xFFFFFFFF);
do {
$t806 = (($l12 & 255) !== 1);
if ($t806) { break 1; }
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 11);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 304575);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2848) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, __shru64($l12, 32));
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 4);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 273414);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
} while (false);
do {
$t807 = ($l27 === 0);
if ($t807) { break 1; }
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 11);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 305811);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l27);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 4);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 273414);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
} while (false);
do {
$t808 = ($l26 === 0);
if ($t808) { break 1; }
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 183);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 305397);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3416) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l26);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 8);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 272697);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3392) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l32 === 0));
do {
$t809 = (($l36 & 255) !== 1);
if ($t809) { break 1; }
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 8);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 304587);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l37);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 4);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 273414);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3344) & 0xFFFFFFFF);
} while (false);
do {
$t810 = $l1;
if ($t810) { break 1; }
$l1 = ($l1) ? 437376 : $l40;
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 6);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 273284);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3320) & 0xFFFFFFFF);
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t811 = ($l32 === $l5);
if ($t811) { break 2; }
do {
$t812 = ($l5 === 0);
if ($t812) { break 1; }
F88::run(($l8 + 2536) & 0xFFFFFFFF, 32);
} while (false);
$t813 = __loadI6432U($l1);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $t813);
__storeI64($l8 + 3312, 0);
__storeI64($l8 + 3304, 4);
__storeI32($l8 + 3300, 0);
__storeI32($l8 + 3296, 273414);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 93);
} while (false);
do {
do {
do {
$t814 = ($l42 === 0);
if ($t814) { break 1; }
__storeI64($l8 + 3288, 0);
__storeI64($l8 + 3280, 46);
__storeI32($l8 + 3276, 0);
__storeI32($l8 + 3272, 304079);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3272) & 0xFFFFFFFF);
F1833::run(($l8 + 2536) & 0xFFFFFFFF, $l42);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 47);
__storeI32($l8 + 3252, 0);
__storeI32($l8 + 3248, 278261);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3248) & 0xFFFFFFFF);
$t815 = __loadI64($l8 + 560);
$l5 = $t815;
$t816 = __loadI64($l8 + 552);
$t817 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t816) === 0);
if ($t817) { break 3; }
$l1 = ($l8 + 3224) & 0xFFFFFFFF;
break 2;
} while (false);
$t818 = __loadI64($l8 + 560);
$l5 = $t818;
$t819 = __loadI64($l8 + 552);
$t820 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t819) === 0);
if ($t820) { break 2; }
$l1 = ($l8 + 3272) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 7);
__storeI32($l1 + 4, 0);
__storeI32($l1, 305186);
F89::run(($l8 + 2536) & 0xFFFFFFFF, $l1);
F1364::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3216, 0);
__storeI64($l8 + 3208, 3);
__storeI32($l8 + 3204, 0);
__storeI32($l8 + 3200, 278521);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 3200) & 0xFFFFFFFF);
$t821 = __loadI64($l8 + 2552);
__storeI64($l8 + 3160, $t821);
$t822 = __loadI32($l8 + 2536);
$l1 = $t822;
__storeI32($l8 + 3144, $l1);
$t823 = __loadI64($l8 + 2560);
$l3 = $t823;
$t824 = __loadI64($l8 + 2544);
$l5 = $t824;
__storeI64($l8 + 3152, ($l1) ? ((__ltu64($l3, $l5)) ? $l3 : $l5) : $l5);
do {
$t825 = __loadI64($l8 + 560);
$t826 = ($t825 < 1);
if ($t826) { break 1; }
F61::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
do {
$t827 = $l41;
if ($t827) { break 1; }
F70::run($l40);
} while (false);
F526::run($l0, $l4, ($l8 + 3144) & 0xFFFFFFFF);
F519::run($l0);
do {
do {
$t828 = ((int)((($l9 & 255) === 0))) & $l25;
if ($t828) { break 1; }
$t829 = __loadI32($l0 + 344);
$l1 = $t829;
$t830 = __loadI6432U($l0 + 104);
$l3 = $t830;
$t831 = __loadI64($l0 + 376);
$l10 = $t831;
$t832 = __loadI64($l0 + 352);
$l5 = $t832;
F520::run(($l8 + 2536) & 0xFFFFFFFF, __add64(($l5 << (3 & 63)), 256));
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 15);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 262873);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 640) & 0xFFFFFFFF);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 124);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 664) & 0xFFFFFFFF);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 124);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 688) & 0xFFFFFFFF);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 124);
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l8 + 616) & 0xFFFFFFFF);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 124);
$t833 = __loadI648U($l0 + 184);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $t833);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 124);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l10);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 124);
F93::run(($l8 + 2536) & 0xFFFFFFFF, $l3);
$l1 = (($l5 === 0)) ? 437376 : $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t834 = ($l5 === 0);
if ($t834) { break 2; }
$t835 = __loadI64($l1);
F1888::run(($l8 + 2536) & 0xFFFFFFFF, $t835);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t836 = __loadI64($l0 + 120);
$l5 = $t836;
$l1 = 80;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t837 = ($l5 === 0);
if ($t837) { break 2; }
$t838 = __loadI32($l0 + 112);
$l4 = ($t838 + $l1) & 0xFFFFFFFF;
F89::run(($l8 + 2536) & 0xFFFFFFFF, ($l4 + 4294967216) & 0xFFFFFFFF);
$t839 = __loadI64($l4);
F1888::run(($l8 + 2536) & 0xFFFFFFFF, $t839);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F120::run(($l8 + 80) & 0xFFFFFFFF, ($l8 + 2536) & 0xFFFFFFFF);
$t840 = __loadI32($l8 + 80);
$t841 = __loadI64($l8 + 88);
F1593::run(($l8 + 64) & 0xFFFFFFFF, $t840, $t841);
$t842 = __loadI64($l8 + 64);
$l5 = $t842;
$t843 = __loadI64($l8 + 72);
$l3 = $t843;
F118::run(($l8 + 2536) & 0xFFFFFFFF);
__storeI64($l8 + 536, $l3);
__storeI64($l8 + 528, $l5);
do {
$t844 = ($l14 < 1);
if ($t844) { break 1; }
F61::run(($l8 + 616) & 0xFFFFFFFF);
} while (false);
F517::run(($l8 + 640) & 0xFFFFFFFF);
F520::run(($l8 + 496) & 0xFFFFFFFF, 32);
F1594::run(($l8 + 496) & 0xFFFFFFFF, ($l8 + 528) & 0xFFFFFFFF);
F567::run(($l8 + 40) & 0xFFFFFFFF, ($l8 + 496) & 0xFFFFFFFF);
$t845 = __loadI64($l8 + 56);
$l5 = $t845;
$t846 = __loadI64($l8 + 48);
$l3 = $t846;
$t847 = __loadI32($l8 + 40);
$l1 = $t847;
do {
$t848 = __loadI64($l0 + 288);
$t849 = ($t848 < 1);
if ($t849) { break 1; }
F61::run(($l0 + 272) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 288, $l5);
__storeI64($l0 + 280, $l3);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l1);
break 2;
} while (false);
do {
$t850 = ($l14 < 1);
if ($t850) { break 1; }
F61::run(($l8 + 616) & 0xFFFFFFFF);
} while (false);
F517::run(($l8 + 640) & 0xFFFFFFFF);
} while (false);
do {
do {
$t851 = __loadI64($l0 + 304);
$t852 = ($t851 === 0);
if ($t852) { break 1; }
$t853 = F511::run($l0);
$l11 = $t853;
do {
$t854 = __loadI64($l0 + 464);
$l5 = $t854;
$t855 = __loadI64($l0 + 264);
$l29 = __add64($l5, $t855);
$t856 = __ltu64($l29, $l5);
if ($t856) { break 1; }
$l2 = ($l0 + 344) & 0xFFFFFFFF;
$l5 = $l11;
F528::run($l2, $l5);
do {
$t857 = __loadI64($l0 + 352);
$l3 = $t857;
$t858 = !__ltu64($l5, $l3);
if ($t858) { break 1; }
$t859 = __loadI32($l0 + 344);
$l1 = $t859;
do {
$t860 = __loadI64($l0 + 360);
$t861 = ($t860 !== 0);
if ($t861) { break 1; }
__storeI64($l8 + 2704, 0);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, $l3);
__storeI32($l8 + 2704, $l1);
F529::run(($l8 + 2704) & 0xFFFFFFFF, $l3, $l3, 2601612005);
$t862 = __loadI32($l8 + 2704);
$l1 = $t862;
__storeI32($l2, $l1);
$t863 = __loadI64($l8 + 2712);
__storeI64($l2 + 8, $t863);
$t864 = __loadI64($l8 + 2720);
__storeI64($l2 + 16, $t864);
} while (false);
__storeI64((($l1 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l29);
$t865 = __loadI6432U($l0 + 104);
$l10 = $t865;
F520::run(($l8 + 2536) & 0xFFFFFFFF, __mul64($l10, 11));
F88::run(($l8 + 2536) & 0xFFFFFFFF, 0);
F91::run(($l8 + 2536) & 0xFFFFFFFF, 0);
F658::run(($l8 + 2536) & 0xFFFFFFFF, 65535);
$l3 = (__ltu64(1, $l10)) ? $l10 : 1;
$l1 = 8;
$l5 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t866 = ($l3 === $l5);
if ($t866) { break 1; }
$t867 = __loadI64($l0 + 304);
$t868 = !__ltu64($l5, $t867);
if ($t868) { break 2; }
$t869 = __loadI32($l0 + 296);
$l4 = ($t869 + $l1) & 0xFFFFFFFF;
$t870 = __loadI32($l4);
$t871 = ($t870 === 0);
if ($t871) { break 2; }
F88::run(($l8 + 2536) & 0xFFFFFFFF, 2);
$t872 = __loadI6432U($l4);
F1888::run(($l8 + 2536) & 0xFFFFFFFF, $t872);
$t873 = __loadI3216U((($l4 + 4) & 0xFFFFFFFF));
$l4 = $t873;
break 3;
} while (false);
__storeI64($l8 + 2800, 0);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 0);
__storeI64($l8 + 2776, 0);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 29);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 305200);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 2896) & 0xFFFFFFFF);
F93::run(($l8 + 2776) & 0xFFFFFFFF, $l10);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 7);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 304126);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3464) & 0xFFFFFFFF);
$t874 = __loadI32($l0 + 472);
F1833::run(($l8 + 2776) & 0xFFFFFFFF, $t874);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 7);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 304926);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3440) & 0xFFFFFFFF);
$t875 = __loadI32($l0 + 480);
F1833::run(($l8 + 2776) & 0xFFFFFFFF, $t875);
do {
$t876 = __loadI64($l0 + 288);
$l5 = $t876;
$t877 = __loadI64($l0 + 280);
$t878 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t877) === 0);
if ($t878) { break 1; }
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 7);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 278758);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3416) & 0xFFFFFFFF);
$l1 = ($l0 + 272) & 0xFFFFFFFF;
F89::run(($l8 + 2776) & 0xFFFFFFFF, $l1);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 3);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 278857);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3392) & 0xFFFFFFFF);
F89::run(($l8 + 2776) & 0xFFFFFFFF, $l1);
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 2);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 272703);
F89::run(($l8 + 2776) & 0xFFFFFFFF, ($l8 + 3368) & 0xFFFFFFFF);
} while (false);
F120::run(($l8 + 24) & 0xFFFFFFFF, ($l8 + 2776) & 0xFFFFFFFF);
$t879 = __loadI64($l8 + 32);
$l5 = $t879;
$t880 = __loadI32($l8 + 24);
$l1 = $t880;
F120::run(($l8 + 8) & 0xFFFFFFFF, ($l8 + 2536) & 0xFFFFFFFF);
$t881 = __loadI32($l8 + 8);
$t882 = __loadI64($l8 + 16);
F1053::run(($l8 + 2848) & 0xFFFFFFFF, $l1, $l5, $t881, $t882, 1, $l0);
F118::run(($l8 + 2776) & 0xFFFFFFFF);
F118::run(($l8 + 2536) & 0xFFFFFFFF);
F526::run($l0, $l11, ($l8 + 2848) & 0xFFFFFFFF);
F519::run($l0);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 10);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 306901);
$l1 = ($l0 + 240) & 0xFFFFFFFF;
F89::run($l1, ($l8 + 3344) & 0xFFFFFFFF);
F93::run($l1, $l29);
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 7);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 307365);
F89::run($l1, ($l8 + 3320) & 0xFFFFFFFF);
break 8;
} while (false);
F88::run(($l8 + 2536) & 0xFFFFFFFF, 1);
$t883 = __loadI64($l0 + 352);
$t884 = !__ltu64($l5, $t883);
if ($t884) { break 3; }
$t885 = __loadI32($l2);
$t886 = __loadI64((($t885 + $l1) & 0xFFFFFFFF));
F1888::run(($l8 + 2536) & 0xFFFFFFFF, $t886);
$l4 = 0;
} while (false);
F725::run(($l8 + 2536) & 0xFFFFFFFF, $l4);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1300806002, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1300806002, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1300806002, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t887 = __loadI6432U($l0 + 104);
$l30 = $t887;
$l3 = __add64($l30, -1);
$t888 = __ltu64($l30, $l3);
if ($t888) { break 1; }
$t889 = __loadI6432U($l0 + 480);
$l28 = $t889;
$t890 = __loadI6432U($l0 + 472);
$l31 = $t890;
$t891 = __loadI64($l0 + 464);
$l5 = $t891;
$l2 = ($l0 + 344) & 0xFFFFFFFF;
F528::run($l2, $l3);
$t892 = __loadI64($l0 + 264);
$l7 = __add64($l5, $t892);
$t893 = __ltu64($l7, $l5);
if ($t893) { break 2; }
$l15 = ($l0 + 272) & 0xFFFFFFFF;
__storeI64($l8 + 2552, 0);
__storeI64($l8 + 2544, 7);
__storeI32($l8 + 2540, 0);
__storeI32($l8 + 2536, 306662);
$l4 = ($l0 + 240) & 0xFFFFFFFF;
F89::run($l4, ($l8 + 2536) & 0xFFFFFFFF);
F93::run($l4, $l30);
F88::run($l4, 10);
__storeI64($l8 + 2792, 0);
__storeI64($l8 + 2784, 20);
__storeI32($l8 + 2780, 0);
__storeI32($l8 + 2776, 309747);
F89::run($l4, ($l8 + 2776) & 0xFFFFFFFF);
$l11 = ($l8 + 2857) & 0xFFFFFFFF;
$l29 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t894 = ($l29 === $l30);
if ($t894) { break 2; }
$t895 = __loadI64($l0 + 352);
$t896 = !__ltu64($l29, $t895);
if ($t896) { break 5; }
$t897 = __loadI32($l2);
$t898 = __loadI64((($t897 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t898;
__storeI3216($l8 + 2856, 12336);
__storeI64($l8 + 2848, 3472328296227680304);
$l5 = -10;
$l1 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t899 = ($l5 === 0);
if ($t899) { break 2; }
$l10 = __divu64($l3, 10);
__storeI328($l1, (((__add64((__mul64($l10, 246)), $l3)) & 0xFFFFFFFF)) | 48);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = $l10;
continue 1;
}
} while (false);
F90::run($l4, ($l8 + 2848) & 0xFFFFFFFF, 10);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 2712, 10);
__storeI32($l8 + 2708, 0);
__storeI32($l8 + 2704, 309736);
F89::run($l4, ($l8 + 2704) & 0xFFFFFFFF);
$l29 = __add64($l29, 1);
continue 1;
}
} while (false);
__storeI64($l8 + 2864, 0);
__storeI64($l8 + 2856, 17);
__storeI32($l8 + 2852, 0);
__storeI32($l8 + 2848, 305249);
F89::run($l4, ($l8 + 2848) & 0xFFFFFFFF);
F93::run($l4, $l30);
__storeI64($l8 + 2912, 0);
__storeI64($l8 + 2904, 7);
__storeI32($l8 + 2900, 0);
__storeI32($l8 + 2896, 304126);
F89::run($l4, ($l8 + 2896) & 0xFFFFFFFF);
F93::run($l4, $l31);
__storeI64($l8 + 3480, 0);
__storeI64($l8 + 3472, 11);
__storeI32($l8 + 3468, 0);
__storeI32($l8 + 3464, 304922);
F89::run($l4, ($l8 + 3464) & 0xFFFFFFFF);
F93::run($l4, $l28);
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3448, 4);
__storeI32($l8 + 3444, 0);
__storeI32($l8 + 3440, 273414);
F89::run($l4, ($l8 + 3440) & 0xFFFFFFFF);
do {
$t900 = __loadI64($l0 + 288);
$l5 = $t900;
$t901 = __loadI64($l0 + 280);
$t902 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t901) === 0);
if ($t902) { break 1; }
__storeI64($l8 + 3432, 0);
__storeI64($l8 + 3424, 7);
__storeI32($l8 + 3420, 0);
__storeI32($l8 + 3416, 278758);
F89::run($l4, ($l8 + 3416) & 0xFFFFFFFF);
F89::run($l4, $l15);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3400, 3);
__storeI32($l8 + 3396, 0);
__storeI32($l8 + 3392, 278857);
F89::run($l4, ($l8 + 3392) & 0xFFFFFFFF);
F89::run($l4, $l15);
__storeI64($l8 + 3384, 0);
__storeI64($l8 + 3376, 2);
__storeI32($l8 + 3372, 0);
__storeI32($l8 + 3368, 272703);
F89::run($l4, ($l8 + 3368) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 3360, 0);
__storeI64($l8 + 3352, 14);
__storeI32($l8 + 3348, 0);
__storeI32($l8 + 3344, 306897);
F89::run($l4, ($l8 + 3344) & 0xFFFFFFFF);
F93::run($l4, $l7);
__storeI64($l8 + 3336, 0);
__storeI64($l8 + 3328, 7);
__storeI32($l8 + 3324, 0);
__storeI32($l8 + 3320, 307365);
F89::run($l4, ($l8 + 3320) & 0xFFFFFFFF);
break 4;
} while (false);
F38::run(836587223, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(836587223, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(836587223, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l8 + 3488) & 0xFFFFFFFF;
}
}
