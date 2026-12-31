<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F96 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 31;
do {
$t0 = ($l1 >= 16777216);
if ($t0) { break 1; }
$l2 = __clz32(($l1 >> (8 & 31)));
$l2 = ((($l1 >> (((38 - $l2) & 0xFFFFFFFF) & 31)) & 1) | (($l2 << (1 & 31)) & 0xFFFFFFFF)) ^ 62;
} while (false);
__storeI64($l0 + 16, 0);
__storeI32($l0 + 28, $l2);
$l3 = ((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF;
do {
$t1 = __loadI32(0 + 1197336);
$l4 = (1 << ($l2 & 31)) & 0xFFFFFFFF;
$t2 = $t1 & $l4;
if ($t2) { break 1; }
__storeI32($l3, $l0);
__storeI32($l0 + 24, $l3);
__storeI32($l0 + 12, $l0);
__storeI32($l0 + 8, $l0);
$t3 = __loadI32(0 + 1197336);
__storeI32(0 + 1197336, $t3 | $l4);
return;
} while (false);
do {
do {
do {
$t4 = __loadI32($l3);
$l4 = $t4;
$t5 = __loadI32($l4 + 4);
$t6 = (($t5 & 4294967288) !== $l1);
if ($t6) { break 1; }
$l2 = $l4;
break 2;
} while (false);
$l3 = ($l1 << (((($l2 === 31)) ? 0 : ((25 - ($l2 >> (1 & 31))) & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l5 = ($l4 + (($l3 >> (29 & 31)) & 4)) & 0xFFFFFFFF;
$t7 = __loadI32($l5 + 16);
$l2 = $t7;
$t8 = ($l2 === 0);
if ($t8) { break 3; }
$l3 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$l4 = $l2;
$t9 = __loadI32($l2 + 4);
$t10 = (($t9 & 4294967288) !== $l1);
if ($t10) { continue 1; }
break;
}
} while (false);
$t11 = __loadI32($l2 + 8);
$l3 = $t11;
__storeI32($l3 + 12, $l0);
__storeI32($l2 + 8, $l0);
__storeI32($l0 + 24, 0);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l3);
return;
} while (false);
__storeI32((($l5 + 16) & 0xFFFFFFFF), $l0);
__storeI32($l0 + 24, $l4);
__storeI32($l0 + 12, $l0);
__storeI32($l0 + 8, $l0);
}
}
