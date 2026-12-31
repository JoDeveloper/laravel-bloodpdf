<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F103 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$t0 = __loadI32($l1);
$l2 = $t0;
$t1 = __loadI3216U($l2 + 94);
$l3 = $t1;
$t2 = F100::run();
$l4 = $t2;
__storeI3216($l4 + 94, 0);
__storeI32($l4, 0);
$t3 = __loadI32($l1 + 8);
$l5 = $t3;
$t4 = __loadI3216U($l2 + 94);
$l6 = (($l5 ^ 4294967295) + $t4) & 0xFFFFFFFF;
__storeI3216($l4 + 94, $l6);
do {
do {
$t5 = ($l6 >= 12);
if ($t5) { break 1; }
$l7 = ($l2 + 4) & 0xFFFFFFFF;
$l8 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t6 = __loadI6432U((($l7 + $l8) & 0xFFFFFFFF));
$l9 = $t6;
$l10 = ($l2 + 48) & 0xFFFFFFFF;
$t7 = __loadI6432U((($l10 + $l8) & 0xFFFFFFFF));
$l11 = $t7;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
do {
$l6 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$l12 = (int)(($l6 === 0));
$t8 = $l12;
if ($t8) { break 1; }
__copy($__bloodpdfWoff2M, ($l4 + 4) & 0xFFFFFFFF, ($l7 + $l8) & 0xFFFFFFFF, $l6);
} while (false);
do {
$t9 = $l12;
if ($t9) { break 1; }
__copy($__bloodpdfWoff2M, ($l4 + 48) & 0xFFFFFFFF, ($l10 + $l8) & 0xFFFFFFFF, $l6);
} while (false);
__storeI3216($l2 + 94, $l5);
$t10 = __loadI3216U($l4 + 94);
$l6 = $t10;
$l8 = ($l6 + 1) & 0xFFFFFFFF;
do {
$t11 = ($l6 > 11);
if ($t11) { break 1; }
$t12 = ((($l3 - $l5) & 0xFFFFFFFF) !== $l8);
if ($t12) { break 3; }
$l6 = ($l4 + 96) & 0xFFFFFFFF;
do {
$l3 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t13 = ($l3 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfWoff2M, $l6, ((($l2 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 100) & 0xFFFFFFFF, $l3);
} while (false);
$t14 = __loadI32($l1 + 4);
$l3 = $t14;
$l5 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t15 = __loadI32($l6);
$l1 = $t15;
__storeI3216($l1 + 92, $l5);
__storeI32($l1, $l4);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t16 = ($l8 !== $l5);
if ($t16) { continue 1; }
break;
}
__storeI32($l0 + 4, $l3);
__storeI32($l0, $l2);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l4);
__storeI64($l0 + 16, ($l11 << (32 & 63)) | $l9);
return;
} while (false);
F23::run(0, $l8, 12, 1054008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l6, 11, 1191188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1188924, 40, 1188964);
throw new \RuntimeException('wasm trap: unreachable');
}
}
