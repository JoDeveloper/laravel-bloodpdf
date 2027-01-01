<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1464 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
F98::run(($l2 + 8) & 0xFFFFFFFF, 1093068, 24);
if (($addr = $l1) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F729::run(($l2 + 8) & 0xFFFFFFFF, __fdiv(((float)$t0), (1000.0)));
F98::run(($l2 + 8) & 0xFFFFFFFF, 1093504, 5);
if (($addr = $l1 + 2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F729::run(($l2 + 8) & 0xFFFFFFFF, __fdiv(((float)$t1), (1000.0)));
F98::run(($l2 + 8) & 0xFFFFFFFF, 1057417, 9);
do {
if (($addr = $l1 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 1; }
F98::run(($l2 + 8) & 0xFFFFFFFF, 1093133, 5);
do {
do {
$t4 = ($l1 <= 15);
if ($t4) { break 1; }
$l1 = 1055770;
$l3 = 7;
break 2;
} while (false);
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 255;
$t5 = __loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1235952);
$l1 = $t5;
$t6 = __loadI64((($l4 << (3 & 31)) & 0xFFFFFFFF) + 1235832);
$l3 = $t6;
} while (false);
F98::run(($l2 + 8) & 0xFFFFFFFF, $l1, $l3);
} while (false);
F98::run(($l2 + 8) & 0xFFFFFFFF, 1068101, 3);
$t7 = F903::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t7;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}
}
