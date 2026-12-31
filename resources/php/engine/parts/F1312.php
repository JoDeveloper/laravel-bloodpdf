<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1312 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l2 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
$t0 = __ltu64(9218868437227405311, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807));
if ($t0) { break 1; }
__storeI64($l2 + 632, 0);
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === 256);
if ($t1) { break 2; }
__storeI328((((($l2 + 80) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), 0);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 376) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF, 256);
__storeI64($l2 + 368, 256);
__storeI32($l2 + 360, ($l2 + 376) & 0xFFFFFFFF);
F2060::run(($l2 + 360) & 0xFFFFFFFF, ($l2 + 632) & 0xFFFFFFFF, $l1);
$l4 = 0;
$l5 = 0;
$l3 = 309776;
do {
do {
$t2 = __loadI64($l2 + 632);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
do {
$t4 = __ltu64(256, $l6);
if ($t4) { break 1; }
do {
$t5 = F2045::run(($l2 + 376) & 0xFFFFFFFF, $l6);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
F1443::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, $l6, 4247633103);
$t7 = __loadI64($l2 + 24);
$l6 = $t7;
$t8 = __loadI64($l2 + 16);
$l4 = $t8;
$t9 = __loadI32($l2 + 12);
$l5 = $t9;
$t10 = __loadI32($l2 + 8);
$l3 = $t10;
break 4;
} while (false);
F598::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, $l6);
$t11 = __loadI64($l2 + 48);
$l6 = $t11;
$t12 = __loadI64($l2 + 40);
$l4 = $t12;
$t13 = __loadI32($l2 + 36);
$l5 = $t13;
$t14 = __loadI32($l2 + 32);
$l3 = $t14;
break 3;
} while (false);
$t15 = F721::run($l6, 1, 4119502319);
$l7 = $t15;
__storeI64($l2 + 344, $l6);
$l8 = ($l7 & 0xFFFFFFFF);
__storeI32($l2 + 336, $l8);
$l4 = 0;
__storeI64($l2 + 352, 0);
F2060::run(($l2 + 336) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF, $l1);
do {
$t16 = __loadI64($l2 + 352);
$l9 = $t16;
$t17 = ($l9 !== 0);
if ($t17) { break 1; }
F70::run($l7 & 4294967295);
break 2;
} while (false);
do {
$l4 = (__ltu64($l9, $l6)) ? $l9 : $l6;
$t18 = F2045::run($l8, $l4);
$t19 = $t18 & 1;
if ($t19) { break 1; }
F598::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l4);
$t20 = __loadI64($l2 + 72);
$l6 = $t20;
$t21 = __loadI64($l2 + 64);
$l4 = $t21;
$t22 = __loadI32($l2 + 60);
$l5 = $t22;
$t23 = __loadI32($l2 + 56);
$l3 = $t23;
F70::run($l7 & 4294967295);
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
$__bloodpdfEngineG0 = ($l2 + 640) & 0xFFFFFFFF;
}
}
