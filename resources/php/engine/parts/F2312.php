<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2312 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
__fill($__bloodpdfEngineM, $l0, 0, 48);
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t0);
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t1);
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t2);
if (($addr = $l1 + 89) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l1 + 94) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l1 + 76) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l1 + 93) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t6;
if (($addr = $l1 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t7;
F284::run(($l0 + 48) & 0xFFFFFFFF);
__storeI328($l0 + 88, $l1);
__storeI32($l0 + 72, $l2);
__storeI328($l0 + 93, $l7);
__storeI64($l0 + 76, $l6);
__storeI3216($l0 + 94, $l5);
__storeI32($l0 + 89, $l4);
__storeI32($l0 + 84, ((($l3 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF);
}
}
