<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F932 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((($l4 + 128) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l6 = ($l4 + 16) & 0xFFFFFFFF;
$t0 = __loadI64($l0 + 16);
$l7 = $t0;
$t1 = __loadI64($l0 + 8);
$l8 = $t1;
$t2 = __loadI32($l0);
$l9 = $t2;
$l10 = $l3 & 1;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l2 === $l11);
if ($t3) { break 1; }
$l11 = __add64($l11, 1);
$t4 = ($l8 === 0);
if ($t4) { break 2; }
$l8 = __add64($l8, -1);
__copy($__bloodpdfEngineM, ($l4 + 128) & 0xFFFFFFFF, ($l9 + (__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t5 = ($l7 !== 0);
if ($t5) { break 1; }
__storeI64($l4 + 248, 0);
__storeI64($l4 + 240, $l8);
__storeI32($l4 + 236, 0);
__storeI32($l4 + 232, $l9);
F477::run(($l4 + 232) & 0xFFFFFFFF, $l8, $l8, 1627311993);
$t6 = __loadI64($l4 + 240);
$l8 = $t6;
$t7 = __loadI32($l4 + 232);
$l9 = $t7;
$t8 = __loadI64($l4 + 248);
$l7 = $t8;
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
F332::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 8, $l8);
$t9 = __loadI64($l4 + 128);
__storeI64($l6, $t9);
$t10 = __loadI64($l4 + 136);
__storeI64($l6 + 8, $t10);
$t11 = __loadI64($l4 + 144);
__storeI64($l6 + 16, $t11);
$t12 = __loadI64($l4 + 152);
__storeI64($l6 + 24, $t12);
$t13 = __loadI32($l4 + 160);
$l12 = $t13;
$t14 = __loadI32($l4 + 164);
$l13 = $t14;
$t15 = __loadI64($l4 + 168);
$l14 = $t15;
$t16 = __loadI64($l4 + 176);
$l15 = $t16;
__copy($__bloodpdfEngineM, ($l4 + 48) & 0xFFFFFFFF, $l5, 48);
$t17 = __loadI64($l6);
__storeI64($l4 + 96, $t17);
$t18 = __loadI64($l6 + 8);
__storeI64($l4 + 104, $t18);
$t19 = __loadI64($l6 + 16);
__storeI64($l4 + 112, $t19);
$t20 = __loadI64($l6 + 24);
__storeI64($l4 + 120, $t20);
do {
$t21 = ($l10 === 0);
if ($t21) { break 1; }
$t22 = F74::run($l1, 104, 1724786551);
$l3 = $t22;
__storeI64($l3 + 48, $l15);
__storeI64($l3 + 40, $l14);
__storeI32($l3 + 36, $l13);
__storeI32($l3 + 32, $l12);
$t23 = __loadI64($l4 + 120);
__storeI64($l3 + 24, $t23);
$t24 = __loadI64($l4 + 112);
__storeI64($l3 + 16, $t24);
$t25 = __loadI64($l4 + 104);
__storeI64($l3 + 8, $t25);
$t26 = __loadI64($l4 + 96);
__storeI64($l3, $t26);
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, 48);
continue 4;
} while (false);
F476::run($l12, $l14, $l15);
continue 3;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
return;
} while (false);
$l8 = 0;
continue 1;
}
}
}
