<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2102 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 2888));
if ((($l5 === 0))) { goto B6; }
$l6 = (namespace\__loadI32($l0 + 2880));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B13; }
namespace\__store24($l4 + 8, 0, $l5, $l6);
F757::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 1859549491);
$l6 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l4 + 24)), $l5, $l6);
B13:
F2103::run(($l6 + 280) & 0xFFFFFFFF, $l6, ($l0 + 632) & 0xFFFFFFFF, ($l0 + 568) & 0xFFFFFFFF, $l1, $l2, $l3);
F1125::run($l6);
goto B5;
B6:
F2103::run(($l0 + 280) & 0xFFFFFFFF, $l0, ($l0 + 632) & 0xFFFFFFFF, ($l0 + 568) & 0xFFFFFFFF, $l1, $l2, $l3);
B5:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
