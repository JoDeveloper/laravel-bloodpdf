<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F65 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l5;
do {
do {
$t0 = __loadI32($l1);
$l6 = $t0;
$t1 = $l6;
if ($t1) { break 1; }
$l6 = 0;
$l7 = ($l5 + 12) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l5 + 12, $l3);
$l6 = __mul32($l6, $l4);
$t2 = __loadI32($l1 + 4);
$l8 = $t2;
$l7 = ($l5 + 8) & 0xFFFFFFFF;
} while (false);
__storeI32($l7, $l6);
do {
do {
$t3 = __loadI32($l5 + 12);
$l6 = $t3;
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l5 + 8);
$l7 = $t5;
do {
do {
$t6 = $l2;
if ($t6) { break 1; }
$t7 = ($l7 === 0);
if ($t7) { break 2; }
F24::run($l8, $l7, $l6);
break 2;
} while (false);
$l4 = __mul32($l4, $l2);
$t8 = F27::run($l8, $l7, $l6, $l4);
$l3 = $t8;
$t9 = ($l3 === 0);
if ($t9) { break 3; }
} while (false);
__storeI32($l1, $l2);
__storeI32($l1 + 4, $l3);
} while (false);
$l6 = 4294967295;
} while (false);
__storeI32($l0 + 4, $l4);
__storeI32($l0, $l6);
$__bloodpdfWoff2G0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
