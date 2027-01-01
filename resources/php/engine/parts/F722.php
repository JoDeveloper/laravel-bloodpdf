<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F722 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4));
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$t1 = F255::run($l0, $l1, $l3);
$l2 = ($t1 + $l2) & 0xFFFFFFFF;
$l3 = $l4;
continue 1;
}
} while (false);
do {
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l5 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l0 = ($t3 << (24 & 31)) & 0xFFFFFFFF;
do {
$l3 = (\is_int($v64 = $l1 - $l3) ? $v64 : __sub64($l1, $l3));
$t4 = (($l3 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = __loadI328U((($l5 + 1) & 0xFFFFFFFF));
$l0 = (($t5 << (16 & 31)) & 0xFFFFFFFF) | $l0;
$t6 = ($l3 === 2);
if ($t6) { break 1; }
$t7 = __loadI328U((($l5 + 2) & 0xFFFFFFFF));
$l0 = (($t7 << (8 & 31)) & 0xFFFFFFFF) | $l0;
} while (false);
$l2 = ($l0 + $l2) & 0xFFFFFFFF;
} while (false);
return $l2;
}
}
