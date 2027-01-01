<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2016 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI64($l3 + 16);
$l11 = $t0;
$t1 = __loadI64($l3 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
$l13 = ($l12) ? ((__shru64($l11, 56)) & 31) : $t1;
$l14 = ($l13 & 0xFFFFFFFF);
$t2 = __loadI32($l3);
$l15 = ($l12) ? $l3 : $t2;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l1);
$l12 = $t4;
F816::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l12);
$t5 = __loadI64($l10 + 64);
$l16 = $t5;
__storeI64($l10 + 112, $l16);
$t6 = __loadI64($l10 + 56);
__storeI64($l10 + 104, $t6);
$t7 = __loadI64($l10 + 48);
__storeI64($l10 + 96, $t7);
F1706::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF);
__storeI32($l10 + 76, 0);
$t8 = __loadI64($l10 + 40);
$l11 = $t8;
__storeI64($l10 + 88, $l11);
$t9 = __loadI64($l10 + 32);
$l17 = $t9;
__storeI64($l10 + 80, $l17);
$t10 = __loadI32($l10 + 24);
$l18 = $t10;
__storeI32($l10 + 72, $l18);
do {
$t11 = ($l16 < 1);
if ($t11) { break 1; }
F64::run(($l10 + 96) & 0xFFFFFFFF);
} while (false);
$l19 = (int)(($l11 < -6917529027641081856));
$l16 = ($l19) ? ((__shru64($l11, 56)) & 31) : $l17;
$l3 = (int)(($l16 === $l13));
do {
$t12 = ($l16 !== $l13);
if ($t12) { break 1; }
$t13 = ($l13 === 0);
if ($t13) { break 1; }
$t14 = F21::run(($l19) ? (($l10 + 72) & 0xFFFFFFFF) : $l18, $l15, $l14);
$l3 = (int)(($t14 === 0));
} while (false);
do {
$t15 = ($l11 < 1);
if ($t15) { break 1; }
F64::run(($l10 + 72) & 0xFFFFFFFF);
} while (false);
do {
do {
$t16 = ($l3 === 0);
if ($t16) { break 1; }
F1861::run(($l10 + 120) & 0xFFFFFFFF, $l0, $l12, $l4);
$t17 = __loadI328U($l10 + 120);
$t18 = $t17;
if ($t18) { break 2; }
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t19 = __loadI64($l10 + 144);
__storeI64($l10 + 168, $t19);
$t20 = __loadI64($l10 + 136);
__storeI64($l10 + 160, $t20);
$t21 = __loadI64($l10 + 128);
__storeI64($l10 + 152, $t21);
$t22 = $l5 & 1;
if ($t22) { break 2; }
$t23 = F2008::run(($l10 + 152) & 0xFFFFFFFF, $l8);
$l8 = $t23;
$t24 = __loadI64($l10 + 168);
$t25 = ($t24 > 0);
if ($t25) { break 3; }
break 4;
} while (false);
$l8 = ($l5 & 1) ? $l7 : $l8;
break 3;
} while (false);
$t26 = __loadF64($l0 + 264);
F1949::run(($l10 + 8) & 0xFFFFFFFF, ($l10 + 152) & 0xFFFFFFFF, $l6, $l9, $t26);
$t27 = __loadI64($l10 + 16);
$l11 = $t27;
$t28 = __loadI64($l10 + 8);
$l2 = $t28;
do {
$t29 = __loadI64($l10 + 168);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l10 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = (($l2 === 0)) ? $l7 : (\unpack('e', \pack('q', $l11))[1]);
break 2;
} while (false);
F64::run(($l10 + 152) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
return $l8;
}
}
