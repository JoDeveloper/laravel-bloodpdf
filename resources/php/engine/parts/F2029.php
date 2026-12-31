<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2029 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 > 0);
if ($t0) { break 1; }
$t1 = ($l3 !== -5764607523034234880);
if ($t1) { break 2; }
} while (false);
do {
$t2 = (((int)(($l2 === 0))) === 0);
if ($t2) { break 1; }
$l1 = 0;
$l2 = 0;
$l3 = 0;
break 2;
} while (false);
do {
$t3 = __ltu64(23, $l2);
if ($t3) { break 1; }
F2030::run($l4, $l1, $l2);
$t4 = __loadI64($l4 + 16);
$l3 = $t4;
$t5 = __loadI64($l4 + 8);
$l2 = $t5;
$t6 = __loadI64($l4);
$l1 = $t6;
break 2;
} while (false);
F2031::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
$t7 = __loadI64($l4 + 40);
$l3 = $t7;
$t8 = __loadI64($l4 + 32);
$l2 = $t8;
$t9 = __loadI64($l4 + 24);
$l1 = $t9;
} while (false);
__storeI64($l0, $l1);
__storeI64($l0 + 8, $l2);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
