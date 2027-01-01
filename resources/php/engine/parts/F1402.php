<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1402 {
public static function run($l0, $l1, $l2) {
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l3 = (namespace\__loadF32($l1 + 32));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B13; }
$l4 = (namespace\__loadF64($l1));
goto B12;
B13:
$l4 = $l3;
B12:
$l3 = (namespace\__loadF32($l1 + 36));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B25; }
$l5 = (namespace\__loadF64($l1 + 8));
goto B24;
B25:
$l5 = $l3;
B24:
$l3 = (namespace\__loadF32($l1 + 40));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B37; }
$l6 = (namespace\__loadF64($l1 + 16));
goto B36;
B37:
$l6 = $l3;
B36:
$l3 = (namespace\__loadF32($l1 + 44));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B49; }
$l7 = (namespace\__loadF64($l1 + 24));
goto B48;
B49:
$l7 = $l3;
B48:
$l8 = 0.0;
$l9 = 0.0;
$t12 = namespace\__loadF64($l1);
$l10 = (namespace\__loadF64($l2 + 24));
$l11 = $t12 - $l10;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B62; }
$l9 = $l11;
if ((($l11 != (0.0)))) { goto B62; }
$l9 = 0.0;
B62:
$t16 = namespace\__loadF64($l1 + 8);
$l12 = (namespace\__loadF64($l2 + 8));
$l11 = $t16 - $l12;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B74; }
$l8 = $l11;
if ((($l11 != (0.0)))) { goto B74; }
$l8 = 0.0;
B74:
$l11 = 0.0;
$l13 = 0.0;
$l12 = (namespace\__loadF64($l1 + 16)) - $l12;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B88; }
$l13 = $l12;
if ((($l12 != (0.0)))) { goto B88; }
$l13 = 0.0;
B88:
$l10 = (namespace\__loadF64($l1 + 24)) - $l10;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B98; }
$l11 = $l10;
if ((($l10 != (0.0)))) { goto B98; }
$l11 = 0.0;
B98:
$l10 = 0.0;
$l12 = 0.0;
$l14 = (namespace\__loadF64($l2));
$l4 = $l4 - $l14;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B110; }
$l12 = $l4;
if ((($l4 != (0.0)))) { goto B110; }
$l12 = 0.0;
B110:
$l4 = $l5 - $l14;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B121; }
$l10 = $l4;
if ((($l4 != (0.0)))) { goto B121; }
$l10 = 0.0;
B121:
$l4 = 0.0;
$l5 = 0.0;
$l14 = (namespace\__loadF64($l2 + 16));
$l6 = $l6 - $l14;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B132; }
$l5 = $l6;
if ((($l6 != (0.0)))) { goto B132; }
$l5 = 0.0;
B132:
$l6 = $l7 - $l14;
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B143; }
$l4 = $l6;
if ((($l6 != (0.0)))) { goto B143; }
$l4 = 0.0;
B143:
namespace\__storeI64($l0 + 48, 0);
namespace\__storeF64($l0 + 24, $l11);
namespace\__storeF64($l0 + 16, $l13);
namespace\__storeF64($l0 + 8, $l8);
namespace\__storeF64($l0, $l9);
namespace\__storeI64($l0 + 56, 0);
namespace\__storeF32($l0 + 44, namespace\__f32($l4));
namespace\__storeF32($l0 + 40, namespace\__f32($l5));
namespace\__storeF32($l0 + 36, namespace\__f32($l10));
namespace\__storeF32($l0 + 32, namespace\__f32($l12));
}
}
