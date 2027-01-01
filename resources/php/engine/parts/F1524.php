<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1524 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l20 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l20;
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t2 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t3 = (($l11 & 255) !== 1);
if ($t3) { break 1; }
$t4 = __loadI328U((($l21 + 3035) & 0xFFFFFFFF));
$t5 = ($t4 !== 14);
if ($t5) { break 4; }
$t6 = ($l12 > $l10);
if ($t6) { break 4; }
$t7 = ($l10 != $l10);
if ($t7) { break 4; }
do {
$t8 = ($l12 == $l10);
if ($t8) { break 1; }
$l12 = $l10;
break 5;
} while (false);
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
break 4;
} while (false);
F1520::run(($l20 + 8) & 0xFFFFFFFF, $l21, $l10, $l13, $l14);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 1);
if ($t10) { break 2; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F1113::run($l21, $l10, $l13, $t11, $t12, $t13, $t14);
$l12 = $t15;
break 3;
} while (false);
F48::run(1114906827, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = __loadI328U((($l21 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t20;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t21;
$t22 = F1188::run($t16, \unpack('e', \pack('q', $t17))[1], $l12, $l10, $l22, $l23);
$t23 = F1113::run($l21, $t22, $l13, $l12, $l10, $l22, $l23);
$l12 = $t23;
} while (false);
$l21 = 103;
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t24;
$l25 = $l24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l24 === 0);
if ($t25) { break 2; }
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
$t27 = __loadI328U((($l11 + $l21) & 0xFFFFFFFF));
$l26 = $t27 | 64;
do {
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l20 + 40, 0);
__storeI64($l20 + 32, $l25);
__storeI32($l20 + 28, 0);
__storeI32($l20 + 24, $l11);
F474::run(($l20 + 24) & 0xFFFFFFFF, $l25, $l25, 2229813655);
if (($addr = $l20 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t30;
if (($addr = $l20 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t31;
if (($addr = $l20 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 16, $t32);
__storeI64($l19 + 8, $l25);
__storeI32($l19 + 4, 0);
__storeI32($l19, $l11);
} while (false);
__storeI328((($l11 + $l21) & 0xFFFFFFFF), $l26);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l21 = ($l21 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1772::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l14 + $l12, $l15, $l16, $l17, $l18, $l19);
$__bloodpdfEngineG0 = ($l20 + 48) & 0xFFFFFFFF;
}
}
