<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1155 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F138::run($l6, $l3, $l4);
F139::run(($l6 + 32) & 0xFFFFFFFF, $l3);
F561::run(($l6 + 64) & 0xFFFFFFFF, $l3, $l4);
$l7 = (namespace\__loadF64($l6 + 88));
$l8 = (namespace\__loadF64($l6 + 72));
$l9 = (namespace\__loadF64($l6 + 56));
$l10 = (namespace\__loadF64($l6 + 40));
$l11 = (namespace\__loadF64($l6 + 24));
$l12 = (namespace\__loadF64($l6 + 8));
if (((($l5 & 1) === 0))) { goto B29; }
$l13 = ($l4 - $l7) - $l8;
goto B28;
B29:
F977::run($l6, $l0, $l1, $l2, 0);
$l14 = (namespace\__loadF64($l6 + 8));
if ((($l14 < $l4))) { goto B37; }
if ((($l4 != $l4))) { goto B37; }
$l15 = $l4;
if ((($l14 != $l4))) { goto B36; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B36;
B37:
$l15 = $l14;
B36:
$l14 = 0.0;
$l13 = 0.0;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B54; }
$l13 = $l7;
if ((($l7 != (0.0)))) { goto B54; }
$l13 = 0.0;
B54:
$l13 = $l15 - $l13;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B63; }
$l14 = $l8;
if ((($l8 != (0.0)))) { goto B63; }
$l14 = 0.0;
B63:
$l13 = $l13 - $l14;
B28:
$l14 = 0.0;
$l15 = (($l11 + $l12) + $l9) + $l10;
$l13 = $l13 - $l15;
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B74; }
$l14 = $l13;
if ((($l13 != (0.0)))) { goto B74; }
$l14 = 0.0;
B74:
$l4 = (F1156::run($l0, $l1, $l2, $l3, $l14, $l4, $l12, $l11, $l10, $l9, $l8, $l7));
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
return $l15 + $l4;
}
}
