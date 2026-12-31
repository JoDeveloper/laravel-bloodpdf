<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2090 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l6 + 16);
$t1 = __ltu64($l3, $t0);
if ($t1) { break 1; }
__storeI328($l6 + 24, 1);
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
$s0 = 0;
return $s0;
} while (false);
do {
$t2 = F2051::run($l0, $l1, __add64($l2, 1));
$l2 = $t2;
$t3 = !__ltu64($l2, $l1);
if ($t3) { break 1; }
$t4 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = ($t4 !== 125);
if ($t5) { break 1; }
$s0 = __add64($l2, 1);
return $s0;
} while (false);
$t6 = F2144::run($l0, $l1, $l2, __add64($l3, 1), $l4, $l5, $l6);
return $t6;
}
}
