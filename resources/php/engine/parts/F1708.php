<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1708 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F157::run(($l4 + 240) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
do {
$t0 = __loadI328U($l4 + 240);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 264);
__storeI64($l4 + 232, $t2);
$t3 = __loadI64($l4 + 256);
__storeI64($l4 + 224, $t3);
$t4 = __loadI64($l4 + 248);
__storeI64($l4 + 216, $t4);
F59::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 88);
$l5 = $t5;
$t6 = __loadI64($l4 + 80);
$l6 = $t6;
$t7 = __loadI32($l4 + 76);
$l2 = $t7;
$t8 = __loadI32($l4 + 72);
$l3 = $t8;
do {
$t9 = __loadI64($l4 + 232);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 208, $l5);
__storeI64($l4 + 200, $l6);
__storeI32($l4 + 196, $l2);
__storeI32($l4 + 192, $l3);
$l7 = 0;
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, 1);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, 302843);
do {
do {
$t11 = F76::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$l8 = __shru64($l5, 56);
$l2 = (int)(($l5 < -6917529027641081856));
$t13 = __ltu64(1, (($l2) ? ($l8 & 30) : $l6));
if ($t13) { break 2; }
} while (false);
$t14 = ($l5 < 1);
if ($t14) { break 3; }
F61::run(($l4 + 192) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI32($l4 + 100, 0);
__storeI64($l4 + 112, (($l5 === 0)) ? 0 : -5764607523034234880);
__storeI32($l4 + 96, ($l2) ? (($l4 + 192) & 0xFFFFFFFF) : $l3);
$l5 = ($l2) ? ($l8 & 31) : $l6;
__storeI64($l4 + 104, $l5);
F308::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0, __add64($l5, -1), 1, 3779974415);
$t15 = __loadI64($l4 + 64);
__storeI64($l4 + 136, $t15);
$t16 = __loadI64($l4 + 56);
__storeI64($l4 + 128, $t16);
$t17 = __loadI64($l4 + 48);
__storeI64($l4 + 120, $t17);
F59::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
$t18 = __loadI64($l4 + 40);
$l5 = $t18;
__storeI64($l4 + 184, $l5);
$t19 = __loadI64($l4 + 32);
__storeI64($l4 + 176, $t19);
$t20 = __loadI64($l4 + 24);
__storeI64($l4 + 168, $t20);
do {
$t21 = __loadI64($l4 + 208);
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F61::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$t23 = __loadI64($l4 + 16);
$l7 = $t23;
$t24 = __loadI64($l4 + 8);
$l6 = $t24;
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$t26 = ($l6 !== 1);
if ($t26) { break 1; }
$l3 = (int)(((\unpack('e', \pack('q', $l7))[1]) > (0.0)));
$l5 = ($l3) ? $l7 : 0;
$l7 = $l3;
break 3;
} while (false);
$l7 = 0;
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l4 + 272) & 0xFFFFFFFF;
}
}
