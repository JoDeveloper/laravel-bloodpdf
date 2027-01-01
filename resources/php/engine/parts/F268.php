<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F268 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = 0;
do {
$t0 = ($l4 < 10);
if ($t0) { break 1; }
$l6 = $l3;
$l7 = __add64($l4, $l6);
$t1 = __ltu64($l2, $l7);
if ($t1) { break 1; }
$t2 = F259::run($l1, $l2, __add64($l6, 6));
$l4 = $t2;
$t3 = F259::run($l1, $l2, __add64($l6, 8));
$l3 = $t3;
$l8 = __add64(($l4 & 65535), $l6);
$t4 = __ltu64($l7, (__add64($l8, 2)));
if ($t4) { break 1; }
$l6 = __add64(($l3 & 65535), $l6);
$l9 = __add64($l6, 2);
$t5 = __ltu64($l7, $l9);
if ($t5) { break 1; }
$t6 = F259::run($l1, $l2, $l6);
$l2 = $t6 & 65535;
$t7 = __ltu64($l7, (__add64(($l2 << (1 & 63)), $l9)));
if ($t7) { break 1; }
__storeI64($l0 + 32, $l7);
__storeI64($l0 + 24, $l2);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l8);
$l5 = 1;
} while (false);
__storeI328($l0, $l5);
}
}
