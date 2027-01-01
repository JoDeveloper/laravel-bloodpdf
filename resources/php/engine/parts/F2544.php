<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2544 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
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
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l4) ? $l1 : $t2;
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ((((((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l0 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
if (($addr = $l0 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
if (($addr = $l0 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t8;
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t9;
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
$l3 = $l8;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l3 < 2);
if ($t11) { break 2; }
$l15 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t12 = !(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
$t14 = ($l4 >= $l9);
if ($t14) { break 4; }
$t15 = __loadI3216U((((($l14 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l4 = $t15;
$l16 = $l4;
$t16 = !(($l16 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t16) { break 5; }
do {
$l17 = ($l12 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t17;
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = (int)(($l18 < -6917529027641081856));
$t19 = ((($l19) ? (((($l18 >> 56) & 255)) & 31) : $t18) !== $l5);
if ($t19) { break 1; }
do {
$t20 = ($l5 === 0);
if ($t20) { break 1; }
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = F21::run(($l19) ? $l17 : $t21, $l7, $l6);
$t23 = $t22;
if ($t23) { break 2; }
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l8 < $l3);
if ($t24) { break 4; }
F2545::run($l0);
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t25;
continue 1;
}
} while (false);
$t26 = !(($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t26) { break 6; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l3 = $l15;
$t27 = __loadI32((($l10 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t28 = (($t27 & $l2) === 0);
if ($t28) { continue 1; }
break;
}
} while (false);
return;
} while (false);
F48::run(1229261856, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1229261856, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1229261856, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1229261856, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
