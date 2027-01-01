<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F596 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 608, 0);
__storeI64($l13 + 600, 0);
__storeI64($l13 + 592, 0);
$l14 = ($l1 + 6304) & 0xFFFFFFFF;
$l15 = ($l1 + 5584) & 0xFFFFFFFF;
$t0 = __loadF64($l2 + 8);
$l16 = $t0;
$l17 = $l9 + $l16;
$t1 = __loadI64($l4 + 16);
$l18 = $t1;
$t2 = __loadI64($l4 + 8);
$l19 = $t2;
$l20 = $l19;
$t3 = __loadI32($l4);
$l21 = $t3;
$l4 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l20 === 0);
if ($t4) { break 2; }
__copy($__bloodpdfEngineM, ($l13 + 384) & 0xFFFFFFFF, $l4, 104);
do {
$t5 = ($l18 !== 0);
if ($t5) { break 1; }
F332::run(($l13 + 384) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + 488) & 0xFFFFFFFF, ($l13 + 384) & 0xFFFFFFFF, 104);
$t6 = __loadF64($l13 + 496);
F558::run(($l13 + 488) & 0xFFFFFFFF, 0.0, $l17 - $t6, $l15, $l14);
$l20 = __add64($l20, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t7 = __loadF64($l13 + 512);
$l17 = $l17 + $t7;
F409::run(($l13 + 592) & 0xFFFFFFFF, ($l13 + 488) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t8 = __loadI64(0 + 1298136);
$l20 = $t8;
$l22 = $l20 & 4294967295;
__storeI64(0 + 1298136, ((($l22 === 4294967295)) ? 4294967295 : (__add64($l22, 1))) | ($l20 & -4294967296));
F154::run($l21, ($l21) ? ((($l18 === 0)) ? $l19 : 0) : $l19, $l18);
__storeI6432(0 + 1298136, $l20);
do {
do {
$t9 = __loadI64($l5 + 8);
$l20 = $t9;
$t10 = (((int)(($l20 === 0))) === 0);
if ($t10) { break 1; }
$l4 = 1298368;
break 2;
} while (false);
$t11 = __loadI32($l5);
$l4 = $t11;
$t12 = __loadI64($l5 + 16);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l13 + 632, 0);
__storeI64($l13 + 624, $l20);
__storeI32($l13 + 620, 0);
__storeI32($l13 + 616, $l4);
F477::run(($l13 + 616) & 0xFFFFFFFF, $l20, $l20, 742105273);
$t14 = __loadI32($l13 + 616);
$l4 = $t14;
$t15 = __loadI64($l13 + 624);
$l18 = $t15;
$t16 = __loadI64($l13 + 632);
__storeI64($l5 + 16, $t16);
__storeI64($l5 + 8, $l18);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l4);
} while (false);
$l9 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l20 === 0);
if ($t17) { break 2; }
$t18 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
F558::run($l4, 0.0, $l9 - $t18, $l15, $l14);
$l20 = __add64($l20, -1);
$t19 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l9 = $l9 + $t19;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t20 = __loadF64($l2 + 16);
$l23 = $t20;
__storeF64($l13 + 24, $l23);
$t21 = __loadF64($l2);
$l24 = $t21;
__storeF64($l13 + 8, $l24);
__storeF64($l13 + 16, $l17);
__storeF64($l13 + 32, $l9 - $l17);
F145::run(($l13 + 280) & 0xFFFFFFFF, 8, ($l13 + 8) & 0xFFFFFFFF, $l7, $l8, 0, 0, $l5);
F409::run(($l13 + 592) & 0xFFFFFFFF, ($l13 + 280) & 0xFFFFFFFF);
$t22 = __loadI64($l6 + 16);
$l18 = $t22;
$t23 = __loadI64($l6 + 8);
$l19 = $t23;
$l20 = $l19;
$t24 = __loadI32($l6);
$l5 = $t24;
$l4 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l20 === 0);
if ($t25) { break 2; }
__copy($__bloodpdfEngineM, ($l13 + 72) & 0xFFFFFFFF, $l4, 104);
do {
$t26 = ($l18 !== 0);
if ($t26) { break 1; }
F332::run(($l13 + 72) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + 176) & 0xFFFFFFFF, ($l13 + 72) & 0xFFFFFFFF, 104);
$t27 = __loadF64($l13 + 184);
F558::run(($l13 + 176) & 0xFFFFFFFF, 0.0, $l9 - $t27, $l15, $l14);
$l20 = __add64($l20, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t28 = __loadF64($l13 + 200);
$l9 = $l9 + $t28;
F409::run(($l13 + 592) & 0xFFFFFFFF, ($l13 + 176) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t29 = __loadI64(0 + 1298136);
$l20 = $t29;
$l22 = $l20 & 4294967295;
__storeI64(0 + 1298136, ((($l22 === 4294967295)) ? 4294967295 : (__add64($l22, 1))) | ($l20 & -4294967296));
F154::run($l5, ($l5) ? ((($l18 === 0)) ? $l19 : 0) : $l19, $l18);
__storeI6432(0 + 1298136, $l20);
__storeF64($l13 + 56, $l23);
__storeF64($l13 + 40, $l24);
__storeF64($l13 + 48, $l16);
__storeF64($l13 + 64, $l10 + ($l9 - $l16));
F593::run($l0, $l1, $l2, ($l13 + 40) & 0xFFFFFFFF, ($l13 + 40) & 0xFFFFFFFF, $l11, $l12, ($l13 + 592) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l13 + 640) & 0xFFFFFFFF;
}
}
