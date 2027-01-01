<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1418 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
$l5 = 0.0;
$l6 = 1.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 1.0;
break 2;
} while (false);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
} while (false);
__storeF64($l4 + 40, $l8);
__storeF64($l4 + 16, $l5);
__storeF64($l4 + 32, $l6);
__storeF64($l4 + 8, $l10);
__storeF64($l4 + 48, $l9);
__storeF64($l4 + 24, $l7);
F1429::run(($l4 + 80) & 0xFFFFFFFF, $l1, ($l4 + 8) & 0xFFFFFFFF);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 0);
F904::run(($l4 + 56) & 0xFFFFFFFF, 1220888, $l2);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1060547, 10);
F1468::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1067936, 4);
$t8 = F903::run($l0, ($l4 + 56) & 0xFFFFFFFF);
$l3 = $t8;
if (($addr = $l1 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t9;
$t10 = F74::run(($l1 + 144) & 0xFFFFFFFF, 4, 77876215);
__storeI32($t10, $l3);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l2;
}
}
