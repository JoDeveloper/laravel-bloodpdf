<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1202 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI32($l4 + 2840);
$l7 = (namespace\__loadI64($l4 + 2848));
F1396::run(($l6 + 8) & 0xFFFFFFFF, $l1, ($l4 + 1328) & 0xFFFFFFFF, ($l4 + 2192) & 0xFFFFFFFF, ($l4 + 1944) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $t0, $l7, $l5, 0);
F600::run($l0, $l1, ($l6 + 8) & 0xFFFFFFFF, $l2, $l3, $l4);
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
}
}
