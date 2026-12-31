<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F61 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l6;
$l7 = 1;
$l8 = 4;
do {
do {
$l9 = __mul64($l5, $l3);
$t0 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l3 = ($l9 & 0xFFFFFFFF);
$t1 = ($l3 > ((2147483648 - $l4) & 0xFFFFFFFF));
if ($t1) { break 1; }
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l8 = 0;
$l5 = ($l6 + 12) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l6 + 12, $l4);
$l8 = __mul32($l1, $l5);
$l5 = ($l6 + 8) & 0xFFFFFFFF;
} while (false);
__storeI32($l5, $l8);
do {
do {
do {
do {
do {
$t3 = __loadI32($l6 + 12);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
do {
$t5 = __loadI32($l6 + 8);
$l8 = $t5;
$t6 = $l8;
if ($t6) { break 1; }
$t7 = $l3;
if ($t7) { break 3; }
$l8 = $l4;
break 4;
} while (false);
$t8 = F27::run($l2, $l8, $l4, $l3);
$l8 = $t8;
break 3;
} while (false);
$t9 = $l3;
if ($t9) { break 1; }
$l8 = $l4;
break 3;
} while (false);
$t10 = F1::run($l3);
$l8 = $t10;
} while (false);
$t11 = $l8;
if ($t11) { break 1; }
__storeI32($l0 + 4, $l4);
break 2;
} while (false);
__storeI32($l0 + 4, $l8);
$l7 = 0;
} while (false);
$l8 = 8;
break 2;
} while (false);
$l3 = 0;
} while (false);
__storeI32((($l0 + $l8) & 0xFFFFFFFF), $l3);
__storeI32($l0, $l7);
$__bloodpdfWoff2G0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
