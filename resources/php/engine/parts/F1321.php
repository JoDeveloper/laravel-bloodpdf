<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1321 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l1 + 2864);
F825::run(($l4 + 64) & 0xFFFFFFFF, ($l1 + 2440) & 0xFFFFFFFF, ($t0 + 1) & 0xFFFFFFFF, $l2);
do {
do {
$t1 = __loadI328U($l4 + 64);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = __loadI328U($l4 + 72);
$l5 = $t3;
__copy($__bloodpdfEngineM, ($l4 + 281) & 0xFFFFFFFF, ($l4 + 73) & 0xFFFFFFFF, 111);
do {
$t4 = $l5;
if ($t4) { break 1; }
F59::run($l4, $l2);
$t5 = __loadI64($l4 + 16);
$l6 = $t5;
__storeI64($l4 + 200, $l6);
$t6 = __loadI64($l4 + 8);
$l7 = $t6;
__storeI64($l4 + 192, $l7);
$t7 = __loadI64($l4);
__storeI64($l4 + 184, $t7);
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7;
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F61::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
$t9 = ($l7 === 0);
if ($t9) { break 1; }
__storeI328((($l1 + (($l3 & 1) ? 3289 : 3288)) & 0xFFFFFFFF), 1);
} while (false);
__storeI328($l0, $l5);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l4 + 281) & 0xFFFFFFFF, 111);
break 2;
} while (false);
$t10 = __loadI64($l4 + 88);
$l8 = $t10;
__storeI64($l4 + 272, $l8);
$t11 = __loadI64($l4 + 80);
__storeI64($l4 + 264, $t11);
$t12 = __loadI64($l4 + 72);
__storeI64($l4 + 256, $t12);
__storeI64($l4 + 248, 0);
__storeI32($l4 + 236, 0);
__storeI64($l4 + 212, 0);
__storeI32($l4 + 208, 309776);
__storeI64($l4 + 220, 0);
__storeI32($l4 + 228, 0);
$l5 = $l3 & 1;
__storeI64($l4 + 240, ($l5) ? 8 : 3);
__storeI32($l4 + 232, ($l5) ? 271246 : 269543);
F300::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF);
$t13 = __loadI64($l4 + 216);
$l6 = $t13;
do {
do {
$t14 = __loadI64($l4 + 224);
$l7 = $t14;
$t15 = ($l7 < 1);
if ($t15) { break 1; }
$l9 = __add64($l6, 16);
$t16 = __ltu64($l7, $l9);
if ($t16) { break 1; }
$t17 = __loadI32($l4 + 208);
$l5 = ($t17 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = __loadI64(0 + 306285);
__storeI64($l5, $t18);
$t19 = __loadI64(0 + 306293);
__storeI64($l5 + 8, $t19);
__storeI64($l4 + 216, $l9);
break 2;
} while (false);
__storeI64($l4 + 408, $l7);
__storeI64($l4 + 400, $l6);
$t20 = __loadI64($l4 + 208);
__storeI64($l4 + 392, $t20);
F301::run(($l4 + 40) & 0xFFFFFFFF, (($l4 + 392) & 0xFFFFFFFF), 306285, 16, 1596444081);
$t21 = __loadI64($l4 + 56);
__storeI64($l4 + 224, $t21);
$t22 = __loadI64($l4 + 48);
__storeI64($l4 + 216, $t22);
$t23 = __loadI64($l4 + 40);
__storeI64($l4 + 208, $t23);
} while (false);
F300::run(($l4 + 256) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF);
do {
$t24 = ($l8 < 1);
if ($t24) { break 1; }
F61::run(($l4 + 256) & 0xFFFFFFFF);
} while (false);
$t25 = __loadI32($l1 + 3048);
$l5 = $t25;
do {
$t26 = __loadI64($l1 + 3056);
$l6 = $t26;
$t27 = __loadI64($l1 + 3064);
$l7 = $t27;
$t28 = __ltu64($l6, $l7);
if ($t28) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l6, $l7, 24, 1596444081);
$t29 = __loadI32($l4 + 24);
$l5 = $t29;
$t30 = __loadI64($l4 + 32);
$l7 = $t30;
__storeI64($l1 + 3048, 0);
__storeI64($l1 + 3064, $l7);
__storeI32($l1 + 3048, $l5);
} while (false);
__storeI328($l0, 0);
__storeI64($l1 + 3056, __add64($l6, 1));
$l1 = ($l5 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t31 = __loadI64($l4 + 224);
__storeI64($l1 + 16, $t31);
$t32 = __loadI64($l4 + 216);
__storeI64($l1 + 8, $t32);
$t33 = __loadI64($l4 + 208);
__storeI64($l1, $t33);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
