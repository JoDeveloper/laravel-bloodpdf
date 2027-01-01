<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1010 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F65::run(($l1 + 24) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l1 + 40);
$l2 = $t0;
__storeI64($l1 + 88, $l2);
$t1 = __loadI64($l1 + 32);
__storeI64($l1 + 80, $t1);
$t2 = __loadI64($l1 + 24);
__storeI64($l1 + 72, $t2);
F831::run($l1, ($l1 + 72) & 0xFFFFFFFF);
$t3 = __loadI64($l1 + 16);
$l3 = $t3;
__storeI64($l1 + 64, $l3);
$t4 = __loadI64($l1 + 8);
$l4 = $t4;
__storeI64($l1 + 56, $l4);
$t5 = __loadI32($l1 + 4);
__storeI32($l1 + 52, $t5);
$t6 = __loadI32($l1);
$l0 = $t6;
__storeI32($l1 + 48, $l0);
do {
do {
do {
do {
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
$t7 = __ltu64(4, $l4);
if ($t7) { break 1; }
do {
$t8 = ($l4 & 0xFFFFFFFF);
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 1; } else { break 3; }
} while (false);
$t9 = __loadI32(((($l3 < -6917529027641081856)) ? (($l1 + 48) & 0xFFFFFFFF) : $l0));
$t10 = ($t9 !== 1869903201);
if ($t10) { break 1; }
$t11 = ($l3 >= 1);
if ($t11) { break 3; }
break 4;
} while (false);
do {
$t12 = F66::run(($l1 + 48) & 0xFFFFFFFF, 1220624);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = ($l3 >= 1);
if ($t14) { break 3; }
break 4;
} while (false);
$t15 = F832::run(($l1 + 48) & 0xFFFFFFFF, 1220768);
$l0 = $t15;
do {
$t16 = ($l3 < 1);
if ($t16) { break 1; }
F64::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 & 1;
if ($t17) { break 3; }
$t18 = F949::run(($l1 + 72) & 0xFFFFFFFF);
$t19 = (($t18 & 255) === 0);
if ($t19) { break 4; }
$l0 = 0;
$t20 = ($l2 < 1);
if ($t20) { break 5; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
$t21 = ($l3 < 1);
if ($t21) { break 2; }
} while (false);
F64::run(($l1 + 48) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t22 = ($l2 < 1);
if ($t22) { break 2; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t23 = F344::run(($l1 + 72) & 0xFFFFFFFF, 1244208);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = F344::run(($l1 + 72) & 0xFFFFFFFF, 1235008);
$l0 = $t25;
do {
$t26 = __loadI64($l1 + 88);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
$l0 = $l0 ^ 1;
break 2;
} while (false);
$l0 = 0;
$t28 = __loadI64($l1 + 88);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l1 + 72) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l0;
}
}
