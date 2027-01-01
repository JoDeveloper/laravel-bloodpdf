<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F515 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F78::run($l10, 0, 0, 0, 104, 1, 0, 483115785);
__storeI64($l10 + 160, 0);
__storeI32($l10 + 156, 0);
__storeI64($l10 + 128, 0);
__storeI64($l10 + 136, 0);
__storeI64($l10 + 144, 0);
$t0 = __loadI64($l10 + 16);
__storeI64($l10 + 168, $t0);
$t1 = __loadI64($l10);
__storeI6432($l10 + 152, $t1);
F2036::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, ($l10 + 128) & 0xFFFFFFFF, ($l10 + 152) & 0xFFFFFFFF);
$t2 = __loadI64($l10 + 168);
$l11 = $t2;
$t3 = __loadI32($l10 + 152);
$l7 = $t3;
do {
do {
do {
$t4 = __loadI64($l10 + 160);
$l12 = $t4;
$t5 = ($l12 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l7, 104);
$t6 = __loadI64(0 + 1298136);
$l13 = $t6;
$l14 = $l13 & 4294967295;
__storeI64(0 + 1298136, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l13 & -4294967296));
$t7 = ($l11 === 0);
if ($t7) { break 2; }
$l12 = __add64($l12, -1);
$l9 = ($l7 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l12 === 0))) === 0);
if ($t8) { break 1; }
$l12 = 0;
break 4;
} while (false);
$t9 = __loadI32($l9);
$t10 = __loadI64($l9 + 8);
$t11 = __loadI64($l9 + 16);
F476::run($t9, $t10, $t11);
$l12 = __add64($l12, -1);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI64(0 + 1298136);
$l12 = $t12;
$l14 = $l12 & 4294967295;
__storeI64(0 + 1298136, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l12 & -4294967296));
F154::run($l7, 0, $l11);
__storeI6432(0 + 1298136, $l12);
F634::run($l0, 0, 0);
break 2;
} while (false);
F154::run($l7, $l12, $l11);
__storeI6432(0 + 1298136, $l14);
__copy($__bloodpdfEngineM, $l0, ($l10 + 24) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
}
}
