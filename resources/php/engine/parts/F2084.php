<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2084 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\f65(($l6 + 24) & 0xFFFFFFFF, $l1);
$l7 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l6 + 64, $l7);
namespace\__storeI64($l6 + 56, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l6 + 48, (namespace\__loadI64($l6 + 24)));
F884::run($l6, ($l6 + 48) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 16));
$l9 = (namespace\__loadI64($l6 + 8));
$l10 = (namespace\__loadI32($l6 + 4));
$l11 = (namespace\__loadI32($l6));
if ((($l7 < 1))) { goto B26; }
namespace\f64(($l6 + 48) & 0xFFFFFFFF);
B26:
namespace\__storeI32($l6 + 108, $l10);
namespace\__storeI32($l6 + 104, $l11);
namespace\__storeI64($l6 + 120, $l8);
namespace\__storeI64($l6 + 112, $l9);
$l10 = 0;
$l9 = namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B37; }
$t9 = ($l9 & 0xFFFFFFFF);
if ($t9 === 0) { goto B43; } elseif ($t9 === 1) { goto B41; } elseif ($t9 === 2) { goto B42; } else { goto B43; }
B43:
if ((((namespace\__loadI32(((($l8 < -6917529027641081856)) ? (($l6 + 104) & 0xFFFFFFFF) : $l11))) !== 1852401780))) { goto B37; }
$l9 = 1;
$l7 = 4604930618986332160;
if ((($l8 < 1))) { goto B36; }
namespace\f64(($l6 + 104) & 0xFFFFFFFF);
goto B36;
B42:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 104) & 0xFFFFFFFF) : $l11, 1055257, 6)))) { goto B37; }
$l9 = 1;
$l7 = 4612248968380809216;
if ((($l8 < 1))) { goto B36; }
namespace\f64(($l6 + 104) & 0xFFFFFFFF);
goto B36;
B41:
$l10 = (int)(((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 104) & 0xFFFFFFFF) : $l11, 1056199, 5)) === 0));
B37:
$l9 = 1;
if ((($l8 < 1))) { goto B71; }
namespace\f64(($l6 + 104) & 0xFFFFFFFF);
B71:
if ((($l10 === 0))) { goto B76; }
$l7 = 4615626668101337088;
goto B36;
B76:
F1085::run(($l6 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
if ((((namespace\__loadI328U($l6 + 72)) !== 1))) { goto B84; }
if ((((namespace\__loadI328U($l6 + 96)) === 1))) { goto B83; }
$l9 = 0;
$l7 = 0;
goto B36;
B84:
$l7 = 0;
$l9 = 0;
goto B36;
B83:
$l5 = (namespace\__loadF64($l6 + 80));
$l7 = (($l5 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l5))[1]);
B36:
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l9);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
}
}
