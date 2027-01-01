<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1309 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
$l5 = $l2;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = (($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l4 = 0;
$l6 = 0;
break 3;
} while (false);
$l6 = __add64((__shru64(((\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4))), 1)), $l4);
$t1 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 3; }
do {
$l7 = ($l1 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
$t3 = ($l3 >= $l8);
if ($t3) { break 1; }
$l5 = $l6;
continue 2;
} while (false);
do {
$t4 = ($l3 <= $l8);
if ($t4) { break 1; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 2;
} while (false);
break;
}
$l4 = ($l8 << (32 & 63)) | 1;
$t5 = __loadI6432U($l7 + 4);
$l6 = $t5;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l4);
return;
} while (false);
F48::run(282434196, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
