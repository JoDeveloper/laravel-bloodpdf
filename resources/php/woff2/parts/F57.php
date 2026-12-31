<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F57 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
$l5 = __mul64($l4, $l1);
$t0 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l5 & 0xFFFFFFFF);
$t1 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l4;
if ($t2) { break 2; }
__storeI32($l0 + 8, $l3);
$l1 = 0;
__storeI32($l0 + 4, 0);
break 4;
} while (false);
__storeI32($l0 + 4, 0);
break 2;
} while (false);
$t3 = F1::run($l4);
$l6 = $t3;
do {
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
$t5 = $l6;
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = ($l6 === 0);
if ($t6) { break 2; }
$t7 = __loadI328U((($l6 + 4294967292) & 0xFFFFFFFF));
$t8 = (($t7 & 3) === 0);
if ($t8) { break 1; }
$t9 = ($l4 === 0);
if ($t9) { break 1; }
__fill($__bloodpdfWoff2M, $l6, 0, $l4);
} while (false);
__storeI32($l0 + 8, $l6);
__storeI32($l0 + 4, $l1);
$l1 = 0;
break 3;
} while (false);
__storeI32($l0 + 8, $l4);
__storeI32($l0 + 4, $l3);
} while (false);
$l1 = 1;
} while (false);
__storeI32($l0, $l1);
}
}
