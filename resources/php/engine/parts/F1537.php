<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1537 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if (($addr = $l1 + 3272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t0);
if (($addr = $l1 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t1);
if (($addr = $l1 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t2);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l1 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l1 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
if (($addr = $l1 + 3472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l1 + 3628) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
F1011::run($l0);
__storeI32($l0 + 64, $l7);
__storeI64($l0 + 56, $l6);
__storeI64($l0 + 48, $l5);
__storeI64($l0 + 40, $l4);
__storeI64($l0 + 32, $l3);
__storeI64($l0 + 24, $l2);
if (($addr = $l1 + 3588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 80, $t9);
if (($addr = $l1 + 3600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t10);
if (($addr = $l1 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 68, $t11);
}
}
