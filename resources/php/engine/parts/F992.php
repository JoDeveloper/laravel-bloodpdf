<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F992 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = 0;
do {
do {
$t0 = ((128 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = ($l7 === 0);
if ($t2) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l2;
$t6 = !(($l8 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI64((($t8 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t10 = (($t7 & ($t9 ^ -1)) !== 0);
if ($t10) { break 1; }
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l8 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI64((($t14 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t16 = (($t13 & ($t15 ^ -1)) !== 0);
if ($t16) { break 1; }
$t17 = F1603::run($l0, $l1, $l2, $l3, (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1)), $l4, $l5);
$l6 = $t17;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(1654532309, 43);
throw new \RuntimeException('wasm trap: unreachable');
}
}
