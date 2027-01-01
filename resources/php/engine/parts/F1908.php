<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1908 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$t2 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
do {
do {
do {
$l6 = ($l1 + 2176) & 0xFFFFFFFF;
$t3 = F381::run($l6, $l2);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$l2 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
F1342::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, 0);
$t5 = __loadI328U($l3 + 32);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
do {
do {
do {
$t7 = __loadI328U($l3 + 40);
$t8 = $t7;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } else { break 1; }
} while (false);
F289::run(($l3 + 40) & 0xFFFFFFFF);
break 4;
} while (false);
$l4 = 1;
__storeI328($l0 + 8, 1);
$t9 = __loadI64($l3 + 48);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l3 + 56);
__storeI64($l0 + 24, $t10);
$t11 = __loadI64($l3 + 64);
__storeI64($l0 + 32, $t11);
break 4;
} while (false);
$t12 = __loadI64($l2);
__storeI64($l3 + 8, $t12);
$t13 = __loadI64($l2 + 8);
__storeI64($l3 + 16, $t13);
$t14 = __loadI64($l2 + 16);
$l5 = $t14;
__storeI64($l3 + 24, $l5);
$l7 = ($l3 + 48) & 0xFFFFFFFF;
$t15 = __loadI32($l3 + 120);
$l2 = $t15;
do {
do {
$t16 = ($l5 > 0);
if ($t16) { break 1; }
$t17 = ($l5 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F73::run(($l3 + 8) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 24);
$l5 = $t18;
} while (false);
$t19 = __loadI32($l3 + 8);
$t20 = __loadI32($l3 + 12);
$t21 = __loadI64($l3 + 16);
F384::run($l6, $t19, $t20, $t21, $l5, $l2);
F623::run(($l1 + 3128) & 0xFFFFFFFF, $l7);
} while (false);
$t22 = __loadI32($l1 + 3128);
$l6 = $t22;
$t23 = __loadI64($l1 + 3136);
$l5 = $t23;
$t24 = F1684::run((($l5 === 0)) ? 1298368 : $l6, $l5, $l2);
$l8 = $t24;
$t25 = !__ltu64($l8, $l5);
if ($t25) { break 2; }
__storeI32($l0 + 32, $l2);
__storeI328($l0 + 8, 0);
$l2 = ($l6 + (__mul32((($l8 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t26 = __loadI32($l2 + 80);
__storeF64($l0 + 24, (float)$t26);
$t27 = __loadI32($l2 + 76);
__storeF64($l0 + 16, (float)$t27);
$l4 = 1;
break 2;
} while (false);
$l4 = 0;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
}
}
