<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F29 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI32($l0 + 12);
$l2 = $t0;
do {
do {
do {
do {
$t1 = ($l1 < 256);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 24);
$l3 = $t2;
do {
do {
do {
$t3 = ($l2 !== $l0);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 20);
$l2 = $t4;
$t5 = __loadI32((($l0 + (($l2) ? 20 : 16)) & 0xFFFFFFFF));
$l1 = $t5;
$t6 = $l1;
if ($t6) { break 2; }
$l2 = 0;
break 3;
} while (false);
$t7 = __loadI32($l0 + 8);
$l1 = $t7;
__storeI32($l1 + 12, $l2);
__storeI32($l2 + 8, $l1);
break 2;
} while (false);
$l4 = ($l2) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l5 = $l4;
$l2 = $l1;
$t8 = __loadI32($l2 + 20);
$l1 = $t8;
$l4 = ($l1) ? (($l2 + 20) & 0xFFFFFFFF) : (($l2 + 16) & 0xFFFFFFFF);
$t9 = __loadI32((($l2 + (($l1) ? 20 : 16)) & 0xFFFFFFFF));
$l1 = $t9;
$t10 = $l1;
if ($t10) { continue 1; }
break;
}
__storeI32($l5, 0);
} while (false);
$t11 = ($l3 === 0);
if ($t11) { break 3; }
do {
do {
$t12 = __loadI32($l0 + 28);
$l1 = ((($t12 << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF;
$t13 = __loadI32($l1);
$t14 = ($l0 === $t13);
if ($t14) { break 1; }
$t15 = __loadI32($l3 + 16);
$t16 = ($t15 === $l0);
if ($t16) { break 2; }
__storeI32($l3 + 20, $l2);
$t17 = $l2;
if ($t17) { break 4; }
break 5;
} while (false);
__storeI32($l1, $l2);
$t18 = ($l2 === 0);
if ($t18) { break 5; }
break 3;
} while (false);
__storeI32($l3 + 16, $l2);
$t19 = $l2;
if ($t19) { break 2; }
break 3;
} while (false);
do {
$t20 = __loadI32($l0 + 8);
$l4 = $t20;
$t21 = ($l2 === $l4);
if ($t21) { break 1; }
__storeI32($l4 + 12, $l2);
__storeI32($l2 + 8, $l4);
return;
} while (false);
$t22 = __loadI32(0 + 1197332);
__storeI32(0 + 1197332, $t22 & (__rotl32(4294967294, ($l1 >> (3 & 31)))));
return;
} while (false);
__storeI32($l2 + 24, $l3);
do {
$t23 = __loadI32($l0 + 16);
$l1 = $t23;
$t24 = ($l1 === 0);
if ($t24) { break 1; }
__storeI32($l2 + 16, $l1);
__storeI32($l1 + 24, $l2);
} while (false);
$t25 = __loadI32($l0 + 20);
$l1 = $t25;
$t26 = ($l1 === 0);
if ($t26) { break 1; }
__storeI32($l2 + 20, $l1);
__storeI32($l1 + 24, $l2);
return;
} while (false);
return;
} while (false);
$t27 = __loadI32(0 + 1197336);
$t28 = __loadI32($l0 + 28);
__storeI32(0 + 1197336, $t27 & (__rotl32(4294967294, $t28)));
}
}
