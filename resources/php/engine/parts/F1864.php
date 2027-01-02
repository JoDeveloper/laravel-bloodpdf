<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1864 {
public static function run($l0, $l1, $l2) {
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l3 = (namespace\__loadF64($l1 + 24));
$l4 = (namespace\__loadF64($l1 + 16));
$l5 = (namespace\__loadF64($l1 + 8));
$l6 = (namespace\__loadF64($l1));
if (((((F1495::run($l2)) & 1) === 0))) { goto B22; }
F1470::run($l0, $l6, $l5);
$l7 = $l6 + $l4;
F1471::run($l0, $l7, $l5);
$l5 = $l5 + $l3;
F1471::run($l0, $l7, $l5);
F1471::run($l0, $l6, $l5);
goto B21;
B22:
$l8 = (namespace\__loadF32($l2 + 32));
$l9 = (namespace\__loadF32($l2 + 36));
$l10 = (namespace\__loadF64($l2 + 16));
$l11 = (namespace\__loadF32($l2 + 40));
$l7 = (namespace\__loadF64($l2 + 24));
$l12 = (namespace\__loadF32($l2 + 44));
$l13 = (namespace\__loadF64($l2 + 8));
$l14 = (namespace\__loadF64($l2));
$l15 = $l6 + $l14;
F1470::run($l0, $l15, $l5);
$l16 = $l6 + $l4;
$l17 = $l16 - $l13;
F1471::run($l0, $l17, $l5);
$l4 = (($l11 < (0.0))) ? $l10 : $l11;
$l18 = (($l9 < (0.0))) ? $l13 : $l9;
if ((($l13 > (0.0)))) { goto B58; }
if (((((int)(($l18 > (0.0)))) === 0))) { goto B57; }
B58:
F2037::run($l0, $l17, $l5 + $l18, $l13, $l18, -1.5707963267948966, 0.0);
B57:
$l2 = (int)(($l12 < (0.0)));
$l13 = $l12;
$l1 = (int)(($l8 < (0.0)));
$l17 = $l8;
$l18 = $l5 + $l3;
$l3 = $l18 - $l4;
F1471::run($l0, $l16, $l3);
if ((($l10 > (0.0)))) { goto B74; }
if (((((int)(($l4 > (0.0)))) === 0))) { goto B73; }
B74:
F2037::run($l0, $l16 - $l10, $l3, $l10, $l4, 0.0, 1.5707963267948966);
B73:
$l3 = ($l2) ? $l7 : $l13;
$l13 = ($l1) ? $l14 : $l17;
$l4 = $l6 + $l7;
F1471::run($l0, $l4, $l18);
if ((($l7 > (0.0)))) { goto B87; }
if (((((int)(($l3 > (0.0)))) === 0))) { goto B86; }
B87:
F2037::run($l0, $l4, $l18 - $l3, $l7, $l3, 1.5707963267948966, 3.141592653589793);
B86:
$l5 = $l5 + $l13;
F1471::run($l0, $l6, $l5);
if ((($l14 > (0.0)))) { goto B97; }
if (((((int)(($l13 > (0.0)))) === 0))) { goto B21; }
B97:
F2037::run($l0, $l15, $l5, $l14, $l13, 3.141592653589793, 4.71238898038469);
B21:
F1472::run($l0);
}
}
