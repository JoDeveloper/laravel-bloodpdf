<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F150 {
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
$l3 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0 + 4);
$l5 = $t1;
$t2 = __loadI32($l0);
$l6 = $t2;
} while (false);
$l7 = ($l0 + (__mul32($l1, 12))) & 0xFFFFFFFF;
$l8 = 1;
$l1 = $l5;
$l9 = $l6;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t3 = (($l4 & 1) === 0);
if ($t3) { break 1; }
$t4 = ($l0 !== $l7);
if ($t4) { break 2; }
break 4;
} while (false);
$t5 = ($l8 >= (__divu((($l7 - $l0) & 0xFFFFFFFF), 12)));
if ($t5) { break 3; }
$l0 = ($l0 + (__mul32($l8, 12))) & 0xFFFFFFFF;
} while (false);
$t6 = __loadI32($l0 + 4);
$l4 = $t6;
$l5 = ((__s32($l4) > __s32($l5))) ? $l4 : $l5;
$l1 = ((__s32($l4) < __s32($l1))) ? $l4 : $l1;
$t7 = __loadI32($l0);
$l4 = $t7;
$l6 = ((__s32($l4) > __s32($l6))) ? $l4 : $l6;
$l9 = ((__s32($l4) < __s32($l9))) ? $l4 : $l9;
$l0 = ($l0 + 12) & 0xFFFFFFFF;
$l8 = 0;
$l4 = 1;
continue 1;
}
} while (false);
__storeI3216($l3 + 8, (($l9 << (8 & 31)) & 0xFFFFFFFF) | (($l9 & 65280) >> (8 & 31)));
F17::run($l2, ($l3 + 8) & 0xFFFFFFFF, 2);
__storeI3216($l3 + 10, (($l1 << (8 & 31)) & 0xFFFFFFFF) | (($l1 & 65280) >> (8 & 31)));
F17::run($l2, ($l3 + 10) & 0xFFFFFFFF, 2);
__storeI3216($l3 + 12, (($l6 << (8 & 31)) & 0xFFFFFFFF) | (($l6 & 65280) >> (8 & 31)));
F17::run($l2, ($l3 + 12) & 0xFFFFFFFF, 2);
__storeI3216($l3 + 14, (($l5 << (8 & 31)) & 0xFFFFFFFF) | (($l5 & 65280) >> (8 & 31)));
F17::run($l2, ($l3 + 14) & 0xFFFFFFFF, 2);
$__bloodpdfWoff2G0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
