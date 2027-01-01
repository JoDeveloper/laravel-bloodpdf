<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F900 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4 + 16, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l2 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
if (($addr = $l1 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t3;
$l8 = $l3 & 1;
$l1 = ($l8) ? $l5 : (($l7) ? $l5 : (($l2) ? $l6 : $l5));
__storeI32($l4 + 28, $l1);
$l5 = ($l8) ? $l6 : (($l2) ? $l6 : (($l7) ? $l5 : $l6));
__storeI32($l4 + 24, $l5);
F98::run($l4, 1061026, 38);
$l6 = $l3 | ((int)((($l1 & 16777215) === ($l5 & 16777215))));
do {
do {
$t4 = ($l3 ^ 4294967295) & 1;
if ($t4) { break 1; }
F905::run($l4, $l1 >> (24 & 31));
break 2;
} while (false);
do {
$t5 = $l6 & 1;
if ($t5) { break 1; }
F906::run($l4, ($l4 + 28) & 0xFFFFFFFF);
break 2;
} while (false);
F907::run($l4, ($l4 + 28) & 0xFFFFFFFF);
} while (false);
F98::run($l4, 1061018, 7);
do {
do {
$t6 = (($l3 & 1) === 0);
if ($t6) { break 1; }
F905::run($l4, $l5 >> (24 & 31));
break 2;
} while (false);
do {
$t7 = $l6 & 1;
if ($t7) { break 1; }
F906::run($l4, ($l4 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
F907::run($l4, ($l4 + 24) & 0xFFFFFFFF);
} while (false);
F98::run($l4, 1068020, 9);
$t8 = F903::run($l0, $l4);
$l3 = $t8;
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l3;
}
}
