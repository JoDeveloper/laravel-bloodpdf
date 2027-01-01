<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2288 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l1 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
do {
if (($addr = $l1 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 0);
if ($t4) { break 1; }
__storeI64($l2 + 584, 0);
__storeI64($l2 + 576, $l3);
__storeI32($l2 + 572, 0);
__storeI32($l2 + 568, $l4);
F749::run(($l2 + 568) & 0xFFFFFFFF, $l3, $l3, 3537575279);
if (($addr = $l2 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l2 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2872, $t7);
__storeI64($l1 + 2864, $l3);
__storeI32($l1 + 2860, 0);
__storeI32($l1 + 2856, $l4);
} while (false);
F310::run(($l2 + 568) & 0xFFFFFFFF);
$l1 = ($l4 + 976) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 280);
__copy($__bloodpdfEngineM, $l1, ($l2 + 568) & 0xFFFFFFFF, 280);
if (($addr = $l4 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
__storeI64($l4 + 2528, 0);
if (($addr = $l4 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
__storeI64($l4 + 2536, 0);
if (($addr = $l4 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
__storeI64($l4 + 2544, 0);
__storeI64($l2 + 288, $l3);
__storeI64($l2 + 296, $l5);
__storeI64($l2 + 304, $l6);
$l1 = ($l4 + 1256) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 312) & 0xFFFFFFFF, $l1, 128);
__fill($__bloodpdfEngineM, $l1, 0, 128);
$l4 = ($l4 + 1384) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 440) & 0xFFFFFFFF, $l4, 128);
__fill($__bloodpdfEngineM, $l4, 0, 128);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 560);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 848) & 0xFFFFFFFF;
}
}
