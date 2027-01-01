<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1935 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0.0;
$l7 = 0.0;
do {
do {
$t0 = (((int)(($l1 <= (0.0)))) === 0);
if ($t0) { break 1; }
$l8 = 0.0;
$t1 = ($l2 <= (0.0));
if ($t1) { break 2; }
} while (false);
$l7 = 0.0;
do {
$t2 = (((int)(($l1 <= (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = F152::run($l2 + (1.0), $l4);
$t4 = F157::run($l6, $t3);
$l8 = $t4;
break 2;
} while (false);
$l8 = 0.0;
do {
$t5 = (((int)(($l2 <= (0.0)))) === 0);
if ($t5) { break 1; }
$t6 = F152::run($l1 + (1.0), $l3);
$t7 = F157::run($l5, $t6);
$l7 = $t7;
break 2;
} while (false);
$t8 = F157::run(__fdiv($l5, $l1), __fdiv($l6, $l2));
$l7 = $t8;
$l8 = $l2 * $l7;
$l7 = $l1 * $l7;
} while (false);
__storeF64($l0, $l7);
__storeF64($l0 + 8, $l8);
}
}
