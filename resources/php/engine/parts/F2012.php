<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2012 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F912::run($l9, $l0, $l7, $l8);
$t0 = namespace\__loadF64($l9 + 8);
$l7 = $l1 - $t0;
$l8 = (namespace\__loadF64($l9));
if (((namespace\__loadI328U($l2)))) { goto B13; }
namespace\__storeI328($l2, 1);
$l1 = $l8;
$l10 = $l7;
goto B12;
B13:
$l1 = (namespace\__loadF64($l3));
if ((($l1 < $l8))) { goto B23; }
if ((($l8 != $l8))) { goto B23; }
$l11 = $l8;
if ((($l1 != $l8))) { goto B22; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
goto B22;
B23:
$l11 = $l1;
B22:
$l1 = (namespace\__loadF64($l5));
if ((($l1 > $l8))) { goto B38; }
if ((($l8 != $l8))) { goto B38; }
if ((($l1 == $l8))) { goto B45; }
$l1 = $l8;
goto B38;
B45:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B38:
$l8 = (namespace\__loadF64($l4));
if ((($l8 < $l7))) { goto B54; }
if ((($l7 != $l7))) { goto B54; }
$l10 = $l7;
if ((($l8 != $l7))) { goto B53; }
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l8))[1]))))[1];
goto B53;
B54:
$l10 = $l8;
B53:
$l12 = (namespace\__loadF64($l6));
if ((($l12 > $l7))) { goto B69; }
if ((($l7 != $l7))) { goto B69; }
if ((($l12 != $l7))) { goto B76; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
B76:
$l8 = $l11;
goto B12;
B69:
$l8 = $l11;
$l7 = $l12;
B12:
namespace\__storeF64($l5, $l1);
namespace\__storeF64($l3, $l8);
namespace\__storeF64($l4, $l10);
namespace\__storeF64($l6, $l7);
$__bloodpdfEngineG0 = ($l9 + 16) & 0xFFFFFFFF;
}
}
