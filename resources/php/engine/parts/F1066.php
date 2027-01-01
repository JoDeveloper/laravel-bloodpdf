<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1066 {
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
$l2 = ($__bloodpdfEngineG0 - 1632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 1344) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l2 + 1224) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l2 + 1080) & 0xFFFFFFFF, 0, 48);
F65::run(($l2 + 632) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l2 + 1600, $l4);
if (($addr = $l2 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeI64($l2 + 1592, $l5);
if (($addr = $l2 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1584, $t2);
F670::run(($l2 + 608) & 0xFFFFFFFF, ($l2 + 1584) & 0xFFFFFFFF);
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
__storeI64($l2 + 1576, $l6);
if (($addr = $l2 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l2 + 1568, $l7);
if (($addr = $l2 + 612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 1564, $t5);
if (($addr = $l2 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
__storeI32($l2 + 1560, $l1);
do {
do {
do {
do {
do {
do {
do {
$t7 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t7) { break 1; }
$t8 = ($l6 >= 1);
if ($t8) { break 2; }
break 5;
} while (false);
$l5 = __add64(((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7), -4);
$t9 = ((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
do {
$t10 = ($l5 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 3; } else { break 1; }
} while (false);
$t11 = __loadI32(((($l6 < -6917529027641081856)) ? (($l2 + 1560) & 0xFFFFFFFF) : $l1));
$t12 = ($t11 !== 1701736302);
if ($t12) { break 3; }
$t13 = ($l6 < 1);
if ($t13) { break 4; }
} while (false);
F64::run(($l2 + 1560) & 0xFFFFFFFF);
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
break 3;
} while (false);
$t15 = F21::run((($l6 < -6917529027641081856)) ? (($l2 + 1560) & 0xFFFFFFFF) : $l1, 1055763, 6);
$l3 = (int)(($t15 === 0));
} while (false);
do {
$t16 = ($l6 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 1560) & 0xFFFFFFFF);
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
} while (false);
$t18 = ($l3 === 0);
if ($t18) { break 2; }
} while (false);
do {
$t19 = ($l4 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 1584) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l8 = ($l2 + 664) & 0xFFFFFFFF;
__storeI64($l2 + 1552, 0);
__storeI64($l2 + 1544, 0);
__storeI64($l2 + 1536, 0);
if (($addr = $l2 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t20;
$l9 = ((($l2 + 656) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ($l2 + 712) & 0xFFFFFFFF;
$l11 = ((($l2 + 656) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l12 = ((($l2 + 1344) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ($l2 + 736) & 0xFFFFFFFF;
$l14 = ((($l2 + 1224) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l15 = ((($l2 + 1080) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t21 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
if (($addr = $l2 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
$l1 = (((($l5 < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t22) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l6 === $l4);
if ($t24) { break 2; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t25;
$t26 = ($l3 > 32);
if ($t26) { break 3; }
$t27 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t27) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
$t28 = ($l5 >= 1);
if ($t28) { break 3; }
break 4;
} while (false);
$t29 = ($l3 === 34);
if ($t29) { break 4; }
$t30 = ($l3 === 39);
if ($t30) { break 4; }
$l7 = ((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l4;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t31) { break 7; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t32;
$t33 = ($l3 === 40);
if ($t33) { break 6; }
do {
$t34 = ($l3 > 32);
if ($t34) { break 1; }
$t35 = (((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1;
if ($t35) { break 7; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 2; }
} while (false);
F64::run(($l2 + 1584) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t38);
if (($addr = $l2 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t39);
if (($addr = $l2 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t40);
__storeI328($l0 + 24, 1);
break 5;
} while (false);
__storeI64($l2 + 1528, 0);
__storeI64($l2 + 1520, 0);
__storeI64($l2 + 1512, 0);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t41 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
do {
if (($addr = $l2 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (($t43 < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t42;
$l17 = ($l4 & 0xFFFFFFFF);
$l18 = ($l16 + $l17) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t44;
$t45 = ($l1 === $l3);
if ($t45) { break 1; }
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
do {
do {
$t46 = ($l1 !== 92);
if ($t46) { break 1; }
$t47 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t47) { break 2; }
} while (false);
F99::run(($l2 + 1512) & 0xFFFFFFFF, $l1);
$l4 = $l5;
continue 6;
} while (false);
do {
$t48 = __loadI328U((($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t48;
$t49 = ($l1 !== 110);
if ($t49) { break 1; }
$l1 = 10;
break 5;
} while (false);
do {
$t50 = ($l1 !== 116);
if ($t50) { break 1; }
$l1 = 9;
break 5;
} while (false);
$t51 = F2097::run($l1);
$t52 = (($t51 & 255) !== 1);
if ($t52) { break 4; }
$l19 = ($l18 + 1) & 0xFFFFFFFF;
$l1 = 0;
$l18 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (int)(!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t53 = $l20;
if ($t53) { break 2; }
$t54 = ($l1 > 5);
if ($t54) { break 2; }
$t55 = __loadI328U((($l19 + $l1) & 0xFFFFFFFF));
$t56 = F2097::run($t55);
$l4 = $t56;
$t57 = (($l4 & 255) !== 1);
if ($t57) { break 3; }
do {
$t58 = ($l18 > 268435455);
if ($t58) { break 1; }
$l20 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l18 = ($l20 + ((($l4 & 0xFFFFFFFF)) >> (8 & 31))) & 0xFFFFFFFF;
$t59 = ($l18 < $l20);
if ($t59) { break 9; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 2;
} while (false);
break;
}
F45::run(1000786436, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t60 = ($l20 === 0);
if ($t60) { break 1; }
$l4 = $l5;
break 4;
} while (false);
$l1 = ((($l17 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l1 = ((($l17 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
} while (false);
$t61 = __loadI648U((($l16 + $l1) & 0xFFFFFFFF));
$l4 = $t61;
$l4 = __add64($l5, ((((int)((($l4 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN))))) & (__shru64(4294981120, $l4))));
} while (false);
$l1 = $l18 & 2095104;
$t62 = ((($l18 + 4293853184) & 0xFFFFFFFF) < 4293853185);
if ($t62) { continue 5; }
$t63 = ($l1 === 55296);
if ($t63) { continue 5; }
do {
$t64 = ($l18 > 127);
if ($t64) { break 1; }
F99::run(($l2 + 1512) & 0xFFFFFFFF, $l18);
continue 6;
} while (false);
do {
$t65 = ($l18 > 2047);
if ($t65) { break 1; }
F99::run(($l2 + 1512) & 0xFFFFFFFF, ($l18 >> (6 & 31)) | 4294967232);
F99::run(($l2 + 1512) & 0xFFFFFFFF, ($l18 & 63) | 4294967168);
continue 6;
} while (false);
do {
$t66 = ($l18 > 65535);
if ($t66) { break 1; }
F99::run(($l2 + 1512) & 0xFFFFFFFF, ($l18 >> (12 & 31)) | 4294967264);
F99::run(($l2 + 1512) & 0xFFFFFFFF, (($l18 >> (6 & 31)) & 63) | 4294967168);
F99::run(($l2 + 1512) & 0xFFFFFFFF, ($l18 & 63) | 4294967168);
continue 6;
} while (false);
F99::run(($l2 + 1512) & 0xFFFFFFFF, ($l18 >> (18 & 31)) | 4294967280);
F99::run(($l2 + 1512) & 0xFFFFFFFF, (($l18 >> (12 & 31)) & 63) | 4294967168);
F99::run(($l2 + 1512) & 0xFFFFFFFF, (($l18 >> (6 & 31)) & 63) | 4294967168);
F99::run(($l2 + 1512) & 0xFFFFFFFF, ($l18 & 63) | 4294967168);
continue 5;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
} while (false);
if (($addr = $l2 + 1512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t67;
if (($addr = $l2 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t68;
F639::run(($l2 + 584) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l1, $l5);
if (($addr = $l2 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 680, $t69);
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 672, $t70);
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 664, $t71);
do {
if (($addr = $l2 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 === 0);
if ($t73) { break 1; }
F85::run($l1);
} while (false);
__storeI328($l2 + 656, 0);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 6;
} while (false);
F45::run(1000786436, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run(($l2 + 1512) & 0xFFFFFFFF, $l1);
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
continue 1;
}
} while (false);
$l7 = $l5;
} while (false);
F67::run(($l2 + 560) & 0xFFFFFFFF, ($l2 + 1584) & 0xFFFFFFFF, $l4, $l7);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t74;
__storeI64($l2 + 976, $l21);
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 968, $t75);
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 960, $t76);
F670::run(($l2 + 536) & 0xFFFFFFFF, ($l2 + 960) & 0xFFFFFFFF);
if (($addr = $l2 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t77;
__storeI64($l2 + 1504, $l22);
if (($addr = $l2 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1496, $t78);
if (($addr = $l2 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1488, $t79);
do {
$t80 = ($l21 < 1);
if ($t80) { break 1; }
F64::run(($l2 + 960) & 0xFFFFFFFF);
} while (false);
do {
$t81 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t81) { break 1; }
if (($addr = $l2 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (($t83 < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t82;
$t84 = __loadI328U((($l16 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t85 = ($t84 !== 40);
if ($t85) { break 1; }
$l20 = 1;
$l3 = 0;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l4 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l16 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = $l3;
$l18 = $l19 & 255;
$l5 = $l4;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = (int)((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t86 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t86) { break 6; }
$t87 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < __s32(1));
if ($t87) { break 6; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t88;
$t89 = ($l18 === 0);
if ($t89) { break 2; }
do {
$t90 = ($l3 !== 92);
if ($t90) { break 1; }
$t91 = !__ltu64(((\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1))), $l6);
if ($t91) { break 1; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
continue 2;
} while (false);
break;
}
$l3 = (($l3 === $l18)) ? 0 : $l19;
$l4 = $l5;
break 2;
} while (false);
do {
do {
do {
$t92 = ($l3 + 4294967262) & 0xFFFFFFFF;
if ($t92 === 0) { break 4; } elseif ($t92 === 1) { break 1; } elseif ($t92 === 2) { break 1; } elseif ($t92 === 3) { break 1; } elseif ($t92 === 4) { break 1; } elseif ($t92 === 5) { break 4; } elseif ($t92 === 6) { break 3; } elseif ($t92 === 7) { break 2; } else { break 1; }
} while (false);
$l3 = 0;
break 3;
} while (false);
$l3 = 0;
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$t93 = $l20;
if ($t93) { break 2; }
$l3 = 1;
break 6;
} while (false);
$l1 = ($l20 + 1) & 0xFFFFFFFF;
$t94 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20));
if ($t94) { break 2; }
$l3 = 0;
$l20 = $l1;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
F45::run(1000786436, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l5;
} while (false);
F67::run(($l2 + 512) & 0xFFFFFFFF, ($l2 + 1584) & 0xFFFFFFFF, $l7, $l4);
if (($addr = $l2 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 952, $t95);
if (($addr = $l2 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 944, $t96);
if (($addr = $l2 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 936, $t97);
F65::run(($l2 + 488) & 0xFFFFFFFF, ($l2 + 936) & 0xFFFFFFFF);
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t98;
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t99;
if (($addr = $l2 + 492) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t100;
if (($addr = $l2 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t101;
do {
if (($addr = $l2 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F64::run(($l2 + 936) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1480, $l5);
__storeI64($l2 + 1472, $l7);
__storeI32($l2 + 1468, $l1);
__storeI32($l2 + 1464, $l18);
do {
$t104 = ($l3 === 0);
if ($t104) { break 1; }
if (($addr = $l2 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = __loadI328U(((((($t106 < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t105) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = __add64($l4, (((int)(($t107 === 41)))));
} while (false);
$t108 = F63::run(1238784, ($l2 + 1488) & 0xFFFFFFFF);
$l1 = $t108;
do {
$t109 = ($l22 < 1);
if ($t109) { break 1; }
F64::run(($l2 + 1488) & 0xFFFFFFFF);
} while (false);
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
$t110 = $l1;
if ($t110 === 0) { break 1; } elseif ($t110 === 1) { break 2; } elseif ($t110 === 2) { break 3; } elseif ($t110 === 3) { break 4; } elseif ($t110 === 4) { break 5; } elseif ($t110 === 5) { break 4; } elseif ($t110 === 6) { break 6; } elseif ($t110 === 7) { break 7; } elseif ($t110 === 8) { break 8; } elseif ($t110 === 9) { break 9; } else { break 10; }
} while (false);
F688::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t113;
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t114;
do {
do {
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t115;
$t116 = (((int)(($l5 === 0))) === 0);
if ($t116) { break 1; }
$l7 = 0;
$l21 = 4;
$l3 = 0;
$l18 = 1058878;
break 2;
} while (false);
F65::run(($l2 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t117;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t118;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t119;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t120;
} while (false);
__storeI64($l2 + 1456, $l7);
__storeI64($l2 + 1448, $l21);
__storeI32($l2 + 1444, $l3);
__storeI32($l2 + 1440, $l18);
do {
do {
do {
do {
do {
$t121 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t121) { break 1; }
F670::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 1440) & 0xFFFFFFFF);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t122;
__storeI64($l2 + 928, $l21);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 920, $t123);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 912, $t124);
$t125 = F63::run(1238472, ($l2 + 912) & 0xFFFFFFFF);
$l3 = $t125;
do {
$t126 = ($l21 < 1);
if ($t126) { break 1; }
F64::run(($l2 + 912) & 0xFFFFFFFF);
} while (false);
$t127 = $l3;
if ($t127 === 0) { break 4; } elseif ($t127 === 1) { break 5; } else { break 2; }
} while (false);
$t128 = F1090::run(($l1 + 24) & 0xFFFFFFFF);
$l3 = $t128;
F344::run($l1, $l5, $l22);
$l1 = $l3 & 255;
$l1 = (($l1 === 21)) ? 4 : $l1;
break 2;
} while (false);
F344::run($l1, $l5, $l22);
$l1 = 4;
} while (false);
if (($addr = $l2 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t129);
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t130);
if (($addr = $l2 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t131);
__storeI328($l2 + 688, $l1);
__storeI328($l2 + 656, 5);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 24;
} while (false);
do {
$t132 = ($l7 < 1);
if ($t132) { break 1; }
F64::run(($l2 + 1440) & 0xFFFFFFFF);
} while (false);
F344::run($l1, $l5, $l22);
__storeI328($l2 + 656, 2);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 23;
} while (false);
do {
$t133 = ($l7 < 1);
if ($t133) { break 1; }
F64::run(($l2 + 1440) & 0xFFFFFFFF);
} while (false);
F344::run($l1, $l5, $l22);
__storeI328($l2 + 656, 1);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 22;
} while (false);
F688::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t136;
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t137;
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t138;
$t139 = (($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t139) { break 9; }
$l3 = 4;
do {
$t140 = ($l5 === 2);
if ($t140) { break 1; }
$t141 = F1090::run(($l1 + 48) & 0xFFFFFFFF);
$l3 = $t141 & 255;
$l3 = (($l3 === 21)) ? 4 : $l3;
} while (false);
F65::run(($l2 + 104) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 680, $t142);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 672, $t143);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 664, $t144);
F65::run(($l2 + 80) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t145;
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t146;
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t147;
F344::run($l1, $l5, $l7);
__storeI64($l2 + 904, $l23);
__storeI64($l2 + 896, $l22);
__storeI64($l2 + 888, $l21);
F703::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 704, $t148);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 696, $t149);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 688, $t150);
do {
if (($addr = $l2 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F64::run(($l2 + 888) & 0xFFFFFFFF);
} while (false);
__storeI328($l2 + 712, $l3);
__storeI328($l2 + 656, 6);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 21;
} while (false);
F703::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 680, $t153);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 672, $t154);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 664, $t155);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
__storeI328($l2 + 656, 3);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 20;
} while (false);
F688::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t159 = ($t158 < 1);
if ($t159) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t160;
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t161;
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t162;
$t163 = ($l5 === 0);
if ($t163) { break 8; }
F65::run(($l2 + 200) & 0xFFFFFFFF, $l3);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t164;
__storeI64($l2 + 1432, $l21);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t165;
__storeI64($l2 + 1424, $l22);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1416, $t166);
$l18 = 0;
do {
$t167 = ($l5 === 1);
if ($t167) { break 1; }
F65::run(($l2 + 176) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t168;
__storeI64($l2 + 672, $l23);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 664, $t169);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 656, $t170);
F670::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t171;
__storeI64($l2 + 1624, $l24);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1616, $t172);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1608, $t173);
do {
$t174 = ($l23 < 1);
if ($t174) { break 1; }
F64::run(($l2 + 656) & 0xFFFFFFFF);
} while (false);
$t175 = F63::run(1238952, ($l2 + 1608) & 0xFFFFFFFF);
$l18 = $t175;
do {
$t176 = ($l24 < 1);
if ($t176) { break 1; }
F64::run(($l2 + 1608) & 0xFFFFFFFF);
} while (false);
$l18 = (($l18 < 3)) ? (($l18 + 1) & 0xFFFFFFFF) : 0;
} while (false);
F344::run($l3, $l5, $l7);
do {
$t177 = ($l1 !== 3);
if ($t177) { break 1; }
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t178);
if (($addr = $l2 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t179);
if (($addr = $l2 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t180);
__storeI328($l2 + 656, 4);
__storeI328($l2 + 688, $l18);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 20;
} while (false);
do {
$t181 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l22) === 0);
if ($t181) { break 1; }
if (($addr = $l2 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t182);
if (($addr = $l2 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t183);
if (($addr = $l2 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t184);
__storeI328($l2 + 656, 11);
__storeI328($l2 + 688, $l18);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 20;
} while (false);
$t185 = ($l21 < 1);
if ($t185) { continue 19; }
F64::run(($l2 + 1416) & 0xFFFFFFFF);
continue 19;
} while (false);
F65::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t186;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t187;
if (($addr = $l2 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t188;
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t189;
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 < 1);
if ($t191) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 872, $l7);
__storeI32($l2 + 868, $l1);
__storeI32($l2 + 864, $l3);
__storeI64($l2 + 880, $l5);
F670::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 864) & 0xFFFFFFFF);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t192;
__storeI64($l2 + 1408, $l7);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1400, $t193);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1392, $t194);
do {
$t195 = ($l5 < 1);
if ($t195) { break 1; }
F64::run(($l2 + 864) & 0xFFFFFFFF);
} while (false);
$t196 = F63::run(1238976, ($l2 + 1392) & 0xFFFFFFFF);
$l1 = $t196;
do {
$t197 = ($l7 < 1);
if ($t197) { break 1; }
F64::run(($l2 + 1392) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t198 = $l1;
if ($t198 === 0) { break 1; } elseif ($t198 === 1) { break 2; } elseif ($t198 === 2) { break 3; } else { break 4; }
} while (false);
__storeI64($l2 + 680, 0);
__storeI64($l2 + 672, 18);
__storeI32($l2 + 668, 0);
__storeI32($l2 + 664, 1060342);
__storeI328($l2 + 656, 0);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 21;
} while (false);
__storeI64($l2 + 680, 0);
__storeI64($l2 + 672, 17);
__storeI32($l2 + 668, 0);
__storeI32($l2 + 664, 1060304);
__storeI328($l2 + 656, 0);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 20;
} while (false);
__storeI64($l2 + 680, 0);
__storeI64($l2 + 672, 24);
__storeI32($l2 + 668, 0);
__storeI32($l2 + 664, 1060279);
__storeI328($l2 + 656, 0);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 19;
} while (false);
__storeI64($l2 + 680, 0);
__storeI64($l2 + 672, 11);
__storeI32($l2 + 668, 0);
__storeI32($l2 + 664, 1060267);
__storeI328($l2 + 656, 0);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 18;
} while (false);
F688::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t200 = ($t199 < 1);
if ($t200) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t201;
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t202;
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t203;
$t204 = (($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t204) { break 7; }
F2432::run(($l2 + 1344) & 0xFFFFFFFF, $l1);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t205;
__storeI64($l12, 0);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t206;
__storeI64($l12 + 8, 0);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t207;
__storeI64($l12 + 16, 0);
if (($addr = $l2 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1336, $t208);
if (($addr = $l2 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1328, $t209);
if (($addr = $l2 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1320, $t210);
__storeI64($l2 + 1344, 0);
__storeI64($l2 + 1352, 0);
__storeI64($l2 + 1360, 0);
__storeI64($l2 + 1296, $l21);
__storeI64($l2 + 1304, $l22);
__storeI64($l2 + 1312, $l23);
F65::run(($l2 + 272) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t211;
__storeI64($l2 + 1288, $l21);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t212;
__storeI64($l2 + 1280, $l22);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1272, $t213);
do {
do {
$t214 = ($l5 === 2);
if ($t214) { break 1; }
$t215 = F1090::run(($l1 + 48) & 0xFFFFFFFF);
$l3 = $t215;
F344::run($l1, $l5, $l7);
$l1 = $l3 & 255;
$l1 = (($l1 === 21)) ? 4 : $l1;
break 2;
} while (false);
F344::run($l1, 2, $l7);
$l1 = 4;
} while (false);
do {
$t216 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l22) === 0);
if ($t216) { break 1; }
if (($addr = $l2 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t217);
if (($addr = $l2 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t218);
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t219);
if (($addr = $l2 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t220);
if (($addr = $l2 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t221);
if (($addr = $l2 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t222);
if (($addr = $l2 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t223);
if (($addr = $l2 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t224);
if (($addr = $l2 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t225);
__storeI328($l2 + 656, 12);
__storeI328($l2 + 736, $l1);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 18;
} while (false);
do {
$t226 = ($l21 < 1);
if ($t226) { break 1; }
F64::run(($l2 + 1272) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t228 = ($t227 < 1);
if ($t228) { break 1; }
F64::run(($l2 + 1296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t230 = ($t229 < 1);
if ($t230) { continue 17; }
F64::run(($l2 + 1320) & 0xFFFFFFFF);
continue 17;
} while (false);
F688::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 < 1);
if ($t232) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t233;
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t234;
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t235;
$t236 = (($l5 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t236) { break 7; }
F2432::run(($l2 + 1224) & 0xFFFFFFFF, $l1);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t237;
__storeI64($l14, 0);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t238;
__storeI64($l14 + 8, 0);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t239;
__storeI64($l14 + 16, 0);
if (($addr = $l2 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1216, $t240);
if (($addr = $l2 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1208, $t241);
if (($addr = $l2 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1200, $t242);
__storeI64($l2 + 1224, 0);
__storeI64($l2 + 1232, 0);
__storeI64($l2 + 1240, 0);
__storeI64($l2 + 1176, $l21);
__storeI64($l2 + 1184, $l22);
__storeI64($l2 + 1192, $l23);
F65::run(($l2 + 344) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t243;
__storeI64($l2 + 1168, $l21);
if (($addr = $l2 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t244;
__storeI64($l2 + 1160, $l22);
if (($addr = $l2 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1152, $t245);
F65::run(($l2 + 320) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
if (($addr = $l2 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 856, $t246);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 848, $t247);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 840, $t248);
F703::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 840) & 0xFFFFFFFF);
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t249;
__storeI64($l2 + 1144, $l23);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1136, $t250);
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1128, $t251);
do {
if (($addr = $l2 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F64::run(($l2 + 840) & 0xFFFFFFFF);
} while (false);
do {
do {
$t254 = ($l5 === 3);
if ($t254) { break 1; }
$t255 = F1090::run(($l1 + 72) & 0xFFFFFFFF);
$l3 = $t255;
F344::run($l1, $l5, $l7);
$l1 = $l3 & 255;
$l1 = (($l1 === 21)) ? 4 : $l1;
break 2;
} while (false);
F344::run($l1, 3, $l7);
$l1 = 4;
} while (false);
do {
$t256 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l22) === 0);
if ($t256) { break 1; }
if (($addr = $l2 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t257);
if (($addr = $l2 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t258);
if (($addr = $l2 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t259);
if (($addr = $l2 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t260);
if (($addr = $l2 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t261);
if (($addr = $l2 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t262);
if (($addr = $l2 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t263);
if (($addr = $l2 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t264);
if (($addr = $l2 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t265);
__storeI328($l2 + 656, 13);
if (($addr = $l2 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t266);
if (($addr = $l2 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t267);
if (($addr = $l2 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t268);
__storeI328($l2 + 760, $l1);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 17;
} while (false);
do {
$t269 = ($l23 < 1);
if ($t269) { break 1; }
F64::run(($l2 + 1128) & 0xFFFFFFFF);
} while (false);
do {
$t270 = ($l21 < 1);
if ($t270) { break 1; }
F64::run(($l2 + 1152) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F64::run(($l2 + 1176) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = ($t273 < 1);
if ($t274) { continue 16; }
F64::run(($l2 + 1200) & 0xFFFFFFFF);
continue 16;
} while (false);
F688::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = ($t275 < 1);
if ($t276) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t277;
if (($addr = $l2 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t278;
if (($addr = $l2 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t279;
$t280 = ($l7 === 0);
if ($t280) { break 7; }
F2432::run(($l2 + 1080) & 0xFFFFFFFF, $l1);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t281;
__storeI64($l15, 0);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t282;
__storeI64($l15 + 8, 0);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t283;
__storeI64($l15 + 16, 0);
if (($addr = $l2 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1072, $t284);
if (($addr = $l2 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1064, $t285);
if (($addr = $l2 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1056, $t286);
__storeI64($l2 + 1080, 0);
__storeI64($l2 + 1088, 0);
__storeI64($l2 + 1096, 0);
__storeI64($l2 + 1032, $l21);
__storeI64($l2 + 1040, $l22);
__storeI64($l2 + 1048, $l23);
$t287 = ($l7 === 1);
if ($t287) { break 8; }
F65::run(($l2 + 392) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t288;
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t289;
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t290;
F344::run($l1, $l7, $l5);
__storeI64($l2 + 832, $l21);
__storeI64($l2 + 824, $l23);
__storeI64($l2 + 816, $l22);
F670::run(($l2 + 368) & 0xFFFFFFFF, ($l2 + 816) & 0xFFFFFFFF);
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t291;
__storeI64($l2 + 808, $l5);
if (($addr = $l2 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 800, $t292);
if (($addr = $l2 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 792, $t293);
do {
$t294 = ($l21 < 1);
if ($t294) { break 1; }
F64::run(($l2 + 816) & 0xFFFFFFFF);
} while (false);
$t295 = F63::run(1238976, ($l2 + 792) & 0xFFFFFFFF);
$l3 = $t295;
do {
$t296 = ($l5 < 1);
if ($t296) { break 1; }
F64::run(($l2 + 792) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
$t297 = ($l3 >= 3);
if ($t297) { break 13; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
break 13;
} while (false);
F65::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
if (($addr = $l2 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t298;
__storeI64($l2 + 784, $l5);
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 776, $t299);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 768, $t300);
F670::run(($l2 + 440) & 0xFFFFFFFF, ($l2 + 768) & 0xFFFFFFFF);
if (($addr = $l2 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t301;
__storeI64($l2 + 1024, $l7);
if (($addr = $l2 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1016, $t302);
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1008, $t303);
do {
$t304 = ($l5 < 1);
if ($t304) { break 1; }
F64::run(($l2 + 768) & 0xFFFFFFFF);
} while (false);
$t305 = F63::run(1238640, ($l2 + 1008) & 0xFFFFFFFF);
$l1 = $t305;
do {
$t306 = ($l7 < 1);
if ($t306) { break 1; }
F64::run(($l2 + 1008) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t307 = $l1;
if ($t307 === 0) { break 1; } elseif ($t307 === 1) { break 2; } elseif ($t307 === 2) { break 3; } else { break 4; }
} while (false);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t309 = ($t308 < 1);
if ($t309) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1000, 0);
__storeI64($l2 + 992, 2);
__storeI32($l2 + 988, 0);
__storeI32($l2 + 984, 1093905);
break 13;
} while (false);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t311 = ($t310 < 1);
if ($t311) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1000, 0);
__storeI64($l2 + 992, 1);
__storeI32($l2 + 988, 0);
__storeI32($l2 + 984, 1060359);
break 12;
} while (false);
do {
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t313 = ($t312 < 1);
if ($t313) { break 1; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1000, 0);
__storeI64($l2 + 992, 1);
__storeI32($l2 + 988, 0);
__storeI32($l2 + 984, 1093912);
break 11;
} while (false);
F703::run(($l2 + 416) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t314;
__storeI64($l2 + 1000, $l5);
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t315;
__storeI64($l2 + 992, $l7);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 984, $t316);
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t318 = ($t317 > 0);
if ($t318) { break 8; }
break 9;
} while (false);
if (($addr = $l2 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t320 = ($t319 < 1);
if ($t320) { continue 13; }
F64::run(($l2 + 1464) & 0xFFFFFFFF);
continue 13;
} while (false);
F344::run($l1, $l5, $l7);
continue 12;
} while (false);
F344::run($l3, 0, $l7);
continue 11;
} while (false);
F344::run($l1, $l5, $l7);
continue 10;
} while (false);
F344::run($l1, $l5, $l7);
continue 9;
} while (false);
F344::run($l1, 0, $l5);
continue 8;
} while (false);
F344::run($l1, 1, $l5);
$l1 = 0;
break 5;
} while (false);
F64::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
$t321 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l7) === 0);
if ($t321) { break 2; }
} while (false);
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t322);
if (($addr = $l2 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t323);
if (($addr = $l2 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t324);
__storeI328($l2 + 656, 15);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 4;
} while (false);
$t325 = ($l5 < 1);
if ($t325) { continue 3; }
F64::run(($l2 + 984) & 0xFFFFFFFF);
continue 3;
} while (false);
if (($addr = $l2 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t326);
if (($addr = $l2 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t327);
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t328);
if (($addr = $l2 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t329);
if (($addr = $l2 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t330);
if (($addr = $l2 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t331);
__storeI328($l2 + 656, 14);
__storeI328($l2 + 712, $l1);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 2;
} while (false);
$t332 = F63::run(1238736, ($l2 + 1488) & 0xFFFFFFFF);
$l1 = $t332;
do {
$t333 = ($l22 < 1);
if ($t333) { break 1; }
F64::run(($l2 + 1488) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t334 = $l1;
if ($t334 === 0) { break 1; } elseif ($t334 === 1) { break 2; } elseif ($t334 === 2) { break 3; } elseif ($t334 === 3) { break 4; } else { break 5; }
} while (false);
__storeI328($l2 + 656, 7);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 5;
} while (false);
__storeI328($l2 + 656, 8);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 4;
} while (false);
__storeI328($l2 + 656, 9);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 3;
} while (false);
__storeI328($l2 + 656, 10);
F2431::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 2;
} while (false);
$l4 = __add64($l7, (((int)(($l7 === $l4)))));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1632) & 0xFFFFFFFF;
}
}
