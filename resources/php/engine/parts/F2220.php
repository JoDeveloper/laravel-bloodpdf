<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2220 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t0 = (((int)(($l3 === 0))) === 0);
if ($t0) { break 1; }
$l3 = 0;
$l2 = 0;
$l4 = 1097352;
$l6 = 0;
break 3;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1895::run($l5, $l1, $t1, $l4);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { continue 1; }
break;
}
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
