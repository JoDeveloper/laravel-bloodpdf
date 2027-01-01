<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F332 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineG0;
$l11 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
namespace\__zero24($l10 + 8);
$t0 = namespace\__loadI32($l5);
$l11 = (namespace\__loadI64($l5 + 8));
F1700::run(($l10 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, (($l11 === 0)) ? 1299072 : $t0, $l11, $l4, $l6, 0);
F1827::run($l0, ($l10 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$t2 = namespace\__loadI32($l10 + 8);
$t3 = namespace\__loadI64($l10 + 16);
$t4 = namespace\__loadI64($l10 + 24);
F2364::run($t2, $t3, $t4);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
}
}
