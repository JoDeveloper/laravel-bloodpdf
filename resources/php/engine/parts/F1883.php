<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1883 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l1 + 4294967240) & 0xFFFFFFFF;
$l4 = 1.0E+18;
$l5 = -1.0E+18;
$l6 = 0;
$l7 = 0;
$l8 = -1.0E+18;
$l9 = 1.0E+18;
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l3 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === $l7);
if ($t1) { break 3; }
$l7 = __add64($l7, 1);
do {
$l1 = ($l1 + 56) & 0xFFFFFFFF;
$t2 = __loadI328U($l1);
$t3 = $t2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { continue 2; } else { break 1; }
} while (false);
break;
}
$t4 = __loadF64($l1 + 16);
$l10 = $t4;
$l5 = (($l10 > $l5)) ? $l10 : $l5;
$t5 = __loadF64($l1 + 8);
$l11 = $t5;
$l8 = (($l11 > $l8)) ? $l11 : $l8;
$l4 = (($l10 < $l4)) ? $l10 : $l4;
$l9 = (($l11 < $l9)) ? $l11 : $l9;
$l6 = 1;
continue 3;
} while (false);
$l6 = 1;
$t6 = __loadF64($l1 + 8);
$l10 = $t6;
$t7 = __loadF64($l1 + 24);
$l11 = $t7;
$t8 = __loadF64($l1 + 40);
$l12 = $t8;
$t9 = F157::run($l11, $l12);
$t10 = F157::run($l10, $t9);
$t11 = F157::run($l9, $t10);
$l9 = $t11;
$t12 = __loadF64($l1 + 16);
$l13 = $t12;
$t13 = __loadF64($l1 + 32);
$l14 = $t13;
$t14 = __loadF64($l1 + 48);
$l15 = $t14;
$t15 = F157::run($l14, $l15);
$t16 = F157::run($l13, $t15);
$t17 = F157::run($l4, $t16);
$l4 = $t17;
$t18 = F152::run($l11, $l12);
$t19 = F152::run($l10, $t18);
$t20 = F152::run($l8, $t19);
$l8 = $t20;
$t21 = F152::run($l14, $l15);
$t22 = F152::run($l13, $t21);
$t23 = F152::run($l5, $t22);
$l5 = $t23;
continue 2;
} while (false);
break;
}
do {
$t24 = $l6 & 1;
if ($t24) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l9);
__storeF64($l0 + 24, $l5 - $l4);
__storeF64($l0 + 16, $l8 - $l9);
}
}
