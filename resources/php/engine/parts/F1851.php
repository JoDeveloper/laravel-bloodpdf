<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1851 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$l3 = \abs($l1);
$t0 = (((int)(($l3 < (0.7853981633974482)))) === 0);
if ($t0) { break 1; }
do {
$t1 = ($l1 != (0.0));
if ($t1) { break 1; }
$l3 = 1.0;
break 3;
} while (false);
$t2 = F2750::run($l1, 0.0);
$l1 = $t2;
$t3 = F2749::run($l3, 0.0);
$l3 = $t3;
break 2;
} while (false);
do {
do {
do {
$t4 = (((int)(($l3 < (67108864.0)))) === 0);
if ($t4) { break 1; }
F2757::run(($l2 + 72) & 0xFFFFFFFF, $l1);
$t5 = __loadI328U($l2 + 88);
$t6 = ($t5 !== 1);
if ($t6) { break 2; }
$t7 = __loadI64($l2 + 80);
$t8 = __loadF64($l2 + 96);
$t9 = __loadF64($l2 + 104);
F2772::run($l2, $t7, $t8, $t9);
$t10 = __loadF64($l2 + 8);
$l3 = $t10;
$t11 = __loadF64($l2);
$l1 = $t11;
break 4;
} while (false);
$t12 = !__ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l1))[1]) << (1 & 63)));
if ($t12) { break 2; }
$l1 = NAN;
$l3 = NAN;
break 3;
} while (false);
$t13 = __loadF64($l2 + 72);
F2773::run(($l2 + 16) & 0xFFFFFFFF, $l1, $t13);
$t14 = __loadF64($l2 + 24);
$l3 = $t14;
$t15 = __loadF64($l2 + 16);
$l1 = $t15;
break 2;
} while (false);
F2758::run(($l2 + 48) & 0xFFFFFFFF, $l3);
$t16 = __loadI64($l2 + 48);
$t17 = __loadF64($l2 + 56);
$t18 = __loadF64($l2 + 64);
F2772::run(($l2 + 32) & 0xFFFFFFFF, $t16, $t17, $t18);
$t19 = __loadF64($l2 + 32);
$l3 = $t19;
$l1 = (($l1 < (0.0))) ? (-$l3) : $l3;
$t20 = __loadF64($l2 + 40);
$l3 = $t20;
} while (false);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
