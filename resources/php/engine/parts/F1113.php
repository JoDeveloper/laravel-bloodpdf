<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1113 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\f508(($l7 + 16) & 0xFFFFFFFF, ($l0 + 1568) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l7 + 16)) !== 1))) { goto B6; }
$t2 = namespace\__loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t3 = namespace\__loadI64($l7 + 24);
$l8 = (F1188::run($t2, \unpack('e', \pack('q', $t3))[1], $l3, $l4, $l5, $l6));
if ((($l1 < $l8))) { goto B6; }
if ((($l8 != $l8))) { goto B6; }
if ((($l1 == $l8))) { goto B18; }
$l1 = $l8;
goto B6;
B18:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
B6:
namespace\f508($l7, ($l0 + 1544) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI64($l7)) !== 1))) { goto B27; }
$t10 = namespace\__loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t11 = namespace\__loadI64($l7 + 8);
$l2 = (F1188::run($t10, \unpack('e', \pack('q', $t11))[1], $l3, $l4, $l5, $l6));
if ((($l1 > $l2))) { goto B27; }
if ((($l2 != $l2))) { goto B27; }
if ((($l1 == $l2))) { goto B39; }
$l1 = $l2;
goto B27;
B39:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B27:
$l2 = 0.0;
if (((((int)(($l1 >= (0.0)))) === 0))) { goto B48; }
$l2 = $l1;
if ((($l1 != (0.0)))) { goto B48; }
$l2 = 0.0;
B48:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l2;
}
}
