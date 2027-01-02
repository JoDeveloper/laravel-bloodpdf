<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2023 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2028::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
$t0 = namespace\__loadF64($l4 + 24);
$t1 = namespace\__loadF64($l4 + 32);
$t2 = namespace\__loadF64($l4 + 40);
F2030::run($l4, $t0, $t1, $t2);
$l2 = (namespace\__loadF64($l4 + 16));
$l3 = (namespace\__loadF64($l4 + 8));
$l1 = namespace\__fdiv((namespace\__loadF64($l4)), (0.9642956764295677));
if (((((int)(($l1 > (0.008856451679035631)))) === 0))) { goto B14; }
$l1 = (F2034::run($l1));
goto B13;
B14:
$l1 = namespace\__fdiv((($l1 * (903.2962962962963)) + (16.0)), (116.0));
B13:
$l2 = namespace\__fdiv($l2, (0.8251046025104602));
if (((((int)(($l3 > (0.008856451679035631)))) === 0))) { goto B27; }
$l3 = (F2034::run($l3));
goto B26;
B27:
$l3 = namespace\__fdiv((($l3 * (903.2962962962963)) + (16.0)), (116.0));
B26:
if (((((int)(($l2 > (0.008856451679035631)))) === 0))) { goto B37; }
$l2 = (F2034::run($l2));
goto B36;
B37:
$l2 = namespace\__fdiv((($l2 * (903.2962962962963)) + (16.0)), (116.0));
B36:
namespace\__storeF64($l0 + 16, ($l3 - $l2) * (200.0));
namespace\__storeF64($l0 + 8, ($l1 - $l3) * (500.0));
namespace\__storeF64($l0, ($l3 * (116.0)) + (-16.0));
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
