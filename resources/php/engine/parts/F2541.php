<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2541 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = !((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$t4 = __loadI32((($l4 + 4) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$t8 = __loadI3216U((((($l7 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l5 = $t8;
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
$l0 = ($l8 + ((($l5 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l9 < -6917529027641081856));
$t13 = ((($l5) ? (((($l9 >> 56) & 255)) & 31) : $t12) !== 4);
if ($t13) { break 1; }
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l5) ? $l0 : $t14;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 !== 2036625250);
if ($t16) { break 1; }
$s0 = 2;
return $s0;
} while (false);
$t17 = ($l2 === 2);
if ($t17) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 1819112552);
if ($t19) { break 1; }
$t20 = __loadI32((($l4 + 8) & 0xFFFFFFFF));
$l0 = $t20;
$t21 = !(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t21) { break 4; }
$t22 = __loadI3216U((((($l7 + ((($l0 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l0 = $t22;
$t23 = !(($l0 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t23) { break 5; }
$l0 = ($l8 + ((($l0 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t24;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l2 < -6917529027641081856));
$t26 = ((($l5) ? (((($l2 >> 56) & 255)) & 31) : $t25) !== 4);
if ($t26) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI32((($l5) ? $l0 : $t27));
$t29 = ($t28 !== 2036625250);
if ($t29) { break 1; }
$l1 = 3;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F48::run(214085396, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(214085396, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(214085396, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(214085396, 55);
throw new \RuntimeException('wasm trap: unreachable');
}
}
