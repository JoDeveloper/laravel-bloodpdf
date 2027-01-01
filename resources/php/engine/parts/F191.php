<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F191 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 88, $l5);
__storeI64($l6 + 80, $l4);
__storeI32($l6 + 76, $l3);
__storeI32($l6 + 72, $l2);
F238::run(($l6 + 40) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI328U($l6 + 40);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l6 + 64);
$l7 = $t2;
$t3 = __loadI64($l6 + 56);
$l4 = $t3;
$t4 = __loadI32($l6 + 52);
$l3 = $t4;
$t5 = __loadI32($l6 + 48);
$l2 = $t5;
$t6 = ($l5 < 1);
if ($t6) { break 2; }
F64::run(($l6 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
F241::run(($l6 + 24) & 0xFFFFFFFF, $l1);
do {
$t7 = __loadI64($l6 + 24);
$t8 = ($t7 === 1);
if ($t8) { break 1; }
$l7 = $l5;
break 2;
} while (false);
$t9 = __loadI64($l6 + 32);
F210::run($l6, \unpack('e', \pack('q', $t9))[1]);
$t10 = __loadI64($l6 + 16);
$l7 = $t10;
$t11 = __loadI64($l6 + 8);
$l4 = $t11;
$t12 = __loadI32($l6 + 4);
$l3 = $t12;
$t13 = __loadI32($l6);
$l2 = $t13;
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F64::run(($l6 + 72) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l3);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
