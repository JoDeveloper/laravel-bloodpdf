<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2644 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
do {
do {
do {
do {
$t0 = ((($l4 & 0xFFFFFFFF)) + 4294967294) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 3; } elseif ($t0 === 2) { break 2; } else { break 3; }
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = (($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
$t3 = __ltu64(((\is_int($v64 = $l4 + -2) ? $v64 : __add64($l4, -2))), $l1);
if ($t3) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216((($t4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t5);
return;
} while (false);
$t6 = !((3 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$t8 = (($l4 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t8) { break 4; }
$t9 = __ltu64(((\is_int($v64 = $l4 + -4) ? $v64 : __add64($l4, -4))), $l1);
if ($t9) { break 4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32((($t10 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t11);
return;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2599::run($t12, $t13, $l1, $l2, $l3, 0, $l4);
return;
} while (false);
F48::run(449186426, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449186426, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449186426, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
