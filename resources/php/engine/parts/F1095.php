<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1095 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F62::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l2 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l1 + 72, $l2);
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 64, $l3);
namespace\__storeI32($l1 + 60, (namespace\__loadI32($l1 + 12)));
$l0 = (namespace\__loadI32($l1 + 8));
namespace\__storeI32($l1 + 56, $l0);
$l3 = namespace\__add64(((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l3), -13);
if ((((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B20; }
$t5 = ($l3 & 0xFFFFFFFF);
if ($t5 === 0) { goto B26; } elseif ($t5 === 1) { goto B25; } else { goto B26; }
B26:
if ((((namespace\f21((($l2 < -6917529027641081856)) ? (($l1 + 56) & 0xFFFFFFFF) : $l0, 1058308, 13)) === 0))) { goto B24; }
goto B20;
B25:
if (((namespace\f21((($l2 < -6917529027641081856)) ? (($l1 + 56) & 0xFFFFFFFF) : $l0, 1058293, 14)))) { goto B20; }
B24:
$l0 = 7;
if ((($l2 < 1))) { goto B19; }
namespace\f64(($l1 + 56) & 0xFFFFFFFF);
goto B19;
B20:
namespace\__store24($l1 + 32, 0, 87, 1081686);
$l4 = (namespace\f63(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF));
if ((($l2 < 1))) { goto B51; }
namespace\f64(($l1 + 56) & 0xFFFFFFFF);
B51:
$l0 = 8;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ((($l4 >= 10))) { goto B19; }
$l0 = (namespace\__loadI328U($l4 + 1239406));
B19:
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l0;
}
}
