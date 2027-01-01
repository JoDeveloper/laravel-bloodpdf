<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F892 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineG0;
$l13 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F893::run(($l13 + 13) & 0xFFFFFFFF, $l3, $l4);
if ((((namespace\__loadI328U($l13 + 13)) !== 1))) { goto B6; }
namespace\__zero24($l0);
goto B5;
B6:
if ((((namespace\__loadI328U($l13 + 14)) !== 1))) { goto B15; }
$t4 = namespace\__loadI328U($l13 + 15);
$l11 = namespace\__fdiv(((float)$t4), (255.0));
$l3 = (F894::run($l1, $l2, $l11, 1.0));
namespace\__storeI328((($l0 + 3) & 0xFFFFFFFF), 0);
namespace\__storeI3216($l0 + 1, 0);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeI64($l0 + 8, 1);
namespace\__storeI32($l0 + 4, $l3);
namespace\__storeI328($l0, 1);
goto B5;
B15:
$t6 = F895::run($l1, $l3, $l4, 1);
$t7 = F896::run($l1, $l5, 1, $l6, $l7, $t6);
$l3 = (F897::run($l1, $l2, $t7, $l8, $l9, $l10, $l11, $l12));
namespace\__storeI328((($l0 + 3) & 0xFFFFFFFF), 0);
namespace\__storeI3216($l0 + 1, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI32($l0 + 4, $l3);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 16, 0);
B5:
$__bloodpdfEngineG0 = ($l13 + 16) & 0xFFFFFFFF;
}
}
