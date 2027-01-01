<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1439 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
do {
$l5 = $l2 + $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l5 + $t0;
$t1 = (((int)(($l6 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l4 = $l6;
$t2 = ($l6 != (0.0));
if ($t2) { break 1; }
$l4 = 0.0;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l5 + $t5;
$t6 = (((int)(($l5 >= (0.0)))) === 0);
if ($t6) { break 1; }
$l3 = $l5;
$t7 = ($l5 != (0.0));
if ($t7) { break 1; }
$l3 = 0.0;
} while (false);
__storeF64($l0 + 24, $l3);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l6 - $l2);
__storeF64($l0, $l7 - $l2);
}
}
