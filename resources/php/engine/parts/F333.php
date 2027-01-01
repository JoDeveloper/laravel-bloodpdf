<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F333 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 24, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
$t0 = __loadI32($l5);
$t1 = __loadI64($l5 + 8);
$l11 = $t1;
F1555::run(($l10 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, (($l11 === 0)) ? 1298624 : $t0, $l11, $l4, $l6, 0);
F1556::run($l0, ($l10 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$t2 = __loadI32($l10 + 8);
$t3 = __loadI64($l10 + 16);
$t4 = __loadI64($l10 + 24);
F1557::run($t2, $t3, $t4);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
}
}
