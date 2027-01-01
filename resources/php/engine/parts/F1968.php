<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1968 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
$t1 = ($l10 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t2;
$t3 = ($l11 < 2);
if ($t3) { break 1; }
if (($addr = $l1 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
do {
do {
$t6 = ($l11 !== 2);
if ($t6) { break 1; }
F1413::run(($l9 + 24) & 0xFFFFFFFF, $l2);
F1842::run($l0, ($l9 + 24) & 0xFFFFFFFF, 0);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, $l3, $t7);
break 2;
} while (false);
F1413::run($l9, $l2);
F1842::run($l0, $l9, 0);
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t8;
$t9 = (((int)(($l12 > $l10))) === 0);
if ($t9) { break 1; }
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t10;
$t11 = (((int)(($l13 > $l10))) === 0);
if ($t11) { break 1; }
__storeF64($l9 + 136, $l13 - $l10);
__storeF64($l9 + 128, $l12 - $l10);
$l8 = $l10 * (0.5);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 120, $l8 + $t12);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 112, $l8 + $t13);
F1401::run(($l9 + 48) & 0xFFFFFFFF, $l4, $l8);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1834::run($l0, ($l9 + 112) & 0xFFFFFFFF, ($l9 + 48) & 0xFFFFFFFF, $t14, $l10, $l11);
break 2;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1970::run($l0, $l5, $l6, $l7, $l8, $t15, $l10, $l11);
} while (false);
F1409::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 144) & 0xFFFFFFFF;
}
}
