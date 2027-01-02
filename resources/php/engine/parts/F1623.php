<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1623 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI328U($l1 + 40)) !== 1))) { goto B13; }
namespace\__storeF64($l7 + 648, $l6);
namespace\__storeF64($l7 + 640, $l5);
namespace\__storeF64($l7 + 632, $l4);
namespace\__storeF64($l7 + 624, $l3);
$t2 = namespace\__loadI32($l1 + 44);
F1881::run($l0, $t2, ($l7 + 624) & 0xFFFFFFFF);
goto B12;
B13:
F1637::run($l0);
$l8 = (namespace\f1665($l3));
$l9 = (namespace\f1665($l4));
$t5 = namespace\__loadF64($l2 + 8);
$t6 = namespace\__loadF64($l2 + 24);
$l10 = $t5 + $t6;
$t7 = namespace\__loadF64($l2);
$t8 = namespace\__loadF64($l2 + 16);
$t9 = $l3 + $l5;
$l3 = $t7 + $t8;
if (((((int)(((\abs(($t9 - $l3))) < (0.01)))) === 0))) { goto B34; }
$l11 = (namespace\f1665($l3)) - $l8;
goto B33;
B34:
$l11 = (namespace\f1665($l5));
B33:
if (((((int)(((\abs((($l4 + $l6) - $l10))) < (0.01)))) === 0))) { goto B49; }
$l10 = (namespace\f1665($l10)) - $l9;
goto B48;
B49:
$l10 = (namespace\f1665($l6));
B48:
$l12 = (namespace\__loadF64($l1 + 24));
$l4 = namespace\__fdiv($l5, $l12);
$l13 = (namespace\__loadF64($l1 + 32));
$l3 = namespace\__fdiv($l6, $l13);
if ((($l4 < $l3))) { goto B59; }
if ((($l3 != $l3))) { goto B59; }
if ((($l4 == $l3))) { goto B70; }
$l4 = $l3;
goto B59;
B70:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
B59:
namespace\__storeI64($l7 + 664, 0);
namespace\__storeI64($l7 + 672, 0);
$l3 = (($l11 > (0.0))) ? (namespace\__fdiv($l11, $l5)) : (1.0);
namespace\__storeF64($l7 + 656, $l3 * $l4);
$l11 = (($l10 > (0.0))) ? (namespace\__fdiv($l10, $l6)) : (1.0);
namespace\__storeF64($l7 + 680, $l11 * $l4);
namespace\__storeF64($l7 + 696, $l9 + ($l11 * (($l6 - ($l13 * $l4)) * (0.5))));
namespace\__storeF64($l7 + 688, $l8 + ($l3 * (($l5 - ($l12 * $l4)) * (0.5))));
F1640::run($l0, ($l7 + 656) & 0xFFFFFFFF);
$l2 = (namespace\__loadI32($l1));
$l14 = (namespace\__loadI64($l1 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B91; }
namespace\__copy($__bloodpdfEngineM, $l7, $l2, 624);
F1882::run($l7);
F60::run($l0, $l7);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l2 = ($l2 + 624) & 0xFFFFFFFF;
continue 1;
}
B91:
F1482::run($l0);
B12:
$__bloodpdfEngineG0 = ($l7 + 704) & 0xFFFFFFFF;
}
}
