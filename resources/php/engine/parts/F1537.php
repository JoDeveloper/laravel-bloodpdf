<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1537 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F1637::run(($l12 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, ($l3 + 1520) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11);
if ((((namespace\__loadI64($l12 + 16)) !== 1))) { goto B8; }
$l13 = (namespace\__loadI64($l12 + 24));
$l14 = \unpack('e', \pack('q', $l13))[1];
if ((($l4 < $l14))) { goto B8; }
if ((($l14 != $l14))) { goto B8; }
if ((($l4 != $l14))) { goto B7; }
$l14 = \unpack('e', \pack('q', ($l13 | (\unpack('q', \pack('e', $l4))[1]))))[1];
goto B7;
B8:
$l14 = $l4;
B7:
F1637::run($l12, $l0, $l1, $l2, $l3, ($l3 + 1496) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11);
if ((((namespace\__loadI64($l12)) !== 1))) { goto B28; }
$l13 = (namespace\__loadI64($l12 + 8));
$l11 = \unpack('e', \pack('q', $l13))[1];
if ((($l14 > $l11))) { goto B28; }
if ((($l11 != $l11))) { goto B28; }
if ((($l14 != $l11))) { goto B27; }
$l11 = \unpack('e', \pack('q', ($l13 & (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B27;
B28:
$l11 = $l14;
B27:
$l14 = 0.0;
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B47; }
$l14 = $l11;
if ((($l11 != (0.0)))) { goto B47; }
$l14 = 0.0;
B47:
$__bloodpdfEngineG0 = ($l12 + 32) & 0xFFFFFFFF;
return $l14;
}
}
