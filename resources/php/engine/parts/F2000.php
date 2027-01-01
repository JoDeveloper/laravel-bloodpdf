<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2000 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l4 = $l2;
if ((($l2 > $l3))) { goto B9; }
$l4 = $l2;
if ((($l3 != $l3))) { goto B9; }
$l4 = $l3;
if ((($l2 != $l3))) { goto B9; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B9:
$l5 = $l1;
if ((($l1 > $l4))) { goto B21; }
$l5 = $l1;
if ((($l4 != $l4))) { goto B21; }
if ((($l1 == $l4))) { goto B27; }
$l5 = $l4;
goto B21;
B27:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B21:
$l4 = $l2;
$l6 = (int)(($l2 < $l3));
if (($l6)) { goto B36; }
$l4 = $l2;
if ((($l3 != $l3))) { goto B36; }
$l4 = $l3;
if ((($l2 != $l3))) { goto B36; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
B36:
$l7 = $l1;
if ((($l1 < $l4))) { goto B49; }
$l7 = $l1;
if ((($l4 != $l4))) { goto B49; }
if ((($l1 == $l4))) { goto B55; }
$l7 = $l4;
goto B49;
B55:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
B49:
$l8 = $l5 + $l7;
$l9 = $l8 * (0.5);
$l4 = 0.0;
$l10 = 0.0;
$l11 = $l5 - $l7;
if ((($l11 <= (1.0E-10)))) { goto B67; }
$l4 = (($l9 > (0.5))) ? (((2.0) - $l5) - $l7) : $l8;
if ((($l5 != $l1))) { goto B73; }
$l3 = (($l6) ? (6.0) : (0.0)) + (namespace\__fdiv(($l2 - $l3), $l11));
goto B72;
B73:
if ((($l5 != $l2))) { goto B79; }
$l3 = (namespace\__fdiv(($l3 - $l1), $l11)) + (2.0);
goto B72;
B79:
$l3 = (namespace\__fdiv(($l1 - $l2), $l11)) + (4.0);
B72:
$l10 = namespace\__fdiv($l11, $l4);
$l4 = (F22::run($l3 * (60.0), 360.0));
if (((((int)(($l4 < (0.0)))) === 0))) { goto B67; }
$l4 = $l4 + (360.0);
if ((($l4 != (360.0)))) { goto B67; }
$l4 = 0.0;
B67:
namespace\__storeF64($l0 + 16, $l9);
namespace\__storeF64($l0, $l4);
namespace\__storeF64($l0 + 8, $l10);
}
}
