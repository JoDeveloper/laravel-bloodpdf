<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F886 {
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
$l2 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 256) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 416, $l3);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 408, $t1);
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 400, $t2);
F670::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF);
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l2 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l2 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 452, $l6);
__storeI32($l2 + 448, $l1);
__storeI64($l2 + 464, $l4);
__storeI64($l2 + 456, $l5);
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$t8 = ($l3 !== 4);
if ($t8) { break 1; }
$t9 = __loadI32((($l6) ? (($l2 + 448) & 0xFFFFFFFF) : $l1));
$t10 = ($t9 !== 1701736302);
if ($t10) { break 1; }
$l5 = 1;
$l3 = 0;
$t11 = ($l4 < 1);
if ($t11) { break 2; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t12 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1244304);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235328);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$t16 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235232);
$t17 = $t16 & 1;
if ($t17) { break 1; }
$t18 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235808);
$t19 = $t18 & 1;
if ($t19) { break 1; }
$t20 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235160);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$t22 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235520);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235712);
$t25 = $t24 & 1;
if ($t25) { break 1; }
$t26 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235472);
$t27 = $t26 & 1;
if ($t27) { break 1; }
$t28 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235424);
$t29 = $t28 & 1;
if ($t29) { break 1; }
$t30 = F66::run(($l2 + 448) & 0xFFFFFFFF, 1235760);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 2; }
} while (false);
$t32 = F887::run(($l2 + 448) & 0xFFFFFFFF, 1244328);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
F97::run(($l2 + 520) & 0xFFFFFFFF, (\is_int($v64 = $l3 + 16) ? $v64 : __add64($l3, 16)));
$l7 = (($l4 < -6917529027641081856)) ? (($l2 + 448) & 0xFFFFFFFF) : $l1;
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t34 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$l9 = ($l4 & 0xFFFFFFFF);
$l1 = ($l7 + $l9) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t35;
do {
$t36 = ($l4 === 0);
if ($t36) { break 1; }
$t37 = __loadI328U((($l8 + $l9) & 0xFFFFFFFF));
$l9 = $t37;
$t38 = ((int)(($l9 !== 46))) & ((int)((((($l9 + 4294967248) & 0xFFFFFFFF) & 255) > 9)));
if ($t38) { break 1; }
$t39 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t39) { break 1; }
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t40 = ($l3 !== $l5);
if ($t40) { break 1; }
$l5 = $l3;
break 5;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = (((($t41 + 4294967199) & 0xFFFFFFFF) & 255) > 25);
if ($t42) { break 4; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
F99::run(($l2 + 520) & 0xFFFFFFFF, $l6);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 3;
} while (false);
if (($addr = $l2 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t43;
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t44;
F639::run(($l2 + 32) & 0xFFFFFFFF, (($l4 === 0)) ? 1298688 : $l9, $l4);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t45;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t46;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t47;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
do {
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 === 0);
if ($t50) { break 1; }
F85::run($l9);
} while (false);
__storeI32($l2 + 376, $l6);
__storeI32($l2 + 380, $l1);
__storeI64($l2 + 384, $l5);
__storeI64($l2 + 392, $l4);
do {
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F888::run(($l2 + 424) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
do {
$t53 = ($l4 < 1);
if ($t53) { break 1; }
F64::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
do {
if (($addr = $l2 + 424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = ($t54 === 1);
if ($t55) { break 1; }
$l3 = 0;
break 5;
} while (false);
$l3 = 0;
if (($addr = $l2 + 440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$t57 = $t56 & 1;
if ($t57) { break 4; }
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t58;
$l5 = 1;
break 4;
} while (false);
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, $l4, $l5);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t59;
__storeI64($l2 + 512, $l10);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t60;
__storeI64($l2 + 504, $l4);
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t61;
__storeI32($l2 + 500, $l6);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t62;
__storeI32($l2 + 496, $l1);
do {
$l9 = (int)(($l10 < -6917529027641081856));
$l11 = __add64((($l9) ? (((($l10 >> 56) & 255)) & 31) : $l4), -3);
$t63 = ((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t63) { break 1; }
$l9 = ($l9) ? (($l2 + 496) & 0xFFFFFFFF) : $l1;
do {
do {
do {
do {
do {
$t64 = ($l11 & 0xFFFFFFFF);
if ($t64 === 0) { break 1; } elseif ($t64 === 1) { break 2; } else { break 1; }
} while (false);
$t65 = __loadI648U((($l9 + 1) & 0xFFFFFFFF));
$t66 = __loadI648U($l9);
$t67 = __loadI648U((($l9 + 2) & 0xFFFFFFFF));
$l11 = (($t65 << (8 & 63)) | $t66) | ($t67 << (16 & 63));
$t68 = ($l11 === 6578546);
if ($t68) { break 2; }
$t69 = ($l11 !== 6776164);
if ($t69) { break 5; }
$l4 = 2;
$l1 = 1088359;
$t70 = ($l10 >= 1);
if ($t70) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t71;
$t72 = ($l9 === 1684107879);
if ($t72) { break 1; }
$t73 = ($l9 !== 1852994932);
if ($t73) { break 5; }
$l4 = 4;
$l1 = 1088390;
$t74 = ($l10 >= 1);
if ($t74) { break 3; }
break 4;
} while (false);
$l4 = 4;
$l1 = 1087879;
$t75 = ($l10 >= 1);
if ($t75) { break 2; }
break 3;
} while (false);
$l4 = 18;
$l1 = 1088219;
$t76 = ($l10 < 1);
if ($t76) { break 2; }
} while (false);
F64::run(($l2 + 496) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l6 = 0;
} while (false);
__storeI32($l2 + 476, $l6);
__storeI64($l2 + 488, $l10);
__storeI64($l2 + 480, $l4);
$l6 = (int)(($l10 < -6917529027641081856));
$l4 = ($l6) ? (((($l10 >> 56) & 255)) & 31) : $l4;
__storeI32($l2 + 472, $l1);
$l1 = ($l6) ? (($l2 + 472) & 0xFFFFFFFF) : $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l4 === 0);
if ($t77) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
F99::run(($l2 + 520) & 0xFFFFFFFF, $t78);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = $l5;
$t79 = ($l10 < 1);
if ($t79) { continue 1; }
F64::run(($l2 + 472) & 0xFFFFFFFF);
$l4 = $l5;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t80 = F887::run(($l2 + 448) & 0xFFFFFFFF, 1228608);
$t81 = (($t80 & 1) === 0);
if ($t81) { break 1; }
$l4 = (\is_int($v64 = $l3 + -3) ? $v64 : __add64($l3, -3));
$t82 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t82) { break 2; }
F67::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t83;
__storeI64($l2 + 368, $l4);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 360, $t84);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 352, $t85);
do {
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F889::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t88;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t89;
$t90 = ($l4 < 1);
if ($t90) { break 6; }
F64::run(($l2 + 352) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t91 = F887::run(($l2 + 448) & 0xFFFFFFFF, 1228560);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 1; }
$l4 = (\is_int($v64 = $l3 + -4) ? $v64 : __add64($l3, -4));
$t93 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t93) { break 3; }
F67::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t94;
__storeI64($l2 + 344, $l4);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 336, $t95);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 328, $t96);
do {
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = ($t97 < 1);
if ($t98) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F889::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t99;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t100;
do {
$t101 = ($l4 < 1);
if ($t101) { break 1; }
F64::run(($l2 + 328) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (0.9))))[1]) : 0;
$l5 = $l1;
break 6;
} while (false);
do {
$t102 = F887::run(($l2 + 448) & 0xFFFFFFFF, 1228584);
$t103 = (($t102 & 1) === 0);
if ($t103) { break 1; }
$l4 = (\is_int($v64 = $l3 + -3) ? $v64 : __add64($l3, -3));
$t104 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t104) { break 4; }
F67::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t105;
__storeI64($l2 + 320, $l4);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 312, $t106);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 304, $t107);
do {
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F889::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t110;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t111;
do {
$t112 = ($l4 < 1);
if ($t112) { break 1; }
F64::run(($l2 + 304) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (57.29577951308232))))[1]) : 0;
$l5 = $l1;
break 6;
} while (false);
$t113 = F887::run(($l2 + 448) & 0xFFFFFFFF, 1228488);
$t114 = $t113 & 1;
if ($t114) { break 4; }
F889::run(($l2 + 216) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t115;
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t116;
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 < 1);
if ($t118) { break 5; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
break 5;
} while (false);
F45::run(1291196051, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1291196051, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1291196051, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l4 = (\is_int($v64 = $l3 + -4) ? $v64 : __add64($l3, -4));
$t119 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t119) { break 1; }
F67::run(($l2 + 192) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF, 0, $l4);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t120;
__storeI64($l2 + 296, $l4);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 288, $t121);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 280, $t122);
do {
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = ($t123 < 1);
if ($t124) { break 1; }
F64::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
F889::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t125;
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t126;
do {
$t127 = ($l4 < 1);
if ($t127) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l3 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (360.0))))[1]) : 0;
$l5 = $l1;
break 2;
} while (false);
F45::run(1291196051, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 544) & 0xFFFFFFFF;
}
}
