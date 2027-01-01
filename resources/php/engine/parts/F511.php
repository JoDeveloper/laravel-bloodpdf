<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F511 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = $l2 - $l3;
do {
do {
do {
$t0 = (($l0 & 1) === 0);
if ($t0) { break 1; }
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$l2 = 0.0;
do {
$t2 = (((int)(($l3 >= (0.0)))) === 0);
if ($t2) { break 1; }
$l2 = $l3;
$t3 = ($l3 != (0.0));
if ($t3) { break 1; }
$l2 = 0.0;
} while (false);
$l2 = $l2 * (0.5);
__storeF64($l4 + 24, $l2);
$l0 = 8;
break 3;
} while (false);
$l2 = 0.0;
$l0 = 24;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l3 - $t4;
$t5 = (((int)(($l3 >= (0.0)))) === 0);
if ($t5) { break 2; }
$l2 = 0.0;
$t6 = ($l3 == (0.0));
if ($t6) { break 2; }
$l2 = $l3;
break 2;
} while (false);
$t7 = (($l1 & 1) === 0);
if ($t7) { break 2; }
$l2 = 0.0;
$l0 = 8;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l3 - $t8;
$t9 = (((int)(($l3 >= (0.0)))) === 0);
if ($t9) { break 1; }
$l2 = 0.0;
$t10 = ($l3 == (0.0));
if ($t10) { break 1; }
$l2 = $l3;
} while (false);
__storeF64((($l4 + $l0) & 0xFFFFFFFF), $l2);
} while (false);
}
}
