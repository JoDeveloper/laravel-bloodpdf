<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1975 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F856::run($l9, $l0, $l7, $l8);
$t0 = __loadF64($l9 + 8);
$l8 = $l1 - $t0;
$t1 = __loadF64($l9);
$l7 = $t1;
do {
do {
$t2 = __loadI328U($l2);
$t3 = $t2;
if ($t3) { break 1; }
__storeI328($l2, 1);
$l1 = $l7;
$l10 = $l8;
break 2;
} while (false);
$t4 = __loadF64($l3);
$t5 = F157::run($t4, $l7);
$l11 = $t5;
$t6 = __loadF64($l5);
$t7 = F152::run($t6, $l7);
$l1 = $t7;
$t8 = __loadF64($l4);
$t9 = F157::run($t8, $l8);
$l12 = $t9;
$t10 = __loadF64($l6);
$t11 = F152::run($t10, $l8);
$l10 = $t11;
$l7 = $l11;
$l8 = $l12;
} while (false);
__storeF64($l5, $l1);
__storeF64($l3, $l7);
__storeF64($l4, $l8);
__storeF64($l6, $l10);
$__bloodpdfEngineG0 = ($l9 + 16) & 0xFFFFFFFF;
}
}
