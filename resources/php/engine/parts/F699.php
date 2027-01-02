<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F699 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l9 = (namespace\__loadI328U($l0 + 3494));
if (((($l2 & 1) === 0))) { goto B11; }
if (((namespace\__loadI328U($l3)) & 1)) { goto B11; }
if (((namespace\__loadI32($l0 + 3448)))) { goto B11; }
if (($l9 & 1)) { goto B10; }
B11:
if (($l9 & 1)) { goto B7; }
if (((((int)(($l1 > (0.0)))) === 0))) { goto B8; }
$t9 = namespace\f440($l0);
if (((((int)(($l1 <= $t9))) === 0))) { goto B9; }
$t11 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l1 + $t11);
return;
B10:
namespace\__storeI328($l3, 1);
if ((($l4 != (0.0)))) { goto B36; }
$l10 = $l4 + $l5;
$l11 = (F450::run($l5, $l1));
goto B35;
B36:
$l10 = $l4 + $l5;
$l11 = $l1 + $l10;
B35:
$l12 = 0.0;
$l1 = ($l6 & 1) ? $l10 : ((($l4 == (0.0))) ? $l11 : ($l1 + $l5));
$t14 = namespace\f440($l0);
if ((($l1 > $t14))) { goto B48; }
$t16 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l1 + $t16);
if (((((int)(($l4 > (0.0)))) === 0))) { goto B55; }
if (((($l6 & 1) === 0))) { goto B55; }
namespace\__storeI328($l0 + 3494, 0);
B55:
$l12 = ((namespace\__loadI328U($l0 + 3492))) ? ($l11 - $l1) : (0.0);
B48:
namespace\__storeF64($l7, $l12);
return;
B9:
if (($l8 & 1)) { goto B6; }
B8:
if (((((int)(($l1 < (0.0)))) === 0))) { goto B7; }
$l5 = (namespace\__loadF64($l0 + 3368));
$l1 = $l1 + $l5;
$l4 = 0.0;
if (((((int)(($l5 < (0.0)))) === 0))) { goto B78; }
$l4 = $l1;
goto B77;
B78:
if (((((int)(($l1 >= (0.0)))) === 0))) { goto B77; }
$l4 = $l1;
if ((($l1 != (0.0)))) { goto B77; }
$l4 = 0.0;
B77:
namespace\__storeF64($l0 + 3368, $l4);
B7:
return;
B6:
F453::run($l0);
}
}
