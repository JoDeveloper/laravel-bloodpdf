<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1692 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l3 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !__ltu64($l3, $l5);
if ($t3) { break 2; }
do {
$t4 = __loadI328S((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t4;
$t5 = ($l4 !== 32);
if ($t5) { break 1; }
$l3 = __add64($l3, 1);
$l7 = 1;
continue 2;
} while (false);
$t6 = (__s32($l4) > __s32(4294967295));
if ($t6) { break 3; }
F238::run($l2, $l1, $l3);
do {
$t7 = __loadI32($l2);
$l4 = $t7;
$t8 = ($l4 !== 173);
if ($t8) { break 1; }
__storeI3216($l0, 0);
break 5;
} while (false);
$t9 = __loadI64($l2 + 8);
$l3 = $t9;
do {
$t10 = F1609::run($l4);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$l8 = (((int)(((($l4 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & ((int)(((($l4 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l8;
} while (false);
$t12 = ((($l4 + 4294959090) & 0xFFFFFFFF) > 4294967293);
if ($t12) { continue 1; }
do {
$t13 = F1529::run($l4);
$l4 = $t13 & 255;
$t14 = ($l4 > 9);
if ($t14) { break 1; }
$t15 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 524;
if ($t15) { continue 2; }
} while (false);
break;
}
__storeI3216($l0, 0);
break 3;
} while (false);
__storeI328($l0 + 1, $l7 & 1);
__storeI328($l0, $l8 & 1);
break 2;
} while (false);
__storeI3216($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
