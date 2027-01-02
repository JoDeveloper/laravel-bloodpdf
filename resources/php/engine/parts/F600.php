<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F600 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI328U($l0 + 184);
$t1 = namespace\__loadI32((($l5 + 1584) & 0xFFFFFFFF));
$t2 = namespace\__loadI64((($l5 + 1592) & 0xFFFFFFFF));
$t3 = namespace\__loadI32($l5 + 2840);
$l7 = (namespace\__loadI64($l5 + 2848));
F601::run(($l6 + 40) & 0xFFFFFFFF, $l0, $l1, $l2, $t0, $t1, $t2, ($l5 + 2192) & 0xFFFFFFFF, (($l7 === 0)) ? 1299584 : $t3, $l7);
if ((((namespace\__loadI328U($l6 + 40)) !== 1))) { goto B11; }
$t7 = namespace\__loadF64($l6 + 72);
namespace\__storeF64($l6 + 32, $l4 + $t7);
$t8 = namespace\__loadF64($l6 + 64);
namespace\__storeF64($l6 + 24, $l3 + $t8);
$t9 = namespace\__loadF64($l6 + 56);
namespace\__storeF64($l6 + 16, $l4 + $t9);
$t10 = namespace\__loadF64($l6 + 48);
namespace\__storeF64($l6 + 8, $l3 + $t10);
F602::run(($l6 + 40) & 0xFFFFFFFF, ($l0 + 112) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l6 + 64)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l6 + 56)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l6 + 40)));
B11:
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
