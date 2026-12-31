<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F60 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l6;
do {
do {
do {
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t1 = __loadI32($l1);
$l3 = $t1;
$t2 = __loadI32($l1 + 4);
$l7 = (($l5 === 1)) ? 8 : 4;
$t3 = $l3;
$l3 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$l3 = (($l3 > $l2)) ? $l3 : $l2;
$l3 = (($l7 > $l3)) ? $l7 : $l3;
F61::run(($l6 + 4) & 0xFFFFFFFF, $t3, $t2, $l3, $l4, $l5);
do {
$t4 = __loadI32($l6 + 4);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI32($l6 + 12);
$l2 = $t6;
$t7 = __loadI32($l6 + 8);
$l3 = $t7;
break 3;
} while (false);
$t8 = __loadI32($l6 + 8);
$l2 = $t8;
__storeI32($l1, $l3);
__storeI32($l1 + 4, $l2);
$l3 = 4294967295;
} while (false);
} while (false);
__storeI32($l0 + 4, $l2);
__storeI32($l0, $l3);
$__bloodpdfWoff2G0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
