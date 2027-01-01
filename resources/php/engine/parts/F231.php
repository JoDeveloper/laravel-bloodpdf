<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F231 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
$t0 = __ltu64(9218868437227405311, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807));
if ($t0) { break 1; }
$l4 = 0;
__storeI64($l2 + 376, 0);
$l5 = 0;
__fill($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, 0, 256);
__storeI64($l2 + 112, 256);
__storeI32($l2 + 104, ($l2 + 120) & 0xFFFFFFFF);
F2607::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, $l1);
$l3 = 1097374;
do {
do {
$t1 = __loadI64($l2 + 376);
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
do {
$t3 = __ltu64(256, $l6);
if ($t3) { break 1; }
do {
$t4 = F2590::run(($l2 + 120) & 0xFFFFFFFF, $l6);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F644::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, $l6, 4247633103);
$t6 = __loadI64($l2 + 24);
$l6 = $t6;
$t7 = __loadI64($l2 + 16);
$l4 = $t7;
$t8 = __loadI32($l2 + 12);
$l5 = $t8;
$t9 = __loadI32($l2 + 8);
$l3 = $t9;
break 4;
} while (false);
F641::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, $l6);
$t10 = __loadI64($l2 + 48);
$l6 = $t10;
$t11 = __loadI64($l2 + 40);
$l4 = $t11;
$t12 = __loadI32($l2 + 36);
$l5 = $t12;
$t13 = __loadI32($l2 + 32);
$l3 = $t13;
break 3;
} while (false);
$t14 = F270::run($l6, 1, 4285984495);
$l7 = $t14;
__storeI64($l2 + 88, $l6);
$l8 = ($l7 & 0xFFFFFFFF);
__storeI32($l2 + 80, $l8);
$l4 = 0;
__storeI64($l2 + 96, 0);
F2607::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, $l1);
do {
$t15 = __loadI64($l2 + 96);
$l9 = $t15;
$t16 = ($l9 !== 0);
if ($t16) { break 1; }
F85::run($l7 & 4294967295);
break 2;
} while (false);
do {
$l4 = (__ltu64($l9, $l6)) ? $l9 : $l6;
$t17 = F2590::run($l8, $l4);
$t18 = $t17 & 1;
if ($t18) { break 1; }
F641::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l4);
$t19 = __loadI64($l2 + 72);
$l6 = $t19;
$t20 = __loadI64($l2 + 64);
$l4 = $t20;
$t21 = __loadI32($l2 + 60);
$l5 = $t21;
$t22 = __loadI32($l2 + 56);
$l3 = $t22;
F85::run($l7 & 4294967295);
break 3;
} while (false);
$l3 = $l8;
break 2;
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 24, $l6);
__storeI64($l0 + 16, $l4);
__storeI32($l0 + 12, $l5);
__storeI32($l0 + 8, $l3);
$l3 = 2;
} while (false);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 384) & 0xFFFFFFFF;
}
}
