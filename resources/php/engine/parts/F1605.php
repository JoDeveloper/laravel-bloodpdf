<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1605 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l3 = 0;
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
$t5 = !(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t6 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7 & 1;
if ($t8) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l5 < -6917529027641081856));
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($l1) ? (((($l5 >> 56) & 255)) & 31) : $t10;
$l5 = $t11;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l5 < -6917529027641081856));
$l5 = ($l4) ? (((($l5 >> 56) & 255)) & 31) : $t13;
$t14 = ($t12 !== $l5);
if ($t14) { break 4; }
$t15 = (((int)(($l5 === 0))) === 0);
if ($t15) { break 3; }
$s0 = 1;
return $s0;
} while (false);
$t16 = F299::run($l0, $l2);
$s0 = $t16;
return $s0;
} while (false);
F48::run(1130116292, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = F21::run(($l1) ? $l0 : $t17, ($l4) ? $l2 : $t18, ($l5 & 0xFFFFFFFF));
$l3 = (int)(($t19 === 0));
} while (false);
return $l3;
}
}
