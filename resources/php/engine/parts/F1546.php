<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1546 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
$l14 = 0.0;
$l15 = 0.0;
$l14 = 0.0;
if ((($l1 > ($l5 + (1.0))))) { goto B3; }
if ((($l1 < ($l3 + (-1.0))))) { goto B3; }
if ((($l0 < ($l2 + (-1.0))))) { goto B3; }
if ((($l0 > ($l4 + (1.0))))) { goto B3; }
if (((((int)(($l6 > (0.01)))) === 0))) { goto B13; }
if (((((int)(($l7 > (0.01)))) === 0))) { goto B13; }
$l14 = $l2 + $l6;
if (((((int)(($l0 < $l14))) === 0))) { goto B13; }
$l15 = $l3 + $l7;
if (((((int)(($l1 < $l15))) === 0))) { goto B13; }
$l14 = (F1550::run($l14 - $l0, $l15 - $l1, $l6, $l7));
goto B12;
B13:
if (((((int)(($l8 > (0.01)))) === 0))) { goto B28; }
if (((((int)(($l9 > (0.01)))) === 0))) { goto B28; }
$l14 = $l4 - $l8;
if (((((int)(($l0 > $l14))) === 0))) { goto B28; }
$l6 = $l3 + $l9;
if (((((int)(($l1 < $l6))) === 0))) { goto B28; }
$l14 = (F1550::run($l0 - $l14, $l6 - $l1, $l8, $l9));
goto B12;
B28:
if (((((int)(($l10 > (0.01)))) === 0))) { goto B43; }
if (((((int)(($l11 > (0.01)))) === 0))) { goto B43; }
$l14 = $l4 - $l10;
if (((((int)(($l0 > $l14))) === 0))) { goto B43; }
$l6 = $l5 - $l11;
if (((((int)(($l1 > $l6))) === 0))) { goto B43; }
$l14 = (F1550::run($l0 - $l14, $l1 - $l6, $l10, $l11));
goto B12;
B43:
if (((((int)(($l12 > (0.01)))) === 0))) { goto B58; }
if (((((int)(($l13 > (0.01)))) === 0))) { goto B58; }
$l14 = $l2 + $l12;
if (((((int)(($l0 < $l14))) === 0))) { goto B58; }
$l6 = $l5 - $l13;
if (((((int)(($l1 > $l6))) === 0))) { goto B58; }
$l14 = (F1550::run($l14 - $l0, $l1 - $l6, $l12, $l13));
goto B12;
B58:
$l14 = $l2 - $l0;
$l0 = $l0 - $l4;
if ((($l14 > $l0))) { goto B73; }
if ((($l0 != $l0))) { goto B73; }
if ((($l14 == $l0))) { goto B80; }
$l14 = $l0;
goto B73;
B80:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l0))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B73:
$l0 = $l3 - $l1;
$l1 = $l1 - $l5;
if ((($l0 > $l1))) { goto B88; }
if ((($l1 != $l1))) { goto B88; }
if ((($l0 == $l1))) { goto B95; }
$l0 = $l1;
goto B88;
B95:
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & (\unpack('q', \pack('e', $l0))[1]))))[1];
B88:
if ((($l14 > $l0))) { goto B12; }
if ((($l0 != $l0))) { goto B12; }
if ((($l14 == $l0))) { goto B107; }
$l14 = $l0;
goto B12;
B107:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l0))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B12:
$l14 = (namespace\f290((0.5) - $l14, 0.0, 1.0));
B3:
return $l14;
}
}
