<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F228 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
namespace\f190($l4, $l0, 1098060, 0, 0, 0);
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 40, $l6);
$l7 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 32, $l7);
namespace\__storeI32($l4 + 28, (namespace\__loadI32($l4 + 4)));
$l8 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 24, $l8);
$l7 = namespace\__add64(((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B21; }
$t5 = ($l7 & 0xFFFFFFFF);
if ($t5 === 0) { goto B25; } elseif ($t5 === 1) { goto B26; } elseif ($t5 === 2) { goto B29; } elseif ($t5 === 3) { goto B30; } else { goto B25; }
B30:
$l8 = (($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8;
if ((((namespace\f21($l8, 1053811, 6)) === 0))) { goto B34; }
if (((namespace\f21($l8, 1058842, 6)))) { goto B28; }
B34:
if ((($l6 < 1))) { goto B43; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B43:
$l2 = ($l1 - $l2) * (0.5);
goto B20;
B29:
if ((((namespace\f21((($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8, 1051772, 5)) === 0))) { goto B27; }
goto B21;
B28:
if (((namespace\f21($l8, 1055378, 6)))) { goto B21; }
B27:
if ((($l6 < 1))) { goto B60; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B60:
$l2 = ($l1 - $l2) + (-6.0);
goto B20;
B26:
if ((((namespace\__loadI32(((($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8))) !== 1952867692))) { goto B21; }
$l2 = 6.0;
if ((($l6 < 1))) { goto B20; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
goto B20;
B25:
$l5 = (int)(((namespace\f21((($l6 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l8, 1054413, 3)) === 0));
B21:
if ((($l6 < 1))) { goto B80; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B80:
$l2 = 6.0;
if (($l5)) { goto B20; }
$l2 = (F216::run($l0, $l1, $l3));
B20:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l2;
}
}
