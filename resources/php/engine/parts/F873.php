<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F873 {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__storeI64($l0 + 8, 0);
$t2 = __loadI32($l0);
$l4 = $t2;
__storeI64($l0, 0);
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
__storeI64($l0 + 16, 0);
$t4 = __loadI64($l1 + 16);
$l6 = $t4;
$t5 = __loadI64($l1 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t5;
$l9 = ($l8 & 0xFFFFFFFF);
$t6 = __loadI32($l1);
$l10 = ($l7) ? $l1 : $t6;
$l6 = $l3;
$l1 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
__copy($__bloodpdfEngineM, $l2, $l1, 80);
do {
$t8 = ($l5 !== 0);
if ($t8) { break 1; }
F874::run($l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, $l2, 80);
do {
do {
do {
$t9 = __loadI64($l2 + 96);
$l11 = $t9;
$t10 = __loadI64($l2 + 88);
$l7 = (int)(($l11 < -6917529027641081856));
$t11 = ((($l7) ? ((__shru64($l11, 56)) & 31) : $t10) !== $l8);
if ($t11) { break 1; }
$t12 = ($l8 === 0);
if ($t12) { break 2; }
$t13 = __loadI32($l2 + 80);
$t14 = F21::run(($l7) ? (($l2 + 80) & 0xFFFFFFFF) : $t13, $l10, $l9);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$t16 = F74::run($l0, 80, 1240453659);
__copy($__bloodpdfEngineM, $t16, $l2, 80);
break 2;
} while (false);
F875::run($l2);
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t17 = __loadI64(0 + 1298136);
$l6 = $t17;
$l11 = $l6 & 4294967295;
__storeI64(0 + 1298136, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l6 & -4294967296));
F876::run($l4, ($l4) ? ((($l5 === 0)) ? $l3 : 0) : $l3, $l5);
__storeI6432(0 + 1298136, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
