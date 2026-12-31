<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2034 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), 20);
if ($t1) { break 1; }
do {
$t2 = !__ltu64(9999999999999999, $l3);
if ($t2) { break 1; }
$l4 = ((__divu64($l3, 10000000000000000)) & 0xFFFFFFFF);
$t3 = F2035::run($l4);
$l5 = $t3;
F2037::run($l0, $l1, $l2, $l3, $l4, $l5);
$s0 = __add64((__sub64($l2, $l5)), 20);
return $s0;
} while (false);
do {
$t4 = __ltu64($l3, 100000000);
if ($t4) { break 1; }
$t5 = F2038::run($l3);
$l5 = $t5;
F2041::run($l0, $l1, $l2, $l3, $l5);
$s0 = __add64($l5, $l2);
return $s0;
} while (false);
do {
$t6 = __ltu64(99, $l3);
if ($t6) { break 1; }
do {
$t7 = __ltu64(9, $l3);
if ($t7) { break 1; }
__storeI328((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l3 & 0xFFFFFFFF)) | 48);
$s0 = __add64($l2, 1);
return $s0;
} while (false);
$t8 = __loadI3216U((((((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 416832) & 0xFFFFFFFF));
__storeI3216((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t8);
$s0 = __add64($l2, 2);
return $s0;
} while (false);
$t9 = F2038::run($l3);
$l5 = $t9;
$t10 = F2039::run(($l3 & 0xFFFFFFFF));
$l3 = __shru64($t10, (__mul64($l5, 56)));
do {
do {
$t11 = (($l4 & 1) === 0);
if ($t11) { break 1; }
__storeI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
break 2;
} while (false);
F2040::run($l0, $l1, $l2, $l3, $l5);
} while (false);
$s0 = __add64($l5, $l2);
return $s0;
} while (false);
F42::run(1671258561);
throw new \RuntimeException('wasm trap: unreachable');
}
}
