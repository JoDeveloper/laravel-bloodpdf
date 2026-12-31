<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F11 {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
do {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l4 = ($l0 + (($l1 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = __loadI32($l2 + 4);
$l5 = $t1;
$t2 = __loadI32($l2 + 8);
$l6 = $t2;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t3 = __loadI32($l0 + 8);
$l7 = $t3;
$t4 = ($l7 < 2);
if ($t4) { break 1; }
$l1 = 0;
do {
do {
$t5 = ($l7 > 536870911);
if ($t5) { break 1; }
$l2 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$t6 = ($l2 > 2147483644);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 4);
$l8 = $t7;
$t8 = F1::run($l2);
$l9 = $t8;
$t9 = $l9;
if ($t9) { break 2; }
$l1 = 4;
$l9 = $l2;
} while (false);
F7::run($l1, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l9);
__storeI32($l3 + 4, $l7);
$l11 = 0;
$l1 = $l8;
$l2 = $l9;
$l12 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l13 = $l10;
$t10 = __loadI3216U($l1);
$l10 = $t10;
$t11 = ($l6 <= $l10);
if ($t11) { break 2; }
$t12 = __loadI6432U((($l5 + (__mul32($l10, 24))) & 0xFFFFFFFF));
__storeI64($l2, __rotl64((__add64($l11, ($t12 << (32 & 63)))), 32));
$l10 = ($l13 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t13 = ($l7 !== $l12);
if ($t13) { continue 1; }
break;
}
$t14 = __loadI32($l3 + 4);
$l14 = $t14;
$t15 = ($l12 <= 1);
if ($t15) { break 2; }
do {
$t16 = ($l12 < 21);
if ($t16) { break 1; }
F137::run($l9, $l12);
break 3;
} while (false);
$l1 = ($l9 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
F142::run($l9, $l1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967288) & 0xFFFFFFFF;
$t17 = $l13;
if ($t17) { continue 1; }
break 3;
}
} while (false);
F37::run($l10, $l6, 1189028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t18 = ($l2 === $l12);
if ($t18) { break 5; }
$l10 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = $l2;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t19 = __loadI32((($l9 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4);
$l1 = $t19;
$t20 = ($l1 < $l2);
if ($t20) { continue 1; }
break;
}
__storeI32((($l9 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4, $l1);
$t21 = ($l1 >= $l7);
if ($t21) { break 6; }
$l2 = ($l8 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t22 = __loadI3216U($l2);
$l13 = $t22;
$l1 = ($l8 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = __loadI3216U($l1);
__storeI3216($l2, $t23);
__storeI3216($l1, $l13);
$l2 = $l10;
$t24 = ($l10 !== $l7);
if ($t24) { continue 1; }
break;
}
F9::run($l14, $l9, 4, 8);
} while (false);
$l0 = ($l0 + 32) & 0xFFFFFFFF;
$t25 = ($l0 !== $l4);
if ($t25) { continue 1; }
break;
}
} while (false);
$__bloodpdfWoff2G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
F37::run($l12, $l12, 1053904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l1, $l7, 1053904);
throw new \RuntimeException('wasm trap: unreachable');
}
}
