<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2599 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$l4 = __add64($l2, 1);
$t0 = !__ltu64($l4, $l1);
if ($t0) { break 1; }
$t1 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = ($t1 + 4294967248) & 0xFFFFFFFF;
$t2 = (($l5 & 255) > 9);
if ($t2) { break 1; }
$t3 = __loadI64($l3);
$l6 = __add64((__mul64($t3, 10)), ($l5 & 255));
__storeI64($l3, $l6);
$l4 = __add64($l2, 2);
$t4 = !__ltu64($l4, $l1);
if ($t4) { break 1; }
$t5 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = ($t5 + 4294967248) & 0xFFFFFFFF;
$t6 = (($l5 & 255) > 9);
if ($t6) { break 1; }
$l6 = __add64((__mul64($l6, 10)), ($l5 & 255));
__storeI64($l3, $l6);
$l4 = __add64($l2, 3);
$t7 = !__ltu64($l4, $l1);
if ($t7) { break 1; }
$t8 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = (((($t8 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t9) { break 1; }
$l7 = __add64($l2, 12);
$l8 = __add64($l1, -8);
$l0 = ((((($l2 & 0xFFFFFFFF)) + $l0) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t10 = __ltu64($l1, 8);
if ($t10) { break 1; }
$t11 = __ltu64($l8, $l4);
if ($t11) { break 1; }
$t12 = __ltu64($l4, $l7);
if ($t12) { break 2; }
} while (false);
$l2 = __add64($l2, 19);
$l1 = (__ltu64($l1, $l2)) ? $l1 : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !__ltu64($l4, $l1);
if ($t13) { break 4; }
$t14 = __loadI328U($l0);
$l5 = ($t14 + 4294967248) & 0xFFFFFFFF;
$t15 = (($l5 & 255) > 9);
if ($t15) { break 4; }
$l6 = __add64((__mul64($l6, 10)), ($l5 & 255));
__storeI64($l3, $l6);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
$t16 = __loadI64($l0);
$l9 = $t16 ^ 3472328296227680304;
$l10 = ((__add64($l9, 434041037028460038)) | $l9) & -1085102592571150096;
$t17 = ($l10 === 0);
if ($t17) { break 1; }
$l1 = __ctz64($l10);
$t18 = __ltu64($l1, 8);
if ($t18) { break 3; }
$l2 = __shru64($l1, 3);
$t19 = __loadI64((((((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1266032) & 0xFFFFFFFF));
$t20 = F2624::run($l9 << ((__sub64(64, ($l1 & 56))) & 63));
__storeI64($l3, __add64((__mul64($t19, $l6)), $t20));
$l4 = __add64($l2, $l4);
break 3;
} while (false);
$t21 = F2624::run($l9);
$l6 = __add64((__mul64($l6, 100000000)), $t21);
__storeI64($l3, $l6);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = __add64($l4, 8);
continue 1;
}
} while (false);
return $l4;
}
}
