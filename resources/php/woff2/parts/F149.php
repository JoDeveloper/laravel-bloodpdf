<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F149 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = __loadI32($l2 + 8);
$l3 = $t0;
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
$t1 = ($l4 > $l3);
if ($t1) { break 1; }
__storeI32($l2 + 8, $l4);
break 2;
} while (false);
F144::run($l2, $l1);
$t2 = __loadI32($l2 + 8);
$l4 = $t2;
} while (false);
do {
$t3 = ($l4 < $l3);
if ($t3) { break 1; }
do {
$l5 = ($l4 - $l3) & 0xFFFFFFFF;
$t4 = __loadI32($l0 + 4);
$l6 = $t4;
$t5 = ((($l5 + 4294967295) & 0xFFFFFFFF) >= $l6);
if ($t5) { break 1; }
$t6 = __loadI32($l2 + 4);
$l7 = ($t6 + $l3) & 0xFFFFFFFF;
$t7 = __loadI32($l0);
$l1 = $t7;
$l2 = $l5;
$l4 = $l6;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l3 = (($l4 < $l2)) ? $l4 : $l2;
$t8 = ($l3 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfWoff2M, $l7, $l1, $l3);
} while (false);
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$l4 = ($l4 - $l3) & 0xFFFFFFFF;
$l7 = ($l7 + $l3) & 0xFFFFFFFF;
$l2 = ($l2 - $l3) & 0xFFFFFFFF;
$t9 = $l2;
if ($t9) { continue 1; }
break;
}
__storeI32($l0 + 4, $l4);
__storeI32($l0, $l1);
} while (false);
$s0 = (int)(($l6 < $l5));
return $s0;
} while (false);
F23::run($l3, $l4, $l4, 1192476);
throw new \RuntimeException('wasm trap: unreachable');
}
}
