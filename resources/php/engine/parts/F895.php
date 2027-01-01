<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F895 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
__storeI3216($l0, 257);
$l3 = 255;
break 2;
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l4 = ($l1 + 75) & 0xFFFFFFFF;
if (($addr = $l1 + 35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t1;
$l1 = (int)(($l3 === 255));
$l5 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t3;
$l5 = ((int)(($l6 === $l3))) & $l5;
$l1 = ((int)(($l6 === 255))) & $l1;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l0 + 1, $l5 & 1);
__storeI328($l0, $l1 & 1);
} while (false);
__storeI328($l0 + 2, $l3);
}
}
