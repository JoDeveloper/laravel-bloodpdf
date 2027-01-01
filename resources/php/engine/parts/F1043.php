<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1043 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0.001;
$l8 = ((int)(($l5 < (0.001)))) | ((int)(($l5 != $l5)));
if (($l8)) { goto B9; }
$l7 = $l5;
if ((($l5 != (0.001)))) { goto B9; }
$l7 = 0.001;
B9:
$l9 = (namespace\__loadI328U($l1 + 48));
$t3 = $l9;
if ($t3 === 0) { goto B18; } elseif ($t3 === 1) { goto B20; } elseif ($t3 === 2) { goto B20; } elseif ($t3 === 3) { goto B19; } else { goto B18; }
B20:
$l10 = 0.001;
$l7 = 0.001;
if ((($l4 < (0.001)))) { goto B28; }
$l7 = 0.001;
if ((($l4 != $l4))) { goto B28; }
$l7 = $l4;
if ((($l4 != (0.001)))) { goto B28; }
$l7 = 0.001;
B28:
if (($l8)) { goto B39; }
$l10 = $l5;
if ((($l5 != (0.001)))) { goto B39; }
$l10 = 0.001;
B39:
$l7 = namespace\__fdiv($l2, $l7);
$l3 = namespace\__fdiv($l3, $l10);
if ((($l9 !== 1))) { goto B52; }
if ((($l7 > $l3))) { goto B49; }
if ((($l3 != $l3))) { goto B49; }
if ((($l7 != $l3))) { goto B51; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
goto B49;
B52:
if ((($l7 < $l3))) { goto B49; }
if ((($l3 != $l3))) { goto B49; }
if ((($l7 == $l3))) { goto B50; }
B51:
$l7 = $l3;
goto B49;
B50:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
B49:
$l5 = $l5 * $l7;
$l4 = $l4 * $l7;
goto B18;
B19:
$l10 = namespace\__fdiv($l4, $l7);
namespace\f552(($l6 + 16) & 0xFFFFFFFF, $l1, $l2);
$l7 = (namespace\__loadF64($l6 + 24));
namespace\f552($l6, ($l1 + 24) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l6 + 8));
$l12 = (namespace\__loadI64($l6));
if ((((namespace\__loadI64($l6 + 16)) !== 1))) { goto B90; }
if (((((int)(($l12 === 0))) === 0))) { goto B89; }
$l5 = namespace\__fdiv($l7, ((($l10 > (0.001))) ? $l10 : (0.001)));
$l4 = $l7;
goto B18;
B90:
if ((($l12 !== 1))) { goto B18; }
$l5 = \unpack('e', \pack('q', $l11))[1];
$l4 = $l10 * $l5;
goto B18;
B89:
$l5 = \unpack('e', \pack('q', $l11))[1];
$l4 = $l7;
B18:
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
