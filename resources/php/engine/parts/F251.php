<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F251 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F252::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0, 0);
F376::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t0 = __loadF64($l5 + 8);
$l6 = $t0;
$t1 = __loadF64($l5 + 16);
$l7 = $t1;
F361::run(($l5 + 24) & 0xFFFFFFFF);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 592) & 0xFFFFFFFF;
}
}
