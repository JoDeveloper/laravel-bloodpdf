<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F229 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F182::run(($l1 + 392) & 0xFFFFFFFF, $l0, 1247616);
do {
do {
do {
do {
if (($addr = $l1 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t0;
$t1 = ($l0 !== 5);
if ($t1) { break 1; }
F182::run(($l1 + 336) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1246248);
if (($addr = $l1 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t3;
$l2 = (($l0 === 1)) ? $t2 : 2;
$l2 = ((int)((($l2 & 255) === 2))) | $l2;
do {
$t4 = ($l0 < 2);
if ($t4) { break 1; }
F178::run(($l1 + 336) & 0xFFFFFFFF);
} while (false);
$t5 = (($l2 & 1) === 0);
if ($t5) { break 2; }
F182::run(($l1 + 280) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1245480);
F182::run(($l1 + 224) & 0xFFFFFFFF, ($l1 + 280) & 0xFFFFFFFF, 1245840);
do {
if (($addr = $l1 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 < 2);
if ($t7) { break 1; }
F178::run(($l1 + 280) & 0xFFFFFFFF);
} while (false);
$t8 = F195::run(($l1 + 224) & 0xFFFFFFFF, 18.0);
$l3 = $t8;
do {
if (($addr = $l1 + 224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F178::run(($l1 + 224) & 0xFFFFFFFF);
} while (false);
F182::run(($l1 + 168) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1216696);
F189::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 168) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
__storeI64($l1 + 160, $l4);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
__storeI64($l1 + 152, $l5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 144, $t13);
do {
if (($addr = $l1 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F178::run(($l1 + 168) & 0xFFFFFFFF);
} while (false);
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
do {
$t16 = ($l4 < 1);
if ($t16) { break 1; }
F64::run(($l1 + 144) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + (12.0);
$t17 = ($l5 === 0);
if ($t17) { break 3; }
F182::run(($l1 + 88) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1216960);
F178::run(($l1 + 392) & 0xFFFFFFFF);
F182::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 88) & 0xFFFFFFFF, 1245840);
do {
if (($addr = $l1 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 < 2);
if ($t19) { break 1; }
F178::run(($l1 + 88) & 0xFFFFFFFF);
} while (false);
$t20 = F195::run(($l1 + 32) & 0xFFFFFFFF, 12.0);
$l6 = $t20;
do {
if (($addr = $l1 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F178::run(($l1 + 32) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l6 + (6.0));
break 4;
} while (false);
$l3 = 0.0;
$t23 = ($l0 < 2);
if ($t23) { break 3; }
} while (false);
F178::run(($l1 + 392) & 0xFFFFFFFF);
$l3 = 0.0;
break 2;
} while (false);
F178::run(($l1 + 392) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 448) & 0xFFFFFFFF;
return $l3;
}
}
