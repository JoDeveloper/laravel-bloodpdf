<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F213 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__storeI64($l8 + 168, 0);
namespace\__storeI64($l8 + 160, 1);
namespace\__storeI32($l8 + 156, 0);
namespace\__storeI64($l8 + 144, 0);
namespace\__storeI64($l8 + 136, 1);
namespace\__storeI32($l8 + 132, 0);
$l7 = $l7 & 1;
namespace\__storeI32($l8 + 152, ($l7) ? 1089211 : 1089388);
namespace\__storeI32($l8 + 128, ($l7) ? 1089388 : 1089211);
F217::run(($l8 + 88) & 0xFFFFFFFF, $l1, $l2, $l4, $l5);
$l9 = (namespace\__loadF64($l8 + 96));
$l10 = (namespace\__loadF64($l8 + 88));
F217::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l2, $l4, $l6);
namespace\__storeI64($l8 + 120, 0);
namespace\__storeI64($l8 + 112, 1);
namespace\__storeI32($l8 + 108, 0);
$l11 = \abs(($l6 - $l5));
namespace\__storeI32($l8 + 104, (($l11 >= (3.141592653589793))) ? 1089211 : 1089388);
$l12 = (namespace\__loadF64($l8 + 80));
$l13 = (namespace\__loadF64($l8 + 72));
namespace\f180($l0, 1230360);
F215::run($l0, $l10);
namespace\f95($l0, 32);
F215::run($l0, $l9);
$l14 = ($l7) ? (3.141592653589793) : (-3.141592653589793);
if (((((int)(($l11 >= (6.283184307179586)))) === 0))) { goto B40; }
F217::run(($l8 + 56) & 0xFFFFFFFF, $l1, $l2, $l4, $l5 + $l14);
$l12 = (namespace\__loadF64($l8 + 64));
$l13 = (namespace\__loadF64($l8 + 56));
namespace\f180($l0, 1230600);
F215::run($l0, $l4);
namespace\f95($l0, 32);
F215::run($l0, $l4);
namespace\f180($l0, 1230576);
namespace\f180($l0, ($l8 + 152) & 0xFFFFFFFF);
namespace\f95($l0, 32);
F215::run($l0, $l13);
namespace\f95($l0, 32);
F215::run($l0, $l12);
namespace\f180($l0, 1230600);
F215::run($l0, $l4);
namespace\f95($l0, 32);
F215::run($l0, $l4);
namespace\f180($l0, 1230576);
goto B39;
B40:
namespace\f180($l0, 1230600);
F215::run($l0, $l4);
namespace\f95($l0, 32);
F215::run($l0, $l4);
namespace\f180($l0, 1230072);
namespace\f180($l0, ($l8 + 104) & 0xFFFFFFFF);
namespace\f95($l0, 32);
$l10 = $l13;
$l9 = $l12;
B39:
namespace\f180($l0, ($l8 + 152) & 0xFFFFFFFF);
namespace\f95($l0, 32);
F215::run($l0, $l10);
namespace\f95($l0, 32);
F215::run($l0, $l9);
if (((((int)(($l3 <= (1.0E-6)))) === 0))) { goto B81; }
namespace\f180($l0, 1230288);
goto B80;
B81:
F217::run(($l8 + 40) & 0xFFFFFFFF, $l1, $l2, $l3, $l6);
$l4 = (namespace\__loadF64($l8 + 48));
$l9 = (namespace\__loadF64($l8 + 40));
F217::run(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l5 = (namespace\__loadF64($l8 + 32));
$l10 = (namespace\__loadF64($l8 + 24));
namespace\f180($l0, 1230288);
F215::run($l0, $l9);
namespace\f95($l0, 32);
F215::run($l0, $l4);
if ((($l11 >= (6.283184307179586)))) { goto B102; }
namespace\f180($l0, 1230600);
F215::run($l0, $l3);
namespace\f95($l0, 32);
F215::run($l0, $l3);
namespace\f180($l0, 1230072);
namespace\f180($l0, ($l8 + 104) & 0xFFFFFFFF);
namespace\f95($l0, 32);
$l1 = $l10;
$l2 = $l5;
goto B101;
B102:
F217::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l6 - $l14);
$l2 = (namespace\__loadF64($l8 + 16));
$l1 = (namespace\__loadF64($l8 + 8));
namespace\f180($l0, 1230600);
F215::run($l0, $l3);
namespace\f95($l0, 32);
F215::run($l0, $l3);
namespace\f180($l0, 1230576);
namespace\f180($l0, ($l8 + 128) & 0xFFFFFFFF);
namespace\f95($l0, 32);
F215::run($l0, $l1);
namespace\f95($l0, 32);
F215::run($l0, $l2);
namespace\f180($l0, 1230600);
F215::run($l0, $l3);
namespace\f95($l0, 32);
F215::run($l0, $l3);
namespace\f180($l0, 1230576);
$l1 = $l9;
$l2 = $l4;
B101:
namespace\f180($l0, ($l8 + 128) & 0xFFFFFFFF);
namespace\f95($l0, 32);
B80:
F215::run($l0, $l1);
namespace\f95($l0, 32);
F215::run($l0, $l2);
namespace\f180($l0, 1234152);
$__bloodpdfEngineG0 = ($l8 + 176) & 0xFFFFFFFF;
}
}
