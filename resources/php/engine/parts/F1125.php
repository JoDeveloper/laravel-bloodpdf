<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1125 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 144, 0);
__storeI64($l10 + 136, 0);
__storeI64($l10 + 128, 0);
__storeI64($l10 + 120, 0);
do {
$t0 = __loadI64($l2 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l2);
$l11 = $t2;
__storeI64($l2, 0);
$t3 = __loadI64($l2 + 8);
$l12 = $t3;
__storeI64($l2 + 8, 0);
$t4 = __loadI64($l2 + 16);
$l13 = $t4;
__storeI64($l2 + 16, 0);
__storeI64($l10 + 168, $l13);
__storeI64($l10 + 160, $l12);
__storeI64($l10 + 152, $l11);
$t5 = __loadF64($l4);
$l14 = $t5;
F1126::run(($l10 + 120) & 0xFFFFFFFF, $l0, $l1, ($l10 + 152) & 0xFFFFFFFF, $l3, $l14, $l5, $l6, $l7, $l8);
$t6 = __loadI64($l9 + 8);
$l15 = $t6;
$l1 = __mul32((($l15 & 0xFFFFFFFF)), 104);
$t7 = __loadI64($l9 + 16);
$l16 = $t7;
$l2 = 0;
$t8 = __loadF64($l10 + 144);
$l5 = $t8;
$t9 = __loadI64($l10 + 136);
$l13 = $t9;
$t10 = __loadI64($l10 + 128);
$l12 = $t10;
$t11 = __loadI32($l10 + 120);
$l6 = $t11;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l12 === $l8);
if ($t12) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 16) & 0xFFFFFFFF, ($l6 + $l2) & 0xFFFFFFFF, 104);
do {
$t13 = ($l13 !== 0);
if ($t13) { break 1; }
F140::run(($l10 + 16) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI32($l9);
$l7 = $t14;
do {
$l11 = __add64($l15, $l8);
$t15 = __ltu64($l11, $l16);
if ($t15) { break 1; }
F68::run($l10, $l7, $l11, $l16, 104, 2751629189);
$t16 = __loadI32($l10);
$l7 = $t16;
$t17 = __loadI64($l10 + 8);
$l16 = $t17;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l16);
__storeI32($l9, $l7);
} while (false);
__copy($__bloodpdfEngineM, ((($l7 + $l1) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF, ($l10 + 16) & 0xFFFFFFFF, 104);
__storeI64($l9 + 8, __add64($l11, 1));
$l8 = __add64($l8, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t18 = __loadI64(0 + 437080);
$l8 = $t18;
$l11 = $l8 & 4294967295;
__storeI64(0 + 437080, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l8 & -4294967296));
F142::run($l6, ($l6) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeF64($l4, $l14 + $l5);
__storeI6432(0 + 437080, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
}
}
