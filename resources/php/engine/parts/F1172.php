<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1172 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l7 = 0;
do {
do {
$t0 = __loadF64($l1 + 2928);
$l8 = $t0;
$t1 = (((int)(($l8 <= (0.001)))) === 0);
if ($t1) { break 1; }
$l9 = 0;
break 2;
} while (false);
do {
do {
$t2 = __loadI328U($l1 + 3037);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l9 = 0;
$l2 = ((($l2 + $l4) + $l3) + $l6) + $l5;
$t4 = (((int)(($l2 <= (0.0)))) === 0);
if ($t4) { break 2; }
break 3;
} while (false);
$l9 = 0;
$t5 = ($l2 <= (0.0));
if ($t5) { break 2; }
} while (false);
$l9 = \unpack('q', \pack('e', (__fdiv($l2, $l8))))[1];
$l7 = 1;
} while (false);
__storeI64($l0 + 8, $l9);
__storeI64($l0, $l7);
}
}
