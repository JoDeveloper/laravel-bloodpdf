<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1418 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((namespace\__loadI328U($l3)) === 1))) { goto B11; }
$l5 = 0.0;
$l6 = 1.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 1.0;
goto B10;
B11:
$l9 = (namespace\__loadF64($l3 + 48));
$l8 = (namespace\__loadF64($l3 + 40));
$l7 = (namespace\__loadF64($l3 + 24));
$l5 = (namespace\__loadF64($l3 + 16));
$l6 = (namespace\__loadF64($l3 + 32));
$l10 = (namespace\__loadF64($l3 + 8));
B10:
namespace\__storeF64($l4 + 40, $l8);
namespace\__storeF64($l4 + 16, $l5);
namespace\__storeF64($l4 + 32, $l6);
namespace\__storeF64($l4 + 8, $l10);
namespace\__storeF64($l4 + 48, $l9);
namespace\__storeF64($l4 + 24, $l7);
F1428::run(($l4 + 80) & 0xFFFFFFFF, $l1, ($l4 + 8) & 0xFFFFFFFF);
namespace\__zero24($l4 + 56);
F450::run(($l4 + 56) & 0xFFFFFFFF, 1220768, $l2);
namespace\f98(($l4 + 56) & 0xFFFFFFFF, 1060939, 10);
F1466::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
namespace\f98(($l4 + 56) & 0xFFFFFFFF, 1068328, 4);
$l3 = (F900::run($l0, ($l4 + 56) & 0xFFFFFFFF));
$l2 = (namespace\__loadI32($l1 + 152));
namespace\__storeI32((namespace\f74(($l1 + 144) & 0xFFFFFFFF, 4, 77876215)), $l3);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l2;
}
}
