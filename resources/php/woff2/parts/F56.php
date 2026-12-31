<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F56 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$t0 = __loadI32($l2);
$l6 = $t0;
$l7 = 0;
do {
do {
$t1 = __loadI32($l2 + 4);
$l8 = $t1;
$t2 = ($l8 < 8);
if ($t2) { break 1; }
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l9 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t4 = ($l1 === $l10);
if ($t4) { break 2; }
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
__storeI32($l2 + 4, $l8);
$l11 = $l6 >> (8 & 31);
__storeI32($l2, $l11);
__storeI328((($l0 + $l10) & 0xFFFFFFFF), $l6);
$l7 = ($l10 + 1) & 0xFFFFFFFF;
$t5 = ($l8 < 8);
if ($t5) { break 3; }
$l12 = (int)(($l9 !== $l10));
$l10 = $l7;
$l6 = $l11;
$t6 = $l12;
if ($t6) { continue 1; }
break 3;
}
} while (false);
F37::run($l1, $l1, 1051040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 - $l7) & 0xFFFFFFFF;
break 2;
} while (false);
$l11 = $l6;
} while (false);
do {
do {
$l10 = ($l3 + $l7) & 0xFFFFFFFF;
$t7 = ($l10 < $l3);
if ($t7) { break 1; }
$t8 = ($l10 > $l1);
if ($t8) { break 1; }
$t9 = __loadI32($l2 + 8);
$l6 = $t9;
$l10 = ($l6 + $l3) & 0xFFFFFFFF;
$t10 = ($l10 < $l6);
if ($t10) { break 2; }
$t11 = ($l10 > $l5);
if ($t11) { break 2; }
do {
$t12 = ($l3 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfWoff2M, ($l0 + $l7) & 0xFFFFFFFF, ($l4 + $l6) & 0xFFFFFFFF, $l3);
} while (false);
__storeI32($l2 + 8, $l10);
$t13 = __loadI32($l2 + 12);
__storeI32($l2 + 12, ($t13 - $l3) & 0xFFFFFFFF);
do {
$t14 = ($l8 > 31);
if ($t14) { break 1; }
__storeI32($l2, $l11 & (((4294967295 << ($l8 & 31)) & 0xFFFFFFFF) ^ 4294967295));
} while (false);
return;
} while (false);
F23::run($l7, $l10, $l1, 1051008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l6, $l10, $l5, 1051024);
throw new \RuntimeException('wasm trap: unreachable');
}
}
