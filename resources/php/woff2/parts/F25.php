<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F25 {
public static function run($l0) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t0 = __loadI32((($l0 + 4294967292) & 0xFFFFFFFF));
$l2 = $t0;
$l0 = $l2 & 4294967288;
$l3 = ($l1 + $l0) & 0xFFFFFFFF;
do {
do {
$t1 = $l2 & 1;
if ($t1) { break 1; }
$t2 = (($l2 & 2) === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l1);
$l2 = $t3;
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
do {
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$t4 = __loadI32(0 + 1197348);
$t5 = ($l1 !== $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l3 + 4);
$t7 = (($t6 & 3) !== 3);
if ($t7) { break 2; }
__storeI32(0 + 1197340, $l0);
$t8 = __loadI32($l3 + 4);
__storeI32($l3 + 4, $t8 & 4294967294);
__storeI32($l1 + 4, $l0 | 1);
__storeI32($l3, $l0);
return;
} while (false);
F29::run($l1, $l2);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = __loadI32($l3 + 4);
$l2 = $t9;
$t10 = $l2 & 2;
if ($t10) { break 1; }
$t11 = __loadI32(0 + 1197352);
$t12 = ($l3 === $t11);
if ($t12) { break 3; }
$t13 = __loadI32(0 + 1197348);
$t14 = ($l3 === $t13);
if ($t14) { break 6; }
$l2 = $l2 & 4294967288;
F29::run($l3, $l2);
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l0 | 1);
__storeI32((($l1 + $l0) & 0xFFFFFFFF), $l0);
$t15 = __loadI32(0 + 1197348);
$t16 = ($l1 !== $t15);
if ($t16) { break 2; }
__storeI32(0 + 1197340, $l0);
return;
} while (false);
__storeI32($l3 + 4, $l2 & 4294967294);
__storeI32($l1 + 4, $l0 | 1);
__storeI32((($l1 + $l0) & 0xFFFFFFFF), $l0);
} while (false);
$t17 = ($l0 < 256);
if ($t17) { break 2; }
F96::run($l1, $l0);
$l1 = 0;
$t18 = __loadI32(0 + 1197372);
$l0 = ($t18 + 4294967295) & 0xFFFFFFFF;
__storeI32(0 + 1197372, $l0);
$t19 = ($l0 === 0);
if ($t19) { break 3; }
break 7;
} while (false);
__storeI32(0 + 1197352, $l1);
$t20 = __loadI32(0 + 1197344);
$l0 = ($t20 + $l0) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l0);
__storeI32($l1 + 4, $l0 | 1);
do {
$t21 = __loadI32(0 + 1197348);
$t22 = ($l1 !== $t21);
if ($t22) { break 1; }
__storeI32(0 + 1197340, 0);
__storeI32(0 + 1197348, 0);
} while (false);
$t23 = __loadI32(0 + 1197364);
$l4 = $t23;
$t24 = ($l0 <= $l4);
if ($t24) { break 6; }
$t25 = __loadI32(0 + 1197376);
$l1 = $t25;
$t26 = ((((4294967248 - $l1) & 0xFFFFFFFF) & 4294967287) === 3);
if ($t26) { break 6; }
$t27 = __loadI32(0 + 1197352);
$l0 = $t27;
$t28 = ($l0 === 0);
if ($t28) { break 6; }
$l2 = 0;
$t29 = __loadI32(0 + 1197344);
$l5 = $t29;
$t30 = ($l5 < 41);
if ($t30) { break 5; }
$t31 = ($l1 === 0);
if ($t31) { break 4; }
$l1 = 1197052;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t32 = __loadI32($l1);
$l3 = $t32;
$t33 = ($l3 > $l0);
if ($t33) { break 1; }
$t34 = __loadI32($l1 + 4);
$t35 = ($l0 < (($l3 + $t34) & 0xFFFFFFFF));
if ($t35) { break 7; }
} while (false);
$t36 = __loadI32($l1 + 8);
$l1 = $t36;
continue 1;
}
} while (false);
do {
do {
$t37 = __loadI32(0 + 1197332);
$l3 = $t37;
$l2 = (1 << (($l0 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t38 = $l3 & $l2;
if ($t38) { break 1; }
__storeI32(0 + 1197332, $l3 | $l2);
$l0 = (($l0 & 248) + 1197068) & 0xFFFFFFFF;
$l3 = $l0;
break 2;
} while (false);
$l0 = $l0 & 248;
$l3 = ($l0 + 1197068) & 0xFFFFFFFF;
$t39 = __loadI32((($l0 + 1197076) & 0xFFFFFFFF));
$l0 = $t39;
} while (false);
__storeI32($l3 + 8, $l1);
__storeI32($l0 + 12, $l1);
__storeI32($l1 + 12, $l3);
__storeI32($l1 + 8, $l0);
return;
} while (false);
do {
$t40 = __loadI32(0 + 1197060);
$l0 = $t40;
$t41 = ($l0 === 0);
if ($t41) { break 1; }
$l1 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t42 = __loadI32($l0 + 8);
$l0 = $t42;
$t43 = $l0;
if ($t43) { continue 1; }
break;
}
} while (false);
$t44 = __loadI32(0 + 1197380);
$l0 = $t44;
__storeI32(0 + 1197372, ($l0) ? ((($l1 > $l0)) ? $l1 : $l0) : 4294967295);
return;
} while (false);
__storeI32(0 + 1197348, $l1);
$t45 = __loadI32(0 + 1197340);
$l0 = ($t45 + $l0) & 0xFFFFFFFF;
__storeI32(0 + 1197340, $l0);
__storeI32($l1 + 4, $l0 | 1);
__storeI32((($l1 + $l0) & 0xFFFFFFFF), $l0);
return;
} while (false);
F72::run();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t46 = __loadI32(0 + 1197060);
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 1; }
$l2 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t48 = __loadI32($l1 + 8);
$l1 = $t48;
$t49 = $l1;
if ($t49) { continue 1; }
break;
}
} while (false);
$t50 = __loadI32(0 + 1197380);
$l1 = $t50;
__storeI32(0 + 1197372, ($l1) ? ((($l2 > $l1)) ? $l2 : $l1) : 4294967295);
$t51 = ($l5 <= $l4);
if ($t51) { break 1; }
__storeI32(0 + 1197364, 4294967295);
return;
} while (false);
}
}
