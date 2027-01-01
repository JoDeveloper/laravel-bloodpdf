<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2417 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$t1 = F74::run($l2, 1, 2848388151);
$l4 = (\is_int($v64 = $l1 - $l3) ? $v64 : __sub64($l1, $l3));
$l4 = ((($l4 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l4 : 65535;
$l5 = (\is_int($v64 = $l4 + $l3) ? $v64 : __add64($l4, $l3));
__storeI328($t1, (int)(!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))));
$t2 = F74::run($l2, 1, 2848388151);
__storeI648($t2, $l4);
$t3 = F74::run($l2, 1, 2848388151);
__storeI648($t3, (($l4 >> 8) & 72057594037927935));
$t4 = F74::run($l2, 1, 2848388151);
$l6 = (($l4 & 0xFFFFFFFF)) ^ 65535;
__storeI328($t4, $l6);
$l7 = $l6 >> (8 & 31);
$l6 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = F74::run($l2, 1, 2848388151);
__storeI328($t5, $l7);
do {
$t6 = (((int)(($l4 === 0))) === 0);
if ($t6) { break 1; }
$l3 = $l5;
continue 3;
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t7;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
}
}
