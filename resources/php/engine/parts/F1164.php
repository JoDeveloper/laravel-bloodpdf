<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1164 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (($l2 > (0.5))) ? $l2 : (0.5);
do {
do {
do {
$l1 = $l1 & 255;
$t0 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 999;
if ($t0) { break 1; }
$t1 = ($l1 !== 3);
if ($t1) { break 2; }
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 5);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, 273278);
F89::run($l0, ($l3 + 152) & 0xFFFFFFFF);
$l5 = $l4 + $l4;
$l1 = (int)(($l2 >= (2.25)));
F94::run($l0, ($l1) ? $l5 : ($l4 * (3.0)));
F88::run($l0, 32);
F94::run($l0, ($l1) ? $l2 : $l5);
__storeI32($l3 + 128, 307270);
$l6 = 6;
$l1 = ($l3 + 128) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI32($l3 + 8, 307269);
$l6 = 7;
$l1 = ($l3 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t2 = ($l2 > (1.5));
if ($t2) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, 273278);
F89::run($l0, ($l3 + 56) & 0xFFFFFFFF);
F94::run($l0, $l4);
F88::run($l0, 32);
F94::run($l0, $l4);
__storeI32($l3 + 32, 307270);
$l6 = 6;
$l1 = ($l3 + 32) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l3 + 120, 0);
__storeI64($l3 + 112, 7);
__storeI32($l3 + 108, 0);
__storeI32($l3 + 104, 306342);
F89::run($l0, ($l3 + 104) & 0xFFFFFFFF);
F94::run($l0, $l4 + $l4);
__storeI32($l3 + 80, 307270);
$l6 = 6;
$l1 = ($l3 + 80) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, $l6);
__storeI32($l1 + 4, 0);
F89::run($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
