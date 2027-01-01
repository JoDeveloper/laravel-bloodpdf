<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1583 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F673::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1246968);
$l4 = 0;
do {
do {
$t0 = __loadI328U($l3 + 208);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 232);
__storeI64($l3 + 200, $t2);
$t3 = __loadI64($l3 + 224);
__storeI64($l3 + 192, $t3);
$t4 = __loadI64($l3 + 216);
__storeI64($l3 + 184, $t4);
F65::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 80);
$l5 = $t5;
$t6 = __loadI64($l3 + 72);
$l6 = $t6;
$t7 = __loadI32($l3 + 68);
$l1 = $t7;
$t8 = __loadI32($l3 + 64);
$l2 = $t8;
do {
$t9 = __loadI64($l3 + 200);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 176, $l5);
__storeI64($l3 + 168, $l6);
__storeI32($l3 + 164, $l1);
__storeI32($l3 + 160, $l2);
do {
do {
$t11 = F832::run(($l3 + 160) & 0xFFFFFFFF, 1246560);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$l7 = __shru64($l5, 56);
$l1 = (int)(($l5 < -6917529027641081856));
$t13 = __ltu64(1, (($l1) ? ($l7 & 30) : $l6));
if ($t13) { break 2; }
} while (false);
$t14 = ($l5 < 1);
if ($t14) { break 2; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI32($l3 + 92, 0);
__storeI64($l3 + 104, (($l5 === 0)) ? 0 : -5764607523034234880);
__storeI32($l3 + 88, ($l1) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
$l5 = ($l1) ? ($l7 & 31) : $l6;
__storeI64($l3 + 96, $l5);
F524::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 0, __add64($l5, -1), 1, 3779974415);
$t15 = __loadI64($l3 + 56);
__storeI64($l3 + 128, $t15);
$t16 = __loadI64($l3 + 48);
__storeI64($l3 + 120, $t16);
$t17 = __loadI64($l3 + 40);
__storeI64($l3 + 112, $t17);
F65::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 32);
$l5 = $t18;
__storeI64($l3 + 152, $l5);
$t19 = __loadI64($l3 + 24);
__storeI64($l3 + 144, $t19);
$t20 = __loadI64($l3 + 16);
__storeI64($l3 + 136, $t20);
do {
$t21 = __loadI64($l3 + 176);
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
F834::run($l3, ($l3 + 136) & 0xFFFFFFFF);
$t23 = __loadI64($l3 + 8);
$l6 = $t23;
$t24 = __loadI64($l3);
$l7 = $t24;
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
$l5 = 0;
$t26 = ($l7 !== 1);
if ($t26) { break 2; }
$l2 = (int)(((\unpack('e', \pack('q', $l6))[1]) > (0.0)));
$l5 = ($l2) ? $l6 : 0;
$l4 = $l2;
break 2;
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
