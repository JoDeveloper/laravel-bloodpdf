<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F267 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2560::run($l3, $l0, $l1, $l2);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = $t0;
do {
do {
do {
do {
$l1 = $l1 & ((\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1)));
$t1 = (($l1 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = F2556::run($l0, $l1);
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 2; }
do {
$t4 = ((31 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l5 = ($l4 & 0xFFFFFFFF);
$l1 = 0;
break 4;
} while (false);
$l2 = (\is_int($v64 = $l0 + -32) ? $v64 : __add64($l0, -32));
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = $l5;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = (($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 4; }
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$l6 = ($l6 + 32) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 32) ? $v64 : __add64($l1, 32));
continue 1;
}
} while (false);
$t6 = F18::run((((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF)), 1);
$l6 = $t6;
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$l4 = $l6;
break 3;
} while (false);
F24::run(7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = (\is_int($v64 = $l0 + -8) ? $v64 : __add64($l0, -8));
$l6 = ($l5 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = (($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
__storeI64($l6, 0);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 8) ? $v64 : __add64($l1, 8));
continue 1;
}
} while (false);
$t9 = !(($l1 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
__storeI64((($l5 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
} while (false);
$t10 = __loadI64(0 + 1297128);
__storeI64(0 + 1297128, (\is_int($v64 = $t10 + $l0) ? $v64 : __add64($t10, $l0)));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
