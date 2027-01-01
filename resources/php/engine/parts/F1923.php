<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1923 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ((($l1 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 4; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 2; } else { break 3; }
} while (false);
$t1 = __loadI3216U((($l0 + 2) & 0xFFFFFFFF));
$l2 = $t1;
$l3 = $l2;
if (($addr = $l0) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$l5 = $l4;
break 5;
} while (false);
$t3 = __loadI3216U((($l0 + 4) & 0xFFFFFFFF));
$l4 = $t3;
if (($addr = $l0) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
$t5 = __loadI3216U((($l0 + 2) & 0xFFFFFFFF));
$l2 = $t5;
$l3 = $l2;
break 4;
} while (false);
$t6 = (((int)(($l1 === 0))) === 0);
if ($t6) { break 2; }
F48::run(1477733473, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
$l4 = $l2;
$l3 = $l2;
$l5 = $l2;
break 2;
} while (false);
$t8 = ($l1 === 1);
if ($t8) { break 2; }
$t9 = !((2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
$t10 = ($l1 === 3);
if ($t10) { break 4; }
if (($addr = $l0) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
$t12 = __loadI3216U((($l0 + 2) & 0xFFFFFFFF));
$l3 = $t12;
$t13 = __loadI3216U((($l0 + 6) & 0xFFFFFFFF));
$l2 = $t13;
$t14 = __loadI3216U((($l0 + 4) & 0xFFFFFFFF));
$l4 = $t14;
} while (false);
$s0 = (((($l4 & 65535) << (32 & 63)) | ($l2 << (48 & 63))) | (($l3 & 65535) << (16 & 63))) | ($l5 & 65535);
return $s0;
} while (false);
F48::run(1477733473, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1477733473, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1477733473, 64);
throw new \RuntimeException('wasm trap: unreachable');
}
}
