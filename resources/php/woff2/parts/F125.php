<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F125 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
$l2 = 0;
do {
$t0 = F122::run($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI32($l0 + 748);
$t3 = $t2;
if ($t3) { break 1; }
F124::run(($l1 + 20) & 0xFFFFFFFF, 1896);
F123::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t4 = __loadI32($l1 + 8);
$l3 = $t4;
$t5 = __loadI32($l1 + 12);
$l4 = $t5;
__storeI32($l0 + 748, $l4);
__storeI32($l0 + 744, $l3);
$t6 = ($l4 === 0);
if ($t6) { break 2; }
} while (false);
do {
$t7 = __loadI32($l0 + 756);
$t8 = $t7;
if ($t8) { break 1; }
F124::run(($l1 + 20) & 0xFFFFFFFF, 1188);
F123::run($l1, ($l1 + 20) & 0xFFFFFFFF);
$t9 = __loadI32($l1);
$l3 = $t9;
$t10 = __loadI32($l1 + 4);
$l4 = $t10;
__storeI32($l0 + 756, $l4);
__storeI32($l0 + 752, $l3);
$t11 = ($l4 === 0);
if ($t11) { break 2; }
} while (false);
$l2 = 1;
} while (false);
$__bloodpdfWoff2G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
