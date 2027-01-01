<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1940 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1943::run(($l4 + 88) & 0xFFFFFFFF, $l1);
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF, 40);
F1944::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
do {
do {
do {
$t0 = __loadI328U($l4 + 24);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 104);
$l5 = $t2;
$l6 = 0;
__storeI64($l4 + 104, 0);
__storeI64($l4 + 64, $l5);
$t3 = __loadI64($l4 + 112);
$l5 = $t3;
__storeI64($l4 + 112, 0);
__storeI64($l4 + 72, $l5);
$t4 = __loadI64($l4 + 120);
$l5 = $t4;
__storeI64($l4 + 120, 0);
__storeI64($l4 + 80, $l5);
do {
$t5 = __loadF64($l4 + 96);
$t6 = (((int)(($t5 < (0.0)))) === 0);
if ($t6) { break 1; }
$t7 = __loadI64($l4 + 80);
$t8 = ($t7 < 1);
if ($t8) { break 3; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t9 = __loadI64($l4 + 80);
$l6 = $t9;
$t10 = __loadI64($l4 + 72);
$t11 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t10) === 0);
if ($t11) { break 1; }
$t12 = F386::run(1226968, ($l4 + 64) & 0xFFFFFFFF);
$l7 = $t12;
do {
$t13 = ($l6 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
$l5 = 0;
$t14 = $l7 & 1;
if ($t14) { break 2; }
break 5;
} while (false);
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
F1945::run(($l4 + 8) & 0xFFFFFFFF, $l1, 0.0, $l2, $l3);
$t16 = __loadF64($l4 + 16);
$t17 = __loadI64($l4 + 8);
$l5 = (($t17 === 0)) ? 0 : (\unpack('q', \pack('e', ($t16 * (0.75))))[1]);
$l6 = 1;
break 3;
} while (false);
$l6 = 0;
$t18 = __loadI328U($l4 + 88);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F1946::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
