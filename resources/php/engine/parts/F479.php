<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F479 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F182::run(($l5 + 232) & 0xFFFFFFFF, $l3, 1245264);
F246::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, $l4);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
__storeI64($l5 + 224, $l6);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 216, $t1);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 208, $t2);
do {
if (($addr = $l5 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 < 2);
if ($t4) { break 1; }
F178::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
F190::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 208) & 0xFFFFFFFF);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l5 + 376, $l7);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 368, $t6);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 360, $t7);
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F64::run(($l5 + 208) & 0xFFFFFFFF);
} while (false);
F182::run(($l5 + 152) & 0xFFFFFFFF, $l3, 1246992);
$t9 = F195::run(($l5 + 152) & 0xFFFFFFFF, 2.0);
$l8 = $t9;
do {
if (($addr = $l5 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F178::run(($l5 + 152) & 0xFFFFFFFF);
} while (false);
F208::run(($l5 + 24) & 0xFFFFFFFF, $l8);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
__storeI64($l5 + 352, $l6);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 344, $t13);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 336, $t14);
F182::run(($l5 + 96) & 0xFFFFFFFF, $l3, 1234272);
$t15 = F195::run(($l5 + 96) & 0xFFFFFFFF, 1.0);
$l8 = $t15;
do {
if (($addr = $l5 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F178::run(($l5 + 96) & 0xFFFFFFFF);
} while (false);
F208::run($l5, $l8);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
__storeI64($l5 + 328, $l9);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 320, $t19);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 312, $t20);
F187::run($l0, 1234824);
F212::run($l0, (($l2 === 0)) ? 1298688 : $l1, $l2);
__storeI64($l5 + 304, 0);
__storeI64($l5 + 296, 22);
__storeI32($l5 + 292, 0);
__storeI32($l5 + 288, 1090773);
F191::run(($l5 + 360) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF);
do {
$t21 = ($l7 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 360) & 0xFFFFFFFF);
} while (false);
F186::run(($l5 + 288) & 0xFFFFFFFF, 1090609, 16, 3808460527);
F191::run(($l5 + 336) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF);
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F64::run(($l5 + 336) & 0xFFFFFFFF);
} while (false);
F186::run(($l5 + 288) & 0xFFFFFFFF, 1090188, 18, 3808460527);
F191::run(($l5 + 312) & 0xFFFFFFFF, ($l5 + 288) & 0xFFFFFFFF);
do {
$t23 = ($l9 < 1);
if ($t23) { break 1; }
F64::run(($l5 + 312) & 0xFFFFFFFF);
} while (false);
F186::run(($l5 + 288) & 0xFFFFFFFF, 1091186, 1, 3808460527);
F187::run($l0, ($l5 + 288) & 0xFFFFFFFF);
do {
if (($addr = $l5 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F64::run(($l5 + 288) & 0xFFFFFFFF);
} while (false);
F480::run($l0, $l3);
F187::run($l0, 1244832);
$__bloodpdfEngineG0 = ($l5 + 384) & 0xFFFFFFFF;
}
}
