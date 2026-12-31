<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F120 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfWoff2G0 - 64) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l5;
$l6 = 4294967265;
do {
do {
do {
do {
$t0 = __loadI328U($l2 + 3198);
$t1 = ($t0 + 4294967275) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 4; }
} while (false);
$t2 = $l1;
if ($t2) { break 3; }
$t3 = __loadI32($l2 + 2908);
$l6 = $t3;
__storeI32($l5 + 60, 0);
__storeI64($l5 + 52, 4294967296);
F64::run(($l5 + 16) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
$t4 = __loadI64($l2 + 920);
$l7 = $t4;
$t5 = __loadI64($l5 + 16);
__storeI64($l2 + 920, $t5);
__storeI32($l5 + 40, $l6);
__storeI64($l5 + 44, $l7);
$t6 = F121::run($l0, ($l5 + 40) & 0xFFFFFFFF, ($l5 + 44) & 0xFFFFFFFF, $l2, $l3, $l4);
$l6 = $t6;
$t7 = __loadI32($l5 + 40);
__storeI32($l2 + 2908, $t7);
__storeI32($l5 + 60, 0);
__storeI64($l5 + 52, 4294967296);
F64::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
$t8 = __loadI32($l5 + 12);
$l1 = $t8;
$t9 = __loadI32($l5 + 8);
$l4 = $t9;
$t10 = __loadI32($l2 + 924);
$l3 = $t10;
$t11 = __loadI32($l2 + 920);
$l0 = $t11;
$t12 = __loadI64($l5 + 44);
__storeI64($l2 + 920, $t12);
$t13 = ($l3 === 0);
if ($t13) { break 2; }
F24::run($l0, $l3, 1);
break 2;
} while (false);
$t14 = ($l1 === 0);
if ($t14) { break 2; }
$t15 = __loadI32($l2 + 2844);
$l6 = $t15;
__storeI32($l5 + 60, 0);
__storeI64($l5 + 52, 4294967296);
F64::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 896);
$l7 = $t16;
$t17 = __loadI64($l5 + 32);
__storeI64($l2 + 896, $t17);
__storeI32($l5 + 40, $l6);
__storeI64($l5 + 44, $l7);
$t18 = F121::run($l0, ($l5 + 40) & 0xFFFFFFFF, ($l5 + 44) & 0xFFFFFFFF, $l2, $l3, $l4);
$l6 = $t18;
$t19 = __loadI32($l5 + 40);
__storeI32($l2 + 2844, $t19);
__storeI32($l5 + 60, 0);
__storeI64($l5 + 52, 4294967296);
F64::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF);
$t20 = __loadI32($l5 + 28);
$l1 = $t20;
$t21 = __loadI32($l5 + 24);
$l4 = $t21;
$t22 = __loadI32($l2 + 900);
$l3 = $t22;
$t23 = __loadI32($l2 + 896);
$l0 = $t23;
$t24 = __loadI64($l5 + 44);
__storeI64($l2 + 896, $t24);
$t25 = ($l3 === 0);
if ($t25) { break 1; }
F24::run($l0, $l3, 1);
} while (false);
$t26 = ($l1 === 0);
if ($t26) { break 1; }
F24::run($l4, $l1, 1);
} while (false);
$__bloodpdfWoff2G0 = ($l5 + 64) & 0xFFFFFFFF;
return $l6;
}
}
