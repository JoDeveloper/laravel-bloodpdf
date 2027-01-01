<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1977 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1980::run(($l4 + 88) & 0xFFFFFFFF, $l1);
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF, 40);
F1981::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
do {
do {
do {
if (($addr = $l4 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$l6 = 0;
__storeI64($l4 + 104, 0);
__storeI64($l4 + 64, $l5);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l4 + 112, 0);
__storeI64($l4 + 72, $l5);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
__storeI64($l4 + 120, 0);
__storeI64($l4 + 80, $l5);
do {
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = (((int)(($t5 < (0.0)))) === 0);
if ($t6) { break 1; }
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 < 1);
if ($t8) { break 3; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t10) === 0);
if ($t11) { break 1; }
$t12 = F383::run(1227552, ($l4 + 64) & 0xFFFFFFFF);
$l7 = $t12;
do {
$t13 = ($l6 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$l5 = 0;
$t14 = $l7 & 1;
if ($t14) { break 2; }
break 5;
} while (false);
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
F1982::run(($l4 + 8) & 0xFFFFFFFF, $l1, 0.0, $l2, $l3);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($t17 === 0)) ? 0 : (\unpack('q', \pack('e', ($t16 * (0.75))))[1]);
$l6 = 1;
break 3;
} while (false);
$l6 = 0;
if (($addr = $l4 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F1983::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
