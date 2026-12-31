<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2181 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
$t0 = !__ltu64($l5, 10000);
if ($t0) { break 1; }
$l6 = $l6 | 9218868437227405312;
break 2;
} while (false);
$t1 = !__ltu64(-54, $l5);
if ($t1) { break 1; }
$l8 = __add64((__sub64((__shru64($l3, 63)), $l5)), 9);
$l5 = __shru64($l3, $l8);
$l8 = (-1 << ($l8 & 63)) ^ -1;
$l3 = $l3 & $l8;
do {
do {
$t2 = __ltu64(1, $l4);
if ($t2) { break 1; }
$t3 = ($l3 !== 0);
if ($t3) { break 1; }
$t4 = (($l5 & 3) === 1);
if ($t4) { break 2; }
} while (false);
do {
$t5 = __ltu64($l4, -2);
if ($t5) { break 1; }
$t6 = ($l3 === $l8);
if ($t6) { break 2; }
} while (false);
$l6 = (__shru64((__add64($l5, 1)), 1)) | $l6;
break 2;
} while (false);
F2182::run($l7, $l1, $l2);
$t7 = __loadI64($l7 + 8);
$l6 = $t7;
$t8 = __loadI64($l7);
$l5 = $t8;
break 2;
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
