<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F516 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l9 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F78::run($l9, 0, 0, 0, 104, 1, 0, 2060612617);
__storeI64($l9 + 176, 0);
__storeI32($l9 + 172, 0);
__storeI64($l9 + 128, 0);
__storeI64($l9 + 136, 0);
__storeI64($l9 + 144, 0);
__storeI64($l9 + 152, 0);
__storeI64($l9 + 160, 0);
$t0 = __loadI64($l9 + 16);
__storeI64($l9 + 184, $t0);
$t1 = __loadI64($l9);
__storeI6432($l9 + 168, $t1);
F1164::run($l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l9 + 152) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF, ($l9 + 168) & 0xFFFFFFFF);
$t2 = __loadI64($l9 + 184);
$l10 = $t2;
$t3 = __loadI32($l9 + 168);
$l6 = $t3;
do {
do {
do {
$t4 = __loadI64($l9 + 176);
$l11 = $t4;
$t5 = ($l11 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 24) & 0xFFFFFFFF, $l6, 104);
$t6 = __loadI64(0 + 1298392);
$l12 = $t6;
$l13 = $l12 & 4294967295;
__storeI64(0 + 1298392, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l12 & -4294967296));
$t7 = ($l10 === 0);
if ($t7) { break 2; }
$l11 = __add64($l11, -1);
$l7 = ($l6 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l11 === 0))) === 0);
if ($t8) { break 1; }
$l11 = 0;
break 4;
} while (false);
$t9 = __loadI32($l7);
$t10 = __loadI64($l7 + 8);
$t11 = __loadI64($l7 + 16);
F476::run($t9, $t10, $t11);
$l11 = __add64($l11, -1);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI64(0 + 1298392);
$l11 = $t12;
$l13 = $l11 & 4294967295;
__storeI64(0 + 1298392, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l11 & -4294967296));
F154::run($l6, 0, $l10);
__storeI6432(0 + 1298392, $l11);
F635::run($l0, 0, 0);
break 2;
} while (false);
F154::run($l6, $l11, $l10);
__storeI6432(0 + 1298392, $l13);
__copy($__bloodpdfEngineM, $l0, ($l9 + 24) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 192) & 0xFFFFFFFF;
}
}
