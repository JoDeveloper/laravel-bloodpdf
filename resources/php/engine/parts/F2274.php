<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2274 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l7);
F749::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2872189141);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t7);
__storeI64($l0 + 2864, $l6);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l7);
} while (false);
$l0 = ($l7 + 976) & 0xFFFFFFFF;
F337::run($l0);
__copy($__bloodpdfEngineM, $l0, $l1, 280);
$l0 = ($l7 + 2528) & 0xFFFFFFFF;
do {
if (($addr = $l7 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l0);
F85::run($t10);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t11);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t12);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t13);
$l2 = ($l7 + 1256) & 0xFFFFFFFF;
F622::run($l2);
__copy($__bloodpdfEngineM, $l2, $l3, 128);
$l7 = ($l7 + 1384) & 0xFFFFFFFF;
F622::run($l7);
__copy($__bloodpdfEngineM, $l7, $l4, 128);
break 2;
} while (false);
F622::run($l4);
F622::run($l3);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l2);
F85::run($t16);
} while (false);
F337::run($l1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
