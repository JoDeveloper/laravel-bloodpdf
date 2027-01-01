<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F267 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI32($l1);
$l5 = $t1;
do {
do {
do {
$t2 = __loadI64($l1 + 8);
$l6 = $t2;
$t3 = ($l6 !== 0);
if ($t3) { break 1; }
$l1 = 0;
$l7 = 1097345;
$t4 = ($l4 === 0);
if ($t4) { break 2; }
F85::run($l5);
$l3 = 0;
break 2;
} while (false);
F2595::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l6);
do {
do {
$t5 = __loadI64($l2 + 32);
$t6 = (((int)(($t5 === 0))) === 0);
if ($t6) { break 1; }
$l7 = $l5;
$l3 = $l6;
break 2;
} while (false);
$t7 = __loadI64($l2 + 40);
F2624::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l6, $t7);
$l1 = (int)(($l4 === 0));
$t8 = __loadI64($l2 + 24);
$l4 = $t8;
$t9 = __loadI64($l2 + 16);
$l3 = $t9;
$t10 = __loadI32($l2 + 8);
$l7 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
F85::run($l5);
} while (false);
$l1 = 0;
break 2;
} while (false);
$l4 = 0;
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
