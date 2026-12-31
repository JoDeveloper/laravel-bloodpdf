<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F616 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = F2026::run($l0);
$l5 = $t0;
do {
do {
do {
do {
$t1 = ($l1 !== 1);
if ($t1) { break 1; }
$t2 = ($l5 === 0);
if ($t2) { break 3; }
$l6 = __shru64($l0, 16);
do {
$l7 = ($l5 & 0xFFFFFFFF);
$t3 = __loadI64($l7);
$l8 = $l0 & -65536;
$l1 = $l8 | 1;
$t4 = ($t3 !== $l1);
if ($t4) { break 1; }
$t5 = __loadI64((($l7 + 56) & 0xFFFFFFFF));
$t6 = ($t5 !== 4777280506600573010);
if ($t6) { break 1; }
$t7 = __loadI64((($l7 + 8) & 0xFFFFFFFF));
$l0 = $t7;
$t8 = ($l0 === 0);
if ($t8) { break 4; }
$t9 = __loadI64((($l7 + 16) & 0xFFFFFFFF));
$t10 = __loadI64((($l7 + 24) & 0xFFFFFFFF));
$t11 = __loadI64((($l7 + 32) & 0xFFFFFFFF));
$t12 = __loadI64((($l7 + 48) & 0xFFFFFFFF));
$t13 = (((((($t9 ^ 312) | ($l0 & 31)) | ($t10 ^ $l2)) | ($t11 ^ $l3)) | ($t12 ^ 8)) !== 0);
if ($t13) { break 4; }
$t14 = __loadI64($l7);
$t15 = $l8 | 3;
$l8 = $t14;
__storeI64($l7, (($l8 === $l1)) ? $t15 : $l8);
$t16 = ($l8 !== $l1);
if ($t16) { break 1; }
$t17 = F2025::run($l0, $l6);
$t18 = $t17 & 1;
if ($t18) { break 3; }
__storeI64($l7, $l1);
break 4;
} while (false);
F2027::run($l4, $l5, $l6, 1, $l2, $l3);
$t19 = __loadI64($l4);
$l0 = $t19;
break 2;
} while (false);
$t20 = ($l5 === 0);
if ($t20) { break 2; }
F2027::run(($l4 + 16) & 0xFFFFFFFF, $l5, __shru64($l0, 16), 2, $l2, $l3);
$t21 = __loadI64($l4 + 16);
$l0 = $t21;
} while (false);
$t22 = __ltu64(1, $l0);
if ($t22) { break 2; }
} while (false);
$l0 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
}
}
