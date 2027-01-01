<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F909 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadI32($l10);
$l13 = $t0;
$l14 = ($l13 + 8) & 0xFFFFFFFF;
$t1 = __loadF64($l2 + 16);
$l15 = $t1;
$t2 = __loadF64($l2);
$l16 = $t2;
$t3 = __loadF64($l1 + 24);
$l17 = $t3;
$t4 = __loadF64($l2 + 8);
$l18 = $t4;
$t5 = __loadF64($l2 + 24);
$l19 = $t5;
$t6 = __loadF64($l1 + 16);
$l20 = $t6;
$t7 = __loadI64($l10 + 8);
$l21 = $t7;
$l22 = $l21;
$l23 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l22 === 0);
if ($t8) { break 2; }
$l22 = __add64($l22, -1);
$t9 = __loadF64($l14);
$t10 = F152::run($l23, $t9);
$l23 = $t10;
$l14 = ($l14 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l24 = ($l13 + 24) & 0xFFFFFFFF;
$l25 = $l5 + $l6;
$l26 = ($l20 + $l19) + $l18;
$l27 = 0;
$l13 = (($l21 === 0)) ? 1298368 : $l13;
$t11 = F910::run($l13, $l21, $l4, $l9);
$t12 = F152::run($t11, $l23);
$l28 = $t12;
$l29 = ($l17 + $l16) + $l15;
$t13 = F152::run(1.0, $l29);
$l17 = $t13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l28;
$t14 = ($l27 === 32);
if ($t14) { break 2; }
F911::run(($l12 + 8) & 0xFFFFFFFF, $l13, $l21, $l5, $l6, $l15, $l15 + $l17);
do {
do {
$t15 = __loadF64($l12 + 16);
$l9 = $t15;
$t16 = __loadF64($l12 + 8);
$l23 = $t16;
$t17 = ((($l9 - $l23) + (0.5)) >= $l26);
if ($t17) { break 1; }
$t18 = ($l23 != $l5);
if ($t18) { break 2; }
$t19 = ($l9 != $l25);
if ($t19) { break 2; }
} while (false);
do {
$t20 = (($l3 & 255) !== 1);
if ($t20) { break 1; }
$l5 = $l19 + $l23;
break 4;
} while (false);
$l5 = ($l9 - $l18) - $l20;
break 3;
} while (false);
$l9 = $l15 + (0.1);
$l28 = $l15 + (1000000000.0);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l24 + (__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l21 === $l22);
if ($t21) { break 2; }
$l22 = __add64($l22, 1);
$l2 = ($l14 + 4294967280) & 0xFFFFFFFF;
$t22 = __loadF64($l14);
$l23 = $t22;
$l14 = ($l14 + 40) & 0xFFFFFFFF;
$t23 = __loadF64($l2);
$l23 = $l23 + $t23;
$t24 = (((int)(($l23 > $l9))) === 0);
if ($t24) { continue 1; }
break;
}
$t25 = F157::run($l28, $l23);
$l28 = $t25;
continue 2;
} while (false);
break;
}
$l27 = ($l27 + 1) & 0xFFFFFFFF;
$t26 = (((int)(($l28 > ($l15 + (100000000.0))))) === 0);
if ($t26) { continue 1; }
break;
}
do {
$t27 = (($l3 & 255) !== 1);
if ($t27) { break 1; }
$l5 = $l5 + $l19;
break 2;
} while (false);
$l5 = ($l25 - $l18) - $l20;
} while (false);
$t28 = __loadF64($l1);
$t29 = __loadF64($l1 + 8);
F113::run($l0, $l1, $l5 - $t28, ($l16 + $l15) - $t29);
__storeI328($l12 + 56, $l3);
__storeF64($l12 + 48, $l29);
__storeF64($l12 + 40, $l26);
$t30 = __loadF64($l1 + 8);
__storeF64($l12 + 32, $t30 - $l16);
$t31 = __loadF64($l1);
__storeF64($l12 + 24, $t31 - $l19);
F912::run($l10, ($l12 + 24) & 0xFFFFFFFF);
F871::run($l0, $l1, $l6, $l7, $l8);
F114::run($l11, $l1);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
