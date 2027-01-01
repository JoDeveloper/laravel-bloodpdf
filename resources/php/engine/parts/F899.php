<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F899 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 56);
F1121::run(($l8 + 56) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
F904::run(($l8 + 56) & 0xFFFFFFFF, 1239312, $l2);
namespace\f98(($l8 + 56) & 0xFFFFFFFF, 1068013, 6);
namespace\__zero24($l8 + 32);
if ((((namespace\__loadI328U($l7)) === 0))) { goto B16; }
F1430::run(($l8 + 32) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
B16:
namespace\f98(($l8 + 32) & 0xFFFFFFFF, 1094140, 8);
$l2 = (namespace\__loadI32($l8 + 56));
$l9 = (namespace\__loadI64($l8 + 64));
$l10 = (namespace\__loadI32($l8 + 32));
$l11 = (namespace\__loadI64($l8 + 40));
$l7 = (F1124::run($l0, (($l9 === 0)) ? 1298688 : $l2, $l9, (($l11 === 0)) ? 1298688 : $l10, $l11, 0));
if ((((namespace\__loadI64($l8 + 48)) === 0))) { goto B33; }
namespace\f85($l10);
B33:
if ((((namespace\__loadI64($l8 + 72)) === 0))) { goto B39; }
namespace\f85($l2);
B39:
namespace\__zero24($l8 + 8);
F904::run(($l8 + 8) & 0xFFFFFFFF, 1239336, $l7);
namespace\f98(($l8 + 8) & 0xFFFFFFFF, 1068013, 6);
$t11 = F903::run($l0, ($l8 + 8) & 0xFFFFFFFF);
$l0 = (F1404::run($l1, $t11));
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
return $l0;
}
}
