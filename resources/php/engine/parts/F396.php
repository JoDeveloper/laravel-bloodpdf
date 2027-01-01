<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F396 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, 0);
$t0 = __loadI64($l1 + 32);
$l4 = $t0;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === $l4);
if ($t1) { break 2; }
$l6 = ($l5 & 0xFFFFFFFF);
$l5 = __add64($l5, 1);
$t2 = __loadI32($l1 + 24);
$l6 = ($t2 + (__mul32($l6, 920))) & 0xFFFFFFFF;
$l7 = ($l6 + 664) & 0xFFFFFFFF;
$t3 = __loadI64((($l6 + 680) & 0xFFFFFFFF));
$l8 = $t3;
$t4 = __loadI64((($l6 + 672) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t4;
$t5 = ($l10 === 0);
if ($t5) { continue 1; }
$l11 = ($l10 & 0xFFFFFFFF);
$t6 = __loadI32($l3 + 56);
$l6 = $t6;
$t7 = __loadI64($l3 + 64);
$l8 = $t7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === 0);
if ($t8) { break 2; }
do {
$t9 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l12 = $t9;
$t10 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t11 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t10) !== $l10);
if ($t11) { break 1; }
$t12 = __loadI32($l6);
$t13 = __loadI32($l7);
$t14 = F21::run(($l13) ? $l6 : $t12, ($l9) ? $l7 : $t13, $l11);
$t15 = ($t14 === 0);
if ($t15) { continue 4; }
} while (false);
$l8 = __add64($l8, -1);
$l6 = ($l6 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F367::run($l3, $l1, $l2, 1, $l7);
$t16 = __loadI64($l7 + 16);
$l8 = $t16;
__storeI64($l3 + 32, $l8);
$t17 = __loadI64($l7);
__storeI64($l3 + 16, $t17);
$t18 = __loadI64($l7 + 8);
__storeI64($l3 + 24, $t18);
$t19 = __loadF64($l3 + 8);
$l14 = $t19;
$t20 = __loadF64($l3);
$l15 = $t20;
do {
do {
$t21 = ($l8 > 0);
if ($t21) { break 1; }
$t22 = ($l8 !== -5764607523034234880);
if ($t22) { break 2; }
} while (false);
F73::run(($l3 + 16) & 0xFFFFFFFF);
} while (false);
__storeF64($l3 + 48, $l14);
__storeF64($l3 + 40, $l15);
$t23 = F74::run(($l3 + 56) & 0xFFFFFFFF, 40, 1589823039);
__copy($__bloodpdfEngineM, $t23, ($l3 + 16) & 0xFFFFFFFF, 40);
continue 1;
}
} while (false);
$t24 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t24);
$t25 = __loadI64($l3 + 64);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l3 + 56);
__storeI64($l0, $t26);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
