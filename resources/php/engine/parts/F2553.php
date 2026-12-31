<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2553 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F2518::run(($l0 + 840) & 0xFFFFFFFF);
F179::run(($l0 + 904) & 0xFFFFFFFF);
F179::run(($l0 + 928) & 0xFFFFFFFF);
F2554::run($l0);
F988::run(($l0 + 712) & 0xFFFFFFFF);
F2555::run(($l0 + 952) & 0xFFFFFFFF);
F2555::run(($l0 + 976) & 0xFFFFFFFF);
F853::run(($l0 + 1000) & 0xFFFFFFFF);
F2278::run(($l0 + 1024) & 0xFFFFFFFF);
F2555::run(($l0 + 1048) & 0xFFFFFFFF);
F2555::run(($l0 + 1072) & 0xFFFFFFFF);
F822::run(($l0 + 1096) & 0xFFFFFFFF);
F601::run(($l0 + 1120) & 0xFFFFFFFF);
F2397::run(($l0 + 1144) & 0xFFFFFFFF);
F2555::run(($l0 + 1168) & 0xFFFFFFFF);
F2555::run(($l0 + 1192) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 1232);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 1224);
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 1216) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t4 = __loadI32($l0 + 1216);
F2228::run(($l1 + 56) & 0xFFFFFFFF, $t4, $l2, $l2, 2, 2, 1);
$t5 = __loadI64($l1 + 56);
$l2 = $t5;
$t6 = __loadI64($l1 + 64);
$l4 = $t6;
$t7 = __loadI64($l1 + 72);
__storeI64($l0 + 1232, $t7);
__storeI64($l0 + 1224, $l4);
__storeI32($l0 + 1220, 0);
__storeI6432($l0 + 1216, $l2);
} while (false);
do {
$t8 = __loadI64($l0 + 1256);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
$t10 = __loadI64($l0 + 1248);
$l2 = $t10;
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l3 = ($l0 + 1240) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t12 = __loadI32($l0 + 1240);
F2228::run(($l1 + 32) & 0xFFFFFFFF, $t12, $l2, $l2, 8, 4, 1);
$t13 = __loadI64($l1 + 32);
$l2 = $t13;
$t14 = __loadI64($l1 + 40);
$l4 = $t14;
$t15 = __loadI64($l1 + 48);
__storeI64($l0 + 1256, $t15);
__storeI64($l0 + 1248, $l4);
__storeI32($l0 + 1244, 0);
__storeI6432($l0 + 1240, $l2);
} while (false);
F853::run(($l0 + 1264) & 0xFFFFFFFF);
F2398::run(($l0 + 1288) & 0xFFFFFFFF);
F663::run(($l0 + 1312) & 0xFFFFFFFF);
do {
$t16 = __loadI64($l0 + 1352);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
do {
$t18 = __loadI64($l0 + 1344);
$l2 = $t18;
$t19 = ($l2 !== 0);
if ($t19) { break 1; }
$l0 = ($l0 + 1336) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t20 = __loadI32($l0 + 1336);
F2228::run(($l1 + 8) & 0xFFFFFFFF, $t20, $l2, $l2, 20, 4, 1);
$t21 = __loadI64($l1 + 8);
$l2 = $t21;
$t22 = __loadI64($l1 + 16);
$l4 = $t22;
$t23 = __loadI64($l1 + 24);
__storeI64($l0 + 1352, $t23);
__storeI64($l0 + 1344, $l4);
__storeI32($l0 + 1340, 0);
__storeI6432($l0 + 1336, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
}
}
