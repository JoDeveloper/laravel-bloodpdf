<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1870 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
F1549::run($l4, $l0);
$l1 = 0;
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 11);
if ($t5) { break 1; }
$l5 = ($l6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l0 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8 & 36;
if ($t9) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = (((int)(($t10 > (0.0)))) === 0);
if ($t11) { break 1; }
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = (((int)(($t12 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = __loadI64((($l5 + 1792) & 0xFFFFFFFF));
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
if (($addr = $l5 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = ($t16 === 3);
if ($t17) { break 1; }
do {
$t18 = __loadI328U((($l5 + 3036) & 0xFFFFFFFF));
$l6 = $t18;
$t19 = ($l6 > 4);
if ($t19) { break 1; }
$t20 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 22;
if ($t20) { break 2; }
} while (false);
$l1 = 2294967296;
do {
$t21 = __loadI32((($l0 + 92) & 0xFFFFFFFF));
$l0 = $t21;
$t22 = ($l0 === 4294967295);
if ($t22) { break 1; }
$t23 = !(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
$t24 = __loadI32((((($l2 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t24;
} while (false);
$t25 = F1668::run($l5, $l1);
$l1 = $t25 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
F48::run(1706607253, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
