<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F466 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = (\is_int($v64 = $l3 + -8) ? $v64 : __add64($l3, -8));
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$l6 = (\is_int($v64 = $l5 + 5552) ? $v64 : __add64($l5, 5552));
$l7 = ((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l8 = ($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l5 + 8) ? $v64 : __add64($l5, 8));
$t1 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t2) { break 4; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l0 = ($l0 + $t3) & 0xFFFFFFFF;
$l1 = ($l0 + $l1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t4 = (($l3 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t4) { break 5; }
$t5 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 5; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
$l9 = $l5 & 71777214294589695;
$l5 = ((($l5 >> 8) & 72057594037927935)) & 71777214294589695;
$l1 = ((((((($l0 << (3 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + (((__shru64(((\is_int($v64 = $l9 * 2251825583751170) ? $v64 : __mul64($l9, 2251825583751170))), 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF) + (((__shru64(((\is_int($v64 = $l5 * 1970346312007681) ? $v64 : __mul64($l5, 1970346312007681))), 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l0 + (((__shru64((__mul64(((\is_int($v64 = $l5 + $l9) ? $v64 : __add64($l5, $l9))), 281479271743489)), 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l5 = $l6;
continue 1;
}
} while (false);
$l5 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l1 = __remu($l1, 65521);
$l0 = __remu($l0, 65521);
continue 1;
}
} while (false);
$s0 = ($l1 << (32 & 63)) | $l0;
return $s0;
} while (false);
F48::run(457413331, 37);
throw new \RuntimeException('wasm trap: unreachable');
}
}
