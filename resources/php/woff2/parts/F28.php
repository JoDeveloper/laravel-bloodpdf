<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F28 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
do {
do {
do {
$t0 = __loadI32($l0 + 4);
$l3 = $t0;
$t1 = $l3 & 1;
if ($t1) { break 1; }
$t2 = (($l3 & 2) === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l0);
$l3 = $t3;
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
do {
$l0 = ($l0 - $l3) & 0xFFFFFFFF;
$t4 = __loadI32(0 + 1197348);
$t5 = ($l0 !== $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l2 + 4);
$t7 = (($t6 & 3) !== 3);
if ($t7) { break 2; }
__storeI32(0 + 1197340, $l1);
$t8 = __loadI32($l2 + 4);
__storeI32($l2 + 4, $t8 & 4294967294);
__storeI32($l0 + 4, $l1 | 1);
__storeI32($l2, $l1);
return;
} while (false);
F29::run($l0, $l3);
} while (false);
do {
do {
do {
$t9 = __loadI32($l2 + 4);
$l3 = $t9;
$t10 = $l3 & 2;
if ($t10) { break 1; }
$t11 = __loadI32(0 + 1197352);
$t12 = ($l2 === $t11);
if ($t12) { break 3; }
$t13 = __loadI32(0 + 1197348);
$t14 = ($l2 === $t13);
if ($t14) { break 5; }
$l3 = $l3 & 4294967288;
F29::run($l2, $l3);
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
__storeI32($l0 + 4, $l1 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l1);
$t15 = __loadI32(0 + 1197348);
$t16 = ($l0 !== $t15);
if ($t16) { break 2; }
__storeI32(0 + 1197340, $l1);
return;
} while (false);
__storeI32($l2 + 4, $l3 & 4294967294);
__storeI32($l0 + 4, $l1 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l1);
} while (false);
do {
$t17 = ($l1 < 256);
if ($t17) { break 1; }
F96::run($l0, $l1);
return;
} while (false);
do {
do {
$t18 = __loadI32(0 + 1197332);
$l2 = $t18;
$l3 = (1 << (($l1 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t19 = $l2 & $l3;
if ($t19) { break 1; }
__storeI32(0 + 1197332, $l2 | $l3);
$l1 = (($l1 & 248) + 1197068) & 0xFFFFFFFF;
$l2 = $l1;
break 2;
} while (false);
$l1 = $l1 & 248;
$l2 = ($l1 + 1197068) & 0xFFFFFFFF;
$t20 = __loadI32((($l1 + 1197076) & 0xFFFFFFFF));
$l1 = $t20;
} while (false);
__storeI32($l2 + 8, $l0);
__storeI32($l1 + 12, $l0);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l1);
return;
} while (false);
__storeI32(0 + 1197352, $l0);
$t21 = __loadI32(0 + 1197344);
$l1 = ($t21 + $l1) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l1);
__storeI32($l0 + 4, $l1 | 1);
$t22 = __loadI32(0 + 1197348);
$t23 = ($l0 !== $t22);
if ($t23) { break 1; }
__storeI32(0 + 1197340, 0);
__storeI32(0 + 1197348, 0);
} while (false);
return;
} while (false);
__storeI32(0 + 1197348, $l0);
$t24 = __loadI32(0 + 1197340);
$l1 = ($t24 + $l1) & 0xFFFFFFFF;
__storeI32(0 + 1197340, $l1);
__storeI32($l0 + 4, $l1 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l1);
}
}
