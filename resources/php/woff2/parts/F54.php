<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F54 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = __loadI32($l4);
$l5 = $t0;
$l6 = (((($l5 < 255)) ? $l5 : 255) + 1) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI328((($l3 + $l5) & 0xFFFFFFFF), $l5);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t1 = ($l6 !== $l5);
if ($t1) { continue 1; }
break;
}
do {
do {
$t2 = ($l2 > $l1);
if ($t2) { break 1; }
do {
$t3 = $l2;
if ($t3) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l7 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t4 = __loadI328U($l0);
$l5 = $t4;
$t5 = __loadI328U((($l3 + $l5) & 0xFFFFFFFF));
$l1 = $t5;
__storeI328($l0, $l1);
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = ($l5 === 0);
if ($t7) { break 1; }
__copy($__bloodpdfWoff2M, $l7, $l3, $l5);
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = $l6 | $l5;
__storeI328($l3, $l1);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t8 = ($l2 === 0);
if ($t8) { break 3; }
continue 1;
}
} while (false);
F23::run(0, $l2, $l1, 1052224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l4, $l6);
}
}
