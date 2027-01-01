<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2328 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 2816));
if ((($l4 === 0))) { goto B8; }
$l5 = ($l0 + 2808) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l0 + 2888));
if ((($l6 === 0))) { goto B14; }
$l7 = (namespace\__loadI328U($l0 + 3260));
$l8 = (namespace\__loadI32($l0 + 2880));
if (((((int)(((namespace\__loadI64($l0 + 2896)) === 0))) === 0))) { goto B23; }
namespace\__store24($l3 + 8, 0, $l6, $l8);
F757::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 2006663973);
$l8 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l3 + 24)), $l4, $l8);
$l4 = (namespace\__loadI64($l0 + 2816));
if ((($l4 === 0))) { goto B8; }
B23:
F2329::run($l0, $l2);
$t13 = namespace\__loadI32($l0 + 2808);
$t14 = namespace\__loadI32($l0 + 656);
F1117::run(($l8 + 280) & 0xFFFFFFFF, $l8, ($l0 + 632) & 0xFFFFFFFF, ($l0 + 568) & 0xFFFFFFFF, $t13, $l4, 0, $l4, $l1, $l2, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l7, 0, $t14);
F1118::run(0, 0, 0);
F452::run($l5, 0);
F1125::run($l8);
goto B8;
B14:
$l8 = (namespace\__loadI328U($l0 + 3260));
F2329::run($l0, $l2);
F463::run($l0, $l1, $l2, $l5, $l8, 0);
B8:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
