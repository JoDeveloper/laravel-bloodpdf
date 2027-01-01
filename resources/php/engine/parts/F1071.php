<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1071 {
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
$l3 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 528) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 312) & 0xFFFFFFFF, 0, 48);
F65::run(($l3 + 200) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 792, $t0);
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 784, $t1);
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 776, $t2);
F670::run(($l3 + 176) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l3 + 768, $l5);
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l3 + 760, $l6);
if (($addr = $l3 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 756, $t5);
if (($addr = $l3 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
__storeI32($l3 + 752, $l1);
do {
$l7 = (int)(($l5 < -6917529027641081856));
$t7 = ((($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l7) ? (($l3 + 752) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 752) & 0xFFFFFFFF);
} while (false);
do {
do {
$t10 = ($l4 === 0);
if ($t10) { break 1; }
do {
if (($addr = $l3 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l4);
F85::run($t15);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l4);
F85::run($t18);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
if (($addr = $l0 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t19, $t20, $t21);
__storeI64($l0 + 2184, 0);
__storeI64($l0 + 2176, 0);
__storeI64($l0 + 2168, 0);
$l4 = 1;
break 2;
} while (false);
do {
do {
do {
do {
$t22 = F341::run(($l3 + 776) & 0xFFFFFFFF, 1235208);
$t23 = $t22 & 1;
if ($t23) { break 1; }
$t24 = F341::run(($l3 + 776) & 0xFFFFFFFF, 1235640);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
F688::run(($l3 + 288) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 47);
do {
if (($addr = $l3 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
do {
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t28;
$t29 = ($l8 === 0);
if ($t29) { break 1; }
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t30;
if (($addr = $l3 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
F65::run(($l3 + 56) & 0xFFFFFFFF, $l10);
__storeI64($l3 + 704, 0);
__storeI64($l3 + 712, 0);
__storeI64($l3 + 720, 0);
__storeI64($l3 + 680, 0);
__storeI64($l3 + 688, 0);
__storeI64($l3 + 696, 0);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t32;
__storeI64($l3 + 744, $l6);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t33;
__storeI64($l3 + 736, $l11);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 728, $t34);
$l11 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l11;
$l12 = ($l3 + 632) & 0xFFFFFFFF;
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
do {
$t35 = !(($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
if (($addr = $l3 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t37;
$l14 = (((($l13 < -6917529027641081856)) ? (($l3 + 728) & 0xFFFFFFFF) : $t36) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = ($l14 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l14;
$l1 = $l15;
$l6 = $l5;
$t38 = ($l11 === $l6);
if ($t38) { break 2; }
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t39;
$t40 = ($l7 > 32);
if ($t40) { break 1; }
$l15 = ($l1 + 1) & 0xFFFFFFFF;
$l14 = ($l4 + 1) & 0xFFFFFFFF;
$t41 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t41) { continue 2; }
} while (false);
break;
}
$t42 = ($l7 === 34);
if ($t42) { break 5; }
$t43 = ($l7 === 39);
if ($t43) { break 5; }
$t44 = ($l7 !== 91);
if ($t44) { break 10; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t45 = (($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t45) { break 1; }
$l5 = $l11;
break 2;
} while (false);
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = ($t46 !== 93);
if ($t47) { break 2; }
$l5 = $l6;
} while (false);
$l5 = __add64($l5, (((int)((($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))));
continue 13;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$t48 = ($l13 >= 1);
if ($t48) { break 2; }
break 3;
} while (false);
if (($addr = $l3 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 < 1);
if ($t50) { break 2; }
} while (false);
F64::run(($l3 + 728) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
if (($addr = $l3 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t51;
$t52 = ($l5 === 0);
if ($t52) { break 1; }
if (($addr = $l3 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t54 = F1085::run($t53, $l5);
$t55 = (($t54 & 1) === 0);
if ($t55) { break 1; }
if (($addr = $l0 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t56, $t57, $t58);
if (($addr = $l3 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2184, $t59);
if (($addr = $l3 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2176, $t60);
if (($addr = $l3 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2168, $t61);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI6432U($l4);
F85::run($t64);
} while (false);
if (($addr = $l3 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t65);
if (($addr = $l3 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t66);
if (($addr = $l3 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t67);
__storeI3216($l0 + 3077, 0);
$t68 = ($l8 === 1);
if ($t68) { break 2; }
F1101::run(($l3 + 528) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF, $l2);
F344::run($l10, $l8, $l9);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
$l1 = ((($l3 + 528) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 === 0);
if ($t70) { break 1; }
$t71 = __loadI6432U($l4);
F85::run($t71);
} while (false);
if (($addr = $l3 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t72);
if (($addr = $l3 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t73);
if (($addr = $l3 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t74);
if (($addr = $l0 + 2096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t75, $t76, $t77);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2112, $t78);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2104, $t79);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2096, $t80);
break 3;
} while (false);
do {
if (($addr = $l3 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t81 === 0);
if ($t82) { break 1; }
$t83 = __loadI6432U($l3 + 680);
F85::run($t83);
} while (false);
if (($addr = $l3 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t84, $l5, $t85);
break 4;
} while (false);
F344::run($l10, 1, $l9);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$t88 = __loadI6432U($l4);
F85::run($t88);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
if (($addr = $l0 + 2096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t89, $t90, $t91);
__storeI64($l0 + 2112, 0);
__storeI64($l0 + 2104, 0);
__storeI64($l0 + 2096, 0);
} while (false);
if (($addr = $l0 + 2120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t92, $t93, $t94);
__storeI64($l0 + 2136, 0);
__storeI64($l0 + 2128, 0);
__storeI64($l0 + 2120, 0);
$l4 = 1;
break 12;
} while (false);
$l13 = ((($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l5;
$l6 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t95 = !(($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t95) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$t97 = ($t96 !== $l7);
if ($t97) { break 2; }
$l13 = $l6;
} while (false);
F67::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 728) & 0xFFFFFFFF, $l5, $l13);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 672, $t98);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 664, $t99);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 656, $t100);
F1086::run(($l3 + 624) & 0xFFFFFFFF, ($l3 + 656) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 < 1);
if ($t102) { break 1; }
F64::run(($l3 + 656) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
$t104 = ($t103 === 0);
if ($t104) { break 3; }
$t105 = F74::run(($l3 + 704) & 0xFFFFFFFF, 24, 219832361);
$l4 = $t105;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t106);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t107);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t108);
if (($addr = $l3 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)((($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
$l4 = (((((($t110 < -6917529027641081856)) ? (($l3 + 728) & 0xFFFFFFFF) : $t109) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l13 + $l1) ? $v64 : __add64($l13, $l1));
$l5 = ((($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t111 = ($l5 === $l6);
if ($t111) { break 8; }
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t112;
$t113 = ($l1 > 32);
if ($t113) { break 1; }
$t114 = (((((__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0);
if ($t114) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 2;
} while (false);
break;
}
$t115 = ($l1 === 34);
if ($t115) { break 6; }
$t116 = ($l1 === 39);
if ($t116) { break 6; }
$t117 = ($l1 === 91);
if ($t117) { break 6; }
$l13 = ((($l6 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l6;
$l1 = 0;
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t118 = (($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t118) { break 1; }
$l5 = $l13;
break 7;
} while (false);
do {
do {
do {
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t119;
$t120 = ($l7 !== 40);
if ($t120) { break 1; }
$l7 = ($l1 + 1) & 0xFFFFFFFF;
$t121 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < ($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1));
if ($t121) { break 2; }
$l1 = $l7;
break 4;
} while (false);
do {
$t122 = ($l7 !== 41);
if ($t122) { break 1; }
$t123 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > __s32(0));
if ($t123) { break 3; }
} while (false);
$t124 = $l1;
if ($t124) { break 3; }
do {
$t125 = ($l7 > 32);
if ($t125) { break 1; }
$t126 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t126) { break 10; }
} while (false);
$t127 = ($l7 === 34);
if ($t127) { break 9; }
$t128 = ($l7 === 39);
if ($t128) { break 9; }
$l1 = 0;
$t129 = ($l7 === 91);
if ($t129) { break 9; }
break 3;
} while (false);
F45::run(109916180, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l3 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 === 0);
if ($t131) { break 1; }
$t132 = __loadI6432U($l3 + 680);
F85::run($t132);
} while (false);
if (($addr = $l3 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t133, $t134, $t135);
if (($addr = $l3 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t137 = ($t136 < 1);
if ($t137) { break 1; }
F64::run(($l3 + 728) & 0xFFFFFFFF);
} while (false);
F344::run($l10, $l8, $l9);
break 8;
} while (false);
F67::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 728) & 0xFFFFFFFF, $l6, $l5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 616, $t138);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 608, $t139);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 600, $t140);
F1073::run(($l3 + 576) & 0xFFFFFFFF, ($l3 + 600) & 0xFFFFFFFF, $l2);
do {
if (($addr = $l3 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l3 + 600) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l3 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 === 0);
if ($t144) { break 1; }
if (($addr = $l3 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t145;
__copy($__bloodpdfEngineM, ($l3 + 224) & 0xFFFFFFFF, $l4, 64);
do {
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 === 0);
if ($t147) { break 1; }
F85::run($l4);
} while (false);
$t148 = F68::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
__copy($__bloodpdfEngineM, $t148, ($l3 + 224) & 0xFFFFFFFF, 64);
continue 5;
} while (false);
do {
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l3 + 576);
F85::run($t151);
} while (false);
$t152 = F803::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
$l4 = $t152;
__fill($__bloodpdfEngineM, $l4, 0, 64);
__storeI3216($l4 + 54, 257);
if (($addr = $l3 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 688, (\is_int($v64 = $t153 + 1) ? $v64 : __add64($t153, 1)));
continue 4;
} while (false);
$l5 = $l6;
} while (false);
$t154 = F803::run(($l3 + 680) & 0xFFFFFFFF, 64, 219832361);
$l4 = $t154;
__fill($__bloodpdfEngineM, $l4, 0, 64);
__storeI3216($l4 + 54, 257);
if (($addr = $l3 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 688, (\is_int($v64 = $t155 + 1) ? $v64 : __add64($t155, 1)));
continue 2;
} while (false);
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
F48::run(109916180, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F688::run(($l3 + 504) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 47);
do {
if (($addr = $l3 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F64::run(($l3 + 776) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t158;
if (($addr = $l3 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t159;
$t160 = ($l5 === 2);
if ($t160) { break 2; }
if (($addr = $l3 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l5, $t161);
} while (false);
$l4 = 0;
break 2;
} while (false);
F65::run(($l3 + 152) & 0xFFFFFFFF, $l4);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t162;
__storeI64($l3 + 496, $l11);
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 488, $t163);
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 480, $t164);
F65::run(($l3 + 128) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t165;
__storeI64($l3 + 472, $l13);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 464, $t166);
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 456, $t167);
if (($addr = $l3 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t168);
F670::run(($l3 + 104) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t169;
__storeI64($l3 + 448, $l5);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t170;
__storeI64($l3 + 440, $l8);
if (($addr = $l3 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 436, $t171);
if (($addr = $l3 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t172;
__storeI32($l3 + 432, $l4);
F670::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t173;
__storeI64($l3 + 424, $l6);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t174;
__storeI64($l3 + 416, $l9);
if (($addr = $l3 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 412, $t175);
if (($addr = $l3 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t176;
__storeI32($l3 + 408, $l1);
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l8;
$t177 = ($l8 !== 7);
if ($t177) { break 1; }
$t178 = F21::run(($l7) ? (($l3 + 432) & 0xFFFFFFFF) : $l4, 1059442, 7);
$t179 = $t178;
if ($t179) { break 1; }
$l15 = 1;
break 2;
} while (false);
$l15 = 1;
$t180 = F66::run(($l3 + 432) & 0xFFFFFFFF, 1231128);
$t181 = $t180 & 1;
if ($t181) { break 1; }
$t182 = F66::run(($l3 + 432) & 0xFFFFFFFF, 1231200);
$l15 = $t182;
} while (false);
do {
do {
$l7 = (int)(($l6 < -6917529027641081856));
$l9 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $l9;
$t183 = ($l9 !== 7);
if ($t183) { break 1; }
$l14 = 1;
$t184 = F21::run(($l7) ? (($l3 + 408) & 0xFFFFFFFF) : $l1, 1059442, 7);
$t185 = ($t184 === 0);
if ($t185) { break 2; }
} while (false);
$l14 = 1;
$t186 = F66::run(($l3 + 408) & 0xFFFFFFFF, 1231128);
$t187 = $t186 & 1;
if ($t187) { break 1; }
$t188 = F66::run(($l3 + 408) & 0xFFFFFFFF, 1231200);
$l14 = $t188;
} while (false);
do {
do {
do {
do {
$t189 = (($l15 & 1) === 0);
if ($t189) { break 1; }
$t190 = ($l5 < 1);
if ($t190) { break 2; }
F64::run(($l3 + 432) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$t191 = ($l8 !== 4);
if ($t191) { break 1; }
$t192 = __loadI32(((($l5 < -6917529027641081856)) ? (($l3 + 432) & 0xFFFFFFFF) : $l4));
$l7 = (int)(($t192 === 1701736302));
} while (false);
do {
$t193 = ($l5 < 1);
if ($t193) { break 1; }
F64::run(($l3 + 432) & 0xFFFFFFFF);
} while (false);
$t194 = ($l7 === 0);
if ($t194) { break 2; }
} while (false);
do {
$t195 = ($l11 < 1);
if ($t195) { break 1; }
F64::run(($l3 + 480) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 360) & 0xFFFFFFFF, 0, 48);
break 2;
} while (false);
F1101::run(($l3 + 360) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, $l2);
$t196 = ($l11 <= 0);
if ($t196) { break 1; }
F64::run(($l3 + 480) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t197 = (($l14 & 1) === 0);
if ($t197) { break 1; }
$t198 = ($l6 < 1);
if ($t198) { break 2; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = 0;
do {
$t199 = ($l9 !== 4);
if ($t199) { break 1; }
$t200 = __loadI32(((($l6 < -6917529027641081856)) ? (($l3 + 408) & 0xFFFFFFFF) : $l1));
$l4 = (int)(($t200 === 1701736302));
} while (false);
do {
$t201 = ($l6 < 1);
if ($t201) { break 1; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
} while (false);
$t202 = ($l4 === 0);
if ($t202) { break 2; }
} while (false);
do {
$t203 = ($l13 < 1);
if ($t203) { break 1; }
F64::run(($l3 + 456) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l3 + 312) & 0xFFFFFFFF, 0, 48);
break 2;
} while (false);
F1101::run(($l3 + 312) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF, $l2);
$t204 = ($l13 <= 0);
if ($t204) { break 1; }
F64::run(($l3 + 456) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t206 = ($t205 === 0);
if ($t206) { break 1; }
$t207 = __loadI6432U($l4);
F85::run($t207);
} while (false);
$l1 = ((($l3 + 312) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l7 = ((($l3 + 360) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l15 = $l15 & 1;
$l14 = $l14 & 1;
if (($addr = $l3 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t208);
if (($addr = $l3 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t209);
if (($addr = $l3 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t210);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 === 0);
if ($t212) { break 1; }
$t213 = __loadI6432U($l4);
F85::run($t213);
} while (false);
if (($addr = $l3 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t214);
if (($addr = $l3 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t215);
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t216);
if (($addr = $l0 + 2120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t217, $t218, $t219);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2136, $t220);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2128, $t221);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2120, $t222);
if (($addr = $l0 + 2096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t223, $t224, $t225);
__storeI328($l0 + 3078, $l15);
__storeI328($l0 + 3077, $l14);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2112, $t226);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2104, $t227);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2096, $t228);
if (($addr = $l0 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t229, $t230, $t231);
__storeI64($l0 + 2184, 0);
__storeI64($l0 + 2176, 0);
__storeI64($l0 + 2168, 0);
$l4 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 800) & 0xFFFFFFFF;
return $l4;
}
}
