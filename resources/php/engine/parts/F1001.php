<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1001 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 6848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 80);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t2 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI64((($l6 + 1336) & 0xFFFFFFFF));
$l7 = $t3;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l8 = 4294967240;
$l6 = ($l6 + 1328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t5 = ($l7 === 0);
if ($t5) { break 2; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l8 + 80) & 0xFFFFFFFF;
$t7 = F341::run(($t6 + $l8) & 0xFFFFFFFF, 1219064);
$t8 = $t7 & 1;
if ($t8) { continue 1; }
break;
}
F497::run(($l5 + 3720) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l5 + 5048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9;
__storeI64($l5 + 5048, 0);
if (($addr = $l5 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
__storeI64($l5 + 5056, 0);
if (($addr = $l5 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t11;
__storeI64($l5 + 5064, 0);
$l12 = (int)(($l3 < (0.0)));
$l13 = $l4 & $l12;
$l14 = (($l5 + 3536) & 0xFFFFFFFF) | 2;
$l15 = (($l5 + 3536) & 0xFFFFFFFF) | 1;
$l1 = ($l5 + 3512) & 0xFFFFFFFF;
$l16 = ($l5 + 3480) & 0xFFFFFFFF;
$l17 = ($l5 + 3416) & 0xFFFFFFFF;
$l18 = \unpack('q', \pack('e', $l2))[1];
$l19 = \unpack('q', \pack('e', $l3))[1];
$l8 = ($l5 + 3664) & 0xFFFFFFFF;
$l20 = ($l5 + 5048) & 0xFFFFFFFF;
$l7 = $l10;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t12 = ($l7 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 3560) & 0xFFFFFFFF, $l6, 80);
do {
$t13 = ($l11 !== 0);
if ($t13) { break 1; }
F929::run(($l5 + 3560) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, ($l5 + 3560) & 0xFFFFFFFF, 80);
do {
$t14 = F341::run($l8, 1219064);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 3160) & 0xFFFFFFFF, ($l5 + 3640) & 0xFFFFFFFF, 80);
__fill($__bloodpdfEngineM, ($l5 + 3640) & 0xFFFFFFFF, 0, 80);
$t16 = F74::run($l20, 80, 3644408341);
__copy($__bloodpdfEngineM, $t16, ($l5 + 3160) & 0xFFFFFFFF, 80);
break 7;
} while (false);
if (($addr = $l5 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t17;
__storeI64($l5 + 3552, $l21);
if (($addr = $l5 + 3648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t18;
__storeI64($l5 + 3544, $l22);
if (($addr = $l5 + 3640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t19;
__storeI64($l5 + 3536, $l23);
__storeI64($l5 + 3640, 0);
__storeI64($l5 + 3648, 0);
__storeI64($l5 + 3656, 0);
$l24 = ($l23 & 0xFFFFFFFF);
$l25 = (int)(($l21 < -6917529027641081856));
$l26 = ($l25) ? (($l5 + 3536) & 0xFFFFFFFF) : $l24;
$l23 = 1;
do {
do {
do {
$l22 = ($l25) ? (((($l21 >> 56) & 255)) & 31) : $l22;
$l27 = (\is_int($v64 = $l22 + -6) ? $v64 : __add64($l22, -6));
$t20 = !((4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$t21 = ($l22 === 3);
if ($t21) { break 2; }
break 7;
} while (false);
$l22 = $l18;
do {
do {
$t22 = ($l27 & 0xFFFFFFFF);
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 9; } elseif ($t22 === 2) { break 9; } elseif ($t22 === 3) { break 9; } elseif ($t22 === 4) { break 2; } else { break 1; }
} while (false);
do {
$t23 = __loadI6432U((($l25) ? $l14 : (($l24 + 2) & 0xFFFFFFFF)));
$t24 = __loadI6432U($l26);
$l22 = ($t23 << (32 & 63)) | $t24;
$t25 = ($l22 === 7885649516067843938);
if ($t25) { break 1; }
$t26 = ($l22 !== 8388068008381736296);
if ($t26) { break 8; }
} while (false);
$l22 = $l19;
break 5;
} while (false);
$l22 = $l18;
do {
do {
$t27 = __loadI328U((($l25) ? $l15 : (($l24 + 1) & 0xFFFFFFFF)));
$l25 = $t27;
$t28 = ($l25 + 4294967191) & 0xFFFFFFFF;
if ($t28 === 0) { break 2; } elseif ($t28 === 1) { break 9; } elseif ($t28 === 2) { break 9; } elseif ($t28 === 3) { break 4; } else { break 1; }
} while (false);
$t29 = ($l25 !== 97);
if ($t29) { break 7; }
$t30 = F21::run($l26, 1051694, 10);
$l25 = $t30;
$l22 = ($l25) ? $l18 : $l19;
$t31 = ($l25 === 0);
if ($t31) { break 5; }
break 8;
} while (false);
$t32 = F21::run($l26, 1051705, 10);
$l25 = $t32;
$l22 = ($l25) ? $l18 : $l19;
$t33 = $l25;
if ($t33) { break 7; }
break 4;
} while (false);
$t34 = __loadI648U((($l25) ? $l15 : (($l24 + 1) & 0xFFFFFFFF)));
$t35 = __loadI648U($l26);
$t36 = __loadI648U((($l25) ? $l14 : (($l24 + 2) & 0xFFFFFFFF)));
$l25 = (int)((((($t34 << (8 & 63)) | $t35) | ($t36 << (16 & 63))) !== 7368564));
$l22 = ($l25) ? $l18 : $l19;
$t37 = ($l25 === 0);
if ($t37) { break 3; }
break 6;
} while (false);
$t38 = F21::run($l26, 1052884, 10);
$l25 = $t38;
$t39 = ((int)(($l25 === 0))) & $l13;
if ($t39) { break 3; }
$l22 = \unpack('q', \pack('e', (($l4 & 1) ? (($l25) ? $l2 : $l3) : $l2)))[1];
break 5;
} while (false);
$t40 = __loadI64(0 + 1298456);
$l7 = $t40;
$l21 = $l7 & 4294967295;
__storeI64(0 + 1298456, ((($l21 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1)))) | ($l7 & -4294967296));
F931::run($l9, ($l9) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
__storeI6432(0 + 1298456, $l7);
__copy($__bloodpdfEngineM, ($l5 + 32) & 0xFFFFFFFF, ($l5 + 3720) & 0xFFFFFFFF, 3128);
$t41 = F139::run($l0, ($l5 + 32) & 0xFFFFFFFF);
$l1 = $t41;
break 7;
} while (false);
$t42 = ($l12 === 0);
if ($t42) { break 3; }
} while (false);
$l23 = 0;
$l22 = 0;
break 2;
} while (false);
$l22 = $l18;
} while (false);
F65::run(($l5 + 8) & 0xFFFFFFFF, $l8);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t43;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t44;
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t45;
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t46;
do {
if (($addr = $l5 + 3680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F64::run($l8);
} while (false);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__storeI64($l5 + 3408, $l22);
__storeI64($l5 + 3400, $l23);
__storeI64($l5 + 3392, $l27);
__storeI64($l5 + 3384, $l28);
__storeI32($l5 + 3380, $l25);
__storeI32($l5 + 3376, $l24);
__storeI328($l5 + 3352, 0);
__storeI328($l5 + 3264, 0);
if (($addr = $l0 + 3520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t49;
if (($addr = $l0 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t50;
if (($addr = $l5 + 3712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t51;
if (($addr = $l5 + 3704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t52;
if (($addr = $l5 + 6528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t53;
if (($addr = $l5 + 3688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t54;
if (($addr = $l5 + 3696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t55;
__storeI64($l17 + 16, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
__storeI64($l1 + 13, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeF64($l5 + 3472, $l35);
__storeF64($l5 + 3464, $l30);
__storeF64($l5 + 3456, $l29);
__storeF64($l5 + 3448, $l34);
__storeF64($l5 + 3440, $l33);
__storeF64($l5 + 3496, $l32);
__storeF64($l5 + 3504, $l31);
F1002::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 3264) & 0xFFFFFFFF);
do {
do {
if (($addr = $l5 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$t57 = ($t56 !== 1);
if ($t57) { break 1; }
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t58;
if (($addr = $l5 + 3392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t59;
if (($addr = $l5 + 3384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t60;
if (($addr = $l5 + 3432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t61;
F1003::run(($l5 + 3264) & 0xFFFFFFFF);
$t62 = ($l27 !== ((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l23));
if ($t62) { break 2; }
__storeI328($l5 + 3256, 1);
__storeI64($l5 + 3248, 0);
__storeF64($l5 + 3240, $l29);
F1004::run(($l5 + 3720) & 0xFFFFFFFF, ($l5 + 3536) & 0xFFFFFFFF, ($l5 + 3240) & 0xFFFFFFFF);
$t63 = ($l21 < 1);
if ($t63) { break 3; }
F64::run(($l5 + 3536) & 0xFFFFFFFF);
break 3;
} while (false);
F1003::run(($l5 + 3264) & 0xFFFFFFFF);
$t64 = ($l21 < 1);
if ($t64) { break 2; }
F64::run(($l5 + 3536) & 0xFFFFFFFF);
break 2;
} while (false);
$t65 = ($l21 < 1);
if ($t65) { break 1; }
F64::run(($l5 + 3536) & 0xFFFFFFFF);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l6 = ($l6 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 6848) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
F48::run(1822204170, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
