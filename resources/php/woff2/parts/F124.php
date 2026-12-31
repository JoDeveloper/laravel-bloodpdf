<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F124 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
$l3 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l4 = 0;
do {
do {
$t0 = ($l1 > 1073741823);
if ($t0) { break 1; }
$t1 = ($l3 > 2147483644);
if ($t1) { break 1; }
do {
$t2 = $l3;
if ($t2) { break 1; }
$l4 = 4;
$l5 = 0;
break 3;
} while (false);
$l5 = $l1;
$t3 = F1::run($l3);
$l4 = $t3;
$t4 = $l4;
if ($t4) { break 2; }
$l4 = 4;
} while (false);
F7::run($l4, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l4);
__storeI32($l2 + 4, $l5);
do {
do {
do {
$t5 = ($l1 < 2);
if ($t5) { break 1; }
$l3 = ($l1 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l4, 0);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t6 = $l3;
if ($t6) { continue 1; }
break;
}
$l3 = $l1;
break 2;
} while (false);
$l3 = 1;
$t7 = $l1;
if ($t7) { break 1; }
$l3 = 0;
break 2;
} while (false);
__storeI32($l4, 0);
} while (false);
$t8 = __loadI64($l2 + 4);
__storeI64($l0, $t8);
__storeI32($l0 + 8, $l3);
$__bloodpdfWoff2G0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
