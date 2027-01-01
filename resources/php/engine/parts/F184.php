<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F184 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 16);
$l4 = $t2;
$t3 = __loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t3;
$l7 = ($l6 & 0xFFFFFFFF);
$t4 = __loadI32($l2);
$l8 = ($l5) ? $l2 : $t4;
$t5 = __loadI64($l1 + 40);
$l4 = $t5;
$t6 = __loadI64($l1 + 16);
$l9 = $t6;
$l4 = (__ltu64($l4, $l9)) ? $l4 : $l9;
$l2 = ($l4 & 0xFFFFFFFF);
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t7 = __loadI32($l1 + 8);
$l2 = ((((__mul32($l2, 24)) + $t7) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l4 === 0);
if ($t8) { break 2; }
do {
do {
$t9 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l9 = $t9;
$t10 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t11 = ((($l10) ? ((__shru64($l9, 56)) & 31) : $t10) !== $l6);
if ($t11) { break 1; }
$t12 = ($l6 === 0);
if ($t12) { break 2; }
$t13 = __loadI32($l2);
$t14 = F21::run(($l10) ? $l2 : $t13, $l8, $l7);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l4 = __add64($l4, -1);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = __loadI32($l1 + 32);
__copy($__bloodpdfEngineM, ($l3 + 72) & 0xFFFFFFFF, ($t16 + (__mul32($l5, 56))) & 0xFFFFFFFF, 56);
do {
$t17 = __loadI328U($l3 + 72);
$t18 = ($t17 < 2);
if ($t18) { break 1; }
F247::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$l2 = ($l3 + 16) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l2, ($l3 + 72) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l0, $l2, 56);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
