<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2159 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B9; }
$l4 = (namespace\__loadF64($l1 + 16));
namespace\__storeF64($l3 + 40, $l4);
$l5 = (namespace\__loadF64($l1 + 8));
namespace\__storeF64($l3 + 32, $l5);
$l6 = (namespace\__loadF64($l2 + 8));
namespace\__storeF64($l3 + 8, $l6);
$l7 = (namespace\__loadF64($l2));
namespace\__storeF64($l3, $l7);
$t6 = namespace\__loadF64($l1 + 32);
namespace\__storeF64($l3 + 56, $l4 + $t6);
$t7 = namespace\__loadF64($l1 + 24);
namespace\__storeF64($l3 + 48, $l5 + $t7);
$t8 = namespace\__loadF64($l2 + 24);
namespace\__storeF64($l3 + 24, $l6 + $t8);
$t9 = namespace\__loadF64($l2 + 16);
namespace\__storeF64($l3 + 16, $l7 + $t9);
F602::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l3);
$l4 = (namespace\__loadF64($l3 + 64));
$l5 = (namespace\__loadF64($l3 + 80));
$t12 = namespace\__loadF64($l3 + 88);
$l6 = (namespace\__loadF64($l3 + 72));
namespace\__storeF64($l0 + 24, $t12 - $l6);
namespace\__storeF64($l0 + 16, $l5 - $l4);
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeF64($l0, $l4);
goto B8;
B9:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
B8:
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
