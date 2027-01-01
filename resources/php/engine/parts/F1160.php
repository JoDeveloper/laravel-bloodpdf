<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1160 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l4 = ($l1 + ((($l3 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 === $l3);
if ($t2) { break 2; }
} while (false);
$l5 = 0;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l3 = 0;
break 4;
} while (false);
do {
$l7 = __add64((__shru64(((\is_int($v64 = $l6 - $l5) ? $v64 : __sub64($l6, $l5))), 1)), $l5);
$t4 = !(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
$l4 = ($l1 + (__mul32((($l7 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$t6 = ($l3 >= $l8);
if ($t6) { break 1; }
$l6 = $l7;
continue 3;
} while (false);
$t7 = ($l3 <= $l8);
if ($t7) { break 3; }
$l5 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 2;
} while (false);
break;
}
F48::run(156310106, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 8) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 8, $t8);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 4, $t9);
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
}
}
