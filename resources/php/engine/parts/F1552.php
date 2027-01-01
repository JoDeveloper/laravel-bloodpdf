<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1552 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l3 = 0.0;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$l5 = 0.0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t1 - $l6) - $t3;
$t4 = (((int)(($l7 >= (0.0)))) === 0);
if ($t4) { break 1; }
$l5 = $l7;
$t5 = ($l7 != (0.0));
if ($t5) { break 1; }
$l5 = 0.0;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t8 - $l4) - $t9;
$t10 = (((int)(($l9 >= (0.0)))) === 0);
if ($t10) { break 1; }
$l3 = $l9;
$t11 = ($l9 != (0.0));
if ($t11) { break 1; }
$l3 = 0.0;
} while (false);
__storeF64($l0 + 24, $l3);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l7 + $l4);
__storeF64($l0, $l8 + $l6);
}
}
