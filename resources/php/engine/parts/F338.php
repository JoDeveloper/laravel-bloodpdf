<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F338 {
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
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$l5 = $l4;
$t2 = __loadI32($l1);
$l6 = $t2;
$l1 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === 0);
if ($t3) { break 2; }
$t4 = __loadI64($l1 + 16);
__storeI64($l2 + 40, $t4);
$t5 = __loadI64($l1 + 8);
__storeI64($l2 + 32, $t5);
$t6 = __loadI64($l1);
__storeI64($l2 + 24, $t6);
do {
do {
$t7 = ($l3 !== 0);
if ($t7) { break 1; }
do {
$t8 = __loadI64($l2 + 40);
$l7 = $t8;
$t9 = ($l7 > 0);
if ($t9) { break 1; }
$t10 = ($l7 !== -5764607523034234880);
if ($t10) { break 3; }
} while (false);
F73::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$t11 = __loadI64($l2 + 40);
$l7 = $t11;
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 23);
__storeI32($l2 + 4, 0);
__storeI32($l2, 1093556);
$t12 = __loadI64($l2 + 32);
$l8 = $t12;
$t13 = __loadI32($l2 + 28);
$l9 = $t13;
$t14 = __loadI32($l2 + 24);
$l10 = $t14;
do {
do {
$t15 = F344::run(($l2 + 24) & 0xFFFFFFFF, $l2);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
F345::run($l0, ($l2 + 24) & 0xFFFFFFFF);
$t17 = ($l7 < 1);
if ($t17) { break 2; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
F346::run($l0, $l10, $l9, $l8, $l7);
} while (false);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t18 = __loadI64(0 + 1298136);
$l5 = $t18;
$l7 = $l5 & 4294967295;
__storeI64(0 + 1298136, ((($l7 === 4294967295)) ? 4294967295 : (__add64($l7, 1))) | ($l5 & -4294967296));
F347::run($l6, ($l6) ? ((($l3 === 0)) ? $l4 : 0) : $l4, $l3);
__storeI6432(0 + 1298136, $l5);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
