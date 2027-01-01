<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F978 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l41 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
$l18 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l18 === $l1);
if ($t0) { break 2; }
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = __loadI32((($l0 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t2;
$t3 = !(($l19 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
do {
if (($addr = $l4 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($t4 + ((($l19 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI64((($l20 + 112) & 0xFFFFFFFF));
$l21 = $t5;
$t6 = ($l21 === 0);
if ($t6) { break 1; }
if (($addr = $l20 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t7;
$t8 = ($l7 === 0);
if ($t8) { continue 2; }
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l23 === $l21);
if ($t9) { break 2; }
$l24 = ($l22 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l25 = ($l24 + 24) & 0xFFFFFFFF;
F670::run($l17, $l25);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t10;
__storeI64($l17 + 40, $l26);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 32, $t11);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 24, $t12);
do {
do {
do {
$t13 = F341::run(($l17 + 24) & 0xFFFFFFFF, 1240312);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$l27 = 1;
$t15 = ($l26 >= 1);
if ($t15) { break 2; }
break 3;
} while (false);
do {
$t16 = F341::run(($l17 + 24) & 0xFFFFFFFF, 1218872);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$l27 = 1;
$t18 = ($l26 >= 1);
if ($t18) { break 2; }
break 3;
} while (false);
$t19 = F341::run(($l17 + 24) & 0xFFFFFFFF, 1218896);
$l27 = $t19;
$t20 = ($l26 < 1);
if ($t20) { break 2; }
} while (false);
F64::run(($l17 + 24) & 0xFFFFFFFF);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l28 = ($l24 + 16) & 0xFFFFFFFF;
$l29 = ($l24 + 8) & 0xFFFFFFFF;
$l30 = $l27 & 1;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = (\is_int($v64 = $l26 + -1) ? $v64 : __add64($l26, -1));
$t21 = ($l26 < 1);
if ($t21) { continue 4; }
$l32 = ($l6 + (__mul32((($l31 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
do {
do {
do {
if (($addr = $l28) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t22;
if (($addr = $l29) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = (int)(($l26 < -6917529027641081856));
$l33 = ($l27) ? (((($l26 >> 56) & 255)) & 31) : $t23;
$t24 = ($l33 === 0);
if ($t24) { break 1; }
$t25 = __loadI64((($l32 + 16) & 0xFFFFFFFF));
$l26 = $t25;
$t26 = __loadI64((($l32 + 8) & 0xFFFFFFFF));
$t27 = (((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $t26) === 0);
if ($t27) { break 3; }
F704::run(($l17 + 24) & 0xFFFFFFFF, $l32);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = ($l27) ? $l24 : $t28;
$l35 = ($l33 & 0xFFFFFFFF);
if (($addr = $l17 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t29;
if (($addr = $l17 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t30;
$l26 = $l37;
if (($addr = $l17 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t31;
$l27 = $l38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l26 === 0);
if ($t32) { break 3; }
do {
do {
$t33 = __loadI64((($l27 + 16) & 0xFFFFFFFF));
$l39 = $t33;
$t34 = __loadI64((($l27 + 8) & 0xFFFFFFFF));
$l40 = (int)(($l39 < -6917529027641081856));
$t35 = ((($l40) ? (((($l39 >> 56) & 255)) & 31) : $t34) !== $l33);
if ($t35) { break 1; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = F21::run(($l40) ? $l27 : $t36, $l34, $l35);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
} while (false);
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : __add64($l26, -1));
$l27 = ($l27 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F344::run($l38, $l37, $l36);
} while (false);
do {
do {
$t39 = $l30;
if ($t39) { break 1; }
if (($addr = $l32 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t40;
break 2;
} while (false);
$l27 = 1;
$l26 = $l31;
if (($addr = $l32 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t41 !== 1);
if ($t42) { continue 4; }
} while (false);
if (($addr = $l32 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l32 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l32 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t45;
$t46 = F991::run($l25, $t43, $t44, (($l41 > (0.0))) ? $l41 : (12.0), 1, $l27, 0);
$t47 = (($t46 & 1) === 0);
if ($t47) { continue 6; }
continue 4;
} while (false);
F344::run($l38, $l37, $l36);
} while (false);
$l26 = $l31;
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l20 + 139) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = $t48;
if ($t49) { break 1; }
__storeI32($l17 + 24, 32768);
$t50 = F992::run($l2, $l3, $l5, $l20, 0, ($l17 + 24) & 0xFFFFFFFF);
$t51 = (($t50 & 1) === 0);
if ($t51) { continue 2; }
} while (false);
do {
if (($addr = $l20 + 137) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
__storeI328($l16, 1);
} while (false);
$l27 = $l8;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l20 + 76) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54;
if ($t55 === 0) { break 8; } elseif ($t55 === 1) { break 1; } elseif ($t55 === 2) { break 2; } elseif ($t55 === 3) { break 3; } elseif ($t55 === 4) { break 4; } elseif ($t55 === 5) { break 5; } elseif ($t55 === 6) { break 6; } elseif ($t55 === 7) { break 7; } else { break 8; }
} while (false);
$l27 = $l9;
break 7;
} while (false);
$l27 = $l10;
break 6;
} while (false);
$l27 = $l11;
break 5;
} while (false);
$l27 = $l12;
break 4;
} while (false);
$l27 = $l13;
break 3;
} while (false);
$l27 = $l14;
break 2;
} while (false);
$l27 = $l15;
} while (false);
$t56 = F74::run($l27, 4, 2331014567);
__storeI32($t56, $l19);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l17 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1165507283, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
