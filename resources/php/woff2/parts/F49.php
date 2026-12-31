<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F49 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
__storeI32($l2, 0);
$s0 = 1;
return $s0;
} while (false);
do {
do {
do {
$t1 = ($l1 > 24);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$l5 = $t2;
do {
$t3 = __loadI32($l0 + 4);
$l6 = $t3;
$t4 = ($l6 < $l1);
if ($t4) { break 1; }
$l7 = $l6;
break 4;
} while (false);
$t5 = __loadI32($l0 + 12);
$l8 = ($t5 + 4294967295) & 0xFFFFFFFF;
$t6 = __loadI32($l0 + 8);
$l9 = $t6;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l7 = 0;
$t7 = ($l8 === 4294967295);
if ($t7) { break 3; }
$t8 = ($l9 >= $l4);
if ($t8) { break 3; }
__storeI32($l0 + 12, $l8);
$l7 = ($l6 + 8) & 0xFFFFFFFF;
__storeI32($l0 + 4, $l7);
$l10 = ($l9 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l10);
$t9 = __loadI328U((($l3 + $l9) & 0xFFFFFFFF));
$l5 = (($t9 << ($l6 & 31)) & 0xFFFFFFFF) | $l5;
__storeI32($l0, $l5);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = $l10;
$l6 = $l7;
$t10 = ($l7 >= $l1);
if ($t10) { break 4; }
continue 1;
}
} while (false);
$t11 = F50::run($l0, $l1, $l2, $l3, $l4);
$l7 = $t11;
} while (false);
$s0 = $l7;
return $s0;
} while (false);
__storeI32($l0 + 4, ($l7 - $l1) & 0xFFFFFFFF);
__storeI32($l0, $l5 >> ($l1 & 31));
__storeI32($l2, $l5 & (((4294967295 << ($l1 & 31)) & 0xFFFFFFFF) ^ 4294967295));
return 1;
}
}
