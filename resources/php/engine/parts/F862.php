<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F862 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
do {
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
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
$l6 = ($l0 + $l4) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 6; } elseif ($t3 === 6) { break 7; } elseif ($t3 === 7) { break 8; } elseif ($t3 === 8) { break 9; } elseif ($t3 === 9) { break 10; } elseif ($t3 === 10) { break 11; } elseif ($t3 === 11) { break 12; } elseif ($t3 === 12) { break 13; } elseif ($t3 === 13) { break 14; } elseif ($t3 === 14) { break 15; } elseif ($t3 === 15) { break 16; } else { break 1; }
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 28; }
$t6 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t6;
$t7 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
$l3 = ($l8) ? (((($l3 >> 56) & 255)) & 31) : $t7;
$t8 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t8;
$t9 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t10 = ($l3 === (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t9));
if ($t10) { break 24; }
break 28;
} while (false);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 1);
if ($t12) { break 26; }
break 24;
} while (false);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 !== 2);
if ($t14) { break 25; }
break 23;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 3);
if ($t16) { break 25; }
$t17 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t17;
$t18 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
$l3 = ($l8) ? (((($l3 >> 56) & 255)) & 31) : $t18;
$t19 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t19;
$t20 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t21 = ($l3 === (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t20));
if ($t21) { break 20; }
break 25;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 !== 4);
if ($t23) { break 24; }
$t24 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t24;
$t25 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t25;
$t26 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t26;
$t27 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t28 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t27));
if ($t28) { break 18; }
break 24;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t29 !== 5);
if ($t30) { break 23; }
$t31 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t31;
$t32 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t32;
$t33 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t33;
$t34 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t35 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t34));
if ($t35) { break 16; }
break 23;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 !== 6);
if ($t37) { break 22; }
$t38 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t38;
$t39 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t39;
$t40 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t40;
$t41 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t42 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t41));
if ($t42) { break 14; }
break 22;
} while (false);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = ($t43 !== 7);
if ($t44) { break 20; }
break 18;
} while (false);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 !== 8);
if ($t46) { break 19; }
break 17;
} while (false);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 !== 9);
if ($t48) { break 18; }
break 16;
} while (false);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = ($t49 !== 10);
if ($t50) { break 17; }
break 15;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 !== 11);
if ($t52) { break 17; }
$t53 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t53;
$t54 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t54;
$t55 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t55;
$t56 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t57 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t56));
if ($t57) { break 8; }
break 17;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = ($t58 !== 12);
if ($t59) { break 16; }
$t60 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t60;
$t61 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t61;
$t62 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t62;
$t63 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t64 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t63));
if ($t64) { break 6; }
break 16;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = ($t65 !== 13);
if ($t66) { break 15; }
$t67 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t67;
$t68 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t68;
$t69 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t69;
$t70 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t71 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t70));
if ($t71) { break 4; }
break 15;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 !== 14);
if ($t73) { break 14; }
$t74 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t74;
$t75 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = (int)(($l3 < -6917529027641081856));
$l3 = ($l11) ? (((($l3 >> 56) & 255)) & 31) : $t75;
$t76 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t76;
$t77 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l12 = (int)(($l9 < -6917529027641081856));
$t78 = ($l3 === (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t77));
if ($t78) { break 2; }
break 14;
} while (false);
$l7 = 0;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$t80 = ($t79 !== 15);
if ($t80) { break 13; }
$t81 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$l3 = $t81;
$t82 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l10 = (int)(($l3 < -6917529027641081856));
$l3 = ($l10) ? (((($l3 >> 56) & 255)) & 31) : $t82;
$t83 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $t83;
$t84 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l8 = (int)(($l9 < -6917529027641081856));
$t85 = ($l3 !== (($l8) ? (((($l9 >> 56) & 255)) & 31) : $t84));
if ($t85) { break 13; }
$t86 = ($l3 === 0);
if ($t86) { break 10; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t89 = F21::run(($l10) ? $l6 : $t87, ($l8) ? $l5 : $t88, ($l3 & 0xFFFFFFFF));
$t90 = $t89;
if ($t90) { break 13; }
break 10;
} while (false);
$t91 = __loadI328U((($l6 + 56) & 0xFFFFFFFF));
$l10 = $t91;
$t92 = __loadI328U((($l5 + 56) & 0xFFFFFFFF));
$l8 = $t92;
do {
$t93 = ($l3 === 0);
if ($t93) { break 1; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t95 = ($l11) ? $l13 : $t94;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t97 = F21::run($t95, ($l12) ? $l11 : $t96, ($l3 & 0xFFFFFFFF));
$t98 = $t97;
if ($t98) { break 13; }
} while (false);
$t99 = __loadI64((($l6 + 48) & 0xFFFFFFFF));
$l3 = $t99;
$t100 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t100;
$t101 = __loadI64((($l5 + 48) & 0xFFFFFFFF));
$l9 = $t101;
$t102 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t103 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t102));
if ($t103) { break 12; }
do {
$t104 = ($l3 === 0);
if ($t104) { break 1; }
$l6 = ($l6 + 32) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 32) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t107 = F21::run(($l12) ? $l6 : $t105, ($l11) ? $l5 : $t106, ($l3 & 0xFFFFFFFF));
$l5 = $t107;
$t108 = (($l10 & 255) !== ($l8 & 255));
if ($t108) { break 13; }
$t109 = $l5;
if ($t109) { break 13; }
break 10;
} while (false);
$t110 = (($l10 & 255) !== ($l8 & 255));
if ($t110) { break 12; }
break 9;
} while (false);
$t111 = __loadI328U((($l6 + 104) & 0xFFFFFFFF));
$l10 = $t111;
$t112 = __loadI328U((($l5 + 104) & 0xFFFFFFFF));
$l8 = $t112;
do {
$t113 = ($l3 === 0);
if ($t113) { break 1; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t115 = ($l11) ? $l13 : $t114;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t117 = F21::run($t115, ($l12) ? $l11 : $t116, ($l3 & 0xFFFFFFFF));
$t118 = $t117;
if ($t118) { break 12; }
} while (false);
$t119 = __loadI64((($l6 + 48) & 0xFFFFFFFF));
$l3 = $t119;
$t120 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t120;
$t121 = __loadI64((($l5 + 48) & 0xFFFFFFFF));
$l9 = $t121;
$t122 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t123 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t122));
if ($t123) { break 11; }
do {
$t124 = ($l3 === 0);
if ($t124) { break 1; }
$l13 = ($l6 + 32) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t126 = ($l12) ? $l13 : $t125;
$l12 = ($l5 + 32) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t128 = F21::run($t126, ($l11) ? $l12 : $t127, ($l3 & 0xFFFFFFFF));
$t129 = $t128;
if ($t129) { break 12; }
} while (false);
$t130 = __loadI64((($l6 + 72) & 0xFFFFFFFF));
$l3 = $t130;
$t131 = __loadI64((($l6 + 64) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t131;
$t132 = __loadI64((($l5 + 72) & 0xFFFFFFFF));
$l9 = $t132;
$t133 = __loadI64((($l5 + 64) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t134 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t133));
if ($t134) { break 11; }
do {
$t135 = ($l3 === 0);
if ($t135) { break 1; }
$l13 = ($l6 + 56) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t137 = ($l12) ? $l13 : $t136;
$l12 = ($l5 + 56) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t139 = F21::run($t137, ($l11) ? $l12 : $t138, ($l3 & 0xFFFFFFFF));
$t140 = $t139;
if ($t140) { break 12; }
} while (false);
$t141 = __loadI64((($l6 + 96) & 0xFFFFFFFF));
$l3 = $t141;
$t142 = __loadI64((($l6 + 88) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t142;
$t143 = __loadI64((($l5 + 96) & 0xFFFFFFFF));
$l9 = $t143;
$t144 = __loadI64((($l5 + 88) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t145 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t144));
if ($t145) { break 11; }
do {
$t146 = ($l3 === 0);
if ($t146) { break 1; }
$l6 = ($l6 + 80) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 80) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t149 = F21::run(($l12) ? $l6 : $t147, ($l11) ? $l5 : $t148, ($l3 & 0xFFFFFFFF));
$t150 = $t149;
if ($t150) { break 12; }
$t151 = (($l10 & 255) !== ($l8 & 255));
if ($t151) { break 12; }
break 9;
} while (false);
$t152 = (($l10 & 255) !== ($l8 & 255));
if ($t152) { break 11; }
break 8;
} while (false);
$t153 = __loadI328U((($l6 + 80) & 0xFFFFFFFF));
$l10 = $t153;
$t154 = __loadI328U((($l5 + 80) & 0xFFFFFFFF));
$l8 = $t154;
do {
$t155 = ($l3 === 0);
if ($t155) { break 1; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t157 = ($l11) ? $l13 : $t156;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t159 = F21::run($t157, ($l12) ? $l11 : $t158, ($l3 & 0xFFFFFFFF));
$t160 = $t159;
if ($t160) { break 11; }
} while (false);
$t161 = __loadI64((($l6 + 48) & 0xFFFFFFFF));
$l3 = $t161;
$t162 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t162;
$t163 = __loadI64((($l5 + 48) & 0xFFFFFFFF));
$l9 = $t163;
$t164 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t165 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t164));
if ($t165) { break 10; }
do {
$t166 = ($l3 === 0);
if ($t166) { break 1; }
$l13 = ($l6 + 32) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t168 = ($l12) ? $l13 : $t167;
$l12 = ($l5 + 32) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t170 = F21::run($t168, ($l11) ? $l12 : $t169, ($l3 & 0xFFFFFFFF));
$t171 = $t170;
if ($t171) { break 11; }
} while (false);
$t172 = __loadI64((($l6 + 72) & 0xFFFFFFFF));
$l3 = $t172;
$t173 = __loadI64((($l6 + 64) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t173;
$t174 = __loadI64((($l5 + 72) & 0xFFFFFFFF));
$l9 = $t174;
$t175 = __loadI64((($l5 + 64) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t176 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t175));
if ($t176) { break 10; }
do {
$t177 = ($l3 === 0);
if ($t177) { break 1; }
$l6 = ($l6 + 56) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 56) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t180 = F21::run(($l12) ? $l6 : $t178, ($l11) ? $l5 : $t179, ($l3 & 0xFFFFFFFF));
$t181 = $t180;
if ($t181) { break 11; }
$t182 = (($l10 & 255) !== ($l8 & 255));
if ($t182) { break 11; }
break 8;
} while (false);
$t183 = (($l10 & 255) !== ($l8 & 255));
if ($t183) { break 10; }
break 7;
} while (false);
$t184 = __loadI328U((($l6 + 32) & 0xFFFFFFFF));
$l10 = $t184;
$t185 = __loadI328U((($l5 + 32) & 0xFFFFFFFF));
$l8 = $t185;
do {
$t186 = ($l3 === 0);
if ($t186) { break 1; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t189 = F21::run(($l11) ? $l6 : $t187, ($l12) ? $l5 : $t188, ($l3 & 0xFFFFFFFF));
$l5 = $t189;
$t190 = (($l10 & 255) !== ($l8 & 255));
if ($t190) { break 10; }
$t191 = $l5;
if ($t191) { break 10; }
break 7;
} while (false);
$t192 = (($l10 & 255) !== ($l8 & 255));
if ($t192) { break 9; }
break 6;
} while (false);
$t193 = __loadI328U((($l6 + 56) & 0xFFFFFFFF));
$l10 = $t193;
$t194 = __loadI328U((($l5 + 56) & 0xFFFFFFFF));
$l8 = $t194;
do {
$t195 = ($l3 === 0);
if ($t195) { break 1; }
$l13 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t197 = ($l11) ? $l13 : $t196;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t199 = F21::run($t197, ($l12) ? $l11 : $t198, ($l3 & 0xFFFFFFFF));
$t200 = $t199;
if ($t200) { break 9; }
} while (false);
$t201 = __loadI64((($l6 + 48) & 0xFFFFFFFF));
$l3 = $t201;
$t202 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l12 = (int)(($l3 < -6917529027641081856));
$l3 = ($l12) ? (((($l3 >> 56) & 255)) & 31) : $t202;
$t203 = __loadI64((($l5 + 48) & 0xFFFFFFFF));
$l9 = $t203;
$t204 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l11 = (int)(($l9 < -6917529027641081856));
$t205 = ($l3 !== (($l11) ? (((($l9 >> 56) & 255)) & 31) : $t204));
if ($t205) { break 8; }
do {
$t206 = ($l3 === 0);
if ($t206) { break 1; }
$l6 = ($l6 + 32) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 32) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t209 = F21::run(($l12) ? $l6 : $t207, ($l11) ? $l5 : $t208, ($l3 & 0xFFFFFFFF));
$t210 = $t209;
if ($t210) { break 9; }
$t211 = (($l10 & 255) !== ($l8 & 255));
if ($t211) { break 9; }
break 6;
} while (false);
$t212 = (($l10 & 255) !== ($l8 & 255));
if ($t212) { break 8; }
break 5;
} while (false);
$t213 = __loadI328U((($l6 + 32) & 0xFFFFFFFF));
$l10 = $t213;
$t214 = __loadI328U((($l5 + 32) & 0xFFFFFFFF));
$l8 = $t214;
do {
$t215 = ($l3 === 0);
if ($t215) { break 1; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t218 = F21::run(($l11) ? $l6 : $t216, ($l12) ? $l5 : $t217, ($l3 & 0xFFFFFFFF));
$t219 = $t218;
if ($t219) { break 8; }
$t220 = (($l10 & 255) !== ($l8 & 255));
if ($t220) { break 8; }
break 5;
} while (false);
$t221 = (($l10 & 255) !== ($l8 & 255));
if ($t221) { break 7; }
break 4;
} while (false);
$t222 = __loadI328U((($l6 + 32) & 0xFFFFFFFF));
$l10 = $t222;
$t223 = __loadI328U((($l5 + 32) & 0xFFFFFFFF));
$l8 = $t223;
do {
$t224 = ($l3 === 0);
if ($t224) { break 1; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t227 = F21::run(($l11) ? $l6 : $t225, ($l12) ? $l5 : $t226, ($l3 & 0xFFFFFFFF));
$l5 = $t227;
$t228 = (($l10 & 255) !== ($l8 & 255));
if ($t228) { break 7; }
$t229 = $l5;
if ($t229) { break 7; }
break 4;
} while (false);
$t230 = (($l10 & 255) !== ($l8 & 255));
if ($t230) { break 6; }
break 3;
} while (false);
$t231 = ($l3 === 0);
if ($t231) { break 2; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t234 = F21::run(($l8) ? $l6 : $t232, ($l10) ? $l5 : $t233, ($l3 & 0xFFFFFFFF));
$t235 = $t234;
if ($t235) { break 5; }
break 2;
} while (false);
$t236 = ($l3 === 0);
if ($t236) { break 1; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t239 = F21::run(($l8) ? $l6 : $t237, ($l10) ? $l5 : $t238, ($l3 & 0xFFFFFFFF));
$t240 = $t239;
if ($t240) { break 4; }
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 0;
} while (false);
return $l7;
}
}
