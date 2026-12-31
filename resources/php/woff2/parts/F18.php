<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F18 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
do {
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
$l4 = 0;
__storeI32($l3 + 12, 0);
__storeI64($l3 + 4, 17179869184);
break 2;
} while (false);
$l4 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t1 = F1::run($l4);
$l5 = $t1;
$t2 = ($l5 === 0);
if ($t2) { break 2; }
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l5);
__storeI32($l3 + 4, $l2);
$l4 = 1;
do {
$t3 = ($l2 < 2);
if ($t3) { break 1; }
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l1 + 4) & 0xFFFFFFFF;
$t4 = __loadI32($l1);
$l8 = $t4;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l4 = 0;
do {
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l7 + 8);
__storeI32($l3 + 24, $t6);
$t7 = __loadI64($l7);
__storeI64($l3 + 16, $t7);
$l4 = 1;
} while (false);
__storeI32($l5, $l4);
$t8 = __loadI64($l3 + 16);
__storeI64((($l5 + 4) & 0xFFFFFFFF), $t8);
$t9 = __loadI32($l3 + 24);
__storeI32((($l5 + 12) & 0xFFFFFFFF), $t9);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t10 = $l6;
if ($t10) { continue 1; }
break;
}
$l4 = $l2;
} while (false);
$t11 = __loadI64($l1 + 8);
__storeI64($l5 + 8, $t11);
$t12 = __loadI64($l1);
__storeI64($l5, $t12);
} while (false);
$t13 = __loadI64($l3 + 4);
__storeI64($l0, $t13);
__storeI32($l0 + 8, $l4);
$__bloodpdfWoff2G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F7::run(4, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
