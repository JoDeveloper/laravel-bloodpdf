<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F262 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l1 = ($l1 + 4294967280) & 0xFFFFFFFF;
$l4 = ($l0 + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
$l1 = 0;
break 3;
} while (false);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$l1 = $l6;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 !== $l3);
if ($t2) { continue 1; }
break;
}
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t3);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t4);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
}
}
