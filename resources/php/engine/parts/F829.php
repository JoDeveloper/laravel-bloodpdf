<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F829 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
do {
do {
do {
do {
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 2; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
$t7 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$l1 = ($l7 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t12;
$l3 = ($l5 + 88) & 0xFFFFFFFF;
$l12 = 0;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = __loadF64((($l7 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = $t13 - $t14;
$l14 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l3 + (__mul32((($l12 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l4 === $l12);
if ($t15) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t16;
$t17 = !(($l0 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t17) { break 7; }
do {
do {
$t18 = __loadF64((((($l7 + ((($l0 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l15 = $t18;
$t19 = (((int)(($l15 >= (0.0)))) === 0);
if ($t19) { break 1; }
$t20 = ($l15 != (0.0));
if ($t20) { break 2; }
} while (false);
$l15 = 0.0;
} while (false);
$l0 = ($l1 + 4294967232) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967216) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $l15 + ($t21 + $t22);
$t23 = ($l14 > $l15);
if ($t23) { continue 1; }
$t24 = ($l15 != $l15);
if ($t24) { continue 1; }
break;
}
$l14 = (($l14 == $l15)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1]) : $l15;
continue 2;
} while (false);
break;
}
$l15 = 0.0;
do {
$l14 = $l14 - $l13;
$t25 = (((int)(($l14 >= (0.0)))) === 0);
if ($t25) { break 1; }
$l15 = $l14;
$t26 = ($l14 != (0.0));
if ($t26) { break 1; }
$l15 = 0.0;
} while (false);
$s0 = ($l10 + $l8) + (($l11 + $l9) + $l15);
return $s0;
} while (false);
F48::run(1787928839, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1787928839, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1787928839, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1787928839, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
