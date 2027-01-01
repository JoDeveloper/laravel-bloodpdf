<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2311 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F97::run(($l6 + 8) & 0xFFFFFFFF, __add64(((\is_int($v64 = $l2 + $l4) ? $v64 : __add64($l2, $l4))), 96));
F98::run(($l6 + 8) & 0xFFFFFFFF, 1093517, 3);
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F212::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2);
F99::run(($l6 + 8) & 0xFFFFFFFF, 32);
} while (false);
do {
do {
$t1 = (($l5 & 1) === 0);
if ($t1) { break 1; }
F98::run(($l6 + 8) & 0xFFFFFFFF, 1092305, 29);
break 2;
} while (false);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1092338, 8);
} while (false);
F726::run(($l6 + 8) & 0xFFFFFFFF, $l4);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1094050, 11);
F212::run(($l6 + 8) & 0xFFFFFFFF, $l3, $l4);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1055299, 10);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t2);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t3);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
