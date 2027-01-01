<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1157 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1158::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l1);
$l3 = ($l1 & 0xFFFFFFFF);
$t0 = F1159::run($l0, ($l2 + 32) & 0xFFFFFFFF);
$l4 = $t0;
do {
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 96) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1160::run(($l2 + 20) & 0xFFFFFFFF, $t3, $l1, $l3);
if (($addr = $l2 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l2 + 28) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$t8 = F74::run($l5, 12, 931853697);
$l5 = $t8;
__storeI3216($l5 + 8, $l7);
__storeI32($l5 + 4, $l6);
__storeI32($l5, $l4);
} while (false);
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l0 = ($l0 + 144) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1160::run(($l2 + 8) & 0xFFFFFFFF, $t11, $l1, $l3);
if (($addr = $l2 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
if (($addr = $l2 + 16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
$t16 = F74::run($l0, 12, 931853697);
$l0 = $t16;
__storeI3216($l0 + 8, $l5);
__storeI32($l0 + 4, $l3);
__storeI32($l0, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l4;
}
}
