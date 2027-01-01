<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2669 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
do {
$t1 = $l3;
if ($t1) { break 1; }
$l1 = 0;
break 3;
} while (false);
__storeI32($l0, 1);
$s0 = 1;
return $s0;
} while (false);
$l4 = $l2;
$l5 = $l3;
$l6 = 0;
$l2 = $l0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l1 === $l6);
if ($t2) { break 2; }
$t3 = ($l6 === 40);
if ($t3) { break 3; }
$t4 = __loadI6432U($l2);
$l5 = __add64(((\is_int($v64 = $t4 * $l4) ? $v64 : __mul64($t4, $l4))), $l5);
__storeI6432($l2, $l5);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l5 = (($l5 >> 32) & 4294967295);
continue 1;
}
} while (false);
$t5 = ($l5 === 0);
if ($t5) { break 3; }
$t6 = !(($l1 ^ \PHP_INT_MIN) < (40 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
__storeI6432((($l0 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$s0 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
return $s0;
} while (false);
F48::run(1784194324, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1784194324, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}
}
