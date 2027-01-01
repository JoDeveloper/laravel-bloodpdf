<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1033 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
if ((($l3 !== 0))) { goto B23; }
if ((($l2 < 1))) { goto B22; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
goto B22;
B23:
$l6 = 0;
$l4 = 1;
$l0 = ($l5) ? (($l1 + 72) & 0xFFFFFFFF) : $l0;
$t7 = ((namespace\__loadI328U($l0)) + 4294967253) & 0xFFFFFFFF;
if ($t7 === 0) { goto B35; } elseif ($t7 === 1) { goto B36; } elseif ($t7 === 2) { goto B37; } else { goto B36; }
B37:
$l6 = 1;
goto B35;
B36:
$l4 = 0;
B35:
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B48; }
$l4 = 0;
if ((($l2 < 1))) { goto B22; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
goto B22;
B48:
$l0 = ($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = namespace\__loadI328S($l0);
if (((($t10 >= 0x80000000 ? $t10 - 0x100000000 : $t10) <= namespace\__s32(4294967231)))) { goto B59; }
namespace\__storeI64($l1 + 64, -5764607523034234880);
namespace\__storeI32($l1 + 52, 0);
namespace\__storeI32($l1 + 48, $l0);
namespace\__storeI64($l1 + 56, (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4)));
F2032::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (namespace\__loadI64($l1 + 8));
if ((($l2 < 1))) { goto B73; }
namespace\f64(($l1 + 72) & 0xFFFFFFFF);
B73:
if ((($l4 === 1))) { goto B78; }
$l4 = 0;
goto B22;
B78:
if (($l6)) { goto B58; }
$l4 = 0;
if ((($l3 >= 0))) { goto B57; }
goto B22;
B59:
namespace\f52(1600480251, 50);
namespace\__trap();
B58:
if ((($l3 !== (PHP_INT_MIN)))) { goto B94; }
$l4 = 1;
goto B22;
B94:
$l4 = 0;
if ((($l3 < 0))) { goto B22; }
$l3 = (\is_int($v64 = 0 - $l3) ? $v64 : namespace\__sub64(0, $l3));
B57:
$l4 = ($l3 << (32 & 63)) | 1;
B22:
$__bloodpdfEngineG0 = ($l1 + 96) & 0xFFFFFFFF;
return $l4;
}
}
