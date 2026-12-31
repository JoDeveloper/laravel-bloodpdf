<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F115 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l6;
$t0 = __loadI32($l0 + 516);
$l7 = $t0;
$t1 = __loadI32($l0 + 512);
$l8 = $t1;
$t2 = __loadI32($l0 + 180);
$l9 = $t2;
$t3 = __loadI32($l0 + 524);
$l10 = $t3;
$t4 = __loadI32($l0 + 520);
$l11 = $t4;
$l12 = $l4;
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l13 = (int)(($l11 === $l10));
$t5 = $l13;
if ($t5) { break 1; }
$t6 = ($l8 < $l9);
if ($t6) { break 2; }
} while (false);
$t7 = ($l3 <= $l12);
if ($t7) { break 3; }
$t8 = $l13;
if ($t8) { break 3; }
F40::run(($l6 + 4) & 0xFFFFFFFF, $l1, $l2, $l3, ($l3 + 4294967295) & 0xFFFFFFFF, $l12, ($l11 - $l10) & 0xFFFFFFFF, $l5);
$t9 = __loadI32($l6 + 4);
$l12 = $t9;
$t10 = __loadI32($l6 + 8);
__storeI32($l0 + 524, ($l11 - $t10) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t11 = ($l8 > 14);
if ($t11) { break 1; }
$l13 = ($l0 + (__mul32($l8, 12))) & 0xFFFFFFFF;
$t12 = __loadI32($l13);
$t13 = ($t12 !== 2);
if ($t13) { break 2; }
$l14 = 1;
$l15 = 0;
break 3;
} while (false);
F37::run($l8, 15, 1188412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = __loadI32($l13 + 8);
$l15 = $t14;
$t15 = __loadI32($l13 + 4);
$l14 = $t15;
} while (false);
$l13 = ($l11 - $l10) & 0xFFFFFFFF;
$l16 = ($l15 - $l7) & 0xFFFFFFFF;
$l13 = (($l13 < $l16)) ? $l13 : $l16;
$l17 = ($l3 - $l12) & 0xFFFFFFFF;
$l13 = (($l13 < $l17)) ? $l13 : $l17;
$l17 = ($l13 + $l12) & 0xFFFFFFFF;
$t16 = ($l17 < $l13);
if ($t16) { break 3; }
$t17 = ($l17 > $l2);
if ($t17) { break 3; }
$l18 = ($l13 + $l7) & 0xFFFFFFFF;
$t18 = ($l18 < $l13);
if ($t18) { break 4; }
$t19 = ($l18 > $l15);
if ($t19) { break 4; }
do {
$t20 = ($l13 === 0);
if ($t20) { break 1; }
__copy($__bloodpdfWoff2M, ($l1 + $l12) & 0xFFFFFFFF, ($l14 + $l7) & 0xFFFFFFFF, $l13);
} while (false);
$l10 = ($l13 + $l10) & 0xFFFFFFFF;
__storeI32($l0 + 524, $l10);
__storeI32($l0 + 516, $l18);
do {
do {
$t21 = ($l13 === $l16);
if ($t21) { break 1; }
$l7 = $l18;
break 2;
} while (false);
$l7 = 0;
__storeI32($l0 + 516, 0);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 512, $l8);
} while (false);
$l12 = $l17;
$t22 = ($l17 !== $l3);
if ($t22) { continue 1; }
break;
}
$l12 = $l3;
} while (false);
$__bloodpdfWoff2G0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = ($l12 - $l4) & 0xFFFFFFFF;
return $s0;
} while (false);
F23::run($l12, $l17, $l2, 1188428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l7, $l18, $l15, 1188444);
throw new \RuntimeException('wasm trap: unreachable');
}
}
