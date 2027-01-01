<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2895 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3175::run(($l0 + 1048) & 0xFFFFFFFF);
F73::run(($l0 + 1112) & 0xFFFFFFFF);
F73::run(($l0 + 1136) & 0xFFFFFFFF);
F3264::run($l0);
F501::run(($l0 + 792) & 0xFFFFFFFF);
F2842::run(($l0 + 1160) & 0xFFFFFFFF);
F2842::run(($l0 + 1184) & 0xFFFFFFFF);
F500::run(($l0 + 1208) & 0xFFFFFFFF);
F3014::run(($l0 + 1232) & 0xFFFFFFFF);
F2842::run(($l0 + 1256) & 0xFFFFFFFF);
F2842::run(($l0 + 1280) & 0xFFFFFFFF);
F725::run(($l0 + 1304) & 0xFFFFFFFF);
F994::run(($l0 + 1328) & 0xFFFFFFFF);
F502::run(($l0 + 920) & 0xFFFFFFFF);
F2484::run(($l0 + 1352) & 0xFFFFFFFF);
F2842::run(($l0 + 1376) & 0xFFFFFFFF);
F2842::run(($l0 + 1400) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 1424) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 1424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 56) & 0xFFFFFFFF, $t4, $l2, $l2, 2, 2, 1);
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1440, $t7);
__storeI64($l0 + 1432, $l4);
__storeI32($l0 + 1428, 0);
__storeI6432($l0 + 1424, $l2);
} while (false);
do {
if (($addr = $l0 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
if (($addr = $l0 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l3 = ($l0 + 1448) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 1448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 32) & 0xFFFFFFFF, $t12, $l2, $l2, 8, 4, 1);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1464, $t15);
__storeI64($l0 + 1456, $l4);
__storeI32($l0 + 1452, 0);
__storeI6432($l0 + 1448, $l2);
} while (false);
F500::run(($l0 + 1472) & 0xFFFFFFFF);
F2843::run(($l0 + 1496) & 0xFFFFFFFF);
F2843::run(($l0 + 1520) & 0xFFFFFFFF);
F284::run(($l0 + 1544) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
do {
if (($addr = $l0 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t18;
$t19 = ($l2 !== 0);
if ($t19) { break 1; }
$l0 = ($l0 + 1568) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 8) & 0xFFFFFFFF, $t20, $l2, $l2, 28, 4, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t22;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1584, $t23);
__storeI64($l0 + 1576, $l4);
__storeI32($l0 + 1572, 0);
__storeI6432($l0 + 1568, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
}
}
