<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F596 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 32) & 0xFFFFFFFF;
F593::run($l9, $l1);
$t0 = __loadF64($l0 + 8);
$l10 = $t0;
$t1 = __loadF64($l0 + 24);
$t2 = F152::run(0.0, ($t1 - $l6) - $l7);
__storeF64($l8 + 32, $t2);
__storeF64($l8 + 16, $l7 + ($l6 + $l10));
$t3 = __loadF64($l0 + 16);
__storeF64($l8 + 24, $t3);
$t4 = __loadF64($l0);
__storeF64($l8 + 8, $t4);
F145::run(($l8 + 40) & 0xFFFFFFFF, 8, ($l8 + 8) & 0xFFFFFFFF, $l4, $l5, 0, 0, $l2);
F409::run($l9, ($l8 + 40) & 0xFFFFFFFF);
F593::run($l9, $l3);
$__bloodpdfEngineG0 = ($l8 + 144) & 0xFFFFFFFF;
}
}
