<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F894 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l13 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F895::run(($l13 + 13) & 0xFFFFFFFF, $l3, $l4);
do {
do {
if (($addr = $l13 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
do {
if (($addr = $l13 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l13 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l11 = __fdiv(((float)$t4), (255.0));
$t5 = F896::run($l1, $l2, $l11, 1.0);
$l3 = $t5;
__storeI328((($l0 + 3) & 0xFFFFFFFF), 0);
__storeI3216($l0 + 1, 0);
__storeF64($l0 + 16, $l11);
__storeI64($l0 + 8, 1);
__storeI32($l0 + 4, $l3);
__storeI328($l0, 1);
break 2;
} while (false);
$t6 = F897::run($l1, $l3, $l4, 1);
$t7 = F898::run($l1, $l5, 1, $l6, $l7, $t6);
$t8 = F899::run($l1, $l2, $t7, $l8, $l9, $l10, $l11, $l12);
$l3 = $t8;
__storeI328((($l0 + 3) & 0xFFFFFFFF), 0);
__storeI3216($l0 + 1, 0);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 4, $l3);
__storeI328($l0, 1);
__storeI64($l0 + 16, 0);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 16) & 0xFFFFFFFF;
}
}
