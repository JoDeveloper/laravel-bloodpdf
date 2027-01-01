<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2262 {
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
if (($addr = $l0 + 866) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
F2260::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l2, $l3, $l4, $l7, $l8);
F2512::run(($l9 + 632) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 488) & 0xFFFFFFFF, $l1, 144);
F368::run(($l9 + 488) & 0xFFFFFFFF);
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l0 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t3;
F65::run(($l9 + 232) & 0xFFFFFFFF, ($l0 + 512) & 0xFFFFFFFF);
if (($addr = $l9 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
__storeI64($l9 + 960, $l8);
if (($addr = $l9 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
__storeI64($l9 + 952, $l11);
if (($addr = $l9 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 948, $t6);
if (($addr = $l9 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
__storeI32($l9 + 944, $l4);
$l1 = (int)((((($l10 + 4294967295) & 0xFFFFFFFF) & 255) < 3));
$l7 = (int)(($l3 === 0));
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t8 = __ltu64(18, (($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11));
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
F98::run(($l9 + 728) & 0xFFFFFFFF, 1087401, 2);
$l4 = 0;
$l8 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l8 === 0);
if ($t51) { break 2; }
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = __loadI328U(((((($t53 < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t52) + $l4) & 0xFFFFFFFF));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t54);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = __loadI328U(((((($t56 < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t55) + $l4) & 0xFFFFFFFF));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t57);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F99::run(($l9 + 752) & 0xFFFFFFFF, 45);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = __loadI328U(((($t59 < -6917529027641081856)) ? $l15 : (($t58 + 5) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t60);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = __loadI328U(((($t62 < -6917529027641081856)) ? $l16 : (($t61 + 6) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t63);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = __loadI328U(((($t65 < -6917529027641081856)) ? $l15 : (($t64 + 5) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t66);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = __loadI328U(((($t68 < -6917529027641081856)) ? $l16 : (($t67 + 6) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t69);
F99::run(($l9 + 752) & 0xFFFFFFFF, 45);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = __loadI328U(((($t71 < -6917529027641081856)) ? $l17 : (($t70 + 8) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t72);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = __loadI328U(((($t74 < -6917529027641081856)) ? $l12 : (($t73 + 9) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t75);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t78 = __loadI328U(((($t77 < -6917529027641081856)) ? $l17 : (($t76 + 8) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t78);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = __loadI328U(((($t80 < -6917529027641081856)) ? $l12 : (($t79 + 9) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t81);
F99::run(($l9 + 752) & 0xFFFFFFFF, 84);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = __loadI328U(((($t83 < -6917529027641081856)) ? $l18 : (($t82 + 11) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t84);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = __loadI328U(((($t86 < -6917529027641081856)) ? $l19 : (($t85 + 12) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t87);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = __loadI328U(((($t89 < -6917529027641081856)) ? $l18 : (($t88 + 11) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t90);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t93 = __loadI328U(((($t92 < -6917529027641081856)) ? $l19 : (($t91 + 12) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t93);
F99::run(($l9 + 752) & 0xFFFFFFFF, 58);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = __loadI328U(((($t95 < -6917529027641081856)) ? $l20 : (($t94 + 14) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t96);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = __loadI328U(((($t98 < -6917529027641081856)) ? $l21 : (($t97 + 15) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t99);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = __loadI328U(((($t101 < -6917529027641081856)) ? $l20 : (($t100 + 14) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t102);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = __loadI328U(((($t104 < -6917529027641081856)) ? $l21 : (($t103 + 15) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t105);
F99::run(($l9 + 752) & 0xFFFFFFFF, 58);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = __loadI328U(((($t107 < -6917529027641081856)) ? $l2 : (($t106 + 17) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t108);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = __loadI328U(((($t110 < -6917529027641081856)) ? $l23 : (($t109 + 18) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t111);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = __loadI328U(((($t113 < -6917529027641081856)) ? $l2 : (($t112 + 17) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t114);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = __loadI328U(((($t116 < -6917529027641081856)) ? $l23 : (($t115 + 18) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t117);
do {
do {
do {
do {
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t118;
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l8 < -6917529027641081856));
$t120 = __ltu64(24, (($l4) ? (((($l8 >> 56) & 255)) & 31) : $t119));
if ($t120) { break 1; }
$t121 = ($l8 >= 1);
if ($t121) { break 2; }
break 3;
} while (false);
do {
do {
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t137 = __loadI328U(((($t136 < -6917529027641081856)) ? $l16 : (($t135 + 20) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t137);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = __loadI328U(((($t139 < -6917529027641081856)) ? $l17 : (($t138 + 21) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t140);
F99::run(($l9 + 752) & 0xFFFFFFFF, 58);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = __loadI328U(((($t142 < -6917529027641081856)) ? $l12 : (($t141 + 23) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t143);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = __loadI328U(((($t145 < -6917529027641081856)) ? $l18 : (($t144 + 24) & 0xFFFFFFFF)));
F99::run(($l9 + 752) & 0xFFFFFFFF, $t146);
F99::run(($l9 + 728) & 0xFFFFFFFF, $l15);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = __loadI328U(((($t148 < -6917529027641081856)) ? $l16 : (($t147 + 20) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t149);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = __loadI328U(((($t151 < -6917529027641081856)) ? $l17 : (($t150 + 21) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t152);
$l4 = 39;
F99::run(($l9 + 728) & 0xFFFFFFFF, 39);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = __loadI328U(((($t154 < -6917529027641081856)) ? $l12 : (($t153 + 23) & 0xFFFFFFFF)));
F99::run(($l9 + 728) & 0xFFFFFFFF, $t155);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
F264::run(($l9 + 208) & 0xFFFFFFFF, ($l9 + 752) & 0xFFFFFFFF);
if (($addr = $l9 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t166;
if (($addr = $l9 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t167;
if (($addr = $l9 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t168;
F264::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 728) & 0xFFFFFFFF);
if (($addr = $l9 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t169;
if (($addr = $l9 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t170;
if (($addr = $l9 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
$l15 = 1298688;
break 2;
} while (false);
if (($addr = $l0 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t175;
$l15 = (($l25 === 0)) ? 1298688 : $t174;
} while (false);
if (($addr = $l0 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t176;
__fill($__bloodpdfEngineM, ($l9 + 944) & 0xFFFFFFFF, 0, 56);
do {
do {
if (($addr = $l9 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t177;
if (($addr = $l9 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l8 < -6917529027641081856));
$l3 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t178;
$t179 = ($l3 === 0);
if ($t179) { break 1; }
__storeI64($l9 + 1424, $l3);
__storeI32($l9 + 1420, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1432, ($l4) ? 0 : -5764607523034234880);
if (($addr = $l9 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1416, ($l7) ? (($l9 + 584) & 0xFFFFFFFF) : $t180);
$t181 = $l4;
if ($t181) { break 2; }
F73::run(($l9 + 1416) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1432, 0);
__storeI64($l9 + 1424, 14);
__storeI32($l9 + 1420, 0);
__storeI32($l9 + 1416, 1088464);
} while (false);
if (($addr = $l9 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t182;
do {
do {
if (($addr = $l9 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t183;
if (($addr = $l9 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t184;
$t185 = ($l11 === 0);
if ($t185) { break 1; }
__storeI64($l9 + 1400, $l11);
__storeI32($l9 + 1396, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1408, ($l4) ? 0 : -5764607523034234880);
if (($addr = $l9 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1392, ($l7) ? (($l9 + 608) & 0xFFFFFFFF) : $t186);
$t187 = $l4;
if ($t187) { break 2; }
F73::run(($l9 + 1392) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1408, 0);
__storeI64($l9 + 1400, 27);
__storeI32($l9 + 1396, 0);
__storeI32($l9 + 1392, 1089231);
} while (false);
if (($addr = $l9 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t188;
F97::run(($l9 + 1440) & 0xFFFFFFFF, 2048);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1090564, 17);
F99::run(($l9 + 1440) & 0xFFFFFFFF, 239);
F99::run(($l9 + 1440) & 0xFFFFFFFF, 187);
F99::run(($l9 + 1440) & 0xFFFFFFFF, 191);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096731, 34);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096809, 37);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096911, 67);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097278, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097126, 47);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097174, 44);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1091141, 43);
do {
do {
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t189 = (($l7 & 255) > 5);
if ($t189) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1091090, 50);
break 2;
} while (false);
$t190 = (($l1 & 255) !== 7);
if ($t190) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1091037, 52);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097045, 2);
do {
if (($addr = $l9 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t191;
if (($addr = $l9 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t193 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t192) === 0);
if ($t193) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068233, 51);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 488) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096461, 31);
} while (false);
do {
if (($addr = $l9 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t194;
if (($addr = $l9 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t195) === 0);
if ($t196) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067612, 32);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 512) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095274, 33);
} while (false);
do {
if (($addr = $l9 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t197;
if (($addr = $l9 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t199 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t198) === 0);
if ($t199) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068175, 57);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 536) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095850, 37);
} while (false);
do {
if (($addr = $l9 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t200;
if (($addr = $l9 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t202 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t201) === 0);
if ($t202) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067467, 17);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 560) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095200, 16);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067509, 17);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
do {
$t203 = ($l8 < 1);
if ($t203) { break 1; }
F64::run(($l9 + 1392) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095308, 16);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067541, 20);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1416) & 0xFFFFFFFF);
do {
$t204 = ($l3 < 1);
if ($t204) { break 1; }
F64::run(($l9 + 1416) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095943, 19);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067686, 19);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096056, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067666, 19);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096037, 18);
do {
do {
$l7 = $l7 & 255;
$t205 = ($l7 > 5);
if ($t205) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067367, 16);
F726::run(($l9 + 1440) & 0xFFFFFFFF, (($l7 < 3)) ? 2 : (((((($l1 + 4294967292) & 0xFFFFFFFF) & 255) < 3)) ? 3 : 0));
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095184, 15);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067772, 23);
$t206 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1218944);
F98::run(($l9 + 1440) & 0xFFFFFFFF, $t206, 1);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096493, 22);
break 2;
} while (false);
$t207 = (($l1 & 255) !== 7);
if ($t207) { break 1; }
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095149, 34);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095888, 21);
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
$l11 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t211;
$l8 = 0;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l1) ? $l4 : $t212;
$l1 = $l2;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t213 = ($l11 === $l8);
if ($t213) { break 2; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t214 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t214;
$l3 = (($l7 === 92)) ? $l8 : ((($l7 === 47)) ? $l8 : $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = (\is_int($v64 = $l11 - $l3) ? $v64 : __sub64($l11, $l3));
$t215 = (($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t215) { break 2; }
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
F97::run(($l9 + 920) & 0xFFFFFFFF, $l8);
$l8 = ((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l1 = ($l2 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t216 = ($l8 === 0);
if ($t216) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t217 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t217;
F99::run(($l9 + 920) & 0xFFFFFFFF, ((((($l7 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l7 | 32) : $l7);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F264::run(($l9 + 160) & 0xFFFFFFFF, ($l9 + 920) & 0xFFFFFFFF);
$l1 = 0;
__storeI32($l9 + 1116, 0);
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t218;
__storeI64($l9 + 1128, $l8);
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t219;
__storeI64($l9 + 1120, $l3);
if (($addr = $l9 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t220;
__storeI32($l9 + 1112, $l7);
do {
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$l3 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l3;
$l27 = (\is_int($v64 = $l3 + -12) ? $v64 : __add64($l3, -12));
$t221 = !((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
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
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t233;
$l2 = (($l8 === 0)) ? 1298688 : $t232;
$t234 = F1940::run($l2, $l8, 1218920);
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
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t238;
__storeI64($l9 + 1272, $l3);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1264, $t239);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
F1794::run(($l9 + 144) & 0xFFFFFFFF, $l2, $l8, 1223568, 0);
$l11 = $l8;
do {
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t244 = ($t243 !== 1);
if ($t244) { break 1; }
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t245;
$l11 = (\is_int($v64 = $l3 + 42) ? $v64 : __add64($l3, 42));
$t246 = (($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t246) { break 6; }
F1794::run(($l9 + 128) & 0xFFFFFFFF, $l2, $l8, 1223592, $l11);
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (($t248 === 1)) ? $t247 : $l8;
} while (false);
$t249 = (($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t249) { break 4; }
$t250 = (($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t250) { break 4; }
$l7 = 1;
do {
do {
$l4 = ($l2 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l11 - $l3) ? $v64 : __sub64($l11, $l3));
$t251 = F1940::run($l4, $l3, 1223664);
$t252 = (($t251 & 1) === 0);
if ($t252) { break 1; }
$l8 = 9;
$l1 = 1061458;
break 2;
} while (false);
do {
$t253 = F1940::run($l4, $l3, 1223712);
$t254 = (($t253 & 1) === 0);
if ($t254) { break 1; }
$l8 = 7;
$l1 = 1061166;
break 2;
} while (false);
$l8 = 8;
do {
$t255 = F1940::run($l4, $l3, 1223544);
$t256 = (($t255 & 1) === 0);
if ($t256) { break 1; }
$l1 = 1061185;
break 2;
} while (false);
do {
$t257 = F1940::run($l4, $l3, 1223640);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
$l8 = 5;
$l1 = 1061554;
break 2;
} while (false);
do {
$t259 = F1940::run($l4, $l3, 1223616);
$t260 = (($t259 & 1) === 0);
if ($t260) { break 1; }
$l1 = 1061523;
break 2;
} while (false);
$l1 = 1088324;
$t261 = F1940::run($l4, $l3, 1223736);
$t262 = $t261 & 1;
if ($t262) { break 1; }
$t263 = F1940::run($l4, $l3, 1223520);
} while (false);
if (($addr = $l9 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1207, $t264);
if (($addr = $l9 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1199, $t265);
if (($addr = $l9 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1191, $t266);
} while (false);
__storeI328($l9 + 944, $l7);
if (($addr = $l9 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 945, $t267);
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 953, $t268);
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 961, $t269);
if (($addr = $l9 + 1207) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 968, $t270);
__storeI64($l9 + 992, 0);
__storeI64($l9 + 984, $l8);
__storeI32($l9 + 980, 0);
__storeI32($l9 + 976, $l1);
__copy($__bloodpdfEngineM, ($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF, 56);
F2513::run(($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF);
if (($addr = $l9 + 1184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$t272 = ($t271 === 0);
if ($t272) { break 1; }
$l1 = ($l9 + 976) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t273;
__storeI64($l1, 0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t274;
__storeI64($l1 + 8, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t275;
__storeI64($l1 + 16, 0);
if (($addr = $l9 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1128, $t276);
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1120, $t277);
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1112, $t278);
__storeI64($l9 + 952, 0);
__storeI64($l9 + 960, 0);
__storeI64($l9 + 968, 0);
__storeI64($l9 + 1256, $l8);
__storeI64($l9 + 1264, $l3);
__storeI64($l9 + 1272, $l11);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097278, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097061, 64);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097219, 58);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096847, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095217, 27);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096006, 14);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096769, 39);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096530, 76);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096607, 110);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095100, 48);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1094975, 28);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095325, 17);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096766, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096371, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096122, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095034, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095612, 100);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095987, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096766, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096309, 61);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096122, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095034, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095713, 136);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095987, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096766, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096186, 56);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096122, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095034, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095362, 135);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095987, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096766, 42);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096243, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096122, 63);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095034, 65);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095498, 113);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095987, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095343, 18);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095004, 29);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095990, 15);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096021, 15);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095245, 28);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095888, 21);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1097278, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096979, 68);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096075, 46);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067706, 24);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096437, 23);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095910, 32);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067587, 24);
F1007::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095963, 23);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1095888, 21);
do {
if (($addr = $l9 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t280 = ($t279 < 1);
if ($t280) { break 1; }
F64::run(($l9 + 1256) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t282 = ($t281 < 1);
if ($t282) { break 1; }
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
$l7 = ($l0 + 280) & 0xFFFFFFFF;
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096718, 12);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1096516, 13);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1067806, 19);
if (($addr = $l9 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t283;
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t284;
if (($addr = $l9 + 1440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t285;
do {
if (($addr = $l9 + 944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t286 = \ord($__bloodpdfEngineM[$addr]);
$t287 = ($t286 !== 1);
if ($t287) { break 1; }
F2514::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
F668::run(($l9 + 944) & 0xFFFFFFFF, 1247040);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t288;
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t289;
$t290 = F1124::run($l7, (($l11 === 0)) ? 1298688 : $l4, $l11, (($l8 === 0)) ? 1298688 : $l1, $l8, 0);
$l23 = $t290;
do {
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 === 0);
if ($t292) { break 1; }
F85::run($l4);
} while (false);
$t293 = ($l3 === 0);
if ($t293) { break 1; }
F85::run($l1);
} while (false);
if (($addr = $l0 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t294 = \ord($__bloodpdfEngineM[$addr]);
$t295 = (((($t294 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t295) { break 3; }
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t296 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t296;
F2160::run(($l9 + 1440) & 0xFFFFFFFF, 1218728);
F1791::run(($l9 + 1416) & 0xFFFFFFFF, 1245456);
F883::run(($l9 + 1392) & 0xFFFFFFFF, 62289, 65536, 71372);
F883::run(($l9 + 1368) & 0xFFFFFFFF, 28578, 14581, 912);
F883::run(($l9 + 1344) & 0xFFFFFFFF, 25241, 46981, 6362);
F883::run(($l9 + 1320) & 0xFFFFFFFF, 9376, 3972, 46799);
F97::run(($l9 + 944) & 0xFFFFFFFF, 16);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1050483, 4);
F716::run(($l9 + 944) & 0xFFFFFFFF, 0);
F716::run(($l9 + 944) & 0xFFFFFFFF, 16777216);
F718::run(($l9 + 944) & 0xFFFFFFFF, 13058);
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t297;
if (($addr = $l9 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t298;
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t299;
$l28 = __add64((((\is_int($v64 = $l25 + 3) ? $v64 : __add64($l25, 3))) & 562949953421308), 240);
if (($addr = $l9 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t300;
$l30 = __add64($l28, (((\is_int($v64 = $l29 + 3) ? $v64 : __add64($l29, 3))) & 562949953421308));
if (($addr = $l9 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t301;
$l32 = __add64($l30, (((\is_int($v64 = $l31 + 3) ? $v64 : __add64($l31, 3))) & 562949953421308));
if (($addr = $l9 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t302;
$l34 = __add64($l32, (((\is_int($v64 = $l33 + 3) ? $v64 : __add64($l33, 3))) & 562949953421308));
if (($addr = $l9 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t303;
$l36 = __add64($l34, (((\is_int($v64 = $l35 + 3) ? $v64 : __add64($l35, 3))) & 562949953421308));
if (($addr = $l9 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t304;
$l11 = __add64($l36, (((\is_int($v64 = $l37 + 3) ? $v64 : __add64($l37, 3))) & 562949953421308));
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t305;
$l8 = __add64($l11, (((\is_int($v64 = $l3 + 3) ? $v64 : __add64($l3, 3))) & 562949953421308));
F97::run(($l9 + 1296) & 0xFFFFFFFF, $l8);
F257::run(($l9 + 1296) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 4098);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1053242, 4);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1093499, 4);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1093096, 4);
F718::run(($l9 + 1296) & 0xFFFFFFFF, 58375);
F718::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F718::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F718::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F718::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F718::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F98::run(($l9 + 1296) & 0xFFFFFFFF, 1054136, 4);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 3606446080);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 768802816);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = 44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = ($l8 === 0);
if ($t306) { break 2; }
F99::run(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
continue 1;
}
} while (false);
F716::run(($l9 + 1296) & 0xFFFFFFFF, 150994944);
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
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F257::run(($l9 + 1296) & 0xFFFFFFFF, $t308);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F257::run(($l9 + 1296) & 0xFFFFFFFF, $t309);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F257::run(($l9 + 1296) & 0xFFFFFFFF, $t310);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 960, $t311);
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 952, $t312);
if (($addr = $l9 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 944, $t313);
if (($addr = $l9 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 968, $t314);
if (($addr = $l9 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 976, $t315);
if (($addr = $l9 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 984, $t316);
if (($addr = $l9 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 992, $t317);
if (($addr = $l9 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1000, $t318);
if (($addr = $l9 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1008, $t319);
if (($addr = $l9 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1032, $t320);
if (($addr = $l9 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1024, $t321);
if (($addr = $l9 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1016, $t322);
if (($addr = $l9 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1056, $t323);
if (($addr = $l9 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1048, $t324);
if (($addr = $l9 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1040, $t325);
if (($addr = $l9 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1080, $t326);
if (($addr = $l9 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1072, $t327);
if (($addr = $l9 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t331 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = $t331;
F212::run(($l9 + 1296) & 0xFFFFFFFF, (($l3 === 0)) ? 1298688 : $t330, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l9 + 1304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t332 = \ord($__bloodpdfEngineM[$addr]);
$t333 = (($t332 & 3) === 0);
if ($t333) { break 3; }
F99::run(($l9 + 1296) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
F2515::run(($l9 + 944) & 0xFFFFFFFF);
if (($addr = $l9 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t334;
if (($addr = $l9 + 1296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t335;
if (($addr = $l9 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t336;
F668::run(($l9 + 944) & 0xFFFFFFFF, 1244664);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t337;
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t338;
$t339 = F1124::run(($l0 + 280) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $l7, $l11, (($l8 === 0)) ? 1298688 : $l1, $l8, $l2);
$l24 = $t339;
do {
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t341 = ($t340 === 0);
if ($t341) { break 1; }
F85::run($l7);
} while (false);
$t342 = ($l3 === 0);
if ($t342) { break 5; }
F85::run($l1);
break 5;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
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
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t344;
$l1 = (int)(($l3 === 0));
$t345 = $l1;
if ($t345) { break 1; }
if (($addr = $l0 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($l1) ? 1298688 : $t346;
$l18 = ($l0 + 280) & 0xFFFFFFFF;
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t347 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t347;
$l8 = 0;
F78::run(($l9 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l3, 0, 1940359667);
__storeI64($l9 + 952, 0);
__storeI32($l9 + 948, 0);
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 960, $t348);
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 944, $t349);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t350 = ($l3 === $l8);
if ($t350) { break 2; }
$t351 = F74::run(($l9 + 944) & 0xFFFFFFFF, 8, 1940359667);
__storeI64($t351, $l8);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t352;
$l31 = (((1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : 1;
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t357;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t358;
$l27 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t359 = __loadI64((($l16 + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t359;
$l1 = ($l17 + (__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t360;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l8 < -6917529027641081856));
$l26 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t361;
$l8 = ((($l11 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l11 : $l26;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l4) ? $l1 : $t362;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l7) ? $l15 : $t363;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t364 = ($l8 === 0);
if ($t364) { break 2; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t365 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t365;
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t366 = \ord($__bloodpdfEngineM[$addr]);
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
$t369 = !(($l11 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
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
if (($addr = $l9 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t371;
} while (false);
F97::run(($l9 + 800) & 0xFFFFFFFF, __add64(((\is_int($v64 = $l29 * 48) ? $v64 : __mul64($l29, 48))), 64));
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
$l4 = ($l17 + ((($t373 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t374 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t374;
$t375 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l8 < -6917529027641081856));
$l11 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t375;
$t376 = (((int)(($l11 === 0))) === 0);
if ($t376) { break 2; }
__storeI64($l9 + 1432, 0);
__storeI64($l9 + 1424, 14);
__storeI32($l9 + 1420, 0);
__storeI32($l9 + 1416, 1054756);
break 3;
} while (false);
do {
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = ($t377 === 0);
if ($t378) { break 1; }
F85::run($l16);
} while (false);
F98::run(($l9 + 800) & 0xFFFFFFFF, 1068000, 8);
$t379 = F903::run($l18, ($l9 + 800) & 0xFFFFFFFF);
$l30 = ($t379 << (32 & 63)) | 1;
break 7;
} while (false);
__storeI64($l9 + 1424, $l11);
__storeI32($l9 + 1420, 0);
__storeI64($l9 + 1432, (($l8 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1416, ($l1) ? $l4 : $t380);
$t381 = ($l8 === 0);
if ($t381) { break 1; }
F73::run(($l9 + 1416) & 0xFFFFFFFF);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l9 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t382;
__storeI64($l9 + 1200, $l8);
if (($addr = $l9 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1184, $t383);
if (($addr = $l9 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t384;
__storeI64($l9 + 1192, $l11);
$l1 = (int)(($l8 < -6917529027641081856));
$l8 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $l11;
F97::run(($l9 + 1464) & 0xFFFFFFFF, $l8);
if (($addr = $l9 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1) ? (($l9 + 1184) & 0xFFFFFFFF) : $t385;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t386 = ($l8 === 0);
if ($t386) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t387 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t387;
F99::run(($l9 + 1464) & 0xFFFFFFFF, ((((($l7 + 4294967264) & 0xFFFFFFFF) & 255) < 95)) ? $l7 : 95);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l9 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t389 = ($t388 !== 0);
if ($t389) { break 1; }
$l11 = 0;
$l8 = 14;
$l1 = 1054756;
if (($addr = $l9 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t391 = ($t390 === 0);
if ($t391) { break 2; }
$t392 = __loadI6432U($l9 + 1464);
F85::run($t392);
break 2;
} while (false);
F264::run(($l9 + 56) & 0xFFFFFFFF, ($l9 + 1464) & 0xFFFFFFFF);
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t393;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t394;
if (($addr = $l9 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
$l26 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t397;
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
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1392, ($l1) ? (($l4 + 24) & 0xFFFFFFFF) : $t399);
$t400 = ($l8 === 0);
if ($t400) { break 1; }
F73::run(($l9 + 1392) & 0xFFFFFFFF);
if (($addr = $l9 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t401;
} while (false);
do {
do {
do {
$t402 = __loadI64((($l4 + 64) & 0xFFFFFFFF));
$l8 = $t402;
$t403 = __loadI64((($l4 + 56) & 0xFFFFFFFF));
$l1 = (int)(($l8 < -6917529027641081856));
$l27 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t403;
$t404 = ($l27 !== 0);
if ($t404) { break 1; }
__storeI32($l9 + 1372, 0);
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t405;
$l1 = (int)(($l8 === 0));
__storeI64($l9 + 1384, ($l1) ? 0 : -5764607523034234880);
if (($addr = $l9 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l8 < -6917529027641081856));
__storeI32($l9 + 1368, ($l7) ? (($l9 + 1184) & 0xFFFFFFFF) : $t406);
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1376, ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t407);
$t408 = ($l1 === 0);
if ($t408) { break 2; }
break 3;
} while (false);
__storeI64($l9 + 1376, $l27);
__storeI32($l9 + 1372, 0);
$l7 = (int)(($l8 === 0));
__storeI64($l9 + 1384, ($l7) ? 0 : -5764607523034234880);
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1368, ($l1) ? (($l4 + 48) & 0xFFFFFFFF) : $t409);
$t410 = $l7;
if ($t410) { break 2; }
} while (false);
F73::run(($l9 + 1368) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1272, $t411);
if (($addr = $l9 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1264, $t412);
if (($addr = $l9 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1256, $t413);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t415;
$l1 = (($l8 === 0)) ? 1298688 : $t414;
F1731::run(($l9 + 40) & 0xFFFFFFFF, $l1, $l8);
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1352, $t416);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1344, $t417);
F97::run(($l9 + 1440) & 0xFFFFFFFF, 192);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092546, 29);
F1792::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
do {
$t418 = ($l26 < 1);
if ($t418) { break 1; }
F64::run(($l9 + 1392) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092473, 18);
F726::run(($l9 + 1440) & 0xFFFFFFFF, $l8);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092519, 15);
F1776::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1092535, 10);
F1776::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068454, 12);
F2416::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF);
F98::run(($l9 + 1440) & 0xFFFFFFFF, 1068015, 4);
if (($addr = $l9 + 1440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t419;
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t420;
$t421 = F1124::run($l18, (($l26 === 0)) ? 1298688 : $l7, $l26, $l1, $l8, $l19);
$l1 = $t421;
do {
if (($addr = $l9 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t423 = ($t422 === 0);
if ($t423) { break 1; }
F85::run($l7);
} while (false);
F97::run(($l9 + 776) & 0xFFFFFFFF, 256);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093409, 22);
F1776::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
do {
$t424 = ($l11 < 1);
if ($t424) { break 1; }
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093403, 5);
F1775::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093048, 7);
F1774::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t426 = ($t425 < 1);
if ($t426) { break 1; }
F64::run(($l9 + 1256) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1088570, 18);
if (($addr = $l4 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t427 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t427;
$t428 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1228960);
$t429 = __loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1228920);
F98::run(($l9 + 776) & 0xFFFFFFFF, $t428, $t429);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093432, 11);
$l8 = $l1;
F726::run(($l9 + 776) & 0xFFFFFFFF, $l8);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1093399, 9);
F726::run(($l9 + 776) & 0xFFFFFFFF, $l8);
F98::run(($l9 + 776) & 0xFFFFFFFF, 1068009, 10);
$t430 = F903::run($l18, ($l9 + 776) & 0xFFFFFFFF);
$l1 = $t430;
__storeI32((($l38 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
F99::run(($l9 + 800) & 0xFFFFFFFF, 32);
F1774::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t432 = ($t431 < 1);
if ($t432) { break 1; }
F64::run(($l9 + 1184) & 0xFFFFFFFF);
} while (false);
F99::run(($l9 + 800) & 0xFFFFFFFF, 32);
F726::run(($l9 + 800) & 0xFFFFFFFF, $l1);
F98::run(($l9 + 800) & 0xFFFFFFFF, 1061120, 4);
continue 1;
}
} while (false);
__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l30);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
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
$l12 = 1097352;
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
if (($addr = $l0 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t435;
__storeI64($l9 + 944, 0);
__storeI64($l9 + 952, 0);
__storeI64($l9 + 960, 0);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068451, 2);
F2356::run(($l9 + 944) & 0xFFFFFFFF, 1244640, ($l9 + 488) & 0xFFFFFFFF);
$l40 = ($l9 + 512) & 0xFFFFFFFF;
F2356::run(($l9 + 944) & 0xFFFFFFFF, 1246104, $l40);
$l41 = ($l9 + 536) & 0xFFFFFFFF;
F2356::run(($l9 + 944) & 0xFFFFFFFF, 1244472, $l41);
F2356::run(($l9 + 944) & 0xFFFFFFFF, 1244616, ($l9 + 560) & 0xFFFFFFFF);
do {
do {
if (($addr = $l9 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t436;
if (($addr = $l9 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l8 < -6917529027641081856));
$l3 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t437;
$t438 = ($l3 === 0);
if ($t438) { break 1; }
__storeI64($l9 + 1264, $l3);
__storeI32($l9 + 1260, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1272, ($l4) ? 0 : -5764607523034234880);
if (($addr = $l9 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1256, ($l7) ? (($l9 + 584) & 0xFFFFFFFF) : $t439);
$t440 = $l4;
if ($t440) { break 2; }
F73::run(($l9 + 1256) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1272, 0);
__storeI64($l9 + 1264, 14);
__storeI32($l9 + 1260, 0);
__storeI32($l9 + 1256, 1088464);
} while (false);
if (($addr = $l9 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1200, $t441);
if (($addr = $l9 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1192, $t442);
if (($addr = $l9 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1184, $t443);
do {
do {
if (($addr = $l9 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t444;
if (($addr = $l9 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l8 < -6917529027641081856));
$l3 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t445;
$t446 = ($l3 === 0);
if ($t446) { break 1; }
__storeI64($l9 + 1448, $l3);
__storeI32($l9 + 1444, 0);
$l4 = (int)(($l8 === 0));
__storeI64($l9 + 1456, ($l4) ? 0 : -5764607523034234880);
if (($addr = $l9 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1440, ($l7) ? (($l9 + 608) & 0xFFFFFFFF) : $t447);
$t448 = $l4;
if ($t448) { break 2; }
F73::run(($l9 + 1440) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l9 + 1456, 0);
__storeI64($l9 + 1448, 27);
__storeI32($l9 + 1444, 0);
__storeI32($l9 + 1440, 1089231);
} while (false);
if (($addr = $l9 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1128, $t449);
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1120, $t450);
if (($addr = $l9 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1112, $t451);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092005, 10);
F1774::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t453 = ($t452 < 1);
if ($t453) { break 1; }
F64::run(($l9 + 1184) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092102, 11);
F1774::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t455 = ($t454 < 1);
if ($t455) { break 1; }
F64::run(($l9 + 1112) & 0xFFFFFFFF);
} while (false);
do {
$t456 = (((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0);
if ($t456) { break 1; }
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092519, 15);
F1776::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1092535, 10);
F1776::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 320, $t457);
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 312, $t458);
if (($addr = $l9 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 304, $t459);
do {
$t460 = ($l13 < 1);
if ($t460) { break 1; }
F64::run(($l9 + 416) & 0xFFFFFFFF);
} while (false);
$l12 = ($l0 + 280) & 0xFFFFFFFF;
F1930::run($l12, $l1, ($l9 + 304) & 0xFFFFFFFF);
if (($addr = $l0 + 844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t461;
if (($addr = $l0 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t462;
if (($addr = $l0 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t463;
F97::run(($l9 + 944) & 0xFFFFFFFF, __add64(((\is_int($v64 = $l8 * 10) ? $v64 : __mul64($l8, 10))), 64));
F901::run(($l9 + 944) & 0xFFFFFFFF, 1246872, (($l8 === 0)) ? 1298688 : $l7, $l8);
F1422::run(($l9 + 944) & 0xFFFFFFFF, 1246824, $l8);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 296, $t464);
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 288, $t465);
if (($addr = $l9 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 280, $t466);
F1930::run($l12, $l1, ($l9 + 280) & 0xFFFFFFFF);
$l28 = 0;
do {
$t467 = ($l6 === 0);
if ($t467) { break 1; }
if (($addr = $l0 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t468;
$t469 = ($l26 === 0);
if ($t469) { break 1; }
if (($addr = $l0 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t470;
if (($addr = $l0 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t471;
if (($addr = $l0 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l9 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t476 = ($t475 === 0);
if ($t476) { break 1; }
$t477 = __loadI6432U($l9 + 1440);
F85::run($t477);
} while (false);
do {
if (($addr = $l9 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t479 = ($t478 === 0);
if ($t479) { break 1; }
$t480 = __loadI6432U($l9 + 1256);
F85::run($t480);
} while (false);
if (($addr = $l9 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t481;
if (($addr = $l9 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t482;
$l5 = (($l6 === 0)) ? 1298688 : $l19;
if (($addr = $l9 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t483;
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t487;
$l11 = $l7;
$t488 = !(($l11 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t488) { break 3; }
do {
do {
$t489 = __loadI328U((((($l4 + ((($l7 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF));
$t490 = ($t489 === 0);
if ($t490) { break 1; }
$l7 = 0;
$l11 = 1;
break 2;
} while (false);
$t491 = F2023::run($l4, $l27, $l11);
$l11 = (\is_int($v64 = $t491 + 1) ? $v64 : __add64($t491, 1));
$l7 = (int)(($l11 === 0));
} while (false);
$t492 = $l7 & 1;
if ($t492) { break 4; }
$l11 = (\is_int($v64 = $l3 + $l11) ? $v64 : __add64($l3, $l11));
$t493 = (($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t493) { break 5; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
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
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t495;
$t496 = !(($l1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t496) { break 5; }
$t497 = __loadI32((((($l4 + ((($l1 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
F904::run(($l9 + 824) & 0xFFFFFFFF, 1246488, $t497);
$t498 = __loadI32((((($l19 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t498;
do {
if (($addr = $l9 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t500 = ($t499 === 0);
if ($t500) { break 1; }
F85::run($l19);
} while (false);
$t501 = !(($l1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t501) { break 6; }
$t502 = __loadI32((((($l4 + ((($l1 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l1 = $t502;
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2516::run($l4, $l27, $t503);
F904::run(($l9 + 824) & 0xFFFFFFFF, 1245168, $l1);
F1422::run(($l9 + 824) & 0xFFFFFFFF, 1246824, $l3);
F98::run(($l9 + 824) & 0xFFFFFFFF, 1068101, 3);
F1930::run($l12, $l18, ($l9 + 824) & 0xFFFFFFFF);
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
if (($addr = $l7 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t504;
$t505 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(0));
if ($t505) { break 1; }
$t506 = !(($l1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t506) { break 6; }
$l1 = ($l4 + ((($l1 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t507 = __loadI32((($l1 + 24) & 0xFFFFFFFF));
$t508 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l26 = $t508;
$l2 = (($l26 === 0)) ? 1298688 : $t507;
$t509 = __loadI32((($l1 + 56) & 0xFFFFFFFF));
$l15 = $t509;
} while (false);
$l25 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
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
$l8 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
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
$t515 = !(($l1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t515) { break 3; }
$t516 = __loadI32((((($l4 + ((($l1 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l17 = $t516;
$l1 = 1;
} while (false);
do {
$t517 = (($l8 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t517) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t518 = __loadI32((($l2 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t518;
$t519 = !(($l2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t519) { break 4; }
$t520 = __loadI32((((($l4 + ((($l2 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l2 = $t520;
$l16 = 1;
} while (false);
__storeI64($l9 + 864, 0);
__storeI64($l9 + 856, 0);
__storeI64($l9 + 848, 0);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1092629, 10);
F1774::run(($l9 + 848) & 0xFFFFFFFF, $l7);
F904::run(($l9 + 848) & 0xFFFFFFFF, 1245864, $l15);
do {
$t521 = ($l1 === 0);
if ($t521) { break 1; }
F904::run(($l9 + 848) & 0xFFFFFFFF, 1244904, $l17);
} while (false);
do {
$t522 = ($l16 === 0);
if ($t522) { break 1; }
F904::run(($l9 + 848) & 0xFFFFFFFF, 1246728, $l2);
} while (false);
do {
$t523 = __loadI64((($l7 + 32) & 0xFFFFFFFF));
$l8 = $t523;
$t524 = ($l8 === 0);
if ($t524) { break 1; }
if (($addr = $l7 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t525;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t526;
$t527 = !(($l2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t527) { break 5; }
$t528 = __loadI32((((($l1 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t528;
$t529 = !(($l1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t529) { break 6; }
$t530 = __loadI32((((($l4 + ((($l1 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l1 = $t530;
$t531 = __loadI32((((($l4 + ((($l2 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
$l2 = $t531;
$t532 = F2023::run($l4, $l27, $l11);
$l8 = $t532;
F904::run(($l9 + 848) & 0xFFFFFFFF, 1245720, $l2);
F904::run(($l9 + 848) & 0xFFFFFFFF, 1245168, $l1);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1091383, 8);
do {
if (($addr = $l7 + 68) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t533 = \ord($__bloodpdfEngineM[$addr]);
$t534 = ($t533 !== 1);
if ($t534) { break 1; }
F98::run(($l9 + 848) & 0xFFFFFFFF, 1088715, 1);
} while (false);
F726::run(($l9 + 848) & 0xFFFFFFFF, $l8);
} while (false);
if (($addr = $l7 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run(($l9 + 848) & 0xFFFFFFFF, 1245552, $t535);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1092212, 11);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F729::run(($l9 + 848) & 0xFFFFFFFF, $t536);
F98::run(($l9 + 848) & 0xFFFFFFFF, 1067901, 9);
if (($addr = $l7 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1930::run($l12, $t537, ($l9 + 848) & 0xFFFFFFFF);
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
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l8 : 0;
$t539 = !(($l8 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t539) { break 1; }
$l15 = ($l8 & 0xFFFFFFFF);
$t540 = __loadI32((($l20 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t540;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l4 + 37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t541 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t541;
$l7 = (($l1 > 1)) ? $l1 : 1;
if (($addr = $l9 + 1440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t543;
$l1 = ((($t542 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t544 = __loadF64((($l19 + (($l15 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t544 - $t545;
if (($addr = $l9 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t546;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t547 = (((int)(($l3 === 0))) === 0);
if ($t547) { break 1; }
$l3 = 0;
break 4;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t548 = \ord($__bloodpdfEngineM[$addr]);
$t549 = ($t548 < $l7);
if ($t549) { break 3; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = __sub64($l8, (((int)(($l8 !== 0)))));
continue 1;
}
} while (false);
F48::run(960905934, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 1448, $l3);
__storeI64($l9 + 1264, $l8);
if (($addr = $l9 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l9 + 1256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t554 = __loadI32((((($t553 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l1 = $t554;
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 944, $t555);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 952, $t556);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l4 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t560 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 1012, $t560);
__storeI32($l9 + 1008, $l1);
$t561 = F74::run(($l9 + 1184) & 0xFFFFFFFF, 72, 1921811869);
__copy($__bloodpdfEngineM, $t561, ($l9 + 944) & 0xFFFFFFFF, 72);
do {
do {
do {
$t562 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) >= __s32(0));
if ($t562) { break 1; }
$t563 = F74::run(($l9 + 1112) & 0xFFFFFFFF, 4, 1921811869);
__storeI32($t563, $l15);
break 2;
} while (false);
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t565 = !(($l1 ^ \PHP_INT_MIN) < ($t564 ^ \PHP_INT_MIN));
if ($t565) { break 2; }
if (($addr = $l9 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F689::run(((($t566 + ((($l1 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF, $l15);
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
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t569;
$t570 = (($l25 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t570) { break 1; }
$t571 = F267::run($l25, 4, 1989836307);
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
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t574 = F74::run(($l9 + 1256) & 0xFFFFFFFF, 24, 1989836307);
$l1 = $t574;
continue 1;
}
} while (false);
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t575;
$l15 = ($l14 & 0xFFFFFFFF);
$l11 = 0;
if (($addr = $l9 + 1256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t576;
if (($addr = $l9 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t580 = !(($l11 ^ \PHP_INT_MIN) < ($t579 ^ \PHP_INT_MIN));
if ($t580) { break 6; }
$l6 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l0 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t585 = !(($l11 ^ \PHP_INT_MIN) < ($t584 ^ \PHP_INT_MIN));
if ($t585) { break 6; }
if (($addr = $l0 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t586 + $l4) & 0xFFFFFFFF;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t588 = !(($l8 ^ \PHP_INT_MIN) < ($t587 ^ \PHP_INT_MIN));
if ($t588) { break 5; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t590 = __loadI32((($t589 + $l1) & 0xFFFFFFFF));
$l7 = $t590;
$t591 = !(($l7 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t591) { break 4; }
$t592 = F74::run(($l2 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 8, 2263002861);
__storeI64($t592, $l3);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 4294967296) ? $v64 : __add64($l3, 4294967296));
continue 1;
}
break;
}
} while (false);
$t593 = F100::run($l12);
$l22 = $t593;
__storeI32($l15, $l22);
$l8 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
$l7 = ($l25 & 0xFFFFFFFF);
$l1 = (((($l7 * 112) & 0xFFFFFFFF)) + 4294967184) & 0xFFFFFFFF;
$l16 = (((((($l7 * 24) & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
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
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t594 = ((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t594) { break 1; }
$l1 = ($l15 + 4) & 0xFFFFFFFF;
if (($addr = $l9 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t595;
if (($addr = $l9 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t596;
$l7 = 112;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t597 = ($l25 === $l8);
if ($t597) { break 4; }
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t599 = !(($l8 ^ \PHP_INT_MIN) < ($t598 ^ \PHP_INT_MIN));
if ($t599) { break 7; }
if (($addr = $l0 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t600 + $l7) & 0xFFFFFFFF;
do {
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t601;
$t602 = $l16;
if ($t602) { break 1; }
$t603 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l3 = $t603;
$t604 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l3 < -6917529027641081856));
$t605 = ((($l16) ? (((($l3 >> 56) & 255)) & 31) : $t604) !== 2);
if ($t605) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t607 = __loadI3216U((($l16) ? $l4 : $t606));
$t608 = ($t607 !== 17492);
if ($t608) { break 2; }
$t609 = __loadI32((($l4 + 96) & 0xFFFFFFFF));
$l16 = $t609;
$t610 = !(($l16 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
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
$t615 = !(($l4 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t615) { break 6; }
F689::run(($l5 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l16);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t617 = !(($l8 ^ \PHP_INT_MIN) < ($t616 ^ \PHP_INT_MIN));
if ($t617) { break 9; }
$l17 = 0;
do {
do {
do {
if (($addr = $l0 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t618 + $l1) & 0xFFFFFFFF;
$t619 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l3 = $t619;
$t620 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l3 < -6917529027641081856));
$t621 = ((($l18) ? (((($l3 >> 56) & 255)) & 31) : $t620) !== 2);
if ($t621) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l18) ? $l4 : $t622;
if (($addr = $l18) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t624 = ($t623 === 18516);
if ($t624) { break 2; }
if (($addr = $l18) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t626 = ($t625 !== 17492);
if ($t626) { break 1; }
$t627 = __loadI328U((($l4 + 108) & 0xFFFFFFFF));
$l17 = $t627 ^ 1;
} while (false);
$t628 = ($l8 === 1);
if ($t628) { break 1; }
$t629 = $l17 & 1;
if ($t629) { break 1; }
$t630 = !(($l8 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t630) { break 10; }
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t632 = ($t631 !== 0);
if ($t632) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t634 = ($t633 === 0);
if ($t634) { break 2; }
} while (false);
$t635 = F100::run($l12);
__storeI32($l7, $t635);
$t636 = ($l11 < 3);
if ($t636) { break 1; }
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t638 = !(($l8 ^ \PHP_INT_MIN) < ($t637 ^ \PHP_INT_MIN));
if ($t638) { break 8; }
if (($addr = $l0 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t640 = __loadI32((((($t639 + $l1) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF));
$l4 = $t640;
$t641 = !(($l4 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t641) { break 7; }
__storeI32((($l15 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
} while (false);
$l16 = ($l16 + 4294967272) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
continue 1;
}
} while (false);
do {
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t642 = \ord($__bloodpdfEngineM[$addr]);
$t643 = ($t642 !== 1);
if ($t643) { break 1; }
F1125::run($l0);
do {
do {
$t644 = __loadI6432U($l0 + 480);
$l8 = $t644;
$t645 = (((int)(($l8 === 0))) === 0);
if ($t645) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t646 = F267::run($l8, 8, 1989836307);
$l1 = ($t646 & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l0 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t650 = \ord($__bloodpdfEngineM[$addr]);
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
$l6 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
$l7 = ($l26 & 0xFFFFFFFF);
$l18 = ($l15 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t653 = ($t652 === 0);
if ($t653) { continue 7; }
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t655 = !(($l26 ^ \PHP_INT_MIN) < ($t654 ^ \PHP_INT_MIN));
if ($t655) { break 2; }
if (($addr = $l0 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t656 + ((($l7 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t657;
$t658 = !(($l4 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t658) { break 3; }
__storeI64($l9 + 896, 0);
__storeI64($l9 + 904, 0);
__storeI64($l9 + 912, 0);
$t659 = __loadI32((($l15 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t659;
F98::run(($l9 + 896) & 0xFFFFFFFF, 1088599, 25);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t661;
$l16 = (int)(($l8 < -6917529027641081856));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 896) & 0xFFFFFFFF, ($l16) ? $l1 : $t660, ($l16) ? (((($l8 >> 56) & 255)) & 31) : $t662);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1093110, 4);
F1984::run(($l9 + 896) & 0xFFFFFFFF, $l4);
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t663;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l8 < -6917529027641081856));
$t665 = ((($l4) ? (((($l8 >> 56) & 255)) & 31) : $t664) !== 4);
if ($t665) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t667 = __loadI32((($l4) ? $l1 : $t666));
$t668 = ($t667 !== 1702129486);
if ($t668) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1088690, 11);
F726::run(($l9 + 896) & 0xFFFFFFFF, $l26);
F99::run(($l9 + 896) & 0xFFFFFFFF, 41);
} while (false);
do {
$t669 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t669;
$t670 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$t671 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t670) === 0);
if ($t671) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1091628, 6);
F1774::run(($l9 + 896) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t672 = __loadI64((($l1 + 64) & 0xFFFFFFFF));
$l8 = $t672;
$t673 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$t674 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t673) === 0);
if ($t674) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092429, 7);
F1774::run(($l9 + 896) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t675 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$l8 = $t675;
$t676 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t676;
$t677 = ($l3 === 0);
if ($t677) { break 1; }
__storeI64($l9 + 1192, $l3);
__storeI32($l9 + 1188, 0);
$l16 = (int)(($l8 === 0));
__storeI64($l9 + 1200, ($l16) ? 0 : -5764607523034234880);
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 1184, ($l4) ? (($l1 + 72) & 0xFFFFFFFF) : $t678);
$t679 = $l16;
if ($t679) { break 7; }
F73::run(($l9 + 1184) & 0xFFFFFFFF);
break 7;
} while (false);
$t680 = ($l43 === 0);
if ($t680) { break 5; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t681;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l8 < -6917529027641081856));
$t683 = ((($l4) ? (((($l8 >> 56) & 255)) & 31) : $t682) !== 2);
if ($t683) { break 5; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t685 = __loadI3216U((($l4) ? $l1 : $t684));
$t686 = ($t685 !== 18516);
if ($t686) { break 5; }
__storeI64($l9 + 1200, 0);
__storeI64($l9 + 1192, 6);
__storeI32($l9 + 1188, 0);
__storeI32($l9 + 1184, 1054669);
break 6;
} while (false);
if (($addr = $l9 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2517::run($l2, $l27, $t687);
if (($addr = $l9 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2518::run($l5, $l13, $t688);
$l3 = 0;
__storeI64($l9 + 888, 0);
__storeI64($l9 + 880, 0);
__storeI64($l9 + 872, 0);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1060975, 29);
$t689 = __loadI32((($l15 + 4) & 0xFFFFFFFF));
F1984::run(($l9 + 872) & 0xFFFFFFFF, $t689);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1060719, 24);
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t690;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t691 = ($l3 === $l11);
if ($t691) { break 1; }
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t693 = (($l3 ^ \PHP_INT_MIN) < ($t692 ^ \PHP_INT_MIN));
if ($t693) { break 2; }
F48::run(994918153, 404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l14 & 4294967295);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1091215, 25);
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F726::run(($l9 + 872) & 0xFFFFFFFF, $t694);
F98::run(($l9 + 872) & 0xFFFFFFFF, 1068101, 3);
F1930::run($l12, $l22, ($l9 + 872) & 0xFFFFFFFF);
if (($addr = $l0 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t695 = \ord($__bloodpdfEngineM[$addr]);
$t696 = ($t695 === 0);
if ($t696) { break 24; }
F2454::run($l0);
break 24;
} while (false);
if (($addr = $l0 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t697;
F99::run(($l9 + 872) & 0xFFFFFFFF, 32);
F726::run(($l9 + 872) & 0xFFFFFFFF, $l3);
do {
$l4 = ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l4 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t698 = \ord($__bloodpdfEngineM[$addr]);
$t699 = $t698;
if ($t699) { break 1; }
F98::run(($l9 + 872) & 0xFFFFFFFF, 1061062, 2);
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t700;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t701 = ($l8 === 0);
if ($t701) { break 2; }
F99::run(($l9 + 872) & 0xFFFFFFFF, 32);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t703 = __loadI32((($t702 + $l1) & 0xFFFFFFFF));
$l7 = $t703;
$t704 = !(($l7 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t704) { break 6; }
$t705 = __loadI32((($l15 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1984::run(($l9 + 872) & 0xFFFFFFFF, $t705);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t706 = \ord($__bloodpdfEngineM[$addr]);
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
__storeI32($l9 + 1184, 1097352);
} while (false);
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 960, $t708);
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 952, $t709);
if (($addr = $l9 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 944, $t710);
do {
do {
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t711;
$t712 = ($l4 > 1);
if ($t712) { break 1; }
if (($addr = $l1 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t714 = ($t713 > 1);
if ($t714) { break 1; }
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t715;
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t717 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t716) !== 0);
if ($t717) { break 1; }
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t719 = ($t718 < 1);
if ($t719) { break 2; }
F64::run(($l9 + 944) & 0xFFFFFFFF);
break 2;
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1058755, 16);
do {
$t720 = ($l4 < 2);
if ($t720) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092179, 10);
F726::run(($l9 + 896) & 0xFFFFFFFF, $l4);
} while (false);
do {
if (($addr = $l1 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t721;
$t722 = ($l1 < 2);
if ($t722) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092190, 10);
F726::run(($l9 + 896) & 0xFFFFFFFF, $l1);
} while (false);
do {
do {
do {
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t723;
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t725 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t724) === 0);
if ($t725) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1088589, 9);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t726 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t727 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t727;
$l1 = (int)(($l8 < -6917529027641081856));
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t728 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 896) & 0xFFFFFFFF, ($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $t726, ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t728);
$t729 = ($l8 >= 1);
if ($t729) { break 2; }
break 3;
} while (false);
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t731 = ($t730 < 1);
if ($t731) { break 2; }
} while (false);
F64::run(($l9 + 944) & 0xFFFFFFFF);
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1068101, 3);
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1060999, 5);
do {
$t732 = !(($l26 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t732) { break 1; }
$l19 = (($l7 * 24) & 0xFFFFFFFF);
$l17 = ($l2 + $l19) & 0xFFFFFFFF;
$l16 = ($l17 + 8) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t733;
$l8 = 0;
$l1 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t734 = ($l3 === $l8);
if ($t734) { break 2; }
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t736 = !(($l8 ^ \PHP_INT_MIN) < ($t735 ^ \PHP_INT_MIN));
if ($t736) { break 5; }
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t737 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t738 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t738 + $l1) & 0xFFFFFFFF;
$t739 = __loadI32((($l4 + 4294967292) & 0xFFFFFFFF));
$l7 = $t739;
$t740 = !(($l7 ^ \PHP_INT_MIN) < ($t737 ^ \PHP_INT_MIN));
if ($t740) { break 6; }
do {
do {
do {
if (($addr = $l0 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t741 + ((($l7 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t742 = \ord($__bloodpdfEngineM[$addr]);
$t743 = ($t742 !== 1);
if ($t743) { break 1; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092280, 21);
if (($addr = $l7 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t744;
break 2;
} while (false);
$t745 = __loadI6432U($l4);
$l11 = $t745;
F98::run(($l9 + 896) & 0xFFFFFFFF, 1093444, 21);
F726::run(($l9 + 896) & 0xFFFFFFFF, $l11);
if (($addr = $l7 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t746 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t746;
$t747 = ($l4 === 0);
if ($t747) { break 2; }
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092201, 6);
} while (false);
F1984::run(($l9 + 896) & 0xFFFFFFFF, $l4);
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1092437, 5);
if (($addr = $l7 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t748 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1984::run(($l9 + 896) & 0xFFFFFFFF, $t748);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1068101, 3);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t749 = !(($l26 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t749) { break 5; }
$l4 = ($l5 + $l19) & 0xFFFFFFFF;
$l7 = ($l4 + 8) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t750;
$l8 = 0;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t751 = ($l3 === $l8);
if ($t751) { break 2; }
F99::run(($l9 + 896) & 0xFFFFFFFF, 32);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t753 = !(($l8 ^ \PHP_INT_MIN) < ($t752 ^ \PHP_INT_MIN));
if ($t753) { break 8; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t755 = __loadI32((($t754 + $l1) & 0xFFFFFFFF));
F1984::run(($l9 + 896) & 0xFFFFFFFF, $t755);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F98::run(($l9 + 896) & 0xFFFFFFFF, 1067935, 5);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t756 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1930::run($l12, $t756, ($l9 + 896) & 0xFFFFFFFF);
if (($addr = $l0 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t757 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t758 = (($t757 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN));
if ($t758) { continue 2; }
F2454::run($l0);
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
if (($addr = $l0 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t759;
if (($addr = $l0 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t760 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t761 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t760) === 0);
if ($t761) { break 1; }
if (($addr = $l0 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t762;
__storeI64($l9 + 344, $l8);
if (($addr = $l0 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 336, $t763);
if (($addr = $l0 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t764 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l0 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t767 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t767;
if (($addr = $l0 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t768 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t769 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t768) === 0);
if ($t769) { break 1; }
if (($addr = $l0 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t770;
__storeI64($l9 + 344, $l8);
if (($addr = $l0 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 336, $t771);
if (($addr = $l0 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
__storeI32($l9 + 328, 1097352);
__storeI64($l9 + 340, 0);
__storeI32($l9 + 348, 0);
} while (false);
if (($addr = $l9 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 408, $t775);
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 400, $t776);
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t777 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 392, $t777);
if (($addr = $l0 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t778;
if (($addr = $l0 + 844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t779 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t779;
__storeI64($l9 + 960, 0);
__storeI64($l9 + 952, 0);
__storeI64($l9 + 944, 0);
F904::run(($l9 + 944) & 0xFFFFFFFF, 1246800, $l1);
do {
$t780 = (($l28 & 255) !== 1);
if ($t780) { break 1; }
F904::run(($l9 + 944) & 0xFFFFFFFF, 1246440, (((($l28 >> 32) & 4294967295)) & 0xFFFFFFFF));
} while (false);
do {
$t781 = ($l23 === 0);
if ($t781) { break 1; }
F904::run(($l9 + 944) & 0xFFFFFFFF, 1247016, $l23);
} while (false);
do {
$t782 = ($l24 === 0);
if ($t782) { break 1; }
F904::run(($l9 + 944) & 0xFFFFFFFF, 1244544, $l24);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1060378, 4);
} while (false);
$l1 = (int)(($l29 === 0));
do {
$t783 = (($l30 & 255) !== 1);
if ($t783) { break 1; }
F904::run(($l9 + 944) & 0xFFFFFFFF, 1246776, (((($l30 >> 32) & 4294967295)) & 0xFFFFFFFF));
} while (false);
do {
$t784 = $l1;
if ($t784) { break 1; }
F901::run(($l9 + 944) & 0xFFFFFFFF, 1247256, ($l1) ? 1298688 : $l38, $l29);
} while (false);
do {
$t785 = ($l22 === 0);
if ($t785) { break 1; }
F98::run(($l9 + 944) & 0xFFFFFFFF, 1091323, 46);
F1984::run(($l9 + 944) & 0xFFFFFFFF, $l22);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1067853, 47);
} while (false);
F2356::run(($l9 + 944) & 0xFFFFFFFF, 1245192, ($l9 + 392) & 0xFFFFFFFF);
F98::run(($l9 + 944) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 272, $t786);
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 264, $t787);
if (($addr = $l9 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 256, $t788);
do {
if (($addr = $l9 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t790 = ($t789 < 1);
if ($t790) { break 1; }
F64::run(($l9 + 392) & 0xFFFFFFFF);
} while (false);
do {
$t791 = $l39;
if ($t791) { break 1; }
F85::run($l38);
} while (false);
F1930::run($l12, $l7, ($l9 + 256) & 0xFFFFFFFF);
F1125::run($l0);
do {
do {
$t792 = ((int)((($l10 & 255) === 0))) & $l21;
if ($t792) { break 1; }
if (($addr = $l0 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t793;
$t794 = __loadI6432U($l0 + 480);
$l3 = $t794;
if (($addr = $l0 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t795 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t795;
if (($addr = $l0 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t796 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t796;
F97::run(($l9 + 944) & 0xFFFFFFFF, __add64(($l8 << (3 & 63)), 256));
F98::run(($l9 + 944) & 0xFFFFFFFF, 1049796, 15);
if (($addr = $l9 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t797 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t798;
$l7 = (int)(($l26 < -6917529027641081856));
if (($addr = $l9 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? (($l9 + 488) & 0xFFFFFFFF) : $t797, ($l7) ? (((($l26 >> 56) & 255)) & 31) : $t799);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
if (($addr = $l9 + 512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t801;
$l7 = (int)(($l26 < -6917529027641081856));
if (($addr = $l9 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? $l40 : $t800, ($l7) ? (((($l26 >> 56) & 255)) & 31) : $t802);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
if (($addr = $l9 + 536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t804;
$l7 = (int)(($l26 < -6917529027641081856));
if (($addr = $l9 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? $l41 : $t803, ($l7) ? (((($l26 >> 56) & 255)) & 31) : $t805);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
if (($addr = $l9 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t807;
$l7 = (int)(($l26 < -6917529027641081856));
if (($addr = $l9 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? (($l9 + 464) & 0xFFFFFFFF) : $t806, ($l7) ? (((($l26 >> 56) & 255)) & 31) : $t808);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
$t809 = __loadI648U($l0 + 560);
F726::run(($l9 + 944) & 0xFFFFFFFF, $t809);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
F726::run(($l9 + 944) & 0xFFFFFFFF, $l11);
F99::run(($l9 + 944) & 0xFFFFFFFF, 124);
F726::run(($l9 + 944) & 0xFFFFFFFF, $l3);
$l1 = (($l8 === 0)) ? 1298688 : $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t810 = ($l8 === 0);
if ($t810) { break 2; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t811 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2519::run(($l9 + 944) & 0xFFFFFFFF, $t811);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t812 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t812;
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t813 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t813;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t814 = ($l8 === 0);
if ($t814) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t816 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l3 = $t816;
$l7 = (int)(($l3 < -6917529027641081856));
$t817 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F98::run(($l9 + 944) & 0xFFFFFFFF, ($l7) ? $l1 : $t815, ($l7) ? (((($l3 >> 56) & 255)) & 31) : $t817);
$t818 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
F2519::run(($l9 + 944) & 0xFFFFFFFF, $t818);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t819 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t819;
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t820 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t820;
F1731::run(($l9 + 24) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $l1, $l8);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t821;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t822;
do {
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t823 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t824 = ($t823 === 0);
if ($t824) { break 1; }
F85::run($l1);
} while (false);
__storeI64($l9 + 376, $l3);
__storeI64($l9 + 384, $l8);
do {
if (($addr = $l9 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t826 = ($t825 < 1);
if ($t826) { break 1; }
F64::run(($l9 + 464) & 0xFFFFFFFF);
} while (false);
F2279::run(($l9 + 488) & 0xFFFFFFFF);
F97::run(($l9 + 352) & 0xFFFFFFFF, 32);
F2416::run(($l9 + 352) & 0xFFFFFFFF, ($l9 + 376) & 0xFFFFFFFF);
F264::run($l9, ($l9 + 352) & 0xFFFFFFFF);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t827 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t827;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t828;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t829;
do {
if (($addr = $l0 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l9 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t833 = ($t832 < 1);
if ($t833) { break 1; }
F64::run(($l9 + 464) & 0xFFFFFFFF);
} while (false);
F2279::run(($l9 + 488) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t835 = ($t834 === 0);
if ($t835) { break 1; }
$t836 = F100::run($l12);
$l2 = $t836;
do {
if (($addr = $l0 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t837;
if (($addr = $l0 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t838 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = (\is_int($v64 = $l8 + $t838) ? $v64 : __add64($l8, $t838));
$t839 = (($l26 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t839) { break 1; }
$l4 = ($l0 + 712) & 0xFFFFFFFF;
$l8 = $l2;
F2099::run($l4, $l8);
do {
if (($addr = $l0 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t840;
$t841 = !(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t841) { break 1; }
if (($addr = $l0 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t842 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t842;
do {
if (($addr = $l0 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t843 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t844 = ($t843 !== 0);
if ($t844) { break 1; }
__storeI64($l9 + 960, 0);
__storeI64($l9 + 952, $l3);
__storeI32($l9 + 948, 0);
__storeI32($l9 + 944, $l1);
F534::run(($l9 + 944) & 0xFFFFFFFF, $l3, $l3, 2601612005);
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t845 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t845;
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t846 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t846;
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 728, $t847);
__storeI64($l0 + 720, $l8);
__storeI32($l0 + 716, 0);
__storeI32($l0 + 712, $l1);
} while (false);
$l15 = ($l0 + 688) & 0xFFFFFFFF;
__storeI64((($l1 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l26);
$t848 = __loadI6432U($l0 + 480);
$l11 = $t848;
F97::run(($l9 + 944) & 0xFFFFFFFF, (\is_int($v64 = $l11 * 11) ? $v64 : __mul64($l11, 11)));
F99::run(($l9 + 944) & 0xFFFFFFFF, 0);
F1628::run(($l9 + 944) & 0xFFFFFFFF, 0);
F718::run(($l9 + 944) & 0xFFFFFFFF, 65535);
$l3 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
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
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t850 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t851 = !(($l8 ^ \PHP_INT_MIN) < ($t850 ^ \PHP_INT_MIN));
if ($t851) { break 4; }
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t852 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t853 = __loadI32((($t852 + $l1) & 0xFFFFFFFF));
$t854 = ($t853 === 0);
if ($t854) { break 4; }
F99::run(($l9 + 944) & 0xFFFFFFFF, 2);
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t855 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t856 = !(($l8 ^ \PHP_INT_MIN) < ($t855 ^ \PHP_INT_MIN));
if ($t856) { break 2; }
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t857 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t858 = __loadI6432U((($t857 + $l1) & 0xFFFFFFFF));
F2519::run(($l9 + 944) & 0xFFFFFFFF, $t858);
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t860 = !(($l8 ^ \PHP_INT_MIN) < ($t859 ^ \PHP_INT_MIN));
if ($t860) { break 3; }
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t862 = __loadI3216U((((($t861 + $l1) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l7 = $t862;
break 5;
} while (false);
__storeI64($l9 + 1200, 0);
__storeI64($l9 + 1192, 0);
__storeI64($l9 + 1184, 0);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1092443, 29);
F726::run(($l9 + 1184) & 0xFFFFFFFF, $l11);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1091370, 7);
if (($addr = $l0 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1984::run(($l9 + 1184) & 0xFFFFFFFF, $t863);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1092152, 7);
if (($addr = $l0 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1984::run(($l9 + 1184) & 0xFFFFFFFF, $t864);
do {
if (($addr = $l0 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t865;
if (($addr = $l0 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t866 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t867 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t866) === 0);
if ($t867) { break 1; }
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1068332, 7);
$l1 = ($l0 + 616) & 0xFFFFFFFF;
if (($addr = $l0 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t868 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t869 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t869;
$l7 = (int)(($l8 < -6917529027641081856));
if (($addr = $l0 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t870 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 1184) & 0xFFFFFFFF, ($l7) ? $l1 : $t868, ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t870);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1068467, 3);
if (($addr = $l0 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t871 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t872 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t872;
$l7 = (int)(($l8 < -6917529027641081856));
if (($addr = $l0 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run(($l9 + 1184) & 0xFFFFFFFF, ($l7) ? $l1 : $t871, ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t873);
F98::run(($l9 + 1184) & 0xFFFFFFFF, 1060380, 2);
} while (false);
if (($addr = $l9 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t874 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t874;
if (($addr = $l9 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t875 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t875;
if (($addr = $l9 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t876 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t876;
if (($addr = $l9 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t877 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t877;
F1914::run(($l9 + 1112) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $l1, $l8, (($l3 === 0)) ? 1298688 : $l7, $l3, 1, $l12);
do {
if (($addr = $l9 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t878 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t879 = ($t878 === 0);
if ($t879) { break 1; }
F85::run($l1);
} while (false);
do {
if (($addr = $l9 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t880 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t881 = ($t880 === 0);
if ($t881) { break 1; }
F85::run($l7);
} while (false);
F1930::run($l12, $l2, ($l9 + 1112) & 0xFFFFFFFF);
F1125::run($l0);
F98::run($l15, 1094164, 10);
F726::run($l15, $l26);
F98::run($l15, 1094904, 7);
break 10;
} while (false);
F48::run(1300806002, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1300806002, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run(($l9 + 944) & 0xFFFFFFFF, 1);
if (($addr = $l0 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t882 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t883 = !(($l8 ^ \PHP_INT_MIN) < ($t882 ^ \PHP_INT_MIN));
if ($t883) { break 3; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t884 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t885 = __loadI64((($t884 + $l1) & 0xFFFFFFFF));
F2519::run(($l9 + 944) & 0xFFFFFFFF, $t885);
$l7 = 0;
} while (false);
F258::run(($l9 + 944) & 0xFFFFFFFF, $l7);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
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
$l3 = (\is_int($v64 = $l27 + -1) ? $v64 : __add64($l27, -1));
$t887 = (($l27 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t887) { break 1; }
if (($addr = $l0 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t888 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t888;
if (($addr = $l0 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t889 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t889;
if (($addr = $l0 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t890 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t890;
$l4 = ($l0 + 712) & 0xFFFFFFFF;
F2099::run($l4, $l3);
if (($addr = $l0 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t891 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = (\is_int($v64 = $l8 + $t891) ? $v64 : __add64($l8, $t891));
$t892 = (($l25 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t892) { break 2; }
$l17 = ($l0 + 616) & 0xFFFFFFFF;
$l7 = ($l0 + 688) & 0xFFFFFFFF;
F1422::run($l7, 1244688, $l27);
F98::run($l7, 1097322, 21);
$l2 = ($l9 + 953) & 0xFFFFFFFF;
$l26 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t893 = ($l26 === $l27);
if ($t893) { break 2; }
if (($addr = $l0 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t894 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t895 = !(($l26 ^ \PHP_INT_MIN) < ($t894 ^ \PHP_INT_MIN));
if ($t895) { break 5; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t896 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
__storeI328($l1, (((__add64(((\is_int($v64 = $l11 * 246) ? $v64 : __mul64($l11, 246))), $l3)) & 0xFFFFFFFF)) | 48);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = $l11;
continue 1;
}
} while (false);
F212::run($l7, ($l9 + 944) & 0xFFFFFFFF, 10);
F98::run($l7, 1097311, 10);
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
continue 1;
}
} while (false);
F1422::run($l7, 1245072, $l27);
F904::run($l7, 1245120, $l16);
F904::run($l7, 1245696, $l15);
do {
if (($addr = $l0 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t899 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t899;
if (($addr = $l0 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t900 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t901 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t900) === 0);
if ($t901) { break 1; }
F98::run($l7, 1068332, 7);
if (($addr = $l0 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t902 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t903 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t903;
$l1 = (int)(($l8 < -6917529027641081856));
$l4 = ($l1) ? $l17 : $t902;
if (($addr = $l0 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t904 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t904;
F98::run($l7, $l4, $l8);
F98::run($l7, 1068467, 3);
F98::run($l7, $l4, $l8);
F98::run($l7, 1060380, 2);
} while (false);
F1422::run($l7, 1247400, $l25);
F98::run($l7, 1094904, 7);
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
