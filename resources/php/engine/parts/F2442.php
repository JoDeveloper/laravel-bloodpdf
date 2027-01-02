<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2442 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadF64($l1 + 232));
namespace\__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l1, 312);
F1499::run(($l3 + 392) & 0xFFFFFFFF);
$t1 = namespace\__loadI328U($l3 + 688);
$t2 = namespace\__loadI328U($l3 + 680);
if (($t1 | ($t2 & 255))) { goto B11; }
namespace\__storeI32($l3 + 685, 4278190080);
B11:
namespace\__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF, 312);
namespace\f70($l3, 0, 2, 0, 624, 620923019);
$l5 = (namespace\__loadI64($l3 + 8));
$l6 = (namespace\__loadI32($l3));
namespace\__storeI328($l6, 2);
namespace\__storeI328((($l6 + 624) & 0xFFFFFFFF), 25);
namespace\__copy($__bloodpdfEngineM, ($l6 + 625) & 0xFFFFFFFF, ($l3 + 41) & 0xFFFFFFFF, 319);
namespace\__storeI328((($l6 + 1248) & 0xFFFFFFFF), 3);
namespace\__store24($l3 + 16, $l5, 3, $l6);
F1770::run($l0, 1, ($l3 + 16) & 0xFFFFFFFF);
namespace\__storeF64($l3 + 384, $l4 * (3.0));
$l7 = $l4 + $l4;
$t6 = namespace\__loadF64($l1 + 256);
namespace\__storeF64($l3 + 376, $l7 + $t6);
namespace\__storeF64($l3 + 368, (namespace\__loadF64($l1 + 224)) - $l7);
namespace\__storeF64($l3 + 360, (namespace\__loadF64($l1 + 216)) - $l4);
F1869::run($l0, ($l3 + 360) & 0xFFFFFFFF, $l2);
F1876::run($l0);
$__bloodpdfEngineG0 = ($l3 + 704) & 0xFFFFFFFF;
}
}
