<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1598 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l9 & 1;
if ($t0) { break 1; }
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l15 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l16 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l15 !== $l4);
if ($t1) { break 1; }
$l4 = $l15;
break 5;
} while (false);
$t2 = ($l14 === $l4);
if ($t2) { break 3; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 32);
if ($t4) { break 4; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
$t5 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
if (($addr = $l8 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = F74::run($l13, 48, 384703843);
$l16 = $t7;
__storeI64($l16 + 4, 0);
__storeI32($l16, 1097352);
__storeI64($l16 + 12, 0);
__storeI64($l16 + 20, 0);
__storeI32($l16 + 28, 0);
__storeI328($l16 + 41, ($l11 ^ 4294967295) & 1);
__storeI328($l16 + 40, $l11 & 1);
__storeF64($l16 + 32, $l7);
break 6;
} while (false);
F48::run(192351921, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l4 : $l5;
$l16 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l5 = $l15;
break 3;
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t9) { break 4; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t10;
$l16 = ($l16 + 4294967292) & 0xFFFFFFFF;
$t11 = ($l17 === 32);
if ($t11) { continue 1; }
break;
}
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
} while (false);
$t12 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t12) { break 4; }
} while (false);
$t13 = ($l7 <= (0.0));
if ($t13) { break 2; }
$t14 = (($l10 & 1) === 0);
if ($t14) { break 2; }
if (($addr = $l8 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t15;
if (($addr = $l8 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l19 = ((int)(($l18 == (0.0)))) & ((int)(($t16 !== 1)));
$l20 = $l11 ^ 1;
$l21 = -1.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t17) { break 4; }
do {
$l22 = $l9 & 1;
$t18 = $l22;
if ($t18) { break 1; }
$l15 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l16 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l5 === $l4);
if ($t19) { break 6; }
do {
$t20 = ($l15 === $l4);
if ($t20) { break 1; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 !== 32);
if ($t22) { break 3; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
F48::run(192351921, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l4;
$l24 = 0.0;
$l25 = 0.0;
do {
$t23 = (($l12 & 1) === 0);
if ($t23) { break 1; }
if (($addr = $l8 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t24;
} while (false);
$l26 = (($l7 > $l25)) ? ($l7 - $l25) : $l7;
$l27 = (\floor((($l26 * (85.33333333333333)) + (1.0E-6)))) + (1.0);
$l17 = 0;
$l11 = 0;
$l4 = $l23;
$l15 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = (int)(($l11 === 45));
$l10 = $l17;
$l29 = $l15;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l15 = ((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l5;
$l17 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = 0;
$t25 = ($l15 === $l4);
if ($t25) { break 3; }
$t26 = ($l14 === $l4);
if ($t26) { break 4; }
do {
do {
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t27;
$t28 = ($l16 === 8203);
if ($t28) { break 1; }
$t29 = ($l16 !== 173);
if ($t29) { break 2; }
do {
if (($addr = $l8 + 3064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = ($l11 === 0);
if ($t32) { break 1; }
$t33 = ($l11 === 32);
if ($t33) { break 1; }
$t34 = $l28;
if ($t34) { break 1; }
$l15 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t35 = !(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
$t36 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t36) { break 8; }
$t37 = __loadI32((($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t37;
$t38 = ($l16 === 32);
if ($t38) { break 1; }
$t39 = ($l16 === 173);
if ($t39) { break 1; }
$t40 = ($l16 === 8288);
if ($t40) { break 1; }
do {
$t41 = (((int)(($l21 < (0.0)))) === 0);
if ($t41) { break 1; }
if (($addr = $l8 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = F1305::run($l0, $l1, 45, $l6, $l19, $t42);
$l21 = $l18 + $t43;
} while (false);
$l16 = ((int)(((\ceil(((($l24 + $l21) * (85.33333333333333)) + (-1.0E-6)))) <= $l27))) | ((int)(($l29 === $l23)));
$l29 = ($l16) ? $l15 : $l29;
$l10 = $l16 | $l10;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 4;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t44 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t44) { continue 3; }
$t45 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t45) { break 7; }
$t46 = __loadI32((($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = (int)(($t46 === 8288));
$l29 = ($l16) ? $l29 : $l4;
$l10 = $l16 & $l10;
continue 3;
} while (false);
do {
$t47 = F82::run($l16);
$t48 = (($t47 & 1) === 0);
if ($t48) { break 1; }
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
break;
}
if (($addr = $l8 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t49;
$t50 = F1305::run($l0, $l1, $l16, $l6, $l19, $l17);
$l25 = $l18 + $t50;
do {
$t51 = ($l16 !== 32);
if ($t51) { break 1; }
if (($addr = $l8 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $l25 + $t52;
} while (false);
do {
$t53 = ($l11 === 0);
if ($t53) { break 1; }
$t54 = F95::run($l0, $l1, $l11, $l16, $l6, $l19, $l17);
$l25 = $l25 + $t54;
} while (false);
$l24 = $l24 + $l25;
do {
do {
$t55 = ($l11 === 0);
if ($t55) { break 1; }
$t56 = ((\ceil((($l24 * (85.33333333333333)) + (-1.0E-6)))) <= $l27);
if ($t56) { break 1; }
$t57 = $l22;
if ($t57) { break 2; }
$t58 = ($l16 !== 32);
if ($t58) { break 2; }
$l15 = $l4;
break 3;
} while (false);
$l11 = 32;
$l17 = 0;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l15 = $l4;
$t59 = ($l16 === 32);
if ($t59) { continue 9; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t60 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t60) { continue 9; }
$t61 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t61) { break 6; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t62 = __loadI32((($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t62;
$t63 = ($l12 === 8288);
if ($t63) { continue 9; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t64 = F80::run($l12);
$t65 = $t64 & 1;
if ($t65) { continue 9; }
$l28 = ($l16 + 4294959088) & 0xFFFFFFFF;
$t66 = ($l28 > 4);
if ($t66) { break 8; }
$l17 = 0;
$l11 = $l16;
$l15 = $l4;
$t67 = ((1 << ($l28 & 31)) & 0xFFFFFFFF) & 25;
if ($t67) { continue 9; }
break 8;
} while (false);
if (($addr = $l8 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$l16 = ($t68 ^ 4294967295) & ((int)((($l23 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))));
$l15 = ($l16) ? $l29 : $l4;
$l12 = $l16 & $l10;
} while (false);
$l4 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l4;
$l16 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
do {
$t69 = $l22;
if ($t69) { break 1; }
$t70 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
$l16 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t71 = (($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t71) { break 1; }
$l16 = 1;
$l12 = 0;
$l4 = $l5;
break 3;
} while (false);
$t72 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t72) { break 7; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t73;
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$t74 = ($l17 === 32);
if ($t74) { continue 1; }
break;
}
$l16 = 0;
} while (false);
F1599::run($l0, $l1, $l2, $l3, $l23, $l4, $l6, $l26, $l8, $l16, $l16 & $l20, $l9, $l12, $l13);
$l12 = 0;
continue 8;
} while (false);
F48::run(192351921, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(192351921, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(192351921, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(192351921, 446);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(192351921, 537);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = 0;
$l11 = $l16;
$l15 = $l4;
do {
$t75 = ($l16 + 4294967251) & 0xFFFFFFFF;
if ($t75 === 0) { continue 2; } elseif ($t75 === 1) { break 1; } elseif ($t75 === 2) { continue 2; } else { break 1; }
} while (false);
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
if (($addr = $l8 + 3063) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = $t76;
if ($t77) { continue 1; }
do {
$t78 = F159::run($l16);
$t79 = $t78 & 1;
if ($t79) { break 1; }
$t80 = F159::run($l12);
$t81 = $t80 & 1;
if ($t81) { break 1; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t82 = ($l12 < 3648);
if ($t82) { continue 2; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t83 = ($l16 === 3660);
if ($t83) { continue 2; }
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t84 = ($l12 > 3652);
if ($t84) { continue 2; }
} while (false);
$l17 = $l10;
$l11 = $l16;
$l15 = $l29;
$t85 = F160::run($l16);
$t86 = $t85 & 1;
if ($t86) { continue 1; }
$t87 = F162::run($l12);
$l17 = $t87;
$l15 = ($l17 & 1) ? $l29 : $l4;
$l17 = $l17 & $l10;
$l11 = $l16;
continue 1;
}
break;
}
} while (false);
F48::run(192351921, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1599::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l11, $l11 ^ 1, $l9, 0, $l13);
return;
} while (false);
}
}
