<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2575 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l2 = 0;
$l3 = 0;
$t1 = __loadI32(0 + 1297408);
$t2 = ($t1 !== 2);
if ($t2) { break 2; }
do {
$t3 = __loadI64(0 + 1297416);
$l4 = $t3;
$t4 = (((int)(($l4 === 0))) === 0);
if ($t4) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l3 = 0;
$l5 = ($l4 & 0xFFFFFFFF);
$t5 = __loadI64((($l5 + 56) & 0xFFFFFFFF));
$t6 = ($t5 !== 5210476010630239282);
if ($t6) { break 2; }
$l2 = 0;
do {
$t7 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l3 = $t7;
$t8 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
$l6 = $t8;
$t9 = F2576::run($l1, $l3, $l6);
$l1 = $t9;
$t10 = ($l1 !== 0);
if ($t10) { break 1; }
$t11 = F2576::run(0, $l3, $l6);
$l1 = $t11;
} while (false);
$l6 = $l1 & 65535;
$t12 = ($l6 === 0);
if ($t12) { break 1; }
$l3 = 0;
$t13 = (($l1 & 68719411200) === 0);
if ($t13) { break 2; }
$l2 = 0;
$l3 = 0;
$t14 = __loadI64(0 + 1297424);
$t15 = !(($l6 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
$l3 = (($l1 >> 16) & 281474976710655);
$l2 = __add64(($l6 << (6 & 63)), $l4);
break 2;
} while (false);
$l3 = 0;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l3);
}
}
