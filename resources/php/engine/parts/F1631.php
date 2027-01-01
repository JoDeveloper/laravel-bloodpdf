<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1631 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\f569(($l13 + 16) & 0xFFFFFFFF, $l5, $l6);
$l14 = 1;
if ((((namespace\__loadI64($l13 + 16)) !== 1))) { goto B10; }
$t2 = namespace\__loadI328U((($l4 + 3037) & 0xFFFFFFFF));
$t3 = namespace\__loadI64($l13 + 24);
$t4 = F570::run($t2, \unpack('e', \pack('q', $t3))[1], $l7, $l8, $l9, $l10);
$l15 = \unpack('q', \pack('e', $t4))[1];
goto B9;
B10:
$l14 = 0;
$l15 = 0;
$t6 = (namespace\__loadI328U($l5 + 16));
if ($t6 === 0) { goto B9; } elseif ($t6 === 1) { goto B9; } elseif ($t6 === 2) { goto B9; } elseif ($t6 === 3) { goto B9; } elseif ($t6 === 4) { goto B9; } elseif ($t6 === 5) { goto B22; } elseif ($t6 === 6) { goto B22; } elseif ($t6 === 7) { goto B22; } elseif ($t6 === 8) { goto B22; } elseif ($t6 === 9) { goto B9; } elseif ($t6 === 10) { goto B23; } else { goto B22; }
B23:
$l16 = 0.0;
$t7 = namespace\__loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$t8 = namespace\__loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$l6 = (($l6 - (($t7) ? $l12 : (0.0))) - (($t8) ? $l11 : (0.0))) - ((($l8 + $l7) + $l10) + $l9);
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B29; }
$l16 = $l6;
if ((($l6 != (0.0)))) { goto B29; }
$l16 = 0.0;
B29:
$l15 = \unpack('q', \pack('e', $l16))[1];
$l14 = 1;
goto B9;
B22:
F1632::run($l13, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12);
$l15 = (namespace\__loadI64($l13 + 8));
$l14 = (namespace\__loadI64($l13));
B9:
namespace\__storeI64($l0 + 8, $l15);
namespace\__storeI64($l0, $l14);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
}
}
