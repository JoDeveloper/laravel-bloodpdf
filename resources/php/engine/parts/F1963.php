<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1963 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1960::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t0 = __loadF64($l4 + 8);
$l5 = $t0;
$t1 = F157::run($l2, $l3);
$t2 = F157::run($l1, $t1);
$l6 = $t2;
$t3 = F152::run($l2, $l3);
$t4 = F152::run($l1, $t3);
__storeF64($l0 + 16, (1.0) - $t4);
__storeF64($l0 + 8, $l6);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
