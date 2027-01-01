<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2875 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3113::run(($l0 + 1048) & 0xFFFFFFFF);
F73::run(($l0 + 1112) & 0xFFFFFFFF);
F73::run(($l0 + 1136) & 0xFFFFFFFF);
F3187::run($l0);
F504::run(($l0 + 792) & 0xFFFFFFFF);
F2834::run(($l0 + 1160) & 0xFFFFFFFF);
F2834::run(($l0 + 1184) & 0xFFFFFFFF);
F503::run(($l0 + 1208) & 0xFFFFFFFF);
F2977::run(($l0 + 1232) & 0xFFFFFFFF);
F2834::run(($l0 + 1256) & 0xFFFFFFFF);
F2834::run(($l0 + 1280) & 0xFFFFFFFF);
F665::run(($l0 + 1304) & 0xFFFFFFFF);
F1790::run(($l0 + 1328) & 0xFFFFFFFF);
F505::run(($l0 + 920) & 0xFFFFFFFF);
F2482::run(($l0 + 1352) & 0xFFFFFFFF);
F2834::run(($l0 + 1376) & 0xFFFFFFFF);
F2834::run(($l0 + 1400) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 1440);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 1432);
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 1424) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t4 = __loadI32($l0 + 1424);
F2373::run(($l1 + 56) & 0xFFFFFFFF, $t4, $l2, $l2, 2, 2, 1);
$t5 = __loadI64($l1 + 56);
$l2 = $t5;
$t6 = __loadI64($l1 + 64);
$l4 = $t6;
$t7 = __loadI64($l1 + 72);
__storeI64($l0 + 1440, $t7);
__storeI64($l0 + 1432, $l4);
__storeI32($l0 + 1428, 0);
__storeI6432($l0 + 1424, $l2);
} while (false);
do {
$t8 = __loadI64($l0 + 1464);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
$t10 = __loadI64($l0 + 1456);
$l2 = $t10;
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l3 = ($l0 + 1448) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
$t12 = __loadI32($l0 + 1448);
F2373::run(($l1 + 32) & 0xFFFFFFFF, $t12, $l2, $l2, 8, 4, 1);
$t13 = __loadI64($l1 + 32);
$l2 = $t13;
$t14 = __loadI64($l1 + 40);
$l4 = $t14;
$t15 = __loadI64($l1 + 48);
__storeI64($l0 + 1464, $t15);
__storeI64($l0 + 1456, $l4);
__storeI32($l0 + 1452, 0);
__storeI6432($l0 + 1448, $l2);
} while (false);
F503::run(($l0 + 1472) & 0xFFFFFFFF);
F2835::run(($l0 + 1496) & 0xFFFFFFFF);
F2835::run(($l0 + 1520) & 0xFFFFFFFF);
F287::run(($l0 + 1544) & 0xFFFFFFFF);
do {
$t16 = __loadI64($l0 + 1584);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
do {
$t18 = __loadI64($l0 + 1576);
$l2 = $t18;
$t19 = ($l2 !== 0);
if ($t19) { break 1; }
$l0 = ($l0 + 1568) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t20 = __loadI32($l0 + 1568);
F2373::run(($l1 + 8) & 0xFFFFFFFF, $t20, $l2, $l2, 28, 4, 1);
$t21 = __loadI64($l1 + 8);
$l2 = $t21;
$t22 = __loadI64($l1 + 16);
$l4 = $t22;
$t23 = __loadI64($l1 + 24);
__storeI64($l0 + 1584, $t23);
__storeI64($l0 + 1576, $l4);
__storeI32($l0 + 1572, 0);
__storeI6432($l0 + 1568, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
}
}
