<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F298 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F307::run(($l3 + 64) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI328U($l3 + 64);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 88);
$l4 = $t2;
$t3 = __loadI64($l3 + 80);
$l5 = $t3;
$t4 = __loadI32($l3 + 76);
$l1 = $t4;
$t5 = __loadI32($l3 + 72);
$l2 = $t5;
break 2;
} while (false);
F815::run(($l3 + 24) & 0xFFFFFFFF, $l1);
do {
$t6 = __loadI64($l3 + 24);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI64($l3 + 32);
F303::run($l3, \unpack('e', \pack('q', $t8))[1]);
$t9 = __loadI64($l3 + 16);
$l4 = $t9;
$t10 = __loadI64($l3 + 8);
$l5 = $t10;
$t11 = __loadI32($l3 + 4);
$l1 = $t11;
$t12 = __loadI32($l3);
$l2 = $t12;
break 2;
} while (false);
$t13 = __loadI64($l2 + 16);
$l4 = $t13;
__storeI64($l3 + 56, $l4);
$t14 = __loadI64($l2 + 8);
__storeI64($l3 + 48, $t14);
$t15 = __loadI64($l2);
__storeI64($l3 + 40, $t15);
do {
do {
$t16 = ($l4 > 0);
if ($t16) { break 1; }
$t17 = ($l4 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F179::run(($l3 + 40) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 56);
$l4 = $t18;
} while (false);
$t19 = __loadI64($l3 + 48);
$l5 = $t19;
$t20 = __loadI32($l3 + 44);
$l1 = $t20;
$t21 = __loadI32($l3 + 40);
$l2 = $t21;
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
