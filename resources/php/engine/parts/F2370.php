<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2370 {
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
$l11 = 0.0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 120) & 0xFFFFFFFF, $l2, 1243920);
$t0 = F195::run(($l4 + 120) & 0xFFFFFFFF, 0.0);
$l5 = $t0;
do {
if (($addr = $l4 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F178::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
F182::run(($l4 + 64) & 0xFFFFFFFF, $l2, 1243992);
$t5 = F195::run(($l4 + 64) & 0xFFFFFFFF, 0.0);
$l8 = $t5;
do {
if (($addr = $l4 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 < 2);
if ($t7) { break 1; }
F178::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
$l5 = $l5 * $l7;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
F182::run(($l4 + 8) & 0xFFFFFFFF, $l2, 1234080);
$l8 = $l10 * ((1.0) - $l8);
$t10 = F195::run(($l4 + 8) & 0xFFFFFFFF, 0.0);
$l11 = $t10;
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 < 2);
if ($t12) { break 1; }
F178::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$l12 = $l6 + $l5;
$l5 = $l9 + $l8;
do {
do {
$t13 = (($l1 & 1) === 0);
if ($t13) { break 1; }
$l6 = $l6 + ($l7 * $l11);
$l7 = $l12;
break 2;
} while (false);
$l6 = $l9 + ($l10 * ((1.0) - $l11));
$l7 = $l5;
$l5 = $l12;
} while (false);
__storeF64($l0 + 16, $l6);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
