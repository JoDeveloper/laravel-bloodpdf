<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F63 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l13 = 0;
$l2 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
$l3 = 10;
$t0 = __loadI32($l0);
$l4 = $t0;
$l5 = $l4;
do {
$t1 = ($l4 < 1000);
if ($t1) { break 1; }
$l3 = 10;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l6 = ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$l0 = $l5;
$l5 = __divu($l0, 10000);
$l7 = ($l0 - (__mul32($l5, 10000))) & 0xFFFFFFFF;
$l8 = __divu(($l7 & 65535), 100);
$t2 = __loadI3216U((($l8 << (1 & 31)) & 0xFFFFFFFF) + 1053255);
__storeI3216((($l6 + 4294967292) & 0xFFFFFFFF), $t2);
$t3 = __loadI3216U(((((($l7 - (__mul32($l8, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1053255);
__storeI3216((($l6 + 4294967294) & 0xFFFFFFFF), $t3);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t4 = ($l0 > 9999999);
if ($t4) { continue 1; }
break;
}
} while (false);
do {
do {
$t5 = ($l5 > 9);
if ($t5) { break 1; }
$l0 = $l5;
break 2;
} while (false);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$l0 = __divu(($l5 & 65535), 100);
$t6 = __loadI3216U(((((($l5 - (__mul32($l0, 100))) & 0xFFFFFFFF) & 65535) << (1 & 31)) & 0xFFFFFFFF) + 1053255);
__storeI3216((((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), $t6);
} while (false);
do {
do {
$t7 = ($l4 === 0);
if ($t7) { break 1; }
$t8 = ($l0 === 0);
if ($t8) { break 2; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t9 = __loadI328U((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1053256);
__storeI328((((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), $t9);
} while (false);
$t10 = __loadI32($l1 + 8);
$l0 = $t10;
$l5 = $l0 & 2097152;
$l4 = ($l5) ? 43 : 4294967295;
$l9 = ($l0 & 8388608) >> (23 & 31);
$l10 = ((($l2 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
do {
do {
$l11 = (10 - $l3) & 0xFFFFFFFF;
$l7 = (($l5 >> (21 & 31)) + $l11) & 0xFFFFFFFF;
$t11 = __loadI3216U($l1 + 12);
$l8 = $t11;
$t12 = ($l7 >= $l8);
if ($t12) { break 1; }
do {
do {
do {
$t13 = $l0 & 16777216;
if ($t13) { break 1; }
$l12 = ($l8 - $l7) & 0xFFFFFFFF;
$l3 = 0;
$l8 = 0;
do {
do {
do {
$t14 = ($l0 >> (29 & 31)) & 3;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 1; } else { break 3; }
} while (false);
$l8 = $l12;
break 2;
} while (false);
$l8 = ($l12 & 65534) >> (1 & 31);
} while (false);
$l7 = $l0 & 2097151;
$t15 = __loadI32($l1 + 4);
$l6 = $t15;
$t16 = __loadI32($l1);
$l5 = $t16;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t17 = (($l3 & 65535) >= ($l8 & 65535));
if ($t17) { break 3; }
$l0 = 1;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t18 = __loadI32($l6 + 16);
global $__bloodpdfWoff2T;
$t19 = ($__bloodpdfWoff2T[$t18])($l5, $l7);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break 6;
}
} while (false);
$t21 = __loadI64($l1 + 8);
$l13 = $t21;
__storeI32($l1 + 8, ((($l13 & 0xFFFFFFFF)) & 2682257408) | 536870960);
$l0 = 1;
$t22 = __loadI32($l1);
$l5 = $t22;
$t23 = __loadI32($l1 + 4);
$l6 = $t23;
$t24 = F69::run($l5, $l6, $l4, $l9);
$t25 = $t24;
if ($t25) { break 4; }
$l3 = 0;
$l7 = (($l8 - $l7) & 0xFFFFFFFF) & 65535;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t26 = (($l3 & 65535) >= $l7);
if ($t26) { break 3; }
$l0 = 1;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t27 = __loadI32($l6 + 16);
global $__bloodpdfWoff2T;
$t28 = ($__bloodpdfWoff2T[$t27])($l5, 48);
$t29 = ($t28 === 0);
if ($t29) { continue 1; }
break 5;
}
} while (false);
$l0 = 1;
$t30 = F69::run($l5, $l6, $l4, $l9);
$t31 = $t30;
if ($t31) { break 3; }
$t32 = __loadI32($l6 + 12);
global $__bloodpdfWoff2T;
$t33 = ($__bloodpdfWoff2T[$t32])($l5, $l10, $l11);
$t34 = $t33;
if ($t34) { break 3; }
$l8 = (($l12 - $l8) & 0xFFFFFFFF) & 65535;
$l3 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t35 = (($l3 & 65535) < $l8);
if ($t35) { break 1; }
$l0 = 0;
break 5;
} while (false);
$l0 = 1;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t36 = __loadI32($l6 + 16);
global $__bloodpdfWoff2T;
$t37 = ($__bloodpdfWoff2T[$t36])($l5, $l7);
$t38 = ($t37 === 0);
if ($t38) { continue 1; }
break 4;
}
} while (false);
$l0 = 1;
$t39 = __loadI32($l6 + 12);
global $__bloodpdfWoff2T;
$t40 = ($__bloodpdfWoff2T[$t39])($l5, $l10, $l11);
$t41 = $t40;
if ($t41) { break 2; }
__storeI64($l1 + 8, $l13);
$l0 = 0;
break 2;
} while (false);
$l0 = 1;
$t42 = __loadI32($l1);
$l3 = $t42;
$t43 = __loadI32($l1 + 4);
$l5 = $t43;
$t44 = F69::run($l3, $l5, $l4, $l9);
$t45 = $t44;
if ($t45) { break 1; }
$t46 = __loadI32($l5 + 12);
global $__bloodpdfWoff2T;
$t47 = ($__bloodpdfWoff2T[$t46])($l3, $l10, $l11);
$l0 = $t47;
} while (false);
$__bloodpdfWoff2G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}
}
