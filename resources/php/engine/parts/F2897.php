<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2897 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3057::run(($l0 + 568) & 0xFFFFFFFF);
F2837::run(($l0 + 488) & 0xFFFFFFFF);
F73::run(($l0 + 616) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 640) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 8, 4, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 656, $t7);
__storeI64($l0 + 648, $l4);
__storeI32($l0 + 644, 0);
__storeI6432($l0 + 640, $l2);
} while (false);
F500::run(($l0 + 664) & 0xFFFFFFFF);
F2959::run(($l0 + 280) & 0xFFFFFFFF);
F284::run(($l0 + 688) & 0xFFFFFFFF);
F3014::run(($l0 + 712) & 0xFFFFFFFF);
F500::run(($l0 + 736) & 0xFFFFFFFF);
F1510::run(($l0 + 760) & 0xFFFFFFFF);
F3058::run(($l0 + 784) & 0xFFFFFFFF);
F500::run(($l0 + 808) & 0xFFFFFFFF);
F3059::run($l0);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
