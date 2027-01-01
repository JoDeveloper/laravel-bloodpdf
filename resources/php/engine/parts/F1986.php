<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1986 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 88, 0);
__storeI64($l8 + 80, 0);
__storeI64($l8 + 72, 0);
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l10 = $l3;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t0 = ($l10 === $l9);
if ($t0) { break 1; }
F704::run($l8, ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2;
do {
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t3;
$t4 = ($l17 !== 0);
if ($t4) { break 1; }
F344::run($l16, 0, $l15);
continue 6;
} while (false);
do {
do {
do {
$t5 = F1092::run($l16, $l4);
$l18 = $t5;
$t6 = (($l18 & 0xFFFFFFFF)) & 255;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 3; }
} while (false);
$t7 = ($l17 !== 1);
if ($t7) { break 2; }
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 4; }
$t10 = $l13 & 1;
if ($t10) { break 5; }
F1990::run(($l8 + 48) & 0xFFFFFFFF, $l16, $l6, $l5);
F344::run($l16, 1, $l15);
$l13 = 0;
if (($addr = $l8 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 1);
if ($t12) { continue 7; }
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
$l14 = ((int)(($l11 != (0.0)))) | $l14;
$l13 = 1;
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
continue 7;
} while (false);
$l19 = (((($l18 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$t15 = ($l17 !== 1);
if ($t15) { break 5; }
F344::run($l16, 1, $l15);
$t16 = F74::run(($l8 + 72) & 0xFFFFFFFF, 40, 4079906685);
$l20 = $t16;
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
__storeI328($l20 + 38, $l13 & 1);
__storeI3216($l20 + 36, 256);
__storeI32($l20 + 32, $l19);
__storeF64($l20 + 24, $l11);
__storeF64($l20 + 16, $l12);
$l13 = 0;
continue 6;
} while (false);
F344::run($l16, $l17, $l15);
continue 5;
} while (false);
do {
do {
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t17;
$t18 = ((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
do {
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI6432U($l8 + 72);
F85::run($t21);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
if (($addr = $l8 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t22;
__storeI328($l20 + 37, 0);
do {
$l21 = ($l20 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l22 = ($l21 + 4294967293) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
__storeI328($l22, 0);
__storeI64((($l21 + 4294967256) & 0xFFFFFFFF), 4607182418800017408);
} while (false);
do {
$t25 = F1987::run($l1, $l2, $l3);
$l21 = $t25 & 255;
$t26 = ($l21 === 0);
if ($t26) { break 1; }
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l20 = ($l20 + 76) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l18 === 0);
if ($t27) { break 2; }
__storeI328($l20, $l21);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l20 = ($l20 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t28 = ((int)(($l21 !== 0))) & $l7;
if ($t28) { break 1; }
$t29 = ((($l14 ^ 1) & 1) === 0);
if ($t29) { break 1; }
F914::run(($l8 + 72) & 0xFFFFFFFF, 1.0);
} while (false);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t30);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t31);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t32);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
return;
} while (false);
F344::run($l16, 1, $l15);
continue 3;
} while (false);
F344::run($l16, 1, $l15);
$l13 = 1;
continue 2;
} while (false);
$l21 = ($l16 + 24) & 0xFFFFFFFF;
$l23 = __add64((((($l17 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN))) ? $l17 : 3), -1);
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l23 === $l18);
if ($t33) { break 2; }
F1990::run(($l8 + 24) & 0xFFFFFFFF, $l21, $l6, $l5);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t34;
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t35;
if (($addr = $l8 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t36;
$t37 = F74::run(($l8 + 72) & 0xFFFFFFFF, 40, 4079906685);
$l20 = $t37;
$l22 = $l13 & ((int)(($l18 === 0)));
__storeI328($l20 + 38, $l22);
$l26 = (int)(($l26 !== 1));
__storeI328($l20 + 37, $l26);
__storeI328($l20 + 36, 0);
__storeI32($l20 + 32, $l19);
__storeF64($l20 + 24, ($l22) ? $l11 : (0.0));
__storeF64($l20 + 16, ($l22) ? $l12 : (0.0));
$l25 = ($l26) ? (0.0) : $l25;
__storeF64($l20 + 8, $l25);
__storeF64($l20, ($l26) ? (0.0) : $l24);
$l21 = ($l21 + 24) & 0xFFFFFFFF;
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$l14 = ((int)(($l25 != (0.0)))) | $l14;
continue 1;
}
} while (false);
F344::run($l16, $l17, $l15);
$l13 = 0;
continue 1;
}
}
}
