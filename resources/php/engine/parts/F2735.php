<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2735 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l5 = $l0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === $l6);
if ($t1) { break 2; }
$t2 = ($l6 === 44);
if ($t2) { break 3; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F20::run($l4, $t3, 0, $l3, 0);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (\is_int($v64 = $l7 + $t4) ? $v64 : __add64($l7, $t4));
__storeI64($l5, $l8);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = __add64((((int)((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))))), $t5);
continue 1;
}
} while (false);
$t6 = ($l7 === 0);
if ($t6) { break 3; }
$t7 = !(($l2 ^ \PHP_INT_MIN) < (44 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
__storeI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
break 3;
} while (false);
F48::run(1198225815, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1198225815, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l2;
}
}
