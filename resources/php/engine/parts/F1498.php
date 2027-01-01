<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1498 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = __loadI328U($l1);
$l2 = $t0;
$t1 = ($l2 < 6);
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 1);
$l2 = $t2;
$t3 = __loadI328U($l1 + 2);
$l1 = $t3;
break 2;
} while (false);
$l3 = ((($l2 << (3 & 31)) & 0xFFFFFFFF)) & 248;
$l1 = ((__shru64(2203368555264, $l3)) & 0xFFFFFFFF);
$l2 = ((__shru64(2203368751104, $l3)) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 1, $l1);
__storeI328($l0, $l2);
}
}
