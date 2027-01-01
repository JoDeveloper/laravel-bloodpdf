<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1588 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\f552(($l7 + 16) & 0xFFFFFFFF, $l0, $l3);
namespace\f552($l7, $l2, $l3);
$l8 = ($l6 & 1) ? (0.0) : $l5;
$t0 = namespace\__loadF64($l7 + 24);
$l4 = (((namespace\__loadI64($l7 + 16)) === 1)) ? ($l8 + $t0) : $l4;
if ((((namespace\__loadI64($l7)) !== 1))) { goto B12; }
$t4 = namespace\__loadI64($l7 + 8);
$l9 = $l8 + (\unpack('e', \pack('q', $t4))[1]);
if ((($l4 < $l9))) { goto B12; }
if ((($l9 != $l9))) { goto B12; }
if ((($l4 == $l9))) { goto B22; }
$l4 = $l9;
goto B12;
B22:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B12:
$t8 = namespace\f253($l1, $l3);
$l3 = $l8 + $t8;
if ((($l3 > $l4))) { goto B30; }
if ((($l4 != $l4))) { goto B30; }
if ((($l3 == $l4))) { goto B37; }
$l3 = $l4;
goto B30;
B37:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B30:
if ((($l5 > $l3))) { goto B45; }
if ((($l3 != $l3))) { goto B45; }
if ((($l5 == $l3))) { goto B50; }
$l5 = $l3;
goto B45;
B50:
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
B45:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l5;
}
}
