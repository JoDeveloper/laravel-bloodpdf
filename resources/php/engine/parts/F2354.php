<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2354 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l0 + 5624);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l5 = ($l0 + 5616) & 0xFFFFFFFF;
do {
$t2 = __loadI64($l0 + 5672);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 6044);
$l7 = $t4;
$t5 = __loadI32($l0 + 5664);
$l8 = $t5;
do {
$t6 = __loadI64($l0 + 5680);
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l8);
F698::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 2006663973);
$t8 = __loadI32($l3 + 8);
$l8 = $t8;
$t9 = __loadI64($l3 + 16);
$l4 = $t9;
$t10 = __loadI64($l3 + 24);
__storeI64($l0 + 5680, $t10);
__storeI64($l0 + 5672, $l4);
__storeI32($l0 + 5668, 0);
__storeI32($l0 + 5664, $l8);
$t11 = __loadI64($l0 + 5624);
$l4 = $t11;
$t12 = ($l4 === 0);
if ($t12) { break 3; }
} while (false);
F1528::run(($l0 + 2808) & 0xFFFFFFFF, $l2);
$t13 = __loadI32($l0 + 5616);
$t14 = __loadI32($l0 + 3464);
F1046::run(($l8 + 280) & 0xFFFFFFFF, $l8, ($l0 + 3440) & 0xFFFFFFFF, ($l0 + 3376) & 0xFFFFFFFF, $t13, $l4, 0, $l4, $l1, $l2, 1298624, 0, 1298624, 0, 1298624, 0, 1298624, 0, 1298624, 0, $l7, 0, $t14);
F1047::run(0, 0, 0);
F455::run($l5, 0);
F1054::run($l8);
break 2;
} while (false);
$t15 = __loadI328U($l0 + 6044);
$l8 = $t15;
$l0 = ($l0 + 2808) & 0xFFFFFFFF;
F1528::run($l0, $l2);
F466::run($l0, $l1, $l2, $l5, $l8, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
