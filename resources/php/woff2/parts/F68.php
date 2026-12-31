<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F68 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
do {
do {
do {
$t0 = $l3 & 1;
if ($t0) { break 1; }
$t1 = __loadI328U($l2);
$l5 = $t1;
$t2 = $l5;
if ($t2) { break 2; }
$l5 = 0;
break 3;
} while (false);
$t3 = __loadI32($l1 + 12);
global $__bloodpdfWoff2T;
$t4 = ($__bloodpdfWoff2T[$t3])($l0, $l2, $l3 >> (1 & 31));
$l5 = $t4;
break 2;
} while (false);
$t5 = __loadI32($l1 + 12);
$l6 = $t5;
$l7 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l8 = ($l2 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t6 = (__s32((__s8_32($l5 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$l9 = $l5 & 255;
$t7 = ($l9 === 128);
if ($t7) { break 2; }
$t8 = ($l9 !== 192);
if ($t8) { break 4; }
__storeI32($l4 + 4, $l1);
__storeI32($l4, $l0);
__storeI64($l4 + 8, 1610612768);
$l5 = ($l3 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = __loadI32($l5);
$t10 = __loadI32($l5 + 4);
global $__bloodpdfWoff2T;
$t11 = ($__bloodpdfWoff2T[$t10])($t9, $l4);
$t12 = ($t11 === 0);
if ($t12) { break 3; }
$l5 = 1;
break 7;
} while (false);
do {
$l5 = $l5 & 255;
global $__bloodpdfWoff2T;
$t13 = ($__bloodpdfWoff2T[$l6])($l0, $l8, $l5);
$t14 = $t13;
if ($t14) { break 1; }
$l2 = ($l8 + $l5) & 0xFFFFFFFF;
break 5;
} while (false);
$l5 = 1;
break 6;
} while (false);
do {
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t15 = __loadI3216U($l2 + 1);
$l2 = $t15;
global $__bloodpdfWoff2T;
$t16 = ($__bloodpdfWoff2T[$l6])($l0, $l5, $l2);
$t17 = $t16;
if ($t17) { break 1; }
$l2 = ($l5 + $l2) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = 1;
break 5;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = $l8;
break 2;
} while (false);
$l10 = 1610612768;
do {
$t18 = (($l5 & 1) === 0);
if ($t18) { break 1; }
$l8 = ($l2 + 5) & 0xFFFFFFFF;
$t19 = __loadI32($l2 + 1);
$l10 = $t19;
} while (false);
$l9 = 0;
do {
do {
$t20 = $l5 & 2;
if ($t20) { break 1; }
$l11 = 0;
$l2 = $l8;
break 2;
} while (false);
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t21 = __loadI3216U($l8);
$l11 = $t21;
} while (false);
do {
do {
$t22 = $l5 & 4;
if ($t22) { break 1; }
$l8 = $l2;
break 2;
} while (false);
$l8 = ($l2 + 2) & 0xFFFFFFFF;
$t23 = __loadI3216U($l2);
$l9 = $t23;
} while (false);
do {
do {
$t24 = $l5 & 8;
if ($t24) { break 1; }
$l2 = $l8;
break 2;
} while (false);
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t25 = __loadI3216U($l8);
$l7 = $t25;
} while (false);
do {
$t26 = (($l5 & 16) === 0);
if ($t26) { break 1; }
$t27 = __loadI3216U((($l3 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4);
$l11 = $t27;
} while (false);
do {
$t28 = (($l5 & 32) === 0);
if ($t28) { break 1; }
$t29 = __loadI3216U((($l3 + ((($l9 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4);
$l9 = $t29;
} while (false);
__storeI3216($l4 + 14, $l9);
__storeI3216($l4 + 12, $l11);
__storeI32($l4 + 8, $l10);
__storeI32($l4 + 4, $l1);
__storeI32($l4, $l0);
do {
$l5 = ($l3 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t30 = __loadI32($l5);
$t31 = __loadI32($l5 + 4);
global $__bloodpdfWoff2T;
$t32 = ($__bloodpdfWoff2T[$t31])($t30, $l4);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t34 = __loadI328U($l2);
$l5 = $t34;
$t35 = $l5;
if ($t35) { continue 1; }
break;
}
$l5 = 0;
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
}
}
