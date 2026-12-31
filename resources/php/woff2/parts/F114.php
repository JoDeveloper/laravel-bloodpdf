<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F114 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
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
do {
do {
do {
do {
$t0 = __loadI32($l0 + 184);
$l3 = $t0;
$t1 = ($l1 >= $l3);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI32($l0 + 188);
$l4 = $t2;
$t3 = ($l4 !== 255);
if ($t3) { break 1; }
$l5 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = 7;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t4 = $l5 >> ($l4 & 31);
if ($t4) { continue 1; }
break;
}
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
__storeI32($l0 + 188, $l4);
$l6 = ($l0 + 452) & 0xFFFFFFFF;
$l7 = ($l0 + 192) & 0xFFFFFFFF;
$l8 = (1 << ($l4 & 31)) & 0xFFFFFFFF;
$l9 = $l4 & 31;
$l10 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t5 = ($l10 > $l5);
if ($t5) { break 3; }
$l11 = ($l6 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t6 = ((($l4 + 2) & 0xFFFFFFFF) > 15);
if ($t6) { break 6; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t7 = __loadI32($l11);
$l12 = $t7;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t8 = ($l12 < $l10);
if ($t8) { continue 1; }
break;
}
do {
$l11 = $l10 >> ($l9 & 31);
$t9 = ($l11 > 255);
if ($t9) { break 1; }
__storeI328((($l7 + $l11) & 0xFFFFFFFF), $l4);
$l11 = ($l10 + $l8) & 0xFFFFFFFF;
$l12 = (int)(($l11 < $l10));
$l10 = $l11;
$t10 = ($l12 === 0);
if ($t10) { continue 2; }
break 4;
} while (false);
break;
}
F37::run($l11, 256, 1188684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l4 & 31;
} while (false);
$l4 = $l1 >> ($l9 & 31);
$t11 = ($l4 > 255);
if ($t11) { break 3; }
$t12 = __loadI328U((($l0 + $l4) & 0xFFFFFFFF) + 192);
$l11 = $t12;
$l5 = (($l11 > 15)) ? $l11 : 15;
$l9 = ($l0 + 448) & 0xFFFFFFFF;
$l4 = ((((($l11 << (2 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 452) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l12 = $l11;
$t13 = ($l5 === $l12);
if ($t13) { break 5; }
$l11 = ($l12 + 1) & 0xFFFFFFFF;
$t14 = __loadI32($l4);
$l10 = $t14;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t15 = ($l1 >= $l10);
if ($t15) { continue 1; }
break;
}
__storeI32($l0 + 512, $l12);
$t16 = __loadI32((($l9 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t16;
__storeI32($l0 + 524, 0);
__storeI32($l0 + 520, $l2);
__storeI32($l0 + 516, ($l1 - $l4) & 0xFFFFFFFF);
} while (false);
$s0 = (int)(($l1 < $l3));
return $s0;
} while (false);
F37::run(16, 16, 1188668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l4, 256, 1188620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(($l5 + 1) & 0xFFFFFFFF, 16, 1188636);
throw new \RuntimeException('wasm trap: unreachable');
}
}
