<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2103 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 <= (0.0));
if ($t3) { break 1; }
if (($addr = $l5 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 255) === 0);
if ($t5) { break 1; }
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
F98::run($l2, 1093816, 32);
F2106::run($l2, $l6 * (4.166666667249075E-8));
F98::run($l2, 1094045, 4);
} while (false);
do {
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F1119::run($l3, $l2);
F98::run($l2, 1094917, 14);
} while (false);
__fill($__bloodpdfEngineM, $l7, 0, 64);
__storeI64($l7 + 40, -4647714812233515008);
__storeI64($l7 + 32, -4647714812233515008);
F1432::run($l0, $l1, $l2, $l3, $l4, $l7, $l5, $l6);
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F98::run($l2, 1094912, 4);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
