<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2010 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = __ltu64($l2, 33);
if ($t0) { break 1; }
$l3 = ($l2 & 0xFFFFFFFF);
$t1 = ($l3 === 0);
if ($t1) { break 2; }
__copy($__bloodpdfEngineM, ($l0 & 0xFFFFFFFF), ($l1 & 0xFFFFFFFF), $l3);
return;
} while (false);
do {
$t2 = __ltu64($l2, 16);
if ($t2) { break 1; }
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
$t3 = __loadI64($l4);
__storeI64($l3, $t3);
$t4 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
__storeI64((($l3 + 8) & 0xFFFFFFFF), $t4);
$l5 = ($l2 & 0xFFFFFFFF);
do {
$t5 = !__ltu64(24, $l2);
if ($t5) { break 1; }
$l6 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t6 = __loadI64((($l4 + $l6) & 0xFFFFFFFF));
__storeI64((($l3 + $l6) & 0xFFFFFFFF), $t6);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t7 = __loadI64((($l4 + $l5) & 0xFFFFFFFF));
__storeI64((($l3 + $l5) & 0xFFFFFFFF), $t7);
return;
} while (false);
do {
$t8 = __ltu64(7, $l2);
if ($t8) { break 1; }
$l3 = ($l1 & 0xFFFFFFFF);
$t9 = __ltu64(3, $l2);
if ($t9) { break 3; }
$l4 = ($l0 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l2 === 0);
if ($t10) { break 3; }
$t11 = __loadI328U($l3);
__storeI328($l4, $t11);
$l2 = __add64($l2, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = ($l0 & 0xFFFFFFFF);
$l4 = ($l1 & 0xFFFFFFFF);
$t12 = __loadI64($l4);
__storeI64($l3, $t12);
$l5 = ((($l2 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t13 = __loadI64((($l4 + $l5) & 0xFFFFFFFF));
__storeI64((($l3 + $l5) & 0xFFFFFFFF), $t13);
} while (false);
return;
} while (false);
$t14 = __loadI6432U($l3);
F2224::run($l0, 0, $t14);
$l2 = __add64($l2, -4);
$t15 = __loadI6432U((($l3 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F2224::run($l0, $l2, $t15);
}
}
