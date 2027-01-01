<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1766 {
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
$l15 = 0.0;
$l3 = (namespace\__loadF32($l1 + 32));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B14; }
$l4 = (namespace\__loadF64($l1));
goto B13;
B14:
$l4 = $l3;
B13:
$l3 = (namespace\__loadF32($l1 + 36));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B26; }
$l5 = (namespace\__loadF64($l1 + 8));
goto B25;
B26:
$l5 = $l3;
B25:
$l3 = (namespace\__loadF32($l1 + 40));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B38; }
$l6 = (namespace\__loadF64($l1 + 16));
goto B37;
B38:
$l6 = $l3;
B37:
$l3 = (namespace\__loadF32($l1 + 44));
if (((((int)(($l3 < (0.0)))) === 0))) { goto B50; }
$l7 = (namespace\__loadF64($l1 + 24));
goto B49;
B50:
$l7 = $l3;
B49:
$l8 = 0.0;
$l9 = 0.0;
$l10 = (namespace\__loadF64($l1));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B63; }
$l9 = 0.0;
$l10 = $l2 + $l10;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B63; }
$l9 = $l10;
if ((($l10 != (0.0)))) { goto B63; }
$l9 = 0.0;
B63:
$l10 = (namespace\__loadF64($l1 + 8));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B77; }
$l8 = 0.0;
$l10 = $l2 + $l10;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B77; }
$l8 = $l10;
if ((($l10 != (0.0)))) { goto B77; }
$l8 = 0.0;
B77:
$l10 = 0.0;
$l11 = 0.0;
$l12 = (namespace\__loadF64($l1 + 16));
if (((((int)(($l12 > (0.0)))) === 0))) { goto B93; }
$l11 = 0.0;
$l12 = $l2 + $l12;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B93; }
$l11 = $l12;
if ((($l12 != (0.0)))) { goto B93; }
$l11 = 0.0;
B93:
$l12 = (namespace\__loadF64($l1 + 24));
if (((((int)(($l12 > (0.0)))) === 0))) { goto B107; }
$l10 = 0.0;
$l12 = $l2 + $l12;
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B107; }
$l10 = $l12;
if ((($l12 != (0.0)))) { goto B107; }
$l10 = 0.0;
B107:
$l3 = 0.0;
$l13 = 0.0;
if (((((int)(($l4 > (0.0)))) === 0))) { goto B123; }
$l12 = 0.0;
$l4 = $l2 + $l4;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B127; }
$l12 = $l4;
if ((($l4 != (0.0)))) { goto B127; }
$l12 = 0.0;
B127:
$l13 = namespace\__f32($l12);
B123:
if (((((int)(($l5 > (0.0)))) === 0))) { goto B138; }
$l4 = 0.0;
$l5 = $l2 + $l5;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B142; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B142; }
$l4 = 0.0;
B142:
$l3 = namespace\__f32($l4);
B138:
$l14 = 0.0;
$l15 = 0.0;
if (((((int)(($l6 > (0.0)))) === 0))) { goto B155; }
$l4 = 0.0;
$l5 = $l2 + $l6;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B159; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B159; }
$l4 = 0.0;
B159:
$l15 = namespace\__f32($l4);
B155:
if (((((int)(($l7 > (0.0)))) === 0))) { goto B170; }
$l4 = 0.0;
$l2 = $l2 + $l7;
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B174; }
$l4 = $l2;
if ((($l2 != (0.0)))) { goto B174; }
$l4 = 0.0;
B174:
$l14 = namespace\__f32($l4);
B170:
namespace\__storeI64($l0 + 48, 0);
namespace\__storeF32($l0 + 44, $l14);
namespace\__storeF32($l0 + 40, $l15);
namespace\__storeF32($l0 + 36, $l3);
namespace\__storeF32($l0 + 32, $l13);
namespace\__storeF64($l0 + 24, $l10);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeF64($l0 + 8, $l8);
namespace\__storeF64($l0, $l9);
namespace\__storeI64($l0 + 56, 0);
}
}
