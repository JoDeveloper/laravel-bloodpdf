<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1066 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\f65(($l1 + 24) & 0xFFFFFFFF, $l0);
$l2 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 88, $l2);
$l3 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l1 + 80, $l3);
namespace\__storeI32($l1 + 76, (namespace\__loadI32($l1 + 28)));
$l0 = (namespace\__loadI32($l1 + 24));
namespace\__storeI32($l1 + 72, $l0);
$l4 = 0;
$l5 = (int)(($l2 < -6917529027641081856));
$l3 = ($l5) ? (((($l2 >> 56) & 255)) & 31) : $l3;
if ((($l3 !== 0))) { goto B24; }
if ((($l2 < 1))) { goto B23; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
goto B23;
B24:
$l6 = 0;
$l4 = 1;
$l0 = ($l5) ? (($l1 + 72) & 0xFFFFFFFF) : $l0;
$t7 = ((namespace\__loadI328U($l0)) + 4294967253) & 0xFFFFFFFF;
if ($t7 === 0) { goto B36; } elseif ($t7 === 1) { goto B37; } elseif ($t7 === 2) { goto B38; } else { goto B37; }
B38:
$l6 = 1;
goto B36;
B37:
$l4 = 0;
B36:
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B49; }
$l4 = 0;
if ((($l2 < 1))) { goto B23; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
goto B23;
B49:
$l0 = ($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = namespace\__loadI328S($l0);
if (((($t10 >= 0x80000000 ? $t10 - 0x100000000 : $t10) <= namespace\__s32(4294967231)))) { goto B60; }
namespace\__storeI64($l1 + 64, -5764607523034234880);
namespace\__storeI32($l1 + 52, 0);
namespace\__storeI32($l1 + 48, $l0);
namespace\__storeI64($l1 + 56, (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4)));
F2059::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l1 + 16));
$l3 = (namespace\__loadI64($l1 + 8));
if ((($l2 < 1))) { goto B74; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
B74:
$l4 = 0;
if ((($l3 !== 1))) { goto B23; }
if (($l6)) { goto B82; }
$l4 = 0;
if ((!((2147483647 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B58; }
goto B23;
B82:
$l4 = -9223372036854775807;
if ((($l7 !== 2147483648))) { goto B59; }
goto B23;
B60:
namespace\f52(1600480251, 50);
namespace\__trap();
B59:
$l4 = 0;
if ((((2147483647 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B23; }
$l7 = (\is_int($v64 = 0 - $l7) ? $v64 : namespace\__sub64(0, $l7));
B58:
$l4 = ($l7 << (32 & 63)) | 1;
B23:
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l4;
}
}
