<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1549 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = F1590::run($l2);
$l3 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$t3 = F1590::run($l4);
$l5 = $t3;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F1590::run($l2 + $t4);
$l6 = $t5;
$l2 = 0.0;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = F1590::run($l4 + $t6);
$l7 = $t7;
$l4 = 0.0;
do {
$l6 = $l6 - $l3;
$t8 = (((int)(($l6 >= (0.0)))) === 0);
if ($t8) { break 1; }
$l4 = $l6;
$t9 = ($l6 != (0.0));
if ($t9) { break 1; }
$l4 = 0.0;
} while (false);
do {
$l6 = $l7 - $l5;
$t10 = (((int)(($l6 >= (0.0)))) === 0);
if ($t10) { break 1; }
$l2 = $l6;
$t11 = ($l6 != (0.0));
if ($t11) { break 1; }
$l2 = 0.0;
} while (false);
__storeF64($l0 + 24, $l2);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l3);
}
}
