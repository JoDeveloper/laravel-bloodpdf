<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F144 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI32($l0);
$t1 = __loadI32($l0 + 8);
$l2 = $t1;
$t2 = ($l1 <= (($t0 - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
F59::run($l0, $l2, $l1, 1, 1);
$t3 = __loadI32($l0 + 8);
$l2 = $t3;
} while (false);
$t4 = __loadI32($l0 + 4);
$l3 = $t4;
$l4 = ($l3 + $l2) & 0xFFFFFFFF;
do {
do {
do {
$t5 = ($l1 < 2);
if ($t5) { break 1; }
do {
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
__fill($__bloodpdfWoff2M, $l4, 0, $l1);
} while (false);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$l4 = ($l3 + $l2) & 0xFFFFFFFF;
break 2;
} while (false);
$t7 = ($l1 === 0);
if ($t7) { break 2; }
} while (false);
__storeI328($l4, 0);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
__storeI32($l0 + 8, $l2);
}
}
