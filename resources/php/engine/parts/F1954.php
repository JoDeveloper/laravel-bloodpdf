<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1954 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$t0 = __loadF64($l1);
$l2 = $t0;
do {
do {
$t1 = __loadI328U($l1 + 32);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = F1618::run($l2);
$l2 = $t3;
$t4 = __loadF64($l1 + 8);
$t5 = F1618::run($t4);
$l3 = $t5;
$t6 = __loadF64($l1 + 16);
$t7 = F1618::run($t6);
$l4 = $t7;
break 2;
} while (false);
$t8 = __loadF64($l1 + 16);
$l4 = $t8;
$t9 = __loadF64($l1 + 8);
$l3 = $t9;
} while (false);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l2);
}
}
