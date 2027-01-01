<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1084 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 32) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 72, $l4);
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 32)));
F884::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 24));
$l6 = (namespace\__loadI64($l3 + 16));
$l7 = (namespace\__loadI32($l3 + 12));
$l8 = (namespace\__loadI32($l3 + 8));
if ((($l4 < 1))) { goto B26; }
namespace\f64(($l3 + 56) & 0xFFFFFFFF);
B26:
namespace\__storeI32($l3 + 140, $l7);
namespace\__storeI32($l3 + 136, $l8);
namespace\__storeI64($l3 + 152, $l5);
namespace\__storeI64($l3 + 144, $l6);
$l7 = 0;
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$l4 = (\is_int($v64 = $l6 + -12) ? $v64 : namespace\__add64($l6, -12));
if ((!((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B40; }
if ((($l6 === 0))) { goto B39; }
goto B37;
B40:
$t10 = ($l4 & 0xFFFFFFFF);
if ($t10 === 0) { goto B49; } elseif ($t10 === 1) { goto B38; } else { goto B49; }
B49:
if (((namespace\f21((($l5 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 1059211, 12)))) { goto B37; }
B39:
if ((($l5 < 1))) { goto B57; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B57:
$l8 = 1;
namespace\__storeI328($l0 + 8, 1);
goto B36;
B38:
$l7 = (int)(((namespace\f21((($l5 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 1059224, 13)) === 0));
B37:
if ((($l5 < 1))) { goto B69; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B69:
if ((($l7 === 0))) { goto B74; }
namespace\__storeI328($l0 + 8, 2);
$l8 = 1;
goto B36;
B74:
$t17 = namespace\__loadF64($l2);
$t18 = namespace\__loadF64($l2 + 8);
$t19 = namespace\__loadF64($l2 + 16);
$t20 = namespace\__loadF64($l2 + 24);
F1085::run(($l3 + 80) & 0xFFFFFFFF, $l1, $t17, $t18, $t19, $t20);
$l8 = 1;
if ((((namespace\__loadI328U($l3 + 80)) !== 1))) { goto B87; }
$l5 = (namespace\__loadI64($l3 + 104));
namespace\__storeI64($l3 + 128, $l5);
$l6 = (namespace\__loadI64($l3 + 96));
namespace\__storeI64($l3 + 120, $l6);
$l4 = (namespace\__loadI64($l3 + 88));
namespace\__storeI64($l3 + 112, $l4);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 24, $l6);
namespace\__storeI64($l0 + 32, $l5);
goto B36;
B87:
$l8 = 0;
B36:
namespace\__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
