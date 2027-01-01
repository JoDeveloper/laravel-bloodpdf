<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2777 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = __loadI64($l0 + 8);
$l6 = $t0;
$t1 = __loadI64($l1);
$l7 = $t1;
$t2 = __ltu64($l7, $l6);
if ($t2) { break 1; }
$l5 = __add64($l7, $l5);
__storeI64($l1, (__ltu64($l5, $l7)) ? -1 : $l5);
return;
} while (false);
do {
$t3 = !__ltu64((__sub64($l6, $l7)), $l5);
if ($t3) { break 1; }
F2778::run($l0, $l1, $l2, $l3, $l4, $l5);
return;
} while (false);
$l6 = __add64($l7, $l5);
do {
do {
$t4 = __ltu64($l5, 17);
if ($t4) { break 1; }
$t5 = __loadI32($l0);
$l0 = $t5;
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI64($l8, $l2);
__storeI64((($l8 + 8) & 0xFFFFFFFF), $l3);
do {
$t6 = ($l5 === 24);
if ($t6) { break 1; }
$l5 = $l5 << (3 & 63);
$l4 = (__shru64($l3, $l5)) | ($l4 << ((__sub64(0, $l5)) & 63));
} while (false);
__storeI64((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $l4);
break 2;
} while (false);
do {
do {
$t7 = __ltu64(8, $l5);
if ($t7) { break 1; }
$t8 = __ltu64(3, $l5);
if ($t8) { break 2; }
$t9 = __loadI32($l0);
$l0 = ($t9 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l5 === 0);
if ($t10) { break 4; }
__storeI648($l0, __shru64($l2, $l7));
$l5 = __add64($l5, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 8);
continue 1;
}
} while (false);
$t11 = __loadI32($l0);
$l0 = $t11;
__storeI64((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l5 = $l5 << (3 & 63);
$l7 = __add64($l5, -64);
__storeI64((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), (($l7 === 64)) ? $l3 : ((__shru64($l2, $l7)) | ($l3 << ((__sub64(128, $l5)) & 63))));
break 2;
} while (false);
$t12 = __loadI32($l0);
$l0 = $t12;
__storeI6432((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
__storeI6432((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), __shru64($l2, (__add64(($l5 << (3 & 63)), -32))));
} while (false);
__storeI64($l1, $l6);
}
}
