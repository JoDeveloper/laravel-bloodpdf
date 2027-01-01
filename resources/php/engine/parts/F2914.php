<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2914 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F499::run(($l0 + 976) & 0xFFFFFFFF);
F994::run(($l0 + 2504) & 0xFFFFFFFF);
F500::run(($l0 + 2528) & 0xFFFFFFFF);
F501::run(($l0 + 1256) & 0xFFFFFFFF);
F501::run(($l0 + 1384) & 0xFFFFFFFF);
F3090::run(($l0 + 2552) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 2584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 2576) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 2576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 80, 8, 1);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2592, $t7);
__storeI64($l0 + 2584, $l4);
__storeI32($l0 + 2580, 0);
__storeI6432($l0 + 2576, $l2);
} while (false);
do {
if (($addr = $l0 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
if (($addr = $l0 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l3 = ($l0 + 2600) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 2600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run($l1, $t12, $l2, $l2, 24, 8, 1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2616, $t15);
__storeI64($l0 + 2608, $l4);
__storeI32($l0 + 2604, 0);
__storeI6432($l0 + 2600, $l2);
} while (false);
F3263::run($l0);
F2905::run(($l0 + 2624) & 0xFFFFFFFF);
F2905::run(($l0 + 2648) & 0xFFFFFFFF);
F3261::run(($l0 + 2672) & 0xFFFFFFFF);
F3148::run(($l0 + 2696) & 0xFFFFFFFF);
F751::run(($l0 + 1512) & 0xFFFFFFFF);
F501::run(($l0 + 1640) & 0xFFFFFFFF);
F501::run(($l0 + 1768) & 0xFFFFFFFF);
F501::run(($l0 + 1896) & 0xFFFFFFFF);
F501::run(($l0 + 2024) & 0xFFFFFFFF);
F501::run(($l0 + 2152) & 0xFFFFFFFF);
F2285::run(($l0 + 2720) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
