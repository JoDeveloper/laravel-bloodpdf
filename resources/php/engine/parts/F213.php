<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F213 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l4 = ($__bloodpdfEngineG0 - 4176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 2472) & 0xFFFFFFFF, $l1, 1246272);
F182::run(($l4 + 2416) & 0xFFFFFFFF, $l1, 1246008);
F182::run(($l4 + 1496) & 0xFFFFFFFF, ($l4 + 2416) & 0xFFFFFFFF, 1246128);
$l5 = 0;
F189::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1496) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
__storeI64($l4 + 736, $l6);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
__storeI64($l4 + 728, $l7);
if (($addr = $l4 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 724, $t2);
if (($addr = $l4 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
__storeI32($l4 + 720, $l8);
do {
if (($addr = $l4 + 1496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F178::run(($l4 + 1496) & 0xFFFFFFFF);
} while (false);
do {
$l9 = (int)(($l6 < -6917529027641081856));
$t6 = ((($l9) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 8);
if ($t6) { break 1; }
$t7 = __loadI64((($l9) ? (($l4 + 720) & 0xFFFFFFFF) : $l8));
$l5 = (int)(($t7 === 8751179515808735587));
} while (false);
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F64::run(($l4 + 720) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t9 = ($l5 === 0);
if ($t9) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2416) & 0xFFFFFFFF, 56);
do {
if (($addr = $l4 + 1608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F244::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2360) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2472) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 1552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 >= 2);
if ($t13) { break 2; }
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2472) & 0xFFFFFFFF, 56);
do {
if (($addr = $l4 + 1608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F244::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2360) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2416) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 1552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = ($t16 < 2);
if ($t17) { break 2; }
} while (false);
F244::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2304) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF, 56);
F182::run(($l4 + 2248) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1247472);
F182::run(($l4 + 2192) & 0xFFFFFFFF, $l1, 1247208);
$t18 = F184::run(($l4 + 2248) & 0xFFFFFFFF);
$l10 = $t18;
__storeI64($l4 + 2184, 0);
__storeI64($l4 + 2176, 0);
__storeI64($l4 + 2168, 0);
__storeI64($l4 + 2144, 0);
__storeI64($l4 + 2152, 0);
__storeI64($l4 + 2160, 0);
F182::run(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF, 1244784);
if (($addr = $l4 + 1448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t20;
$l9 = (($l8 === 1)) ? $t19 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t21 = ($l8 < 2);
if ($t21) { break 1; }
F178::run(($l4 + 1440) & 0xFFFFFFFF);
} while (false);
$l11 = $l9 ^ 1;
$l12 = ((($l4 + 616) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l13 = 0;
$l14 = 0;
$l7 = 0;
$l15 = 0.0;
$l16 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = F184::run(($l4 + 2192) & 0xFFFFFFFF);
$l6 = $t22;
$l17 = ((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l7;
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
$t23 = ($l17 === $l7);
if ($t23) { break 2; }
F193::run(($l4 + 2088) & 0xFFFFFFFF, ($l4 + 2192) & 0xFFFFFFFF, $l7);
F182::run(($l4 + 1384) & 0xFFFFFFFF, ($l4 + 2088) & 0xFFFFFFFF, 1246128);
F189::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t24;
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t25;
if (($addr = $l4 + 460) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
if (($addr = $l4 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
do {
if (($addr = $l4 + 1384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 < 2);
if ($t29) { break 1; }
F178::run(($l4 + 1384) & 0xFFFFFFFF);
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
__storeI32($l4 + 2068, $l9);
__storeI32($l4 + 2064, $l8);
__storeI64($l4 + 2080, $l6);
__storeI64($l4 + 2072, $l18);
$l9 = (int)(($l6 < -6917529027641081856));
$t30 = ((($l9) ? (((($l6 >> 56) & 255)) & 31) : $l18) !== 3);
if ($t30) { break 4; }
$l8 = ($l9) ? (($l4 + 2064) & 0xFFFFFFFF) : $l8;
$t31 = F21::run($l8, 1058798, 3);
$t32 = $t31;
if ($t32) { break 3; }
do {
$t33 = ($l6 < 1);
if ($t33) { break 1; }
F64::run(($l4 + 2064) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = ($t34 < 2);
if ($t35) { continue 1; }
F178::run(($l4 + 2088) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 2192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 < 2);
if ($t37) { break 1; }
F178::run(($l4 + 2192) & 0xFFFFFFFF);
} while (false);
$t38 = ($l10 !== 0);
if ($t38) { break 4; }
if (($addr = $l4 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2503::run($l13, $l14, $t39);
if (($addr = $l4 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2504::run($t40, $t41, $t42);
do {
if (($addr = $l4 + 2248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = ($t43 < 2);
if ($t44) { break 1; }
F178::run(($l4 + 2248) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 < 2);
if ($t46) { break 1; }
F178::run(($l4 + 2304) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 < 2);
if ($t48) { break 1; }
F178::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = ($t49 < 2);
if ($t50) { break 1; }
F178::run(($l4 + 2416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2472) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 < 2);
if ($t52) { break 7; }
F178::run(($l4 + 2472) & 0xFFFFFFFF);
break 7;
} while (false);
$t53 = F21::run($l8, 1054016, 3);
$l19 = (int)(($t53 === 0));
break 2;
} while (false);
$l19 = 0;
} while (false);
do {
$t54 = ($l6 < 1);
if ($t54) { break 1; }
F64::run(($l4 + 2064) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2008) & 0xFFFFFFFF, ($l4 + 2088) & 0xFFFFFFFF, 1247472);
$t55 = F184::run(($l4 + 2008) & 0xFFFFFFFF);
$l20 = $t55;
$l6 = 0;
do {
$t56 = $l19;
if ($t56) { break 1; }
$l17 = 0;
break 6;
} while (false);
F182::run(($l4 + 1328) & 0xFFFFFFFF, ($l4 + 2088) & 0xFFFFFFFF, 1245960);
F189::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t57;
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t58;
if (($addr = $l4 + 436) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
if (($addr = $l4 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t60;
do {
if (($addr = $l4 + 1328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = ($t61 < 2);
if ($t62) { break 1; }
F178::run(($l4 + 1328) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1988, $l9);
__storeI64($l4 + 2000, $l21);
__storeI64($l4 + 1992, $l18);
$l9 = (int)(($l21 < -6917529027641081856));
$l18 = ($l9) ? (((($l21 >> 56) & 255)) & 31) : $l18;
$l22 = ($l18 & 0xFFFFFFFF);
__storeI32($l4 + 1984, $l8);
$l23 = ($l9) ? (($l4 + 1984) & 0xFFFFFFFF) : $l8;
$l17 = 0;
$l8 = $l13;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t63 = ($l14 !== $l17);
if ($t63) { break 1; }
$l17 = $l14;
break 3;
} while (false);
do {
do {
$t64 = ($l18 === 0);
if ($t64) { break 1; }
$t65 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l24 = $t65;
$t66 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l24 < -6917529027641081856));
$t67 = ((($l9) ? (((($l24 >> 56) & 255)) & 31) : $t66) !== $l18);
if ($t67) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t69 = F21::run(($l9) ? $l8 : $t68, $l23, $l22);
$t70 = ($t69 === 0);
if ($t70) { break 2; }
} while (false);
$l8 = ($l8 + 72) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
continue 2;
} while (false);
break;
}
$t71 = ($l17 !== $l14);
if ($t71) { break 2; }
} while (false);
$t72 = F74::run(($l4 + 2144) & 0xFFFFFFFF, 72, 3906500587);
$l8 = $t72;
if (($addr = $l4 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t73);
if (($addr = $l4 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t74);
if (($addr = $l4 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t75);
__fill($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, 0, 48);
if (($addr = $l4 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t76;
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t77;
break 2;
} while (false);
$t78 = ($l21 < 1);
if ($t78) { break 1; }
F64::run(($l4 + 1984) & 0xFFFFFFFF);
} while (false);
$l8 = ($l13 + (__mul32((($l17 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$l9 = ($l8 + 48) & 0xFFFFFFFF;
$l22 = ($l8 + 24) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = !(($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t79) { break 3; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = F184::run(($l4 + 2008) & 0xFFFFFFFF);
$t82 = !(($t80 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN));
if ($t82) { break 6; }
F2505::run($l22);
F2505::run($l9);
continue 1;
}
} while (false);
__storeI64($l4 + 1896, 0);
__storeI64($l4 + 1888, 0);
__storeI64($l4 + 1880, 0);
$l9 = (($l4 + 1856) & 0xFFFFFFFF) | 4;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = !(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t83) { break 2; }
F193::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2248) & 0xFFFFFFFF, $l7);
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI32($l9 + 16, 0);
__storeI32($l4 + 1856, 1097352);
F185::run(($l4 + 1856) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1)));
F246::run($l4, ($l4 + 1216) & 0xFFFFFFFF, ($l4 + 1856) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t84;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t85;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t86;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t87;
do {
if (($addr = $l4 + 1216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$t89 = ($t88 < 2);
if ($t89) { break 1; }
F178::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run(($l4 + 1856) & 0xFFFFFFFF);
} while (false);
$t92 = F74::run(($l4 + 1880) & 0xFFFFFFFF, 24, 3906500587);
$l8 = $t92;
__storeI64($l8 + 16, $l6);
__storeI64($l8 + 8, $l7);
__storeI32($l8 + 4, $l22);
__storeI32($l8, $l23);
if (($addr = $l4 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t93;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 2248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = ($t94 < 2);
if ($t95) { break 1; }
F178::run(($l4 + 2248) & 0xFFFFFFFF);
} while (false);
F198::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, $l16, $l15);
if (($addr = $l4 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t96;
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t97;
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t98;
F199::run(($l4 + 4120) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 4144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t99;
if (($addr = $l4 + 4136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t100;
if (($addr = $l4 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t101;
if (($addr = $l4 + 4120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t102;
F182::run(($l4 + 1800) & 0xFFFFFFFF, $l1, 1247088);
F182::run(($l4 + 560) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF, 1245288);
F182::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 2416) & 0xFFFFFFFF, 1248216);
$l30 = ($l5) ? (75.0) : (42.0);
do {
if (($addr = $l4 + 2416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
$t104 = ($t103 < 2);
if ($t104) { break 1; }
F178::run(($l4 + 2416) & 0xFFFFFFFF);
} while (false);
$l30 = $l30 + $l29;
do {
if (($addr = $l4 + 1160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t105;
$t106 = ($l8 < 2);
if ($t106) { break 1; }
F178::run(($l4 + 1160) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t107;
$t108 = F215::run(($l4 + 560) & 0xFFFFFFFF, $l2, $l30 + (($l8) ? (18.0) : (0.0)));
$l30 = $t108;
do {
$t109 = ($l9 < 2);
if ($t109) { break 1; }
F178::run(($l4 + 560) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1104) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF, 1246176);
$t110 = F215::run(($l4 + 1104) & 0xFFFFFFFF, $l2, (($l2 + (22.0)) - $l27) - $l29);
$l27 = $t110;
do {
if (($addr = $l4 + 1104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = ($t111 < 2);
if ($t112) { break 1; }
F178::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF, 1246560);
$t113 = F215::run(($l4 + 1048) & 0xFFFFFFFF, $l3, $l28 + (18.0));
$l29 = $t113;
do {
if (($addr = $l4 + 1048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$t115 = ($t114 < 2);
if ($t115) { break 1; }
F178::run(($l4 + 1048) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 1800) & 0xFFFFFFFF, 1245024);
do {
if (($addr = $l4 + 1800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = ($t116 < 2);
if ($t117) { break 1; }
F178::run(($l4 + 1800) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 992) & 0xFFFFFFFF, ($l4 + 2472) & 0xFFFFFFFF, 1248216);
$l26 = ($l3 + (32.0)) - $l26;
do {
if (($addr = $l4 + 2472) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = ($t118 < 2);
if ($t119) { break 1; }
F178::run(($l4 + 2472) & 0xFFFFFFFF);
} while (false);
$l28 = $l26 - $l28;
do {
if (($addr = $l4 + 992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t120;
$t121 = ($l8 < 2);
if ($t121) { break 1; }
F178::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 504) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t122 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t122;
$t123 = F215::run(($l4 + 504) & 0xFFFFFFFF, $l3, $l28 + (($l8) ? (20.0) : (0.0)));
$l28 = $t123;
do {
$t124 = ($l9 < 2);
if ($t124) { break 1; }
F178::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
$t125 = F196::run(1.0, ($l2 - $l30) - $l27);
$l27 = $t125;
$t126 = F196::run(1.0, ($l3 - $l29) - $l28);
$l31 = $t126;
F182::run(($l4 + 936) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1245336);
if (($addr = $l4 + 944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t127;
do {
if (($addr = $l4 + 936) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t128 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t128;
$t129 = ($l9 < 2);
if ($t129) { break 1; }
F178::run(($l4 + 936) & 0xFFFFFFFF);
} while (false);
$l9 = (int)(($l9 === 1));
F182::run(($l4 + 880) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, 1245336);
if (($addr = $l4 + 880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t130;
$l23 = (int)(($l22 === 1));
if (($addr = $l4 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t131 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t131;
do {
$t132 = ($l22 < 2);
if ($t132) { break 1; }
F178::run(($l4 + 880) & 0xFFFFFFFF);
} while (false);
$l8 = $l9 & $l8;
$l9 = $l23 & $l19;
F182::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1246392);
if (($addr = $l4 + 832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t134;
$l23 = (($l22 === 1)) ? $t133 : 2;
$l23 = ((($l23 & 255) === 2)) ? ((int)(($l14 !== 0))) : $l23;
do {
$t135 = ($l22 < 2);
if ($t135) { break 1; }
F178::run(($l4 + 824) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 1794, $l9);
__storeI328($l4 + 1793, $l8);
__storeI328($l4 + 1792, $l5);
__storeF64($l4 + 1752, $l31);
__storeF64($l4 + 1744, $l27);
__storeF64($l4 + 1736, $l29);
__storeF64($l4 + 1728, $l30);
__storeI64($l4 + 1760, $l10);
__storeF64($l4 + 1784, $l15);
__storeF64($l4 + 1776, $l25);
__storeF64($l4 + 1768, $l16);
__storeI328($l4 + 1795, $l23 & 1);
F182::run(($l4 + 1672) & 0xFFFFFFFF, $l1, 1245480);
F182::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, 1247376);
F182::run(($l4 + 3520) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3528) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t136 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t137;
$l9 = (($l8 === 1)) ? $t136 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t138 = ($l8 < 2);
if ($t138) { break 1; }
F178::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
$t139 = (($l9 & 1) === 0);
if ($t139) { break 1; }
F182::run(($l4 + 3416) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t140 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t141 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t141;
$l8 = (($l9 === 1)) ? $t140 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
$t142 = ($l9 < 2);
if ($t142) { break 1; }
F178::run(($l4 + 3416) & 0xFFFFFFFF);
} while (false);
$l2 = $l29 + $l31;
$l26 = $l30 + $l27;
$l3 = $l25 + ($l15 * (1.0E-7));
$l6 = 0;
$l8 = $l8 & 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t143 = ($l6 === 512);
if ($t143) { break 2; }
do {
$l25 = $l16 + ($l15 * (__u64tof($l6)));
$t144 = (((int)(($l25 > $l3))) === 0);
if ($t144) { break 1; }
if (($addr = $l4 + 4120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$t146 = ($t145 >= 2);
if ($t146) { break 4; }
break 5;
} while (false);
$t147 = F2506::run(($l4 + 1728) & 0xFFFFFFFF, $l25);
$l28 = $t147;
do {
$t148 = ($l8 === 0);
if ($t148) { break 1; }
F182::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, 1246344);
do {
do {
$t149 = ($l5 === 0);
if ($t149) { break 1; }
F201::run($l0, $l28, $l29, $l28, $l2, ($l4 + 4064) & 0xFFFFFFFF, 1246224);
if (($addr = $l4 + 4064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$t151 = ($t150 >= 2);
if ($t151) { break 2; }
break 3;
} while (false);
F201::run($l0, $l30, $l28, $l26, $l28, ($l4 + 4064) & 0xFFFFFFFF, 1246224);
if (($addr = $l4 + 4064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$t153 = ($t152 < 2);
if ($t153) { break 2; }
} while (false);
F178::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
F208::run(($l4 + 360) & 0xFFFFFFFF, $l25);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t154;
__storeI64($l4 + 3888, $l18);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3880, $t155);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3872, $t156);
F2507::run($l0, ($l4 + 1728) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF, ($l4 + 3872) & 0xFFFFFFFF, $l28, $l5);
do {
$t157 = ($l18 < 1);
if ($t157) { break 1; }
F64::run(($l4 + 3872) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 4120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t158 = \ord($__bloodpdfEngineM[$addr]);
$t159 = ($t158 < 2);
if ($t159) { break 2; }
} while (false);
F178::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1245984);
F182::run(($l4 + 3360) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t160 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t161;
$l9 = (($l8 === 1)) ? $t160 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t162 = ($l8 < 2);
if ($t162) { break 1; }
F178::run(($l4 + 3360) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t163 = (($l9 & 1) === 0);
if ($t163) { break 1; }
F182::run(($l4 + 3304) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t164 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t165 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t165;
$l9 = (($l8 === 1)) ? $t164 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t166 = ($l8 < 2);
if ($t166) { break 1; }
F178::run(($l4 + 3304) & 0xFFFFFFFF);
} while (false);
$t167 = (($l9 & 1) === 0);
if ($t167) { break 2; }
$t168 = F2506::run(($l4 + 1728) & 0xFFFFFFFF, 0.0);
$l25 = $t168;
F182::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l4 + 4008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
$t170 = ($t169 < 2);
if ($t170) { break 1; }
F178::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
$t171 = ($l5 === 0);
if ($t171) { break 3; }
F201::run($l0, $l25, $l29, $l25, $l2, ($l4 + 3952) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 3952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t172 = \ord($__bloodpdfEngineM[$addr]);
$t173 = ($t172 < 2);
if ($t173) { break 5; }
$l8 = ($l4 + 3952) & 0xFFFFFFFF;
break 4;
} while (false);
if (($addr = $l4 + 4008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = ($t174 < 2);
if ($t175) { break 4; }
$l8 = ($l4 + 4008) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l4 + 4008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$t177 = ($t176 < 2);
if ($t177) { break 3; }
$l8 = ($l4 + 4008) & 0xFFFFFFFF;
break 2;
} while (false);
F201::run($l0, $l30, $l25, $l26, $l25, ($l4 + 3952) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 3952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$t179 = ($t178 < 2);
if ($t179) { break 2; }
$l8 = ($l4 + 3952) & 0xFFFFFFFF;
} while (false);
F178::run($l8);
} while (false);
F182::run(($l4 + 3896) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1246752);
F182::run(($l4 + 3248) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1247304);
F182::run(($l4 + 3192) & 0xFFFFFFFF, ($l4 + 3248) & 0xFFFFFFFF, 1245000);
do {
if (($addr = $l4 + 3248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t180 = \ord($__bloodpdfEngineM[$addr]);
$t181 = ($t180 < 2);
if ($t181) { break 1; }
F178::run(($l4 + 3248) & 0xFFFFFFFF);
} while (false);
$t182 = F195::run(($l4 + 3192) & 0xFFFFFFFF, 0.0);
$l25 = $t182;
do {
if (($addr = $l4 + 3192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
$t184 = ($t183 < 2);
if ($t184) { break 1; }
F178::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
$l6 = __add64((__sat_u64(((($l25 > (4096.0))) ? (4096.0) : $l25))), 1);
do {
do {
$t185 = ($l25 < (0.0));
if ($t185) { break 1; }
$t186 = ($l6 === 0);
if ($t186) { break 2; }
} while (false);
$l23 = $l5 ^ 1;
$l17 = (($l25 < (0.0))) ? 1 : $l6;
$l19 = __mul32((($l17 & 0xFFFFFFFF)), 24);
$l6 = 0;
if (($addr = $l4 + 1880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t187;
$l8 = $l32;
do {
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
$t188 = !(($l6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t188) { break 1; }
$t189 = F2508::run(($l4 + 1728) & 0xFFFFFFFF, $l6);
$l25 = $t189;
F182::run(($l4 + 3136) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t190 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t190;
if (($addr = $l4 + 3144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t191 = \ord($__bloodpdfEngineM[$addr]);
$l22 = ((int)(($l9 === 1))) & $t191;
do {
$t192 = ($l9 < 2);
if ($t192) { break 1; }
F178::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
$t193 = ($l22 === 0);
if ($t193) { break 4; }
F182::run(($l4 + 3080) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t194 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t195 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t195;
$l22 = (($l9 === 1)) ? $t194 : 2;
$l22 = ((int)((($l22 & 255) === 2))) | $l22;
do {
$t196 = ($l9 < 2);
if ($t196) { break 1; }
F178::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
$t197 = (($l22 & 1) === 0);
if ($t197) { break 4; }
F182::run(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, 1246704);
$t198 = F195::run(($l4 + 3024) & 0xFFFFFFFF, 4.0);
$l28 = $t198;
do {
if (($addr = $l4 + 3024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t199 = \ord($__bloodpdfEngineM[$addr]);
$t200 = ($t199 < 2);
if ($t200) { break 1; }
F178::run(($l4 + 3024) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3816) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, 1246344);
$t201 = ($l5 === 0);
if ($t201) { break 2; }
F201::run($l0, $l30 - $l28, $l25, $l30, $l25, ($l4 + 3816) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 3816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t202 = \ord($__bloodpdfEngineM[$addr]);
$t203 = ($t202 >= 2);
if ($t203) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l4 + 3896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t204 = \ord($__bloodpdfEngineM[$addr]);
$t205 = ($t204 < 2);
if ($t205) { break 1; }
F178::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
$t206 = ($l5 === 0);
if ($t206) { break 5; }
__copy($__bloodpdfEngineM, ($l4 + 3632) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, 56);
do {
if (($addr = $l4 + 3632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t207 = \ord($__bloodpdfEngineM[$addr]);
$t208 = ($t207 < 2);
if ($t208) { break 1; }
F244::run(($l4 + 3632) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3688) & 0xFFFFFFFF, ($l4 + 3632) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l4 + 3576) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 3576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t209 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t209;
$t210 = ($l8 >= 2);
if ($t210) { break 6; }
break 7;
} while (false);
F201::run($l0, $l25, $l2, $l25, $l2 + $l28, ($l4 + 3816) & 0xFFFFFFFF, 1244736);
if (($addr = $l4 + 3816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t211 = \ord($__bloodpdfEngineM[$addr]);
$t212 = ($t211 < 2);
if ($t212) { break 2; }
} while (false);
F178::run(($l4 + 3816) & 0xFFFFFFFF);
} while (false);
$t213 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t213) { break 6; }
F2507::run($l0, ($l4 + 1728) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF, $l8, $l25, $l23);
$l18 = (\is_int($v64 = $l6 + $l17) ? $v64 : __add64($l6, $l17));
$t214 = (($l18 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t214) { break 5; }
$l8 = ($l8 + $l19) & 0xFFFFFFFF;
$l6 = $l18;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3632) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 56);
do {
if (($addr = $l4 + 3632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
$t216 = ($t215 < 2);
if ($t216) { break 1; }
F244::run(($l4 + 3632) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3688) & 0xFFFFFFFF, ($l4 + 3632) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l4 + 3576) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 3576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t217 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t217;
$t218 = ($l8 < 2);
if ($t218) { break 2; }
} while (false);
F244::run(($l4 + 3576) & 0xFFFFFFFF);
if (($addr = $l4 + 3576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t219;
} while (false);
F182::run(($l4 + 2968) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF, 1248216);
do {
if (($addr = $l4 + 3688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t220 = \ord($__bloodpdfEngineM[$addr]);
$t221 = ($t220 < 2);
if ($t221) { break 1; }
F178::run(($l4 + 3688) & 0xFFFFFFFF);
} while (false);
F189::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 2968) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t222;
__storeI64($l4 + 3808, $l6);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3800, $t223);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3792, $t224);
do {
if (($addr = $l4 + 2968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t225 = \ord($__bloodpdfEngineM[$addr]);
$t226 = ($t225 < 2);
if ($t226) { break 1; }
F178::run(($l4 + 2968) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 2912, 0);
F204::run($l0, ($l4 + 3792) & 0xFFFFFFFF, $l30 + ($l27 * (0.5)), $l2 + (38.0), 1247160, ($l4 + 1672) & 0xFFFFFFFF, ($l4 + 2912) & 0xFFFFFFFF, 12.0, 1246608);
do {
$t227 = ($l6 < 1);
if ($t227) { break 1; }
F64::run(($l4 + 3792) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 2528) & 0xFFFFFFFF, 0, 48);
F205::run(($l4 + 2856) & 0xFFFFFFFF);
F206::run(($l4 + 2528) & 0xFFFFFFFF, 1246056, ($l4 + 2856) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t228 = \ord($__bloodpdfEngineM[$addr]);
$t229 = ($t228 < 2);
if ($t229) { break 1; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 3576) & 0xFFFFFFFF, 1248216);
do {
$t230 = (($l8 & 255) < 2);
if ($t230) { break 1; }
F178::run(($l4 + 3576) & 0xFFFFFFFF);
} while (false);
F189::run(($l4 + 312) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t231;
__storeI64($l4 + 3784, $l6);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3776, $t232);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3768, $t233);
do {
if (($addr = $l4 + 2656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t234 = \ord($__bloodpdfEngineM[$addr]);
$t235 = ($t234 < 2);
if ($t235) { break 1; }
F178::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2600, $t236);
if (($addr = $l4 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2592, $t237);
if (($addr = $l4 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2584, $t238);
if (($addr = $l4 + 2552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2608, $t239);
if (($addr = $l4 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2616, $t240);
if (($addr = $l4 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2624, $t241);
__storeI328($l4 + 2576, 5);
F204::run($l0, ($l4 + 3768) & 0xFFFFFFFF, 9.0, $l29 + ($l31 * (0.5)), 1247160, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF, 12.0, 1246608);
do {
$t242 = ($l6 < 1);
if ($t242) { break 1; }
F64::run(($l4 + 3768) & 0xFFFFFFFF);
} while (false);
F178::run(($l4 + 2576) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t243 = \ord($__bloodpdfEngineM[$addr]);
$t244 = ($t243 < 2);
if ($t244) { break 1; }
F178::run(($l4 + 2304) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$t246 = ($t245 < 2);
if ($t246) { break 1; }
F178::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 768) & 0xFFFFFFFF, $l1, 1244712);
F192::run($l0, ($l4 + 768) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$t248 = ($t247 < 2);
if ($t248) { break 1; }
F178::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
__storeI3216($l4 + 1670, 1);
$l33 = (($l4 + 3472) & 0xFFFFFFFF) | 4;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t249 = ($l6 === 2);
if ($t249) { break 6; }
$l34 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l20 = 0;
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t250;
$t251 = __loadI328U((((($l4 + 1670) & 0xFFFFFFFF) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l35 = $t251 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = $l20;
$t252 = ($l6 !== $l21);
if ($t252) { break 1; }
$l6 = $l34;
continue 3;
} while (false);
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l4 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = ($t253 + (__mul32((($l6 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
if (($addr = $l19 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t254 = \ord($__bloodpdfEngineM[$addr]);
$t255 = ($t254 !== $l35);
if ($t255) { continue 1; }
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t256;
F207::run(($l4 + 288) & 0xFFFFFFFF, $l1, $l6);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t257;
__storeI64($l4 + 760, $l36);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 752, $t258);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 744, $t259);
F182::run(($l4 + 4120) & 0xFFFFFFFF, $l19, 1247472);
F182::run(($l4 + 3416) & 0xFFFFFFFF, $l19, 1248216);
F189::run(($l4 + 264) & 0xFFFFFFFF, ($l4 + 3416) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t260;
__storeI64($l4 + 2544, $l37);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2536, $t261);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2528, $t262);
do {
if (($addr = $l4 + 3416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t263 = \ord($__bloodpdfEngineM[$addr]);
$t264 = ($t263 < 2);
if ($t264) { break 1; }
F178::run(($l4 + 3416) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 4064) & 0xFFFFFFFF, $l19, 1245360);
F182::run(($l4 + 4008) & 0xFFFFFFFF, $l19, 1246296);
F182::run(($l4 + 3952) & 0xFFFFFFFF, $l19, 1246344);
F182::run(($l4 + 3896) & 0xFFFFFFFF, $l19, 1244496);
F182::run(($l4 + 3304) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, 1245264);
F182::run(($l4 + 3360) & 0xFFFFFFFF, ($l4 + 3952) & 0xFFFFFFFF, 1245264);
F246::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 3360) & 0xFFFFFFFF, ($l4 + 744) & 0xFFFFFFFF);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t265;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t266;
if (($addr = $l4 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t267;
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t268;
do {
if (($addr = $l4 + 3360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t269 = \ord($__bloodpdfEngineM[$addr]);
$t270 = ($t269 < 2);
if ($t270) { break 1; }
F178::run(($l4 + 3360) & 0xFFFFFFFF);
} while (false);
F189::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 3304) & 0xFFFFFFFF, $l9, $l8, $l18, $l6);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t271;
__storeI64($l4 + 3888, $l38);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3880, $t272);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3872, $t273);
do {
if (($addr = $l4 + 3304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t274 = \ord($__bloodpdfEngineM[$addr]);
$t275 = ($t274 < 2);
if ($t275) { break 1; }
F178::run(($l4 + 3304) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3816) & 0xFFFFFFFF, $l19, 1246848);
if (($addr = $l4 + 3824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t276 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t277 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t277;
$t278 = F195::run(($l4 + 3816) & 0xFFFFFFFF, (($l8 === 1)) ? (($t276 & 1) ? (0.5) : (0.0)) : (0.0));
$l25 = $t278;
do {
$t279 = ($l8 < 2);
if ($t279) { break 1; }
F178::run(($l4 + 3816) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3248) & 0xFFFFFFFF, $l19, 1244856);
if (($addr = $l4 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t280 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t280;
do {
if (($addr = $l4 + 3248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t281 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t281;
$t282 = ($l9 < 2);
if ($t282) { break 1; }
F178::run(($l4 + 3248) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3192) & 0xFFFFFFFF, $l19, 1246080);
F189::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, 1058526, 0, 6, 0);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t283;
__storeI64($l4 + 3808, $l39);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3800, $t284);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3792, $t285);
do {
if (($addr = $l4 + 3192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t286 = \ord($__bloodpdfEngineM[$addr]);
$t287 = ($t286 < 2);
if ($t287) { break 1; }
F178::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3136) & 0xFFFFFFFF, $l19, 1245816);
$t288 = F195::run(($l4 + 3136) & 0xFFFFFFFF, 6.0);
$l27 = $t288;
do {
if (($addr = $l4 + 3136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t289 = \ord($__bloodpdfEngineM[$addr]);
$t290 = ($t289 < 2);
if ($t290) { break 1; }
F178::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3080) & 0xFFFFFFFF, $l19, 1244568);
$t291 = F195::run(($l4 + 3080) & 0xFFFFFFFF, 0.0);
$l31 = $t291;
do {
if (($addr = $l4 + 3080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t292 = \ord($__bloodpdfEngineM[$addr]);
$t293 = ($t292 < 2);
if ($t293) { break 1; }
F178::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3024) & 0xFFFFFFFF, $l19, 1246968);
if (($addr = $l4 + 3032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t294 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t295 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t295;
$l23 = (($l22 === 1)) ? $t294 : 2;
$l12 = $l23 & 255;
do {
$t296 = ($l22 < 2);
if ($t296) { break 1; }
F178::run(($l4 + 3024) & 0xFFFFFFFF);
} while (false);
$l22 = (int)(($l25 > (1.0)));
$l9 = (int)(($l9 === 1));
$l12 = (int)(($l12 === 2));
$t297 = F2509::run(($l4 + 1728) & 0xFFFFFFFF);
$l28 = $t297;
F182::run(($l4 + 2968) & 0xFFFFFFFF, $l19, 1247136);
$l15 = __fdiv(($l28 * (0.8)), (__u64tof(((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : 1))));
$t298 = F215::run(($l4 + 2968) & 0xFFFFFFFF, $l28, $l15 * (0.86));
$l28 = $t298;
do {
if (($addr = $l4 + 2968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
$t300 = ($t299 < 2);
if ($t300) { break 1; }
F178::run(($l4 + 2968) & 0xFFFFFFFF);
} while (false);
$l16 = ($l22) ? (1.0) : $l25;
$l22 = (int)(($l25 < (0.0)));
$l8 = $l9 & $l8;
$l11 = $l12 | $l23;
$t301 = F197::run($l15, $l28);
$l30 = $t301;
$l26 = 0.0;
$l29 = 0.0;
do {
if (($addr = $l19 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t302 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t302;
$t303 = ($l13 === 0);
if ($t303) { break 1; }
if (($addr = $l19 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $l15 * (((__u64tof($t304)) + (0.5)) - ((__u64tof($l7)) * (0.5)));
} while (false);
$l40 = ($l22) ? (0.0) : $l16;
$l14 = 0;
__storeI64($l4 + 3784, 0);
__storeI64($l4 + 3776, 0);
__storeI64($l4 + 3768, 0);
__storeI64($l4 + 3744, 0);
__storeI64($l4 + 3752, 0);
__storeI64($l4 + 3760, 0);
$l41 = $l30 * (0.5);
$l9 = $l11 & (($l8 | $l13) ^ 1);
$l12 = 0;
if (($addr = $l4 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t305;
$l18 = 0;
$l6 = 0;
$l25 = 0.0;
$l28 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = F184::run(($l4 + 4120) & 0xFFFFFFFF);
$l7 = $t306;
$l17 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l6;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t307 = ($l17 === $l6);
if ($t307) { break 1; }
F193::run(($l4 + 3688) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, $l6);
F217::run(($l4 + 3632) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF);
if (($addr = $l4 + 3632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t308 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t308;
$t309 = $l8;
if ($t309 === 0) { break 3; } elseif ($t309 === 1) { break 6; } elseif ($t309 === 2) { break 6; } elseif ($t309 === 3) { break 2; } else { break 6; }
} while (false);
__storeI64($l4 + 3776, $l18);
do {
$t310 = ($l39 < 1);
if ($t310) { break 1; }
F64::run(($l4 + 3792) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 4008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t311 = \ord($__bloodpdfEngineM[$addr]);
$t312 = ($t311 < 2);
if ($t312) { break 1; }
F178::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 4064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t313 = \ord($__bloodpdfEngineM[$addr]);
$t314 = ($t313 < 2);
if ($t314) { break 1; }
F178::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
do {
$t315 = ($l37 < 1);
if ($t315) { break 1; }
F64::run(($l4 + 2528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 4120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t316 = \ord($__bloodpdfEngineM[$addr]);
$t317 = ($t316 >= 2);
if ($t317) { break 8; }
break 9;
} while (false);
F189::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 3632) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t318;
__storeI64($l4 + 2648, $l7);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t319;
__storeI64($l4 + 2640, $l24);
if (($addr = $l4 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 2636, $t320);
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t321;
__storeI32($l4 + 2632, $l22);
$l23 = (int)(($l7 < -6917529027641081856));
$t322 = ((($l23) ? (((($l7 >> 56) & 255)) & 31) : $l24) !== 1);
if ($t322) { break 3; }
$t323 = __loadI328U((($l23) ? (($l4 + 2632) & 0xFFFFFFFF) : $l22));
$l22 = $t323;
do {
do {
$t324 = ($l7 < 1);
if ($t324) { break 1; }
F64::run(($l4 + 2632) & 0xFFFFFFFF);
$t325 = (($l22 & 255) === 45);
if ($t325) { break 2; }
break 6;
} while (false);
$t326 = (($l22 & 255) !== 45);
if ($t326) { break 5; }
} while (false);
F178::run(($l4 + 3632) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 3688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t327 = \ord($__bloodpdfEngineM[$addr]);
$t328 = ($t327 < 2);
if ($t328) { break 1; }
F178::run(($l4 + 3688) & 0xFFFFFFFF);
} while (false);
do {
$t329 = ($l9 === 0);
if ($t329) { break 1; }
F2510::run($l0, ($l4 + 1728) & 0xFFFFFFFF, $l12, $l18, $l28, $l25, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 3872) & 0xFFFFFFFF);
$l18 = 0;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
__storeI64($l4 + 3776, $l18);
$t330 = ($l7 < 1);
if ($t330) { break 2; }
F64::run(($l4 + 2632) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3776, $l18);
} while (false);
$t331 = F195::run(($l4 + 3632) & 0xFFFFFFFF, 0.0);
$l3 = $t331;
do {
$t332 = ($l8 === 1);
if ($t332) { break 1; }
F178::run(($l4 + 3632) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l19 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t334 = !(($l6 ^ \PHP_INT_MIN) < ($t333 ^ \PHP_INT_MIN));
if ($t334) { break 1; }
if (($addr = $l19 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l6 & 0xFFFFFFFF);
$t336 = __loadF64((($t335 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t336;
$t337 = F2508::run(($l4 + 1728) & 0xFFFFFFFF, $l6);
$l16 = $t337;
$t338 = F2506::run(($l4 + 1728) & 0xFFFFFFFF, $l3 + $l2);
$l15 = $t338;
F182::run(($l4 + 2912) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF, 1245360);
F210::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2912) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t339 = \ord($__bloodpdfEngineM[$addr]);
$t340 = ($t339 < 2);
if ($t340) { break 1; }
F178::run(($l4 + 2912) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3576) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 56);
F182::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF, 1246296);
F210::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 4008) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t341 = \ord($__bloodpdfEngineM[$addr]);
$t342 = ($t341 < 2);
if ($t342) { break 1; }
F178::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$l16 = $l29 + $l16;
__copy($__bloodpdfEngineM, ($l4 + 3520) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 56);
do {
$t343 = ($l13 === 0);
if ($t343) { break 1; }
do {
if (($addr = $l4 + 3688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t344 = \ord($__bloodpdfEngineM[$addr]);
$t345 = ($t344 < 2);
if ($t345) { break 1; }
F178::run(($l4 + 3688) & 0xFFFFFFFF);
} while (false);
$t346 = F2506::run(($l4 + 1728) & 0xFFFFFFFF, $l2);
$l2 = $t346;
$t347 = F197::run($l2, $l15);
$l42 = $t347;
$l16 = $l16 - $l41;
$l43 = ($l5) ? $l42 : $l16;
$l16 = ($l5) ? $l16 : $l42;
$l15 = \abs(($l15 - $l2));
$l2 = ($l5) ? $l15 : $l30;
$l15 = ($l5) ? $l30 : $l15;
F2372::run($l0, $l43, $l16, $l2, $l15, ($l4 + 3576) & 0xFFFFFFFF, ($l4 + 3872) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t348 = \ord($__bloodpdfEngineM[$addr]);
$t349 = ($t348 < 2);
if ($t349) { break 1; }
F178::run(($l4 + 3576) & 0xFFFFFFFF);
} while (false);
$t350 = !(($l6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t350) { break 3; }
F2511::run(($l4 + 3744) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF, ($l4 + 2528) & 0xFFFFFFFF, ($l32 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, $l43, $l16, $l2, $l15);
if (($addr = $l4 + 3520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t351 = \ord($__bloodpdfEngineM[$addr]);
$t352 = ($t351 >= 2);
if ($t352) { break 7; }
break 8;
} while (false);
$l2 = ($l5) ? $l15 : $l16;
$t353 = ($l18 === 0);
if ($t353) { break 4; }
$t354 = (((int)(($l40 > (0.0)))) === 0);
if ($t354) { break 3; }
__storeI64($l4 + 3512, 0);
__storeI64($l4 + 3504, 2);
__storeI32($l4 + 3500, 0);
__storeI32($l4 + 3496, 1065477);
$l42 = $l40 * ($l16 - $l25);
$l43 = $l25 + $l42;
F208::run(($l4 + 144) & 0xFFFFFFFF, ($l5) ? $l26 : $l43);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2848, $t355);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2840, $t356);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2832, $t357);
$l25 = $l16 - $l42;
$l26 = ($l5) ? $l43 : $l26;
F191::run(($l4 + 2832) & 0xFFFFFFFF, ($l4 + 3496) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t359 = ($t358 < 1);
if ($t359) { break 1; }
F64::run(($l4 + 2832) & 0xFFFFFFFF);
} while (false);
$l42 = ($l5) ? $l15 : $l25;
F186::run(($l4 + 3496) & 0xFFFFFFFF, 1093912, 1, 3883821189);
F208::run(($l4 + 120) & 0xFFFFFFFF, $l26);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2824, $t360);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2816, $t361);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2808, $t362);
F191::run(($l4 + 2808) & 0xFFFFFFFF, ($l4 + 3496) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F64::run(($l4 + 2808) & 0xFFFFFFFF);
} while (false);
$l25 = ($l5) ? $l25 : $l15;
F186::run(($l4 + 3496) & 0xFFFFFFFF, 1093912, 1, 3883821189);
F208::run(($l4 + 96) & 0xFFFFFFFF, $l42);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2800, $t365);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2792, $t366);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2784, $t367);
F191::run(($l4 + 2784) & 0xFFFFFFFF, ($l4 + 3496) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t369 = ($t368 < 1);
if ($t369) { break 1; }
F64::run(($l4 + 2784) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3496) & 0xFFFFFFFF, 1093912, 1, 3883821189);
F208::run(($l4 + 72) & 0xFFFFFFFF, $l25);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2776, $t370);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2768, $t371);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2760, $t372);
F191::run(($l4 + 2760) & 0xFFFFFFFF, ($l4 + 3496) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t374 = ($t373 < 1);
if ($t374) { break 1; }
F64::run(($l4 + 2760) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3496) & 0xFFFFFFFF, 1093912, 1, 3883821189);
F187::run(($l4 + 3768) & 0xFFFFFFFF, ($l4 + 3496) & 0xFFFFFFFF);
if (($addr = $l4 + 3512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t376 = ($t375 < 1);
if ($t376) { break 5; }
F64::run(($l4 + 3496) & 0xFFFFFFFF);
break 5;
} while (false);
F48::run(1941910594, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1941910594, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F187::run(($l4 + 3768) & 0xFFFFFFFF, 1245912);
break 2;
} while (false);
F187::run(($l4 + 3768) & 0xFFFFFFFF, 1246656);
$l28 = $l16;
} while (false);
$l25 = ($l5) ? $l16 : $l15;
__storeI64($l33, 0);
__storeI64($l33 + 8, 0);
__storeI32($l33 + 16, 0);
__storeI32($l4 + 3472, 1097352);
F208::run(($l4 + 48) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2752, $t377);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2744, $t378);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2736, $t379);
F191::run(($l4 + 2736) & 0xFFFFFFFF, ($l4 + 3472) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t381 = ($t380 < 1);
if ($t381) { break 1; }
F64::run(($l4 + 2736) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3472) & 0xFFFFFFFF, 1093912, 1, 3883821189);
F208::run(($l4 + 24) & 0xFFFFFFFF, $l25);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2728, $t382);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2720, $t383);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2712, $t384);
F191::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 3472) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t386 = ($t385 < 1);
if ($t386) { break 1; }
F64::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
F187::run(($l4 + 3768) & 0xFFFFFFFF, ($l4 + 3472) & 0xFFFFFFFF);
if (($addr = $l4 + 3768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t387;
do {
if (($addr = $l4 + 3488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t389 = ($t388 < 1);
if ($t389) { break 1; }
F64::run(($l4 + 3472) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3688) & 0xFFFFFFFF, 1245816);
do {
if (($addr = $l4 + 3688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t390 = \ord($__bloodpdfEngineM[$addr]);
$t391 = ($t390 < 2);
if ($t391) { break 1; }
F178::run(($l4 + 3688) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2656) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 56);
$t392 = F195::run(($l4 + 2656) & 0xFFFFFFFF, $l27);
$l26 = $t392;
do {
if (($addr = $l4 + 2656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t393 = \ord($__bloodpdfEngineM[$addr]);
$t394 = ($t393 < 2);
if ($t394) { break 1; }
F178::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
F211::run(($l4 + 3744) & 0xFFFFFFFF, $l2, $l25, $l26, ($l4 + 3792) & 0xFFFFFFFF, $l31, ($l4 + 3576) & 0xFFFFFFFF, ($l4 + 3872) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t395 = \ord($__bloodpdfEngineM[$addr]);
$t396 = ($t395 < 2);
if ($t396) { break 1; }
F178::run(($l4 + 3576) & 0xFFFFFFFF);
} while (false);
$t397 = !(($l6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t397) { break 6; }
F2511::run(($l4 + 3744) & 0xFFFFFFFF, ($l4 + 3520) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF, ($l4 + 2528) & 0xFFFFFFFF, ($l32 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, $l2, $l25, 0.0, 0.0);
$l26 = $l15;
$l25 = $l16;
if (($addr = $l4 + 3520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t398 = \ord($__bloodpdfEngineM[$addr]);
$t399 = ($t398 < 2);
if ($t399) { break 2; }
} while (false);
F178::run(($l4 + 3520) & 0xFFFFFFFF);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t401;
if (($addr = $l4 + 3776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t402;
$t403 = __ltu64((__add64(((\is_int($v64 = $t400 + $l14) ? $v64 : __add64($t400, $l14))), $l18)), 16777217);
if ($t403) { continue 1; }
break;
}
do {
$t404 = ($l39 < 1);
if ($t404) { break 1; }
F64::run(($l4 + 3792) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 4008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t405 = \ord($__bloodpdfEngineM[$addr]);
$t406 = ($t405 < 2);
if ($t406) { break 1; }
F178::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 4064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t407 = \ord($__bloodpdfEngineM[$addr]);
$t408 = ($t407 < 2);
if ($t408) { break 1; }
F178::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
do {
$t409 = ($l37 < 1);
if ($t409) { break 1; }
F64::run(($l4 + 2528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 4120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t410 = \ord($__bloodpdfEngineM[$addr]);
$t411 = ($t410 < 2);
if ($t411) { break 2; }
} while (false);
F178::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t412 = $l13;
if ($t412) { break 1; }
$t413 = (($l11 & 1) === 0);
if ($t413) { break 2; }
F2510::run($l0, ($l4 + 1728) & 0xFFFFFFFF, $l12, $l18, $l28, $l25, ($l4 + 3952) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 3872) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = ($t414 === 0);
if ($t415) { break 1; }
F85::run($l12);
} while (false);
do {
$t416 = ($l38 < 1);
if ($t416) { break 1; }
F64::run(($l4 + 3872) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 3896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t417 = \ord($__bloodpdfEngineM[$addr]);
$t418 = ($t417 < 2);
if ($t418) { break 1; }
F178::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t419 = \ord($__bloodpdfEngineM[$addr]);
$t420 = ($t419 >= 2);
if ($t420) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l4 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t422 = ($t421 === 0);
if ($t422) { break 1; }
F85::run($l12);
} while (false);
do {
$t423 = ($l38 < 1);
if ($t423) { break 1; }
F64::run(($l4 + 3872) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 3896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t424 = \ord($__bloodpdfEngineM[$addr]);
$t425 = ($t424 < 2);
if ($t425) { break 1; }
F178::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t426 = \ord($__bloodpdfEngineM[$addr]);
$t427 = ($t426 >= 2);
if ($t427) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l4 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t429 = ($t428 === 0);
if ($t429) { break 1; }
F85::run($l12);
} while (false);
do {
$t430 = ($l38 < 1);
if ($t430) { break 1; }
F64::run(($l4 + 3872) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 3896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t431 = \ord($__bloodpdfEngineM[$addr]);
$t432 = ($t431 < 2);
if ($t432) { break 1; }
F178::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t433 = \ord($__bloodpdfEngineM[$addr]);
$t434 = ($t433 < 2);
if ($t434) { break 2; }
} while (false);
F178::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t435;
F212::run($l0, (($l14 === 0)) ? 1298688 : $l8, $l14);
do {
if (($addr = $l4 + 3760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t437 = ($t436 === 0);
if ($t437) { break 1; }
F85::run($l8);
} while (false);
$t438 = ($l36 < 1);
if ($t438) { continue 2; }
F64::run(($l4 + 744) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
break;
}
F48::run(1941910594, 400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181010417, 266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1181010417, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181010417, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1953250293, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l4 + 1672) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t439 = \ord($__bloodpdfEngineM[$addr]);
$t440 = ($t439 < 2);
if ($t440) { break 1; }
F178::run(($l4 + 1672) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l32, $t441, $t442);
if (($addr = $l4 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2503::run($t443, $t444, $t445);
if (($addr = $l4 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2504::run($t446, $t447, $t448);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4176) & 0xFFFFFFFF;
return;
} while (false);
$l10 = ((($l10 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l10;
__storeI64($l4 + 1976, 0);
__storeI64($l4 + 1968, 0);
__storeI64($l4 + 1960, 0);
$t449 = F184::run(($l4 + 2008) & 0xFFFFFFFF);
$l21 = $t449;
$l23 = ($l13 + (__mul32((($l17 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$l35 = ($l23 + 64) & 0xFFFFFFFF;
$l32 = ($l23 + 52) & 0xFFFFFFFF;
$l33 = ($l23 + 40) & 0xFFFFFFFF;
$l44 = ($l23 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = ((($l6 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : $l6;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t450 = ($l24 === $l6);
if ($t450) { break 1; }
F193::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 2008) & 0xFFFFFFFF, $l6);
F217::run(($l4 + 4120) & 0xFFFFFFFF, ($l4 + 1272) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t451 = \ord($__bloodpdfEngineM[$addr]);
$t452 = ($t451 < 2);
if ($t452) { break 1; }
F178::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1904) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 1904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t453 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t453;
$t454 = $l8;
if ($t454 === 0) { break 3; } elseif ($t454 === 1) { break 6; } elseif ($t454 === 2) { break 6; } elseif ($t454 === 3) { break 2; } else { break 6; }
} while (false);
do {
if (($addr = $l4 + 2008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t455 = \ord($__bloodpdfEngineM[$addr]);
$t456 = ($t455 < 2);
if ($t456) { break 1; }
F178::run(($l4 + 2008) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 616) & 0xFFFFFFFF, ($l4 + 2088) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t457);
if (($addr = $l4 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t458);
if (($addr = $l4 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t459);
$t460 = F68::run(($l4 + 2168) & 0xFFFFFFFF, 96, 3906500587);
$l8 = $t460;
__copy($__bloodpdfEngineM, $l8, ($l4 + 616) & 0xFFFFFFFF, 80);
__storeI328($l8 + 88, $l19);
__storeI64($l8 + 80, $l17);
continue 7;
} while (false);
F189::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t461;
__storeI64($l4 + 712, $l18);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t462;
__storeI64($l4 + 704, $l20);
if (($addr = $l4 + 412) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 700, $t463);
if (($addr = $l4 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t464;
__storeI32($l4 + 696, $l9);
$l22 = (int)(($l18 < -6917529027641081856));
$t465 = ((($l22) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 1);
if ($t465) { break 3; }
$t466 = __loadI328U((($l22) ? (($l4 + 696) & 0xFFFFFFFF) : $l9));
$l9 = $t466;
do {
do {
$t467 = ($l18 < 1);
if ($t467) { break 1; }
F64::run(($l4 + 696) & 0xFFFFFFFF);
$t468 = (($l9 & 255) === 45);
if ($t468) { break 2; }
break 6;
} while (false);
$t469 = (($l9 & 255) !== 45);
if ($t469) { break 5; }
} while (false);
F178::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
$t470 = F74::run(($l4 + 1960) & 0xFFFFFFFF, 8, 3906500587);
__storeI64($t470, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$t471 = ($l18 < 1);
if ($t471) { break 1; }
F64::run(($l4 + 696) & 0xFFFFFFFF);
} while (false);
$t472 = F195::run(($l4 + 1904) & 0xFFFFFFFF, 0.0);
$l28 = $t472;
do {
$t473 = ($l8 === 1);
if ($t473) { break 1; }
F178::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
$l25 = 0.0;
do {
do {
$t474 = ($l19 === 0);
if ($t474) { break 1; }
do {
$t475 = ($l28 >= (0.0));
if ($t475) { break 1; }
$t476 = !(($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t476) { break 8; }
$l22 = ($l23 + 56) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t477;
$t478 = !(($l6 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t478) { break 3; }
$l45 = ($l23 + 48) & 0xFFFFFFFF;
if (($addr = $l45) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t479;
$l9 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t480 = __loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l25 = $t480;
$l30 = $l28 + $l25;
do {
if (($addr = $l35) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t482 = ($t481 !== 0);
if ($t482) { break 1; }
__storeI64($l4 + 4136, 0);
__storeI64($l4 + 4128, $l18);
__storeI32($l4 + 4124, 0);
__storeI32($l4 + 4120, $l8);
F775::run(($l4 + 4120) & 0xFFFFFFFF, $l18, $l18, 3906500587);
if (($addr = $l4 + 4120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t483;
if (($addr = $l4 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t484;
if (($addr = $l4 + 4136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t485);
__storeI64($l22, $l18);
__storeI32($l32, 0);
__storeI32($l45, $l8);
} while (false);
__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l30);
break 2;
} while (false);
$t486 = !(($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t486) { break 5; }
$l22 = ($l23 + 32) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t487;
$t488 = !(($l6 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t488) { break 6; }
$l45 = ($l23 + 24) & 0xFFFFFFFF;
if (($addr = $l45) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t489;
$l9 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t490 = __loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l25 = $t490;
$l30 = $l28 + $l25;
do {
if (($addr = $l33) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t492 = ($t491 !== 0);
if ($t492) { break 1; }
__storeI64($l4 + 4136, 0);
__storeI64($l4 + 4128, $l18);
__storeI32($l4 + 4124, 0);
__storeI32($l4 + 4120, $l8);
F775::run(($l4 + 4120) & 0xFFFFFFFF, $l18, $l18, 3906500587);
if (($addr = $l4 + 4120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t493;
if (($addr = $l4 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t494;
if (($addr = $l4 + 4136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t495);
__storeI64($l22, $l18);
__storeI32($l44, 0);
__storeI32($l45, $l8);
} while (false);
__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l30);
} while (false);
$t496 = F74::run(($l4 + 1960) & 0xFFFFFFFF, 8, 3906500587);
__storeF64($t496, $l25);
$l8 = $l11 & 1;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l11 = 0;
$l25 = $l28 + $l25;
$t497 = F197::run(($l8) ? $l25 : $l16, $l25);
$l16 = $t497;
$t498 = F196::run(($l8) ? $l25 : $l15, $l25);
$l15 = $t498;
continue 2;
} while (false);
break;
}
break;
}
F48::run(1953250293, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1953250293, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1953250293, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1953250293, 264);
throw new \RuntimeException('wasm trap: unreachable');
}
}
