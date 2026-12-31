<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2033 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = __sub64($l1, $l2);
do {
$l5 = (int)(__ltu64($l1, $l2));
$t0 = $l5;
if ($t0) { break 1; }
$t1 = !__ltu64(19, $l4);
if ($t1) { break 1; }
$t2 = F2034::run($l0, $l1, $l2, $l3, 0);
return;
} while (false);
do {
$t3 = __ltu64($l3, 10000000000000000);
if ($t3) { break 1; }
$l6 = ((__divu64($l3, 10000000000000000)) & 0xFFFFFFFF);
$t4 = F2035::run($l6);
$l7 = $t4;
$l8 = __sub64(20, $l7);
do {
do {
$t5 = $l5;
if ($t5) { break 1; }
$t6 = !__ltu64($l4, $l8);
if ($t6) { break 2; }
} while (false);
$t7 = F2036::run($l0, $l1, $l2, $l3, $l8);
return;
} while (false);
F2037::run($l0, $l1, $l2, $l3, $l6, $l7);
return;
} while (false);
do {
do {
do {
$t8 = __ltu64(99999999, $l3);
if ($t8) { break 1; }
do {
$t9 = __ltu64(99, $l3);
if ($t9) { break 1; }
do {
$t10 = __ltu64(9, $l3);
if ($t10) { break 1; }
$t11 = !__ltu64($l2, $l1);
if ($t11) { break 4; }
__storeI328((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l3 & 0xFFFFFFFF)) | 48);
return;
} while (false);
$t12 = !__ltu64($l2, $l1);
if ($t12) { break 3; }
$l5 = ((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t13 = __loadI328U((($l5 + 416832) & 0xFFFFFFFF));
__storeI328((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t13);
$l2 = __add64($l2, 1);
$t14 = !__ltu64($l2, $l1);
if ($t14) { break 3; }
$t15 = __loadI328U((($l5 + 416833) & 0xFFFFFFFF));
__storeI328((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t15);
return;
} while (false);
$t16 = F2038::run($l3);
$l8 = $t16;
do {
$t17 = !__ltu64($l2, $l1);
if ($t17) { break 1; }
$t18 = __ltu64($l4, $l8);
if ($t18) { break 1; }
$t19 = F2039::run(($l3 & 0xFFFFFFFF));
F2040::run($l0, $l1, $l2, __shru64($t19, (__mul64($l8, 56))), $l8);
return;
} while (false);
$t20 = F2036::run($l0, $l1, $l2, $l3, $l8);
return;
} while (false);
$t21 = F2038::run($l3);
$l8 = $t21;
$t22 = !__ltu64($l2, $l1);
if ($t22) { break 2; }
$t23 = __ltu64($l4, $l8);
if ($t23) { break 2; }
F2041::run($l0, $l1, $l2, $l3, $l8);
} while (false);
return;
} while (false);
$t24 = F2036::run($l0, $l1, $l2, $l3, $l8);
}
}
