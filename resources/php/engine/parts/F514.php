<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F514 {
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
$t2 = F152::run(0.0, $l3);
$l3 = $t2 * (0.5);
__storeF64($l4 + 24, $l3);
$l0 = 8;
break 3;
} while (false);
$l0 = 24;
$t3 = __loadF64($l4 + 8);
$t4 = F152::run(0.0, $l3 - $t3);
$l3 = $t4;
break 2;
} while (false);
$t5 = (($l1 & 1) === 0);
if ($t5) { break 2; }
$l0 = 8;
$t6 = __loadF64($l4 + 24);
$t7 = F152::run(0.0, $l3 - $t6);
$l3 = $t7;
} while (false);
__storeF64((($l4 + $l0) & 0xFFFFFFFF), $l3);
} while (false);
}
}
