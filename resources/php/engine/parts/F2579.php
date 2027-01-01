<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2579 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
$t0 = F2780::run($l1, 0, (__ltu64($l2, 8)) ? $l2 : 8);
$l4 = $t0;
do {
do {
$t1 = !__ltu64($l2, 9);
if ($t1) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t2 = F2780::run($l1, 8, __add64(((__ltu64($l2, 16)) ? $l2 : 16), -8));
$l5 = $t2;
$t3 = __ltu64($l2, 17);
if ($t3) { break 1; }
$t4 = F2780::run($l1, 16, __add64($l2, -16));
$l3 = $t4;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l4);
__storeI64($l0 + 16, (($l2 << (56 & 63)) | $l3) | (PHP_INT_MIN));
}
}
