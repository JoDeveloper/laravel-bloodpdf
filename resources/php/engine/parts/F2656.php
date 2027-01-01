<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2656 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))), $l4);
if ($t1) { break 1; }
$l7 = 0;
do {
$t2 = !((16 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l1 = (\is_int($v64 = $l4 + -8) ? $v64 : __add64($l4, -8));
$t3 = __loadI64((($l0 + ((((\is_int($v64 = $l1 + $l2) ? $v64 : __add64($l1, $l2))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = __loadI64((($l3 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t6 !== $t7);
if ($t8) { break 1; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (\is_int($v64 = $t9 + 1) ? $v64 : __add64($t9, 1));
__storeI64($l5, $l1);
$t10 = (($l1 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
F20::run($l6, $l1, 0, $l4, 0);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = ((int)(($t11 !== 0))) | ((int)(__ltu64(($l2 << (1 & 63)), $t12)));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F49::run(270533999);
throw new \RuntimeException('wasm trap: unreachable');
}
}
