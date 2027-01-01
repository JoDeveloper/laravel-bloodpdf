<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1578 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
$l3 = ($l0 + 8) & 0xFFFFFFFF;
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
$l4 = ($l1 + 112) & 0xFFFFFFFF;
$l5 = ($l1 + 112) & 0xFFFFFFFF;
$l1 = $l5;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 11);
if ($t2) { continue 1; }
break;
}
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t3);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t4);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t5);
if (($addr = $l5 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t6;
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
$t8 = ($l2 > 0);
if ($t8) { break 1; }
$t9 = ($l2 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run($l3);
} while (false);
__storeI328($l0 + 32, $l1);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
}
}
