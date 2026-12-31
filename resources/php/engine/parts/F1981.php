<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1981 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI64($l0 + 480);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 472);
$l2 = $t2;
$l1 = __add64($l1, -1);
$l3 = ($l2 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = __loadI328U($l3 + 2);
$l4 = $t3;
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l0 + 480);
$t6 = !__ltu64($l1, $t5);
if ($t6) { break 1; }
__storeI64($l0 + 480, $l1);
} while (false);
$t7 = __loadI3216U($l3);
$l2 = $t7;
do {
$t8 = (($l4 & 1) === 0);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 520);
$l3 = $t9;
$t10 = ($l3 === 0);
if ($t10) { break 1; }
__storeI32($l0 + 520, ($l3 + 4294967295) & 0xFFFFFFFF);
return;
} while (false);
do {
$l2 = $l2 & 65535;
$t11 = __loadI3216U($l0 + 546);
$t12 = ($l2 !== $t11);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 524);
$l3 = $t13;
$t14 = ($l3 === 0);
if ($t14) { break 1; }
__storeI32($l0 + 524, ($l3 + 4294967295) & 0xFFFFFFFF);
break 2;
} while (false);
$t15 = __loadI3216U($l0 + 548);
$t16 = ($l2 !== $t15);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 528);
$l2 = $t17;
$t18 = ($l2 === 0);
if ($t18) { break 1; }
__storeI32($l0 + 528, ($l2 + 4294967295) & 0xFFFFFFFF);
return;
} while (false);
}
}
