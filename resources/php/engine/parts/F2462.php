<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2462 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l0 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$l6 = ($l0 + 376) & 0xFFFFFFFF;
F1891::run(($l4 + 368) & 0xFFFFFFFF, $l6);
do {
do {
do {
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l0 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t4;
$t5 = ($l7 === 0);
if ($t5) { break 1; }
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$l9 = 0;
__storeI64($l4 + 128, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
$l10 = ($l0 + 352) & 0xFFFFFFFF;
if (($addr = $l0 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = (($l5 < -6917529027641081856)) ? $l10 : $t7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
$l12 = ($l11 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l7 === $l5);
if ($t9) { break 4; }
do {
do {
$t10 = __loadI648U($l12);
$l13 = $t10;
$t11 = ((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$t12 = (((__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1;
if ($t12) { break 2; }
} while (false);
$l9 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l13 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = !(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$t14 = __loadI648U($l12);
$l14 = $t14;
$t15 = ((32 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
$t16 = (((((__shru64(4294981120, $l14)) & 0xFFFFFFFF)) & 1) === 0);
if ($t16) { break 2; }
$l9 = $l13;
} while (false);
F521::run(($l4 + 104) & 0xFFFFFFFF, $l10, $l5, $l9, 0, 3048749963);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t19;
$t20 = F74::run(($l4 + 128) & 0xFFFFFFFF, 24, 3048749963);
$l12 = $t20;
__storeI64($l12 + 16, $l14);
__storeI64($l12 + 8, $l13);
__storeI64($l12, $l5);
continue 5;
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
break;
}
} while (false);
F1429::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 368) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
break 2;
} while (false);
$l7 = 0;
if (($addr = $l4 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t21;
do {
do {
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t22;
$t23 = ($l14 !== 0);
if ($t23) { break 1; }
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, 0, $t24);
$l1 = 0.0;
$l2 = 0.0;
break 2;
} while (false);
F1744::run(($l4 + 80) & 0xFFFFFFFF, $l12);
$l10 = 0;
__storeI32($l4 + 444, 0);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t25;
__storeI64($l4 + 456, $l13);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
__storeI64($l4 + 448, $l9);
if (($addr = $l4 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
__storeI32($l4 + 440, $l15);
$l11 = 1097352;
$l5 = 0;
do {
$t28 = ($l14 === 1);
if ($t28) { break 1; }
F1744::run(($l4 + 56) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t29;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t31;
} while (false);
__storeI64($l4 + 432, $l5);
__storeI64($l4 + 424, $l7);
__storeI32($l4 + 420, 0);
__storeI32($l4 + 416, $l11);
do {
do {
do {
$l9 = __add64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l9), -3);
$t32 = ((3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t33 = ($l9 & 0xFFFFFFFF);
if ($t33 === 0) { break 1; } elseif ($t33 === 1) { break 4; } elseif ($t33 === 2) { break 6; } elseif ($t33 === 3) { break 2; } else { break 1; }
} while (false);
$t34 = F21::run((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15, 1054172, 3);
$t35 = $t34;
if ($t35) { break 7; }
$l2 = 0.0;
break 2;
} while (false);
$l10 = (($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15;
$t36 = F21::run($l10, 1055137, 6);
$t37 = $t36;
if ($t37) { break 3; }
} while (false);
do {
$t38 = ($l13 < 1);
if ($t38) { break 1; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l7 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l7;
$l13 = (\is_int($v64 = $l7 + -4) ? $v64 : __add64($l7, -4));
$t39 = ((2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t39) { break 1; }
do {
do {
do {
$t40 = ($l13 & 0xFFFFFFFF);
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 2; } else { break 3; }
} while (false);
$t41 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1051657, 5);
$t42 = $t41;
if ($t42) { break 3; }
do {
$t43 = ($l5 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t44);
break 13;
} while (false);
$t45 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1053570, 6);
$t46 = $t45;
if ($t46) { break 2; }
$t47 = ($l5 < 1);
if ($t47) { break 3; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
break 3;
} while (false);
$t48 = __loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11));
$t49 = ($t48 === 1952867692);
if ($t49) { break 10; }
} while (false);
do {
$t50 = ($l5 < 1);
if ($t50) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t51 = ($l7 !== 0);
if ($t51) { break 2; }
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t52);
$l1 = $l1 * (0.5);
break 9;
} while (false);
$t53 = ($l14 === 1);
if ($t53) { break 4; }
F1982::run(($l4 + 40) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF, $l1, $l8, $l3);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t54;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t55;
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t56);
$l1 = (($l5 === 0)) ? (0.0) : $l1;
break 8;
} while (false);
$t57 = __loadI32(((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15));
$t58 = ($t57 !== 1952867692);
if ($t58) { break 4; }
$l1 = 0.0;
$t59 = ($l13 < 1);
if ($t59) { break 5; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
break 5;
} while (false);
$t60 = F21::run($l10, 1053570, 6);
$l10 = (int)(($t60 === 0));
break 3;
} while (false);
$t61 = F21::run((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15, 1051657, 5);
$t62 = $t61;
if ($t62) { break 2; }
$t63 = ($l13 < 1);
if ($t63) { break 3; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1524374981, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t64 = ($l13 < 1);
if ($t64) { break 1; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
do {
$t65 = ($l10 === 0);
if ($t65) { break 1; }
$l1 = $l1 * (0.5);
break 2;
} while (false);
F1982::run(($l4 + 24) & 0xFFFFFFFF, $l12, $l1, $l8, $l3);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (($t67 === 0)) ? (0.0) : $t66;
} while (false);
$l10 = 0;
do {
$l13 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l7;
$t68 = ((6 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t68) { break 1; }
do {
do {
do {
do {
$t69 = ($l13 & 0xFFFFFFFF);
if ($t69 === 0) { break 2; } elseif ($t69 === 1) { break 5; } elseif ($t69 === 2) { break 5; } elseif ($t69 === 3) { break 4; } elseif ($t69 === 4) { break 5; } elseif ($t69 === 5) { break 5; } elseif ($t69 === 6) { break 1; } else { break 2; }
} while (false);
$l11 = (($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11;
$t70 = F21::run($l11, 1053570, 6);
$t71 = $t70;
if ($t71) { break 2; }
} while (false);
do {
$t72 = ($l5 < 1);
if ($t72) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t73);
$l2 = $l2 * (0.5);
break 5;
} while (false);
$t74 = F21::run($l11, 1055137, 6);
$l10 = (int)(($t74 === 0));
break 2;
} while (false);
$t75 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1054172, 3);
$t76 = $t75;
if ($t76) { break 1; }
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t78);
$l2 = 0.0;
break 3;
} while (false);
do {
$t79 = ($l5 < 1);
if ($t79) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
do {
$t80 = ($l10 === 0);
if ($t80) { break 1; }
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t81);
break 3;
} while (false);
do {
$t82 = ($l14 === 1);
if ($t82) { break 1; }
F1982::run(($l4 + 8) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF, $l2, $l8, $l3);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t83;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t84;
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t85);
$l2 = (($l5 === 0)) ? (0.0) : $l2;
break 3;
} while (false);
F48::run(1524374981, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t86 = ($l5 < 1);
if ($t86) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l14, $t87);
$l1 = 0.0;
} while (false);
do {
$t88 = ($l1 != (0.0));
if ($t88) { break 1; }
$t89 = ($l2 != (0.0));
if ($t89) { break 1; }
F1429::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 368) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
break 2;
} while (false);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 4607182418800017408);
__storeI64($l4 + 240, 0);
__storeI64($l4 + 248, 4607182418800017408);
__storeI64($l4 + 280, 0);
__storeI64($l4 + 272, 4607182418800017408);
__storeI64($l4 + 288, 0);
__storeI64($l4 + 296, 4607182418800017408);
__storeF64($l4 + 264, $l2);
__storeF64($l4 + 312, -$l2);
__storeF64($l4 + 256, $l1);
__storeF64($l4 + 304, -$l1);
F1429::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 368) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
F1429::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
F1429::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 320) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
} while (false);
do {
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run($l6);
} while (false);
__storeI64($l0 + 380, 0);
__storeI32($l0 + 376, 1097352);
__storeI64($l0 + 388, 0);
__storeI32($l0 + 396, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 464) & 0xFFFFFFFF;
}
}
