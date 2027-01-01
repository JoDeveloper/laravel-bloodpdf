<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1781 {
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
$t0 = __loadI64($l3 + 16);
$l4 = $t0;
$t1 = __loadI64($l3 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = __loadI32($l3);
$l8 = ($l5) ? $l3 : $t2;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = 1;
$l3 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = __ltu64($l4, $l2);
if ($t3) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t4 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l10 = $t4;
$t5 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l10 < -6917529027641081856));
$t6 = ((($l5) ? ((__shru64($l10, 56)) & 31) : $t5) !== $l6);
if ($t6) { break 2; }
do {
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$t8 = __loadI32($l3);
$t9 = F21::run(($l5) ? $l3 : $t8, $l8, $l7);
$t10 = $t9;
if ($t10) { break 3; }
} while (false);
$l3 = ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l3 + 16);
__storeI64($l9 + 16, $t11);
$t12 = __loadI64($l3 + 8);
__storeI64($l9 + 8, $t12);
$t13 = __loadI64($l3);
__storeI64($l9, $t13);
$l3 = 1;
do {
$t14 = __loadI64($l0 + 24);
$l4 = $t14;
$t15 = ($l4 > 0);
if ($t15) { break 1; }
$t16 = ($l4 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F73::run($l9);
} while (false);
__storeI328($l0, $l3);
return;
} while (false);
$l4 = __add64($l4, 2);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
}
}
