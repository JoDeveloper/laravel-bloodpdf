<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2793 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 40);
$l3 = (F2795::run($l0, $l1, $l2, $l3, ($l6 + 40) & 0xFFFFFFFF, $l5));
if (((((int)(($l3 === 0))) === 0))) { goto B8; }
$t2 = namespace\__loadI32($l6 + 40);
$t3 = namespace\__loadI64($l6 + 48);
$t4 = namespace\__loadI64($l6 + 56);
F2796::run($t2, $t3, $t4);
goto B7;
B8:
namespace\__storeI64($l6 + 32, (namespace\__loadI64($l6 + 56)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l6 + 48)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l6 + 40)));
$l5 = (namespace\f69($l4, 56, 2222360437));
namespace\__storeI328($l5, 4);
namespace\__storeI64($l5 + 1, (namespace\__loadI64($l6 + 9)));
namespace\__storeI64($l5 + 9, (namespace\__loadI64($l6 + 17)));
namespace\__storeI64($l5 + 17, (namespace\__loadI64($l6 + 25)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l6 + 32)));
B7:
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
return $l3;
}
}
