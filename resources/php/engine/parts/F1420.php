<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1420 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 <= (0.0)))) { goto B17; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 <= (0.0)))) { goto B17; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 - $t4) - $l7;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F1435::run($l5, $l2, $l6, $l7);
if (((((F1419::run($l5)) & 1) === 0))) { goto B35; }
F1448::run($l0, $l8, $l3, $l6, $l7, 1240144);
goto B17;
B35:
F1465::run($l5, $l2, $l6, $l7, 1.0, 1.0);
$l9 = (namespace\__loadF64($l5 + 56));
$l10 = (namespace\__loadF64($l5 + 48));
$l11 = (namespace\__loadF64($l5 + 40));
$l12 = (namespace\__loadF64($l5 + 32));
$l13 = (namespace\__loadF64($l5 + 24));
$l14 = (namespace\__loadF64($l5 + 16));
$l15 = (namespace\__loadF64($l5 + 8));
$l16 = (namespace\__loadF64($l5));
if (((((int)(((\abs(($l6 - $l7))) < (0.01)))) === 0))) { goto B59; }
$l17 = $l6 * (0.499);
if (((((int)(($l16 >= $l17))) === 0))) { goto B59; }
if (((((int)(($l14 >= $l17))) === 0))) { goto B59; }
if (((((int)(($l12 >= $l17))) === 0))) { goto B59; }
if (((((int)(($l10 >= $l17))) === 0))) { goto B59; }
$l17 = $l7 * (0.499);
if (((((int)(($l15 >= $l17))) === 0))) { goto B59; }
if (((((int)(($l13 >= $l17))) === 0))) { goto B59; }
if (((((int)(($l11 >= $l17))) === 0))) { goto B59; }
if (((((int)(($l9 >= $l17))) === 0))) { goto B59; }
$l6 = $l6 * (0.5);
$l8 = $l8 + $l6;
$l7 = $l3 + ($l7 * (0.5));
F1444::run($l0, $l6 + $l8, $l7, 1244352);
F1466::run($l0, $l8, $l7, $l6, $l6, 0.0, 6.283185307179586, (($l6 <= (3.5))) ? 16 : 32);
namespace\f98($l0, 1094152, 2);
goto B17;
B59:
$l17 = $l8 + $l16;
$l7 = $l7 + $l3;
F1444::run($l0, $l17, $l7, 1244352);
$l6 = $l8 + $l6;
$l18 = $l6 - $l14;
F1444::run($l0, $l18, $l7, 1244184);
if (((((int)(($l14 > (0.0)))) === 0))) { goto B94; }
if (((((int)(($l13 > (0.0)))) === 0))) { goto B94; }
F1467::run($l0, $l18, $l7 - $l13, $l14, $l13, 1.5707963267948966, 0.0, $l4);
B94:
$l14 = $l3 + $l11;
F1444::run($l0, $l6, $l14, 1244184);
if (((((int)(($l12 > (0.0)))) === 0))) { goto B103; }
if (((((int)(($l11 > (0.0)))) === 0))) { goto B103; }
F1467::run($l0, $l6 - $l12, $l14, $l12, $l11, 0.0, -1.5707963267948966, $l4);
B103:
$l6 = $l8 + $l10;
F1444::run($l0, $l6, $l3, 1244184);
if (((((int)(($l10 > (0.0)))) === 0))) { goto B112; }
if (((((int)(($l9 > (0.0)))) === 0))) { goto B112; }
F1467::run($l0, $l6, $l3 + $l9, $l10, $l9, -1.5707963267948966, -3.141592653589793, $l4);
B112:
if (((((int)(($l16 > (0.0)))) === 0))) { goto B119; }
if (((((int)(($l15 > (0.0)))) === 0))) { goto B119; }
$l7 = $l7 - $l15;
F1444::run($l0, $l8, $l7, 1244184);
F1467::run($l0, $l17, $l7, $l16, $l15, 3.141592653589793, 1.5707963267948966, $l4);
B119:
namespace\f98($l0, 1094152, 2);
B17:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
