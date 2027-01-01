<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2391 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$l0 = 0;
break 2;
} while (false);
F829::run($l2, $l0);
$t1 = __loadI64($l2 + 16);
$l1 = $t1;
__storeI64($l2 + 40, $l1);
$t2 = __loadI64($l2 + 8);
$l3 = $t2;
__storeI64($l2 + 32, $l3);
$t3 = __loadI32($l2 + 4);
__storeI32($l2 + 28, $t3);
$t4 = __loadI32($l2);
$l0 = $t4;
__storeI32($l2 + 24, $l0);
do {
do {
$l4 = (int)(($l1 < -6917529027641081856));
$t5 = ((($l4) ? ((__shru64($l1, 56)) & 31) : $l3) !== 9);
if ($t5) { break 1; }
$t6 = F21::run(($l4) ? (($l2 + 24) & 0xFFFFFFFF) : $l0, 1059156, 9);
$t7 = $t6;
if ($t7) { break 1; }
$l0 = 1;
$t8 = ($l1 >= 1);
if ($t8) { break 2; }
break 3;
} while (false);
$l0 = 1;
do {
$t9 = F344::run(($l2 + 24) & 0xFFFFFFFF, 1235200);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = ($l1 >= 1);
if ($t11) { break 2; }
break 3;
} while (false);
do {
$t12 = F344::run(($l2 + 24) & 0xFFFFFFFF, 1235416);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$l0 = 1;
$t14 = ($l1 >= 1);
if ($t14) { break 2; }
break 3;
} while (false);
$l0 = 1;
do {
$t15 = F344::run(($l2 + 24) & 0xFFFFFFFF, 1235392);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
$t17 = ($l1 >= 1);
if ($t17) { break 2; }
break 3;
} while (false);
do {
$t18 = F344::run(($l2 + 24) & 0xFFFFFFFF, 1235296);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
$l0 = 1;
$t20 = ($l1 >= 1);
if ($t20) { break 2; }
break 3;
} while (false);
$t21 = F344::run(($l2 + 24) & 0xFFFFFFFF, 1235464);
$l0 = $t21;
$t22 = ($l1 < 1);
if ($t22) { break 2; }
} while (false);
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
}
}
