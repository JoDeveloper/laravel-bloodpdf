<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2460 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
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
$l5 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2463::run(($l5 + 128) & 0xFFFFFFFF, $l1, $l2, $l4);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l5 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeI64($l5 + 912, 0);
__storeI64($l5 + 920, 0);
__storeI64($l5 + 928, 0);
__storeI64($l5 + 904, 0);
__storeI64($l5 + 896, 1);
__storeI32($l5 + 892, 0);
__storeI32($l5 + 888, 1087131);
$l1 = ((((__mul32((($l8 & 0xFFFFFFFF)), 48)) + ((($l8 === 0)) ? 1298688 : $l7)) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l9 = (($l5 + 344) & 0xFFFFFFFF) | 4;
$l10 = ((($l5 + 152) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l11 = 0;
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
do {
do {
$t3 = ($l8 === $l11);
if ($t3) { break 1; }
$l12 = ($l1 + 24) & 0xFFFFFFFF;
F65::run(($l5 + 104) & 0xFFFFFFFF, $l12);
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
__storeI64($l5 + 312, $l13);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 304, $t5);
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 296, $t6);
F1744::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 296) & 0xFFFFFFFF);
__storeI32($l5 + 252, 0);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t7;
__storeI64($l5 + 264, $l14);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
__storeI64($l5 + 256, $l15);
if (($addr = $l5 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
__storeI32($l5 + 248, $l4);
do {
$t10 = ($l13 < 1);
if ($t10) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$l16 = 0;
do {
$l2 = (int)(($l14 < -6917529027641081856));
$t11 = ((($l2) ? (((($l14 >> 56) & 255)) & 31) : $l15) !== 7);
if ($t11) { break 1; }
$t12 = F21::run(($l2) ? (($l5 + 248) & 0xFFFFFFFF) : $l4, 1055786, 7);
$l16 = (int)(($t12 === 0));
} while (false);
do {
$t13 = ($l14 < 1);
if ($t13) { break 1; }
F64::run(($l5 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l14 = $t15;
$l2 = (int)(($l14 < -6917529027641081856));
$l4 = ($l2) ? $l1 : $t14;
$t16 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l13 = ($l2) ? (((($l14 >> 56) & 255)) & 31) : $t16;
$l15 = (\is_int($v64 = $l13 + -3) ? $v64 : __add64($l13, -3));
$t17 = ((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t17) { break 9; }
$t18 = ($l15 & 0xFFFFFFFF);
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 9; } elseif ($t18 === 2) { break 3; } else { break 2; }
} while (false);
if (($addr = $l5 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 < 1);
if ($t20) { break 4; }
F64::run(($l5 + 888) & 0xFFFFFFFF);
break 4;
} while (false);
$t21 = F21::run($l4, 1055687, 3);
$t22 = $t21;
if ($t22) { break 7; }
$t23 = F2464::run($l12);
$t24 = $t23 & 1;
if ($t24) { break 2; }
break 7;
} while (false);
$t25 = F21::run($l4, 1089577, 5);
$t26 = $t25;
if ($t26) { break 6; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l14 = $t28;
$l17 = (int)(($l14 < -6917529027641081856));
$l2 = ($l17) ? $l12 : $t27;
$t29 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l15 = ($l17) ? (((($l14 >> 56) & 255)) & 31) : $t29;
$t30 = ($l15 !== 3);
if ($t30) { break 3; }
$t31 = F21::run($l2, 1055687, 3);
$t32 = $t31;
if ($t32) { break 3; }
} while (false);
do {
if (($addr = $l5 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 888) & 0xFFFFFFFF);
} while (false);
$t35 = ($l16 === 0);
if ($t35) { break 1; }
F1566::run(($l5 + 392) & 0xFFFFFFFF, $l0, 4278190080);
__storeI64($l5 + 832, 4625196817309499392);
if (($addr = $l0 + 490) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l5 + 882, $t36);
if (($addr = $l0 + 478) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l5 + 870, $t37);
if (($addr = $l0 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 856, $t38);
F1569::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l5 + 392) & 0xFFFFFFFF, 496);
} while (false);
if (($addr = $l5 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t39;
$t40 = ((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t40) { break 2; }
if (($addr = $l5 + 912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t41;
break 3;
} while (false);
__storeI64($l5 + 328, $l15);
__storeI32($l5 + 324, 0);
__storeI32($l5 + 320, $l2);
$l2 = (int)(($l14 === 0));
__storeI64($l5 + 336, ($l2) ? 0 : -5764607523034234880);
$l17 = 1;
$t42 = $l2;
if ($t42) { break 5; }
break 4;
} while (false);
if (($addr = $l5 + 912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t43;
$l14 = (($l13 >> 1) & 9223372036854775807);
$t44 = __ltu64(((\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1))), $l14);
if ($t44) { break 1; }
$l1 = ((((__mul32((($l13 & 0xFFFFFFFF)), 48)) + $l2) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l4 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l14 === 0);
if ($t45) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 960) & 0xFFFFFFFF, $l4, 48);
__copy($__bloodpdfEngineM, $l4, $l1, 48);
__copy($__bloodpdfEngineM, $l1, ($l5 + 960) & 0xFFFFFFFF, 48);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l1 = ($l1 + 4294967248) & 0xFFFFFFFF;
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t46;
$l14 = $l13;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t47 = ($l14 !== 0);
if ($t47) { break 1; }
$l14 = $l13;
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l14 === 0);
if ($t48) { break 4; }
do {
do {
$t49 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l11 = $t49;
$t50 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l11 < -6917529027641081856));
$t51 = ((($l4) ? (((($l11 >> 56) & 255)) & 31) : $t50) !== 5);
if ($t51) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t53 = F21::run(($l4) ? $l1 : $t52, 1053372, 5);
$t54 = ($t53 === 0);
if ($t54) { break 2; }
} while (false);
F2461::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l3, $l6);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t55 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l11 = $t55;
$t56 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l11 < -6917529027641081856));
$t57 = ((($l4) ? (((($l11 >> 56) & 255)) & 31) : $t56) !== 5);
if ($t57) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t59 = F21::run(($l4) ? $l1 : $t58, 1053372, 5);
$t60 = $t59;
if ($t60) { break 1; }
F2461::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l3, $l6);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F323::run($l2, $l13, $l15);
do {
do {
if (($addr = $l0 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t61;
$t62 = ($l6 < (1.0));
if ($t62) { break 1; }
if (($addr = $l0 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t63;
if (($addr = $l0 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = (((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t64) === 0);
if ($t65) { break 2; }
} while (false);
if (($addr = $l0 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t66;
__storeI64($l0 + 464, 4607182418800017408);
__storeF64($l0 + 416, $l6 * $l3);
} while (false);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($l7, $l8, $t67);
$__bloodpdfEngineG0 = ($l5 + 1008) & 0xFFFFFFFF;
return;
} while (false);
__storeI64($l5 + 328, $l13);
$l17 = 0;
__storeI32($l5 + 324, 0);
__storeI32($l5 + 320, $l4);
$l2 = (int)(($l14 === 0));
__storeI64($l5 + 336, ($l2) ? 0 : -5764607523034234880);
$t68 = $l2;
if ($t68) { break 2; }
} while (false);
F73::run(($l5 + 320) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 384, $t69);
if (($addr = $l5 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 376, $t70);
if (($addr = $l5 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 368, $t71);
do {
do {
do {
$t72 = F383::run(($l5 + 888) & 0xFFFFFFFF, ($l5 + 320) & 0xFFFFFFFF);
$t73 = $t72 & 1;
if ($t73) { break 1; }
__storeI64($l5 + 288, 0);
__storeI64($l5 + 280, 411);
__storeI32($l5 + 276, 0);
__storeI32($l5 + 272, 1073950);
$t74 = F383::run(($l5 + 272) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF);
$t75 = $t74 & 1;
if ($t75) { break 2; }
} while (false);
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 < 1);
if ($t77) { break 2; }
F64::run(($l5 + 368) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
$t78 = $l17;
if ($t78) { break 1; }
$t79 = F2464::run($l12);
$t80 = (($t79 & 1) === 0);
if ($t80) { break 2; }
} while (false);
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI32($l9 + 16, 0);
__storeI32($l5 + 344, 1097352);
F191::run(($l5 + 888) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF);
F191::run(($l5 + 368) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF);
do {
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run(($l5 + 368) & 0xFFFFFFFF);
} while (false);
F186::run(($l5 + 344) & 0xFFFFFFFF, 1087131, 1, 354272847);
do {
if (($addr = $l5 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l5 + 888) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 904, $t85);
if (($addr = $l5 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 896, $t86);
if (($addr = $l5 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 888, $t87);
break 2;
} while (false);
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run(($l5 + 368) & 0xFFFFFFFF);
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
$t90 = $l16;
if ($t90) { break 1; }
$t91 = $l17;
if ($t91) { break 21; }
$t92 = F2464::run($l12);
$t93 = $t92 & 1;
if ($t93) { break 21; }
F65::run(($l5 + 56) & 0xFFFFFFFF, $l12);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t94;
__storeI64($l5 + 952, $l18);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 944, $t95);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 936, $t96);
F1744::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 936) & 0xFFFFFFFF);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t97;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t98;
if (($addr = $l5 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t99;
do {
$t100 = ($l18 < 1);
if ($t100) { break 1; }
F64::run(($l5 + 936) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 976, $l14);
__storeI64($l5 + 968, $l15);
__storeI32($l5 + 964, 0);
__storeI32($l5 + 960, $l2);
$l13 = (\is_int($v64 = $l13 + -9) ? $v64 : __add64($l13, -9));
$t101 = ((8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t101) { break 9; }
$t102 = ($l13 & 0xFFFFFFFF);
if ($t102 === 0) { break 4; } elseif ($t102 === 1) { break 8; } elseif ($t102 === 2) { break 9; } elseif ($t102 === 3) { break 5; } elseif ($t102 === 4) { break 9; } elseif ($t102 === 5) { break 2; } elseif ($t102 === 6) { break 3; } elseif ($t102 === 7) { break 6; } elseif ($t102 === 8) { break 7; } else { break 4; }
} while (false);
$t103 = ($l13 !== 9);
if ($t103) { break 9; }
$t104 = F21::run($l4, 1057087, 9);
$t105 = $t104;
if ($t105) { break 9; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t106;
__storeI64($l5 + 216, $l14);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 208, $t107);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 200, $t108);
do {
do {
$t109 = ($l14 > 0);
if ($t109) { break 1; }
$t110 = ($l14 !== -5764607523034234880);
if ($t110) { break 2; }
} while (false);
F73::run(($l5 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 240, 0);
__storeI64($l5 + 232, 4);
__storeI32($l5 + 228, 0);
__storeI32($l5 + 224, 1050120);
$t111 = F74::run(($l5 + 912) & 0xFFFFFFFF, 48, 354272847);
__copy($__bloodpdfEngineM, $t111, ($l5 + 200) & 0xFFFFFFFF, 48);
break 20;
} while (false);
$t112 = F21::run($l4, 1054250, 14);
$t113 = $t112;
if ($t113) { break 7; }
$t114 = F383::run(1239880, ($l5 + 960) & 0xFFFFFFFF);
$l4 = $t114;
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 < 1);
if ($t116) { break 10; }
F64::run(($l5 + 960) & 0xFFFFFFFF);
$t117 = $l4 & 1;
if ($t117) { break 18; }
break 19;
} while (false);
$t118 = F21::run($l4, 1054676, 15);
$t119 = $t118;
if ($t119) { break 6; }
$t120 = F383::run(1240024, ($l5 + 960) & 0xFFFFFFFF);
$l4 = $t120;
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 < 1);
if ($t122) { break 9; }
F64::run(($l5 + 960) & 0xFFFFFFFF);
$t123 = $l4 & 1;
if ($t123) { break 17; }
break 18;
} while (false);
$t124 = F21::run($l4, 1058422, 9);
$t125 = $t124;
if ($t125) { break 5; }
$t126 = F383::run(1240456, ($l5 + 960) & 0xFFFFFFFF);
$l4 = $t126;
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t128 = ($t127 < 1);
if ($t128) { break 8; }
F64::run(($l5 + 960) & 0xFFFFFFFF);
$t129 = $l4 & 1;
if ($t129) { break 16; }
break 17;
} while (false);
$t130 = F21::run($l4, 1056475, 12);
$t131 = $t130;
if ($t131) { break 4; }
F1982::run($l5, ($l5 + 960) & 0xFFFFFFFF, 1.0, 1.0, $l6);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t132;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t133;
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 >= 1);
if ($t135) { break 12; }
break 13;
} while (false);
$t136 = F21::run($l4, 1050048, 16);
$t137 = $t136;
if ($t137) { break 3; }
$l4 = (int)(($l14 < -6917529027641081856));
$t138 = ((($l4) ? (((($l14 >> 56) & 255)) & 31) : $l15) === 4);
if ($t138) { break 9; }
break 10;
} while (false);
$t139 = F21::run($l4, 1051861, 17);
$t140 = $t139;
if ($t140) { break 2; }
F1982::run(($l5 + 16) & 0xFFFFFFFF, ($l5 + 960) & 0xFFFFFFFF, 1.0, 1.0, $l6);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t141;
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 >= 1);
if ($t143) { break 6; }
break 7;
} while (false);
$t144 = F21::run($l4, 1049844, 10);
$t145 = ($t144 === 0);
if ($t145) { break 3; }
} while (false);
$t146 = ($l14 < 1);
if ($t146) { break 11; }
F64::run(($l5 + 960) & 0xFFFFFFFF);
break 11;
} while (false);
$t147 = ($l17 === 0);
if ($t147) { break 10; }
break 11;
} while (false);
$t148 = F383::run(1240336, ($l5 + 960) & 0xFFFFFFFF);
$l4 = $t148;
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 >= 1);
if ($t150) { break 8; }
} while (false);
$t151 = $l4 & 1;
if ($t151) { break 8; }
break 9;
} while (false);
F64::run(($l5 + 960) & 0xFFFFFFFF);
} while (false);
$t152 = (((int)(($l14 === 0))) === 0);
if ($t152) { break 6; }
break 7;
} while (false);
$t153 = __loadI32((($l4) ? (($l5 + 960) & 0xFFFFFFFF) : $l2));
$t154 = ($t153 !== 1701736302);
if ($t154) { break 1; }
$t155 = ($l14 < 1);
if ($t155) { break 5; }
F64::run(($l5 + 960) & 0xFFFFFFFF);
break 5;
} while (false);
F2465::run(($l5 + 392) & 0xFFFFFFFF, ($l5 + 960) & 0xFFFFFFFF, 1.0, 1.0, $l6);
do {
if (($addr = $l5 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F64::run(($l5 + 960) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t158 = \ord($__bloodpdfEngineM[$addr]);
$t159 = ($t158 === 0);
if ($t159) { break 5; }
F2466::run(($l5 + 392) & 0xFFFFFFFF);
break 4;
} while (false);
F64::run(($l5 + 960) & 0xFFFFFFFF);
} while (false);
$t160 = ($l14 === 0);
if ($t160) { break 3; }
$t161 = ((\unpack('e', \pack('q', $l13))[1]) >= (0.0));
if ($t161) { break 2; }
break 3;
} while (false);
F64::run(($l5 + 960) & 0xFFFFFFFF);
$t162 = (($l4 & 1) === 0);
if ($t162) { break 2; }
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t163;
__storeI64($l5 + 168, $l14);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 160, $t164);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 152, $t165);
do {
do {
$t166 = ($l14 > 0);
if ($t166) { break 1; }
$t167 = ($l14 !== -5764607523034234880);
if ($t167) { break 2; }
} while (false);
F73::run(($l5 + 152) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t168);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t169);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t170);
do {
do {
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t171;
$t172 = ($l14 > 0);
if ($t172) { break 1; }
$t173 = ($l14 !== -5764607523034234880);
if ($t173) { break 2; }
} while (false);
F73::run($l10);
} while (false);
$t174 = F74::run(($l5 + 912) & 0xFFFFFFFF, 48, 354272847);
__copy($__bloodpdfEngineM, $t174, ($l5 + 152) & 0xFFFFFFFF, 48);
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l1 = ($l1 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
}
}
