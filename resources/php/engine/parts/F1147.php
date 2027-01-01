<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1147 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$t0 = __loadI6416U($l3 + 20);
$t1 = __loadI6432U($l3 + 4);
$l10 = $t1;
$l11 = (\is_int($v64 = $t0 + $l10) ? $v64 : __add64($t0, $l10));
$l12 = (int)((($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)));
do {
if (($addr = $l3 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t5;
$t6 = !(($l13 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 0);
if ($t8) { break 1; }
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t9 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l13 + 1488) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 1; }
$t12 = __loadI328U((($l13 + 1560) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 2; }
} while (false);
F2480::run($l0, $l1, $l2, $l8, 0);
} while (false);
$l4 = ($l12) ? $l11 : $l4;
$l14 = 0.0;
$l15 = 0.0;
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 - $t14;
$t15 = (((int)(($l8 >= (0.0)))) === 0);
if ($t15) { break 1; }
$l15 = $l8;
$t16 = ($l8 != (0.0));
if ($t16) { break 1; }
$l15 = 0.0;
} while (false);
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
F1806::run($l0, $l1, $l2, $t17, $l15);
do {
$l4 = ($l7 & 1) ? (__sub64($l4, (((int)(($l4 !== 0)))))) : $l10;
$t18 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = __loadF64((($l5 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t19;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t20;
$l8 = $l9 - $l16;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
$l15 = $l14 - $l9;
do {
do {
do {
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 === 4294967295);
if ($t25) { break 2; }
} while (false);
F112::run($l0, $l2, $l15, $l8);
break 2;
} while (false);
do {
$t26 = ($l15 != (0.0));
if ($t26) { break 1; }
$t27 = ($l8 == (0.0));
if ($t27) { break 2; }
} while (false);
__storeF64($l2 + 8, $l8 + $l16);
__storeF64($l2, $l15 + $l9);
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
$t28 = __loadI6416U($l2 + 100);
$l4 = $t28;
$t29 = __loadI6432U($l2 + 96);
$l6 = $t29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l4 === 0);
if ($t30) { break 2; }
F627::run($l3, $l6, $l15, $l8);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
}
}
