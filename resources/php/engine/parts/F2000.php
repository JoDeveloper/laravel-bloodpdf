<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2000 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = namespace\__fdiv(($l1 + (16.0)), (116.0));
$l3 = $l5 + (namespace\__fdiv($l3, (-200.0)));
$l6 = $l3 * ($l3 * $l3);
$l2 = (namespace\__fdiv($l2, (500.0))) + $l5;
$l7 = $l2 * ($l2 * $l2);
if ((($l7 > (0.008856451679035631)))) { goto B7; }
$l7 = namespace\__fdiv((($l2 * (116.0)) + (-16.0)), (903.2962962962963));
B7:
if ((($l6 > (0.008856451679035631)))) { goto B14; }
$l6 = namespace\__fdiv((($l3 * (116.0)) + (-16.0)), (903.2962962962963));
B14:
F2004::run(($l4 + 24) & 0xFFFFFFFF, $l7 * (0.9642956764295677), (($l1 > (8.0))) ? ($l5 * ($l5 * $l5)) : (namespace\__fdiv($l1, (903.2962962962963))), $l6 * (0.8251046025104602));
$t2 = namespace\__loadF64($l4 + 24);
$t3 = namespace\__loadF64($l4 + 32);
$t4 = namespace\__loadF64($l4 + 40);
F2002::run($l4, $t2, $t3, $t4);
$l5 = (namespace\__loadF64($l4));
$l1 = (namespace\__loadF64($l4 + 8));
namespace\__storeF64($l0 + 16, (namespace\__loadF64($l4 + 16)));
namespace\__storeF64($l0 + 8, $l1);
namespace\__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
