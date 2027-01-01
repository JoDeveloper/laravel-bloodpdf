<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1688 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
do {
do {
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l2 = ($l2 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2 + $t3;
do {
$t4 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l5 + $t8;
$t9 = ($l6 < $l5);
if ($t9) { break 3; }
$t10 = ($l5 != $l5);
if ($t10) { break 3; }
do {
$t11 = ($l6 == $l5);
if ($t11) { break 1; }
$s0 = $l5;
return $s0;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
break 3;
} while (false);
do {
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 === 0);
if ($t13) { break 1; }
do {
do {
if (($addr = $l1 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
if (($addr = $l1 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16 * (1.2);
break 2;
} while (false);
if (($addr = $l1 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l1 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
if (($addr = $l1 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l7 * $t20;
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t21;
$l5 = $l5 + $l7;
$t22 = ($l6 < $l5);
if ($t22) { break 3; }
$t23 = ($l5 != $l5);
if ($t23) { break 3; }
do {
$t24 = ($l6 == $l5);
if ($t24) { break 1; }
$s0 = $l5;
return $s0;
} while (false);
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
return $s0;
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t25;
$t26 = ($l6 < $l5);
if ($t26) { break 2; }
$t27 = ($l5 != $l5);
if ($t27) { break 2; }
do {
$t28 = ($l6 == $l5);
if ($t28) { break 1; }
$s0 = $l5;
return $s0;
} while (false);
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
return $s0;
} while (false);
F48::run(617443578, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l6;
}
}
