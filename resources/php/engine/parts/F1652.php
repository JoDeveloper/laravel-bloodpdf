<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1652 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l1 : $t0;
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
$t3 = ($l4 !== 10);
if ($t3) { break 1; }
$t4 = F21::run($l6, 1059304, 10);
$t5 = $t4;
if ($t5) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t6, $t7, $t8);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$l5 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t9 = F66::run($l1, 1221608);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$l5 = 0;
$l4 = (\is_int($v64 = $l4 + -15) ? $v64 : __add64($l4, -15));
$t11 = ((8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t11) { break 5; }
do {
do {
$t12 = ($l4 & 0xFFFFFFFF);
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 7; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 7; } elseif ($t12 === 4) { break 4; } elseif ($t12 === 5) { break 7; } elseif ($t12 === 6) { break 7; } elseif ($t12 === 7) { break 7; } elseif ($t12 === 8) { break 5; } else { break 1; }
} while (false);
do {
$t13 = __loadI328U((($l6 + 11) & 0xFFFFFFFF));
$l7 = $t13;
$t14 = ($l7 === 99);
if ($t14) { break 1; }
$t15 = ($l7 !== 115);
if ($t15) { break 7; }
$t16 = F21::run($l6, 1057159, 15);
$t17 = $t16;
if ($t17) { break 7; }
break 6;
} while (false);
$t18 = F21::run($l6, 1054203, 15);
$t19 = $t18;
if ($t19) { break 6; }
break 5;
} while (false);
do {
do {
$t20 = __loadI328U((($l6 + 11) & 0xFFFFFFFF));
$t21 = ($t20 + 4294967185) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 7; } elseif ($t21 === 2) { break 7; } elseif ($t21 === 3) { break 1; } else { break 7; }
} while (false);
$t22 = F21::run($l6, 1052172, 17);
$t23 = $t22;
if ($t23) { break 6; }
break 5;
} while (false);
$t24 = F21::run($l6, 1054738, 17);
$t25 = $t24;
if ($t25) { break 5; }
break 4;
} while (false);
$l5 = 0;
$t26 = ($l4 !== 23);
if ($t26) { break 4; }
$t27 = F21::run($l6, 1054195, 23);
$t28 = ($t27 === 0);
if ($t28) { break 2; }
break 4;
} while (false);
$t29 = F21::run($l6, 1054512, 19);
$t30 = $t29;
if ($t30) { break 3; }
break 2;
} while (false);
$l5 = 0;
$t31 = F21::run($l6, 1054195, 23);
$t32 = $t31;
if ($t32) { break 2; }
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t33;
__storeI64($l3 + 40, $l4);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t34);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t35);
do {
do {
$t36 = ($l4 > 0);
if ($t36) { break 1; }
$t37 = ($l4 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t38;
__storeI64($l3 + 16, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t39);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t40);
do {
do {
$t41 = ($l4 > 0);
if ($t41) { break 1; }
$t42 = ($l4 !== -5764607523034234880);
if ($t42) { break 2; }
} while (false);
F73::run($l3);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t43;
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1656::run($l0, $t44, $t45, $t46, $t47, $t48, $t49, $t50, $l4);
$l5 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l5;
}
}
