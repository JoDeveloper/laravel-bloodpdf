<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F991 {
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
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI328U($l1 + 568);
$l4 = $t0;
$t1 = $l4;
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 632);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 696);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 1800);
$t7 = __loadI64($l1 + 1808);
$l5 = $t7;
F1674::run($l0, (($l5 === 0)) ? 437376 : $t6, $l5, $l2, ($l1 + 1056) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = 0;
$t8 = __loadI64($l1 + 1808);
$l6 = $t8;
F138::run(($l3 + 16) & 0xFFFFFFFF, 0, 0, 0, 56, __add64($l6, 3), 0, 3864769737);
$t9 = __loadI32($l3 + 16);
$l7 = $t9;
$t10 = __loadI64($l3 + 32);
$l8 = $t10;
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, $l7, ($l1 + 576) & 0xFFFFFFFF, 56);
$l5 = 1;
} while (false);
do {
$t12 = __loadI328U($l1 + 632);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + (__mul32((($l5 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, ($l1 + 640) & 0xFFFFFFFF, 56);
$l5 = __add64($l5, 1);
} while (false);
do {
do {
do {
$t14 = __loadI328U($l1 + 696);
$t15 = $t14;
if ($t15) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l10 = ($l1 + 704) & 0xFFFFFFFF;
$l9 = 0;
$l4 = 0;
break 2;
} while (false);
$l4 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t16 = $l4;
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 2; } else { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l7 + (__mul32((($l5 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, $l10, 56);
$l5 = __add64($l5, 1);
$l4 = 1;
continue 2;
} while (false);
do {
do {
$t17 = ($l9 === $l6);
if ($t17) { break 1; }
$t18 = __loadI32($l1 + 1800);
__copy($__bloodpdfEngineM, ($l3 + 40) & 0xFFFFFFFF, ($t18 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
$l9 = __add64($l9, 1);
do {
$t19 = __ltu64($l5, $l8);
if ($t19) { break 1; }
F68::run($l3, $l7, $l5, $l8, 56, 3864769737);
$t20 = __loadI32($l3);
$l7 = $t20;
$t21 = __loadI64($l3 + 8);
$l8 = $t21;
} while (false);
$l10 = ($l3 + 40) & 0xFFFFFFFF;
break 2;
} while (false);
F1674::run($l0, (($l5 === 0)) ? 437376 : $l7, $l5, $l2, ($l1 + 1056) & 0xFFFFFFFF);
$t22 = ($l8 === 0);
if ($t22) { break 3; }
F70::run($l7);
break 3;
} while (false);
$l4 = 0;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
