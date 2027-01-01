<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1463 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1434::run($l6, $l1, $l2, $l3);
$l1 = (F1419::run($l6));
if ((($l3 <= (0.0)))) { goto B21; }
if ((($l2 <= (0.0)))) { goto B21; }
if (($l1 & 1)) { goto B21; }
$l7 = 0.0;
$l8 = 0.0;
$l9 = (namespace\__loadF64($l6));
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B30; }
$l8 = $l9;
if ((($l9 != (0.0)))) { goto B30; }
$l8 = 0.0;
B30:
$l9 = (namespace\__loadF64($l6 + 8));
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B40; }
$l7 = $l9;
if ((($l9 != (0.0)))) { goto B40; }
$l7 = 0.0;
B40:
$l10 = 0.0;
$l11 = 0.0;
$l9 = (namespace\__loadF64($l6 + 16));
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B52; }
$l11 = $l9;
if ((($l9 != (0.0)))) { goto B52; }
$l11 = 0.0;
B52:
$l9 = (namespace\__loadF64($l6 + 24));
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B62; }
$l10 = $l9;
if ((($l9 != (0.0)))) { goto B62; }
$l10 = 0.0;
B62:
$l12 = 0.0;
$l13 = 0.0;
$l14 = (namespace\__loadF32($l6 + 32));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B74; }
if ((($l14 == (0.0)))) { goto B79; }
$l13 = $l14;
goto B74;
B79:
$l13 = 0.0;
B74:
$l14 = (namespace\__loadF32($l6 + 36));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B87; }
if ((($l14 == (0.0)))) { goto B87; }
$l12 = $l14;
B87:
$l15 = 0.0;
$l16 = 0.0;
$l14 = (namespace\__loadF32($l6 + 40));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B98; }
if ((($l14 == (0.0)))) { goto B103; }
$l16 = $l14;
goto B98;
B103:
$l16 = 0.0;
B98:
$l14 = (namespace\__loadF32($l6 + 44));
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B111; }
if ((($l14 == (0.0)))) { goto B111; }
$l15 = $l14;
B111:
$l9 = 1.0;
$l17 = $l8 + $l7;
if (((((int)(($l17 > $l2))) === 0))) { goto B121; }
$l9 = 1.0;
$l17 = namespace\__fdiv($l2, $l17);
if ((($l17 > (1.0)))) { goto B121; }
if ((($l17 != $l17))) { goto B121; }
$l9 = $l17;
if ((($l17 != (1.0)))) { goto B121; }
$l9 = 1.0;
B121:
$l17 = $l11 + $l10;
if (((((int)(($l17 > $l2))) === 0))) { goto B19; }
$l2 = namespace\__fdiv($l2, $l17);
if ((($l9 < $l2))) { goto B19; }
if ((($l2 != $l2))) { goto B19; }
if ((($l9 == $l2))) { goto B20; }
$l9 = $l2;
goto B19;
B21:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 64);
goto B18;
B20:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B19:
$l2 = $l13 + $l15;
if (((((int)(($l2 > $l3))) === 0))) { goto B154; }
$l2 = namespace\__fdiv($l3, $l2);
if ((($l9 < $l2))) { goto B154; }
if ((($l2 != $l2))) { goto B154; }
if ((($l9 == $l2))) { goto B163; }
$l9 = $l2;
goto B154;
B163:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B154:
$l2 = $l12 + $l16;
if (((((int)(($l2 > $l3))) === 0))) { goto B171; }
$l3 = namespace\__fdiv($l3, $l2);
if ((($l9 < $l3))) { goto B171; }
if ((($l3 != $l3))) { goto B171; }
if ((($l9 == $l3))) { goto B180; }
$l9 = $l3;
goto B171;
B180:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B171:
namespace\__storeF64($l0 + 56, $l5 * ($l15 * $l9));
namespace\__storeF64($l0 + 48, $l4 * ($l10 * $l9));
namespace\__storeF64($l0 + 40, $l5 * ($l16 * $l9));
namespace\__storeF64($l0 + 32, $l4 * ($l11 * $l9));
namespace\__storeF64($l0 + 24, $l5 * ($l12 * $l9));
namespace\__storeF64($l0 + 16, $l4 * ($l7 * $l9));
namespace\__storeF64($l0 + 8, $l5 * ($l13 * $l9));
namespace\__storeF64($l0, $l4 * ($l8 * $l9));
B18:
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
